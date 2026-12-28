<?php
require_once __DIR__ . '/../utils/exceptions.php';
require_once __DIR__ . '/../utils/Roles.php';
require_once __DIR__ . '/../utils/Validator.php';

class BaseService
{
    protected string $notFoundMessage = 'Zapis nije pronađen';

    public function __construct(protected BaseDao $dao) {}

    public function getAll(): array
    {
        return $this->dao->getAll();
    }

    public function getById(int $id): array
    {
        $row = $id > 0 ? $this->dao->getById($id) : null;
        if ($row === null) {
            throw new NotFoundException($this->notFoundMessage);
        }
        return $row;
    }

    public function delete(int $id): void
    {
        $this->getById($id);
        $this->dao->delete($id);
    }

    protected function checkOwner(array $row, array $currentUser, string $column = 'user_id'): void
    {
        if ($currentUser['role'] === Roles::ADMIN) {
            return;
        }
        if ((int) $row[$column] !== (int) $currentUser['id']) {
            throw new ForbiddenException('Ovo nije tvoj zapis.');
        }
    }
}
