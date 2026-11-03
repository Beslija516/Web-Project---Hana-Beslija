<?php

class BaseService
{
    public function __construct(protected BaseDao $dao) {}

    public function getAll(): array
    {
        return $this->dao->getAll();
    }

    public function getById(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }
        return $this->dao->getById($id);
    }

    public function delete(int $id): bool
    {
        return $this->dao->delete($id);
    }
}
