<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/ThemeDao.php';
require_once __DIR__ . '/../dao/PhotoDao.php';

class ThemeService extends BaseService
{
    protected string $notFoundMessage = 'Tema nije pronađena';

    private ThemeDao $themeDao;
    private PhotoDao $photoDao;

    public function __construct()
    {
        $this->themeDao = new ThemeDao();
        parent::__construct($this->themeDao);
        $this->photoDao = new PhotoDao();
    }

    public function getAll(): array
    {
        return $this->themeDao->getAllWithStats();
    }

    public function create(array $data): array
    {
        $clean = $this->validate($data);
        if ($this->themeDao->getBySlug($clean['slug']) !== null) {
            throw new ValidationException('Tema s ovim slugom već postoji');
        }
        $created = $this->dao->insert($clean);
        return $this->getById($created['id']);
    }

    public function update(int $id, array $data): array
    {
        $this->getById($id);
        $clean = $this->validate($data);
        $other = $this->themeDao->getBySlug($clean['slug']);
        if ($other !== null && (int) $other['id'] !== $id) {
            throw new ValidationException('Tema s ovim slugom već postoji');
        }
        $this->dao->update($id, $clean);
        return $this->getById($id);
    }

    public function delete(int $id): void
    {
        $this->getById($id);
        if (count($this->photoDao->getByThemeId($id)) > 0) {
            throw new ValidationException('Tema ima fotografije i ne može se obrisati');
        }
        $this->dao->delete($id);
    }

    private function validate(array $data): array
    {
        $name = trim($data['category_name'] ?? '');
        if ($name === '') {
            throw new ValidationException('Naziv teme je obavezan');
        }
        if (mb_strlen($name) > 100) {
            throw new ValidationException('Naziv teme je predug (max 100 znakova)');
        }

        $slug = strtolower(trim($data['slug'] ?? ''));
        if (!preg_match('/^[a-z0-9-]{1,100}$/', $slug)) {
            throw new ValidationException('Slug smije imati samo mala slova, brojeve i crtice');
        }

        $color = trim($data['color'] ?? '#efe9dc');
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            throw new ValidationException('Boja mora biti u formatu #RRGGBB');
        }

        return [
            'category_name' => $name,
            'slug'          => $slug,
            'description'   => trim($data['description'] ?? '') ?: null,
            'color'         => strtolower($color),
        ];
    }
}
