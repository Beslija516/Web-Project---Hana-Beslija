<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/PhotoDao.php';
require_once __DIR__ . '/../dao/ThemeDao.php';
require_once __DIR__ . '/../utils/ImageUpload.php';

class PhotoService extends BaseService
{
    private const MAX_FEATURED = 4;

    protected string $notFoundMessage = 'Fotografija nije pronađena';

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

    public function getById(int $id): array
    {
        $photo = $id > 0 ? $this->photoDao->getByIdWithTheme($id) : null;
        if ($photo === null) {
            throw new NotFoundException($this->notFoundMessage);
        }
        return $photo;
    }

    public function getByThemeSlug(mixed $slug): array
    {
        $theme = is_string($slug) ? $this->themeDao->getBySlug(strtolower(trim($slug))) : null;
        if ($theme === null) {
            throw new NotFoundException('Tema nije pronađena');
        }
        return $this->photoDao->getByThemeId((int) $theme['id']);
    }

    public function getFeatured(): array
    {
        return $this->photoDao->getFeatured();
    }

    public function create(array $data, mixed $file): array
    {
        $clean = $this->validate($data);
        if ($clean['is_featured'] === 1) {
            $this->checkFeaturedLimit(null);
        }
        $clean['path'] = ImageUpload::store($file);
        $created = $this->dao->insert($clean);
        return $this->getById($created['id']);
    }

    public function update(int $id, array $data): array
    {
        $photo = $this->getById($id);
        $clean = $this->validate($data);
        if ($clean['is_featured'] === 1 && (int) $photo['is_featured'] === 0) {
            $this->checkFeaturedLimit($id);
        }
        $this->dao->update($id, $clean);
        return $this->getById($id);
    }

    public function delete(int $id): void
    {
        $photo = $this->getById($id);
        $this->dao->delete($id);
        ImageUpload::remove($photo['path']);
    }

    private function checkFeaturedLimit(?int $photoId): void
    {
        $featured = array_filter(
            $this->photoDao->getFeatured(),
            fn(array $p): bool => (int) $p['id'] !== $photoId
        );
        if (count($featured) >= self::MAX_FEATURED) {
            throw new ValidationException('Slideshow može imati najviše ' . self::MAX_FEATURED . ' fotografije');
        }
    }

    private function validate(array $data): array
    {
        Validator::required($data, ['theme_id' => 'Tema', 'title' => 'Naslov']);
        $themeId = Validator::integer($data['theme_id'], 'Tema', 1, PHP_INT_MAX);
        if ($this->themeDao->getById($themeId) === null) {
            throw new ValidationException('Tema ne postoji');
        }

        $featured = $data['is_featured'] ?? false;
        return [
            'theme_id'    => $themeId,
            'title'       => Validator::text($data['title'], 'Naslov', 1, 150),
            'description' => Validator::optionalText($data['description'] ?? null, 'Opis', 1000),
            'is_featured' => ($featured === true || $featured === 1 || $featured === '1' || $featured === 'true' || $featured === 'on') ? 1 : 0,
        ];
    }
}
