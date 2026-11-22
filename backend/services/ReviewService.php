<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/ReviewDao.php';
require_once __DIR__ . '/../dao/UserDao.php';

class ReviewService extends BaseService
{
    private const STATUSES = ['pending', 'approved', 'hidden'];
    private const COMMENT_MIN = 10;
    private const COMMENT_MAX = 500;

    protected string $notFoundMessage = 'Recenzija nije pronađena';

    private ReviewDao $reviewDao;
    private UserDao $userDao;

    public function __construct()
    {
        $this->reviewDao = new ReviewDao();
        parent::__construct($this->reviewDao);
        $this->userDao = new UserDao();
    }

    public function getAll(): array
    {
        return $this->reviewDao->getAllWithUser();
    }

    public function getApproved(): array
    {
        return $this->reviewDao->getByStatusWithUser('approved');
    }

    public function getSummary(): array
    {
        $approved = $this->getApproved();
        $count = count($approved);
        $distribution = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($approved as $review) {
            $distribution[(int) $review['rating']]++;
        }
        $sum = array_sum(array_column($approved, 'rating'));
        return [
            'count'        => $count,
            'average'      => $count > 0 ? round($sum / $count, 1) : 0,
            'distribution' => $distribution,
        ];
    }

    public function getMine(array $currentUser): ?array
    {
        return $this->reviewDao->getByUserId((int) $currentUser['id']);
    }

    public function getByIdFor(int $id, array $currentUser): array
    {
        $review = $this->getById($id);
        $this->checkOwner($review, $currentUser);
        return $review;
    }

    public function create(array $data, array $currentUser): array
    {
        $userId = (int) $currentUser['id'];
        $user = $this->userDao->getById($userId);
        if ($user === null || $user['status'] === 'banned') {
            throw new ForbiddenException('Blokirani korisnik ne može ostaviti recenziju');
        }
        if ($this->reviewDao->getByUserId($userId) !== null) {
            throw new ValidationException('Već ste ostavili recenziju');
        }

        $clean = $this->validate($data);
        $clean['user_id'] = $userId;
        $clean['status'] = 'pending';

        $created = $this->dao->insert($clean);
        return $this->getById($created['id']);
    }

    public function update(int $id, array $data, array $currentUser): array
    {
        $review = $this->getById($id);
        $this->checkOwner($review, $currentUser);
        $clean = $this->validate($data);
        $clean['status'] = 'pending';
        $this->dao->update($id, $clean);
        return $this->getById($id);
    }

    public function deleteFor(int $id, array $currentUser): void
    {
        $review = $this->getById($id);
        $this->checkOwner($review, $currentUser);
        $this->dao->delete($id);
    }

    public function changeStatus(int $id, string $status): array
    {
        $this->getById($id);
        if (!in_array($status, self::STATUSES, true)) {
            throw new ValidationException('Status mora biti pending, approved ili hidden');
        }
        $this->dao->update($id, ['status' => $status]);
        return $this->getById($id);
    }

    private function validate(array $data): array
    {
        $rating = filter_var($data['rating'] ?? null, FILTER_VALIDATE_INT);
        if ($rating === false || $rating < 1 || $rating > 5) {
            throw new ValidationException('Ocjena mora biti cijeli broj od 1 do 5');
        }

        $comment = trim($data['comment'] ?? '');
        $length = mb_strlen($comment);
        if ($length < self::COMMENT_MIN || $length > self::COMMENT_MAX) {
            throw new ValidationException('Komentar mora imati od ' . self::COMMENT_MIN . ' do ' . self::COMMENT_MAX . ' znakova');
        }

        return [
            'rating'  => $rating,
            'comment' => $comment,
        ];
    }
}
