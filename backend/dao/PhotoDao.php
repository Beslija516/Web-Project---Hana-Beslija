<?php
require_once __DIR__ . '/BaseDao.php';

class PhotoDao extends BaseDao
{
    private const SELECT = 'SELECT p.*, t.category_name, t.slug, t.color
         FROM photos p
         INNER JOIN themes t ON p.theme_id = t.id';

    public function __construct()
    {
        parent::__construct('photos', ['theme_id', 'path', 'title', 'description', 'is_featured']);
    }

    public function getAllWithTheme(): array
    {
        return $this->query(self::SELECT . ' ORDER BY p.upload_date DESC, p.id DESC');
    }

    public function getByIdWithTheme(int $id): ?array
    {
        return $this->queryUnique(self::SELECT . ' WHERE p.id = :id', ['id' => $id]);
    }

    public function getByThemeId(int $themeId): array
    {
        return $this->query(self::SELECT . ' WHERE p.theme_id = :theme_id ORDER BY p.upload_date DESC, p.id DESC', ['theme_id' => $themeId]);
    }

    public function getFeatured(): array
    {
        return $this->query(self::SELECT . ' WHERE p.is_featured = 1 ORDER BY p.upload_date DESC, p.id DESC');
    }

    public function countByThemeId(int $themeId): int
    {
        return (int) $this->queryUnique('SELECT COUNT(*) AS total FROM photos WHERE theme_id = :theme_id', ['theme_id' => $themeId])['total'];
    }
}
