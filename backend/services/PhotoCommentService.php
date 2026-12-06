<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/PhotoCommentDao.php';
require_once __DIR__ . '/../dao/PhotoDao.php';

class PhotoCommentService extends BaseService
{
    private const COMMENT_MIN = 2;
    private const COMMENT_MAX = 500;

    protected string $notFoundMessage = 'Komentar nije pronađen';

    private PhotoCommentDao $commentDao;
    private PhotoDao $photoDao;

    public function __construct()
    {
        $this->commentDao = new PhotoCommentDao();
        parent::__construct($this->commentDao);
        $this->photoDao = new PhotoDao();
    }

    public function getAll(): array
    {
        return $this->commentDao->getAllWithDetails();
    }

    public function getById(int $id): array
    {
        $comment = $id > 0 ? $this->commentDao->getByIdWithDetails($id) : null;
        if ($comment === null) {
            throw new NotFoundException($this->notFoundMessage);
        }
        return $comment;
    }

    public function getByPhoto(int $photoId): array
    {
        $this->checkPhoto($photoId);
        return $this->commentDao->getByPhotoId($photoId);
    }

    public function create(int $photoId, array $data, array $currentUser): array
    {
        $this->checkPhoto($photoId);
        $created = $this->dao->insert([
            'photo_id' => $photoId,
            'user_id'  => (int) $currentUser['id'],
            'comment'  => $this->validate($data),
        ]);
        return $this->getById($created['id']);
    }

    public function update(int $id, array $data, array $currentUser): array
    {
        $comment = $this->getById($id);
        $this->checkOwner($comment, $currentUser);
        $this->dao->update($id, ['comment' => $this->validate($data)]);
        return $this->getById($id);
    }

    public function deleteFor(int $id, array $currentUser): void
    {
        $comment = $this->getById($id);
        if (!in_array($currentUser['role'], Roles::STAFF, true)) {
            $this->checkOwner($comment, $currentUser);
        }
        $this->dao->delete($id);
    }

    private function checkPhoto(int $photoId): void
    {
        if ($photoId < 1 || $this->photoDao->getById($photoId) === null) {
            throw new NotFoundException('Fotografija nije pronađena');
        }
    }

    private function validate(array $data): string
    {
        return Validator::text($data['comment'] ?? '', 'Komentar', self::COMMENT_MIN, self::COMMENT_MAX);
    }
}
