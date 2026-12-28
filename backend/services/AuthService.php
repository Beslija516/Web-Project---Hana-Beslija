<?php
require_once __DIR__ . '/UserService.php';
require_once __DIR__ . '/MailtrapService.php';
require_once __DIR__ . '/../utils/EmailTemplate.php';
require_once __DIR__ . '/LimitService.php';
require_once __DIR__ . '/../dao/UserDao.php';
require_once __DIR__ . '/../dao/LoginAttemptDao.php';
require_once __DIR__ . '/../dao/PasswordResetDao.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../utils/exceptions.php';
require_once __DIR__ . '/../utils/Logger.php';

use Firebase\JWT\JWT;

class AuthService
{
    private const MAX_FAILED_LOGINS = 5;
    private const LOCK_MINUTES = 15;
    private const RESET_TOKEN_MINUTES = 60;
    private const RESET_WAIT_MINUTES = 2;
    private const MAX_REGISTRATIONS = 5;
    private const REGISTRATION_MINUTES = 60;

    private UserService $userService;
    private UserDao $userDao;
    private LoginAttemptDao $loginAttemptDao;
    private PasswordResetDao $passwordResetDao;
    private MailtrapService $mailtrapService;
    private LimitService $limitService;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->userDao = new UserDao();
        $this->loginAttemptDao = new LoginAttemptDao();
        $this->passwordResetDao = new PasswordResetDao();
        $this->mailtrapService = new MailtrapService();
        $this->limitService = new LimitService();
    }

    public function register(array $data, string $ip): array
    {
        if (($data['password_repeat'] ?? null) !== ($data['password'] ?? null)) {
            throw new ValidationException('Lozinke se ne poklapaju');
        }
        $attemptId = $this->limitService->start('registration', $ip, self::MAX_REGISTRATIONS, self::REGISTRATION_MINUTES,
            'Previše registracija s ove adrese. Pokušaj ponovo za sat vremena.');
        try {
            $user = $this->userService->create($data);
        } catch (Throwable $e) {
            $this->limitService->cancel($attemptId);
            throw $e;
        }
        $token = $this->createToken($user);

        Logger::info("REGISTER user={$user['id']} email={$user['email']}");
        return ['user' => $user, 'token' => $token];
    }

    public function login(array $data, string $ip): array
    {
        $email = strtolower(trim(is_string($data['email'] ?? null) ? $data['email'] : ''));
        $password = is_string($data['password'] ?? null) ? $data['password'] : '';
        if ($email === '' || $password === '') {
            throw new ValidationException('Email i lozinka su obavezni.');
        }

        $since = date('Y-m-d H:i:s', time() - self::LOCK_MINUTES * 60);
        if ($this->loginAttemptDao->countSince($email, $since) >= self::MAX_FAILED_LOGINS) {
            Logger::error("LOGIN LOCKED email=$email ip=$ip");
            throw new TooManyRequestsException('Previše neuspješnih pokušaja. Pokušaj ponovo za ' . self::LOCK_MINUTES . ' minuta.');
        }

        $user = $this->userDao->getByEmail($email);
        if ($user === null) {
            $this->recordFailedLogin($email, $ip);
            throw new UnauthorizedException('Profil s ovom email adresom ne postoji. Registruj se.');
        }
        if (!password_verify($password, $user['password_hash'])) {
            $this->recordFailedLogin($email, $ip);
            throw new UnauthorizedException('Lozinka ili email adresa nije ispravna.');
        }
        if ($user['status'] === 'banned') {
            Logger::error("LOGIN BLOCKED user={$user['id']}");
            throw new ForbiddenException('Tvoj račun je blokiran.');
        }

        $this->loginAttemptDao->deleteByEmail($email);
        unset($user['password_hash']);
        $token = $this->createToken($user);

        Logger::info("LOGIN user={$user['id']} role={$user['role']}");
        return ['user' => $user, 'token' => $token];
    }

    public function getActiveUser(int $userId): array
    {
        $user = $userId > 0 ? $this->userDao->getById($userId) : null;
        if ($user === null) {
            throw new UnauthorizedException('Račun više ne postoji.');
        }
        if ($user['status'] === 'banned') {
            throw new ForbiddenException('Tvoj račun je blokiran.');
        }
        return [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];
    }

    public function getProfile(int $userId): array
    {
        return $this->userService->getById($userId);
    }

    public function changePassword(int $userId, array $data): void
    {
        $this->userService->changePassword($userId, $data);
        Logger::info("PASSWORD CHANGED user=$userId");
    }

    public function forgotPassword(array $data): array
    {
        $email = Validator::email($data['email'] ?? '');
        $user = $this->userDao->getByEmail($email);

        $previous = $user !== null ? $this->passwordResetDao->getByUserId((int) $user['id']) : null;
        $tooSoon = $previous !== null && $previous['used_at'] === null
            && $previous['expires_at'] > date('Y-m-d H:i:s', time() + (self::RESET_TOKEN_MINUTES - self::RESET_WAIT_MINUTES) * 60);

        if ($user !== null && $user['status'] === 'active' && !$tooSoon) {
            $token = bin2hex(random_bytes(32));
            $this->passwordResetDao->deleteByUserId((int) $user['id']);
            $this->passwordResetDao->insert([
                'user_id'    => (int) $user['id'],
                'token_hash' => hash('sha256', $token),
                'expires_at' => date('Y-m-d H:i:s', time() + self::RESET_TOKEN_MINUTES * 60),
            ]);
            $link = Config::APP_URL() . '#reset-password/' . $token;
            $message = 'Novu lozinku možete postaviti na ovom linku. Link vrijedi ' . self::RESET_TOKEN_MINUTES . ' minuta.';
            $note = 'Ako niste tražili novu lozinku, zanemarite ovaj mail.';
            $text = EmailTemplate::text($user['name'], "$message\n$link", [], $note);
            $html = EmailTemplate::html($user['name'], $message, [], $note, $link, 'Postavi novu lozinku');
            try {
                $this->mailtrapService->send($user['email'], $user['name'], 'Nova lozinka', $text, 'Password reset', $html);
            } catch (ExternalServiceException $e) {
            }
            Logger::info("PASSWORD RESET REQUESTED user={$user['id']}");
        }

        return ['message' => 'Ako račun s ovim emailom postoji, link za novu lozinku je poslan.'];
    }

    public function resetPassword(array $data): array
    {
        $token = is_string($data['token'] ?? null) ? $data['token'] : '';
        $reset = preg_match('/^[a-f0-9]{64}$/', $token) ? $this->passwordResetDao->getByTokenHash(hash('sha256', $token)) : null;
        if ($reset === null || $reset['used_at'] !== null || $reset['expires_at'] < date('Y-m-d H:i:s')) {
            throw new ValidationException('Link za novu lozinku nije ispravan ili je istekao');
        }

        $this->userService->setPassword((int) $reset['user_id'], $data);
        $this->passwordResetDao->update((int) $reset['id'], ['used_at' => date('Y-m-d H:i:s')]);
        Logger::info("PASSWORD RESET user={$reset['user_id']}");
        return ['message' => 'Lozinka je promijenjena. Sada se možeš prijaviti.'];
    }

    private function recordFailedLogin(string $email, string $ip): void
    {
        $this->loginAttemptDao->insert(['email' => $email, 'ip_address' => $ip, 'attempted_at' => date('Y-m-d H:i:s')]);
        Logger::error("LOGIN FAILED email=$email ip=$ip");
    }

    private function createToken(array $user): string
    {
        $payload = [
            'user' => [
                'id'    => (int) $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ],
            'iat' => time(),
            'exp' => time() + (int) Config::JWT_EXPIRATION(),
        ];
        return JWT::encode($payload, Config::JWT_SECRET(), 'HS256');
    }
}
