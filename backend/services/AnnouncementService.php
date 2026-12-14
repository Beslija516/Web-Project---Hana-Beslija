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
        return $this->announcementDao->getActiveWithAuthor();
    }

    public function getById(int $id): array
    {
        $announcement = $id > 0 ? $this->announcementDao->getByIdWithAuthor($id) : null;
        if ($announcement === null) {
            throw new NotFoundException($this->notFoundMessage);
        }
        return $announcement;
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
        Validator::required($data, ['title' => 'Naslov', 'content' => 'Tekst najave']);
        $active = $data['is_active'] ?? false;
        return [
            'title'     => Validator::text($data['title'], 'Naslov', 2, 150),
            'content'   => Validator::text($data['content'], 'Tekst najave', 2, 2000),
            'is_active' => ($active === true || $active === 1 || $active === '1' || $active === 'true' || $active === 'on') ? 1 : 0,
        ];
    }
}
