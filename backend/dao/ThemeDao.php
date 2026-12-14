<?php
require_once __DIR__ . '/BaseDao.php';

class ThemeDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('themes', ['category_name', 'slug', 'description', 'color']);
    }

    public function getAllWithStats(): array
    {
        return $this->query(
            'SELECT t.*,
                    (SELECT COUNT(*) FROM photos p WHERE p.theme_id = t.id) AS photo_count,
                    (SELECT p.path FROM photos p WHERE p.theme_id = t.id
                     ORDER BY p.is_featured DESC, p.upload_date DESC, p.id LIMIT 1) AS cover_path
             FROM themes t
             ORDER BY t.id'
        );
    }

    public function getBySlug(string $slug): ?array
    {
        return $this->queryUnique('SELECT * FROM themes WHERE slug = :slug', ['slug' => $slug]);
    }
}
