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
        $clean = $this->validate($data, null);
        $created = $this->dao->insert($clean);
        return $this->getById($created['id']);
    }

    public function update(int $id, array $data): array
    {
        $this->getById($id);
        $this->dao->update($id, $this->validate($data, $id));
        return $this->getById($id);
    }

    public function delete(int $id): void
    {
        $this->getById($id);
        if ($this->photoDao->countByThemeId($id) > 0) {
            throw new ValidationException('Tema ima fotografije i ne može se obrisati');
        }
        $this->dao->delete($id);
    }

    private function slugify(string $text): string
    {
        $text = mb_strtolower($text);
        $text = strtr($text, ['č' => 'c', 'ć' => 'c', 'š' => 's', 'ž' => 'z', 'đ' => 'dj']);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim($text, '-');
    }

    private function validate(array $data, ?int $id): array
    {
        Validator::required($data, ['category_name' => 'Naziv teme']);
        $name = Validator::text($data['category_name'], 'Naziv teme', 2, 100);

        $slug = is_string($data['slug'] ?? null) && trim($data['slug']) !== '' ? strtolower(trim($data['slug'])) : $this->slugify($name);
        if (!preg_match('/^[a-z0-9-]{1,100}$/', $slug)) {
            throw new ValidationException('Slug smije imati samo mala slova, brojeve i crtice');
        }
        $other = $this->themeDao->getBySlug($slug);
        if ($other !== null && (int) $other['id'] !== $id) {
            throw new ValidationException('Tema s ovim nazivom već postoji');
        }

        $color = is_string($data['color'] ?? null) ? trim($data['color']) : '#efe9dc';
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            throw new ValidationException('Boja mora biti u formatu #RRGGBB');
        }

        return [
            'category_name' => $name,
            'slug'          => $slug,
            'description'   => Validator::optionalText($data['description'] ?? null, 'Opis', 500),
            'color'         => strtolower($color),
        ];
    }
}
