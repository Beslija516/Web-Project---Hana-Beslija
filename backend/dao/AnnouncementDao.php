<?php
require_once __DIR__ . '/BaseDao.php';

class AnnouncementDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('announcements');
    }

    public function getAllWithAuthor(): array
    {
        $stmt = $this->connection->query(
            'SELECT a.*, u.name AS author_name
             FROM announcements a
             INNER JOIN users u ON a.author_id = u.id
             ORDER BY a.created_at DESC'
        );
        return $stmt->fetchAll();
    }
}
