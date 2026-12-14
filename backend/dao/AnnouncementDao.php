<?php
require_once __DIR__ . '/BaseDao.php';

class AnnouncementDao extends BaseDao
{
    private const SELECT = 'SELECT a.*, u.name AS author_name
         FROM announcements a
         INNER JOIN users u ON a.author_id = u.id';

    public function __construct()
    {
        parent::__construct('announcements', ['author_id', 'title', 'content', 'is_active']);
    }

    public function getAllWithAuthor(): array
    {
        return $this->query(self::SELECT . ' ORDER BY a.created_at DESC, a.id DESC');
    }

    public function getActiveWithAuthor(): array
    {
        return $this->query(self::SELECT . ' WHERE a.is_active = 1 ORDER BY a.created_at DESC, a.id DESC');
    }

    public function getByIdWithAuthor(int $id): ?array
    {
        return $this->queryUnique(self::SELECT . ' WHERE a.id = :id', ['id' => $id]);
    }
}
