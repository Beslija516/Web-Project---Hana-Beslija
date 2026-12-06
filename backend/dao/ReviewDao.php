<?php
require_once __DIR__ . '/BaseDao.php';

class ReviewDao extends BaseDao
{
    private const SELECT = 'SELECT r.*, u.name AS user_name, u.avatar_path AS user_avatar
         FROM reviews r
         INNER JOIN users u ON r.user_id = u.id';

    public function __construct()
    {
        parent::__construct('reviews', ['user_id', 'rating', 'comment', 'status']);
    }

    public function getAllWithUser(): array
    {
        return $this->query(self::SELECT . ' ORDER BY r.created_at DESC, r.id DESC');
    }

    public function getByStatusWithUser(string $status): array
    {
        return $this->query(self::SELECT . ' WHERE r.status = :status ORDER BY r.created_at DESC, r.id DESC', ['status' => $status]);
    }

    public function getByUserId(int $userId): ?array
    {
        return $this->queryUnique('SELECT * FROM reviews WHERE user_id = :user_id', ['user_id' => $userId]);
    }
}
