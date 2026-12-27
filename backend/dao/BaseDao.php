<?php
require_once __DIR__ . '/../config/config.php';

class BaseDao
{
    private static ?PDO $connection = null;

    protected PDO $db;

    public function __construct(protected string $table, protected array $columns = [])
    {
        $this->db = self::connection();
    }

    public static function connection(): PDO
    {
        if (self::$connection === null) {
            $dsn = 'mysql:host=' . Config::DB_HOST()
                . ';port=' . Config::DB_PORT()
                . ';dbname=' . Config::DB_NAME()
                . ';charset=utf8mb4';
            self::$connection = new PDO(
                $dsn,
                Config::DB_USER(),
                Config::DB_PASSWORD(),
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
            // The database uses the same time as PHP (+01:00 in winter, +02:00 in summer)
            self::$connection->exec("SET time_zone = '" . date('P') . "'");
        }
        return self::$connection;
    }

    protected function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected function queryUnique(string $sql, array $params = []): ?array
    {
        $rows = $this->query($sql, $params);
        return $rows[0] ?? null;
    }

    protected function execute(string $sql, array $params = []): int
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public function getAll(): array
    {
        return $this->query("SELECT * FROM {$this->table} ORDER BY id");
    }

    public function getById(int $id): ?array
    {
        return $this->queryUnique("SELECT * FROM {$this->table} WHERE id = :id", ['id' => $id]);
    }

    public function insert(array $data): array
    {
        $data = $this->onlyColumns($data);
        $columns = array_keys($data);
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $columns) . ')'
            . ' VALUES (:' . implode(', :', $columns) . ')';
        $this->execute($sql, $data);
        $data['id'] = (int) $this->db->lastInsertId();
        return $data;
    }

    public function update(int $id, array $data): bool
    {
        $data = $this->onlyColumns($data);
        if (count($data) === 0) {
            return false;
        }
        $fields = [];
        foreach (array_keys($data) as $column) {
            $fields[] = "$column = :$column";
        }
        $data['id'] = $id;
        return $this->execute("UPDATE {$this->table} SET " . implode(', ', $fields) . ' WHERE id = :id', $data) > 0;
    }

    public function delete(int $id): bool
    {
        return $this->execute("DELETE FROM {$this->table} WHERE id = :id", ['id' => $id]) > 0;
    }

    protected function onlyColumns(array $data): array
    {
        return array_intersect_key($data, array_flip($this->columns));
    }
}
