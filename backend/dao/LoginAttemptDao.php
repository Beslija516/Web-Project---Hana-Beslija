<?php
require_once __DIR__ . '/BaseDao.php';

class LoginAttemptDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('login_attempts', ['email', 'ip_address', 'attempted_at']);
    }

    public function countSince(string $email, string $since): int
    {
        return (int) $this->queryUnique(
            'SELECT COUNT(*) AS total FROM login_attempts WHERE email = :email AND attempted_at >= :since',
            ['email' => $email, 'since' => $since]
        )['total'];
    }

    public function deleteByEmail(string $email): void
    {
        $this->execute('DELETE FROM login_attempts WHERE email = :email', ['email' => $email]);
    }
}
