<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/AnnouncementDao.php';

class AnnouncementService extends BaseService
{
    protected string $notFoundMessage = 'Najava nije pronađena';

    private AnnouncementDao $announcementDao;

    public function __construct()
    {
        $this->announcementDao = new AnnouncementDao();
        parent::__construct($this->announcementDao);
    }

    public function getAll(): array
    {
        return $this->announcementDao->getAllWithAuthor();
    }

    public function getActive(): array
    {
        return array_values(array_filter(
            $this->announcementDao->getAllWithAuthor(),
            fn(array $a): bool => (int) $a['is_active'] === 1
        ));
    }

    public function create(array $data, array $currentUser): array
    {
        $clean = $this->validate($data);
        $clean['author_id'] = (int) $currentUser['id'];
        $created = $this->dao->insert($clean);
        return $this->getById($created['id']);
    }

    public function update(int $id, array $data): array
    {
        $this->getById($id);
        $this->dao->update($id, $this->validate($data));
        return $this->getById($id);
    }

    private function validate(array $data): array
    {
        $title = trim($data['title'] ?? '');
        if ($title === '') {
            throw new ValidationException('Naslov je obavezan');
        }
        if (mb_strlen($title) > 150) {
            throw new ValidationException('Naslov je predug (max 150 znakova)');
        }

        $content = trim($data['content'] ?? '');
        if ($content === '') {
            throw new ValidationException('Tekst najave je obavezan');
        }

        return [
            'title'     => $title,
            'content'   => $content,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
        ];
    }
}
