<?php
require_once __DIR__ . '/BaseDao.php';

class PasswordResetDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('password_resets', ['user_id', 'token_hash', 'expires_at', 'used_at']);
    }

    public function getByTokenHash(string $tokenHash): ?array
    {
        return $this->queryUnique('SELECT * FROM password_resets WHERE token_hash = :token_hash', ['token_hash' => $tokenHash]);
    }

    public function getByUserId(int $userId): ?array
    {
        return $this->queryUnique('SELECT * FROM password_resets WHERE user_id = :user_id ORDER BY id DESC', ['user_id' => $userId]);
    }

    public function deleteByUserId(int $userId): void
    {
        $this->execute('DELETE FROM password_resets WHERE user_id = :user_id', ['user_id' => $userId]);
    }
}
