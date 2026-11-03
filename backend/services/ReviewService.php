<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/ReviewDao.php';
require_once __DIR__ . '/../dao/UserDao.php';

class ReviewService extends BaseService
{
    private const STATUSES = ['pending', 'approved', 'hidden'];

    private ReviewDao $reviewDao;
    private UserDao $userDao;

    public function __construct()
    {
        $this->reviewDao = new ReviewDao();
        parent::__construct($this->reviewDao);
        $this->userDao = new UserDao();
    }

    public function getByStatus(string $status): array
    {
        $this->checkStatus($status);
        return $this->reviewDao->getByStatusWithUser($status);
    }

    public function getAverageRating(): array
    {
        $approved = $this->reviewDao->getByStatusWithUser('approved');
        $count = count($approved);
        $sum = array_sum(array_column($approved, 'rating'));
        return [
            'count'   => $count,
            'average' => $count > 0 ? round($sum / $count, 1) : 0,
        ];
    }

    public function create(array $data): array
    {
        $userId = (int) ($data['user_id'] ?? 0);
        $user = $this->userDao->getById($userId);
        if ($user === null) {
            throw new InvalidArgumentException('Korisnik ne postoji');
        }
        if ($user['status'] === 'banned') {
            throw new DomainException('Blokirani korisnik ne može ostaviti recenziju');
        }

        foreach ($this->reviewDao->getAll() as $review) {
            if ((int) $review['user_id'] === $userId) {
                throw new DomainException('Korisnik već ima recenziju');
            }
        }

        $clean = $this->validate($data);
        $clean['user_id'] = $userId;
        $clean['status'] = 'pending';

        return $this->dao->insert($clean);
    }

    public function update(int $id, array $data): ?array
    {
        if ($this->getById($id) === null) {
            return null;
        }
        $clean = $this->validate($data);
        $clean['status'] = 'pending';
        $this->dao->update($id, $clean);
        return $this->dao->getById($id);
    }

    public function changeStatus(int $id, string $status): ?array
    {
        if ($this->getById($id) === null) {
            return null;
        }
        $this->checkStatus($status);
        $this->dao->update($id, ['status' => $status]);
        return $this->dao->getById($id);
    }

    private function checkStatus(string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Status mora biti pending, approved ili hidden');
        }
    }

    private function validate(array $data): array
    {
        $rating = filter_var($data['rating'] ?? null, FILTER_VALIDATE_INT);
        if ($rating === false || $rating < 1 || $rating > 5) {
            throw new InvalidArgumentException('Ocjena mora biti cijeli broj od 1 do 5');
        }

        $comment = trim($data['comment'] ?? '');
        if (mb_strlen($comment) > 1000) {
            throw new InvalidArgumentException('Komentar je predug (max 1000 znakova)');
        }

        return [
            'rating'  => $rating,
            'comment' => $comment ?: null,
        ];
    }
}
