<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/ReviewDao.php';

class ReviewService extends BaseService
{
    private const COMMENT_MIN = 10;
    private const COMMENT_MAX = 500;

    protected string $notFoundMessage = 'Recenzija nije pronađena';

    private ReviewDao $reviewDao;

    public function __construct()
    {
        $this->reviewDao = new ReviewDao();
        parent::__construct($this->reviewDao);
    }

    public function getAll(): array
    {
        return $this->reviewDao->getAllWithUser();
    }

    public function getSummary(): array
    {
        $reviews = $this->getAll();
        $count = count($reviews);
        $distribution = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($reviews as $review) {
            $distribution[(int) $review['rating']]++;
        }
        $sum = array_sum(array_column($reviews, 'rating'));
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
        if ($this->reviewDao->getByUserId($userId) !== null) {
            throw new ValidationException('Već ste ostavili recenziju');
        }

        $clean = $this->validate($data);
        $clean['user_id'] = $userId;

        $created = $this->dao->insert($clean);
        return $this->getById($created['id']);
    }

    public function update(int $id, array $data, array $currentUser): array
    {
        $review = $this->getById($id);
        $this->checkOwner($review, $currentUser);
        $clean = $this->validate($data);
        $this->dao->update($id, $clean);
        return $this->getById($id);
    }

    public function deleteFor(int $id, array $currentUser): void
    {
        $review = $this->getById($id);
        $this->checkOwner($review, $currentUser);
        $this->dao->delete($id);
    }

    private function validate(array $data): array
    {
        return [
            'rating'  => Validator::integer($data['rating'] ?? null, 'Ocjena', 1, 5),
            'comment' => Validator::text($data['comment'] ?? '', 'Komentar', self::COMMENT_MIN, self::COMMENT_MAX),
        ];
    }
}
