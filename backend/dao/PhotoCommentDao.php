<?php
require_once __DIR__ . '/BaseDao.php';

class PhotoCommentDao extends BaseDao
{
    private const SELECT = 'SELECT c.*, u.name AS user_name, u.avatar_path AS user_avatar, p.title AS photo_title
         FROM photo_comments c
         INNER JOIN users u ON c.user_id = u.id
         INNER JOIN photos p ON c.photo_id = p.id';

    public function __construct()
    {
        parent::__construct('photo_comments', ['photo_id', 'user_id', 'comment']);
    }

    public function getAllWithDetails(): array
    {
        return $this->query(self::SELECT . ' ORDER BY c.created_at DESC, c.id DESC');
    }

    public function getByPhotoId(int $photoId): array
    {
        return $this->query(self::SELECT . ' WHERE c.photo_id = :photo_id ORDER BY c.created_at, c.id', ['photo_id' => $photoId]);
    }

    public function getByIdWithDetails(int $id): ?array
    {
        return $this->queryUnique(self::SELECT . ' WHERE c.id = :id', ['id' => $id]);
    }
}
