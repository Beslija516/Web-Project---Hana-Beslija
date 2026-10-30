<?php
require_once __DIR__ . '/BaseDao.php';

class ThemeDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('themes');
    }

    public function getAllSorted(): array
    {
        $stmt = $this->connection->query('SELECT * FROM themes ORDER BY category_name');
        return $stmt->fetchAll();
    }

    public function getBySlug(string $slug): ?array
    {
        $stmt = $this->connection->prepare('SELECT * FROM themes WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch() ?: null;
    }
}
