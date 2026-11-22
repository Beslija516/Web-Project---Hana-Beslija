<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/PhotoDao.php';
require_once __DIR__ . '/../dao/ThemeDao.php';

class PhotoService extends BaseService
{
    private const MAX_FEATURED = 4;
    private const MAX_FILE_SIZE = 8 * 1024 * 1024;
    private const ALLOWED_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    private const UPLOAD_DIR = __DIR__ . '/../../frontend/assets/uploads/';
    private const UPLOAD_PATH = 'assets/uploads/';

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

    public function getByThemeSlug(string $slug): array
    {
        $theme = $this->themeDao->getBySlug(strtolower(trim($slug)));
        if ($theme === null) {
            throw new NotFoundException('Tema nije pronađena');
        }
        return $this->photoDao->getByThemeId((int) $theme['id']);
    }

    public function getFeatured(): array
    {
        return $this->photoDao->getFeatured();
    }

    public function create(array $data, ?array $file): array
    {
        $clean = $this->validate($data);
        if ($clean['is_featured'] === 1) {
            $this->checkFeaturedLimit(null);
        }
        $clean['path'] = $this->storeFile($file);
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
        $this->removeFile($photo['path']);
    }

    private function storeFile(?array $file): string
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            throw new ValidationException('Fotografija je obavezna');
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new ValidationException('Upload nije uspio, fotografija je možda prevelika');
        }
        if ($file['size'] > self::MAX_FILE_SIZE) {
            throw new ValidationException('Fotografija je prevelika (max 8 MB)');
        }

        $info = @getimagesize($file['tmp_name']);
        $type = $info['mime'] ?? '';
        if (!isset(self::ALLOWED_TYPES[$type])) {
            throw new ValidationException('Fotografija mora biti JPG, PNG ili WEBP');
        }

        if (!is_dir(self::UPLOAD_DIR)) {
            mkdir(self::UPLOAD_DIR, 0775, true);
        }
        $name = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_TYPES[$type];
        if (!move_uploaded_file($file['tmp_name'], self::UPLOAD_DIR . $name)) {
            throw new RuntimeException('Could not save the uploaded file');
        }
        return self::UPLOAD_PATH . $name;
    }

    private function removeFile(string $path): void
    {
        if (!str_starts_with($path, self::UPLOAD_PATH)) {
            return;
        }
        $file = self::UPLOAD_DIR . basename($path);
        if (is_file($file)) {
            unlink($file);
        }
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
        $themeId = (int) ($data['theme_id'] ?? 0);
        if ($this->themeDao->getById($themeId) === null) {
            throw new ValidationException('Tema ne postoji');
        }

        $title = trim($data['title'] ?? '');
        if ($title === '') {
            throw new ValidationException('Naslov fotografije je obavezan');
        }
        if (mb_strlen($title) > 150) {
            throw new ValidationException('Naslov je predug (max 150 znakova)');
        }

        return [
            'theme_id'    => $themeId,
            'title'       => $title,
            'description' => trim($data['description'] ?? '') ?: null,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
        ];
    }
}
