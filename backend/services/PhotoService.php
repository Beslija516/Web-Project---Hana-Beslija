<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/PhotoDao.php';
require_once __DIR__ . '/../dao/ThemeDao.php';

class PhotoService extends BaseService
{
    private const MAX_FEATURED = 4;

    private PhotoDao $photoDao;
    private ThemeDao $themeDao;

    public function __construct()
    {
        $this->photoDao = new PhotoDao();
        parent::__construct($this->photoDao);
        $this->themeDao = new ThemeDao();
    }

    public function getAll(): array
    {
        return $this->photoDao->getAllWithTheme();
    }

    public function getByThemeSlug(string $slug): ?array
    {
        $theme = $this->themeDao->getBySlug(strtolower(trim($slug)));
        if ($theme === null) {
            return null;
        }
        return $this->photoDao->getByThemeId((int) $theme['id']);
    }

    public function getFeatured(): array
    {
        return $this->photoDao->getFeatured();
    }

    public function create(array $data): array
    {
        $clean = $this->validate($data);
        if ($clean['is_featured'] === 1) {
            $this->checkFeaturedLimit(null);
        }
        return $this->dao->insert($clean);
    }

    public function update(int $id, array $data): ?array
    {
        $photo = $this->getById($id);
        if ($photo === null) {
            return null;
        }
        $clean = $this->validate($data);
        if ($clean['is_featured'] === 1 && (int) $photo['is_featured'] === 0) {
            $this->checkFeaturedLimit($id);
        }
        $this->dao->update($id, $clean);
        return $this->dao->getById($id);
    }

    private function checkFeaturedLimit(?int $photoId): void
    {
        $featured = array_filter(
            $this->photoDao->getFeatured(),
            fn(array $p): bool => (int) $p['id'] !== $photoId
        );
        if (count($featured) >= self::MAX_FEATURED) {
            throw new DomainException('Slideshow može imati najviše ' . self::MAX_FEATURED . ' fotografije');
        }
    }

    private function validate(array $data): array
    {
        $themeId = (int) ($data['theme_id'] ?? 0);
        if ($this->themeDao->getById($themeId) === null) {
            throw new InvalidArgumentException('Tema ne postoji');
        }

        $path = trim($data['path'] ?? '');
        if ($path === '') {
            throw new InvalidArgumentException('Putanja fotografije je obavezna');
        }
        if (!preg_match('/\.(jpe?g|png|webp)$/i', $path)) {
            throw new InvalidArgumentException('Fotografija mora biti JPG, PNG ili WEBP');
        }

        $title = trim($data['title'] ?? '');
        if ($title === '') {
            throw new InvalidArgumentException('Naslov fotografije je obavezan');
        }
        if (mb_strlen($title) > 150) {
            throw new InvalidArgumentException('Naslov je predug (max 150 znakova)');
        }

        return [
            'theme_id'    => $themeId,
            'path'        => $path,
            'title'       => $title,
            'description' => trim($data['description'] ?? '') ?: null,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
        ];
    }
}
