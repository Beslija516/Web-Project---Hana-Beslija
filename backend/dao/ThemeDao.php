<?php
require_once __DIR__ . '/BaseDao.php';

class ThemeDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('themes');
    }

    public function getAllWithStats(): array
    {
        $stmt = $this->connection->query(
            'SELECT t.*,
                    (SELECT COUNT(*) FROM photos p WHERE p.theme_id = t.id) AS photo_count,
                    (SELECT p.path FROM photos p WHERE p.theme_id = t.id
                     ORDER BY p.is_featured DESC, p.upload_date DESC LIMIT 1) AS cover_path
             FROM themes t
             ORDER BY t.category_name'
        );
        return $stmt->fetchAll();
    }

    public function getBySlug(string $slug): ?array
    {
        $stmt = $this->connection->prepare('SELECT * FROM themes WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch() ?: null;
    }
}
