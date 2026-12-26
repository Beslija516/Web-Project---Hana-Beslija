<?php
require_once __DIR__ . '/../dao/LoginAttemptDao.php';
require_once __DIR__ . '/../utils/exceptions.php';

class LimitService
{
    private LoginAttemptDao $loginAttemptDao;

    public function __construct()
    {
        $this->loginAttemptDao = new LoginAttemptDao();
    }

    // The attempt is saved before counting, so many requests at the same moment can't slip through
    public function start(string $action, string $who, int $max, int $minutes, string $message): int
    {
        $attempt = $this->loginAttemptDao->insert([
            'email'        => $action,
            'ip_address'   => $who,
            'attempted_at' => date('Y-m-d H:i:s'),
        ]);
        $since = date('Y-m-d H:i:s', time() - $minutes * 60);
        if ($this->loginAttemptDao->countAction($action, $who, $since) > $max) {
            $this->cancel($attempt['id']);
            throw new TooManyRequestsException($message);
        }
        return $attempt['id'];
    }

    public function cancel(int $attemptId): void
    {
        $this->loginAttemptDao->delete($attemptId);
    }
}
