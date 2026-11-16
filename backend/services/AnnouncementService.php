<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/AnnouncementDao.php';
require_once __DIR__ . '/../dao/UserDao.php';

class AnnouncementService extends BaseService
{
    private AnnouncementDao $announcementDao;
    private UserDao $userDao;

    public function __construct()
    {
        $this->announcementDao = new AnnouncementDao();
        parent::__construct($this->announcementDao);
        $this->userDao = new UserDao();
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

    public function create(array $data): array
    {
        $clean = $this->validate($data);

        $authorId = (int) ($data['author_id'] ?? 0);
        $author = $this->userDao->getById($authorId);
        if ($author === null) {
            throw new InvalidArgumentException('Autor ne postoji');
        }
        if (!in_array($author['role'], ['photographer', 'admin'], true)) {
            throw new DomainException('Samo fotograf ili admin mogu objavljivati najave');
        }
        $clean['author_id'] = $authorId;

        return $this->dao->insert($clean);
    }

    public function update(int $id, array $data): ?array
    {
        if ($this->getById($id) === null) {
            return null;
        }
        $this->dao->update($id, $this->validate($data));
        return $this->dao->getById($id);
    }

    private function validate(array $data): array
    {
        $title = trim($data['title'] ?? '');
        if ($title === '') {
            throw new InvalidArgumentException('Naslov je obavezan');
        }
        if (mb_strlen($title) > 150) {
            throw new InvalidArgumentException('Naslov je predug (max 150 znakova)');
        }

        $content = trim($data['content'] ?? '');
        if ($content === '') {
            throw new InvalidArgumentException('Tekst najave je obavezan');
        }

        return [
            'title'     => $title,
            'content'   => $content,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
        ];
    }
}
