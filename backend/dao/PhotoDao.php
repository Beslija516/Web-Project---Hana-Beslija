<?php
require_once __DIR__ . '/BaseDao.php';

class PhotoDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('photos');
    }

    public function getByThemeId(int $themeId): array
    {
        $stmt = $this->connection->prepare(
            'SELECT * FROM photos WHERE theme_id = :theme_id ORDER BY upload_date DESC'
        );
        $stmt->execute(['theme_id' => $themeId]);
        return $stmt->fetchAll();
    }

    public function getFeatured(): array
    {
        $stmt = $this->connection->query(
            'SELECT p.*, t.category_name, t.slug, t.color
             FROM photos p
             INNER JOIN themes t ON p.theme_id = t.id
             WHERE p.is_featured = 1
             ORDER BY p.upload_date DESC'
        );
        return $stmt->fetchAll();
    }

    public function getAllWithTheme(): array
    {
        $stmt = $this->connection->query(
            'SELECT p.*, t.category_name, t.slug, t.color
             FROM photos p
             INNER JOIN themes t ON p.theme_id = t.id
             ORDER BY p.upload_date DESC, p.id DESC'
        );
        return $stmt->fetchAll();
    }
}
