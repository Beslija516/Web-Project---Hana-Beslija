<?php
require_once __DIR__ . '/BaseDao.php';

class ReviewDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('reviews');
    }

    public function getAllWithUser(): array
    {
        $stmt = $this->connection->query(
            'SELECT r.*, u.name AS user_name
             FROM reviews r
             INNER JOIN users u ON r.user_id = u.id
             ORDER BY r.created_at DESC'
        );
        return $stmt->fetchAll();
    }

    public function getByStatusWithUser(string $status): array
    {
        $stmt = $this->connection->prepare(
            'SELECT r.*, u.name AS user_name
             FROM reviews r
             INNER JOIN users u ON r.user_id = u.id
             WHERE r.status = :status
             ORDER BY r.created_at DESC'
        );
        $stmt->execute(['status' => $status]);
        return $stmt->fetchAll();
    }

    public function getByUserId(int $userId): ?array
    {
        $stmt = $this->connection->prepare('SELECT * FROM reviews WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch() ?: null;
    }
}
