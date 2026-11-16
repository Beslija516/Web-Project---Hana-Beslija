<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/ThemeDao.php';
require_once __DIR__ . '/../dao/PhotoDao.php';


class ThemeService extends BaseService
{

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
        return $this->themeDao->getAllSorted();
    }

    public function create(array $data): array
    {
        $clean = $this->validate($data);
        if ($this->themeDao->getBySlug($clean['slug']) !== null) {
            throw new InvalidArgumentException('Tema s ovim slugom već postoji');
        }
        return $this->dao->insert($clean);
    }

    public function update(int $id, array $data): ?array
    {
        if ($this->getById($id) === null) {
            return null;
        }
        $clean = $this->validate($data);
        $other = $this->themeDao->getBySlug($clean['slug']);
        if ($other !== null && (int) $other['id'] !== $id) {
            throw new InvalidArgumentException('Tema s ovim slugom već postoji');
        }
        $this->dao->update($id, $clean);
        return $this->dao->getById($id);
    }

    public function delete(int $id): bool
    {
        if (count($this->photoDao->getByThemeId($id)) > 0) {
            throw new DomainException('Tema ima fotografije i ne može se obrisati');
        }
        return parent::delete($id);
    }

    private function validate(array $data): array
    {
        $name = trim($data['category_name'] ?? '');
        if ($name === '') {
            throw new InvalidArgumentException('Naziv teme je obavezan');
        }
        if (mb_strlen($name) > 100) {
            throw new InvalidArgumentException('Naziv teme je predug (max 100 znakova)');
        }

        $slug = strtolower(trim($data['slug'] ?? ''));
        if (!preg_match('/^[a-z0-9-]{1,100}$/', $slug)) {
            throw new InvalidArgumentException('Slug smije imati samo mala slova, brojeve i crtice');
        }

        $color = trim($data['color'] ?? '#efe9dc');
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            throw new InvalidArgumentException('Boja mora biti u formatu #RRGGBB');
        }

        return [
            'category_name' => $name,
            'slug'          => $slug,
            'description'   => trim($data['description'] ?? '') ?: null,
            'color'         => strtolower($color),
        ];
    }
}
