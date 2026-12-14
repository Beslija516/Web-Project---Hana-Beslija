<?php
require_once __DIR__ . '/BaseDao.php';

class UserDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('users', ['name', 'email', 'password_hash', 'role', 'phone', 'avatar_path', 'status']);
    }

    public function getAll(): array
    {
        return $this->query('SELECT * FROM users ORDER BY name');
    }

    public function getByEmail(string $email): ?array
    {
        return $this->queryUnique('SELECT * FROM users WHERE email = :email', ['email' => $email]);
    }

    public function getByRole(string $role): array
    {
        return $this->query('SELECT * FROM users WHERE role = :role ORDER BY name', ['role' => $role]);
    }

    public function countByRole(string $role): int
    {
        return (int) $this->queryUnique('SELECT COUNT(*) AS total FROM users WHERE role = :role', ['role' => $role])['total'];
    }
}
