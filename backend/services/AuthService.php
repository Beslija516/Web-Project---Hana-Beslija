<?php
require_once __DIR__ . '/UserService.php';
require_once __DIR__ . '/../dao/UserDao.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../utils/exceptions.php';
require_once __DIR__ . '/../utils/Logger.php';

use Firebase\JWT\JWT;

class AuthService
{
    private UserService $userService;
    private UserDao $userDao;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->userDao = new UserDao();
    }

    public function register(array $data): array
    {
        if (isset($data['password_repeat']) && $data['password_repeat'] !== ($data['password'] ?? '')) {
            throw new ValidationException('Lozinke se ne poklapaju');
        }
        $user = $this->userService->create($data);
        $token = $this->createToken($user);

        Logger::info("REGISTER user={$user['id']} email={$user['email']}");
        return ['user' => $user, 'token' => $token];
    }

    public function login(array $data): array
    {
        $email = strtolower(trim($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        if ($email === '' || $password === '') {
            throw new ValidationException('Email i lozinka su obavezni');
        }

        $user = $this->userDao->getByEmail($email);
        if ($user === null || !password_verify($password, $user['password_hash'])) {
            Logger::error("LOGIN FAILED email=$email");
            throw new UnauthorizedException('Pogrešan email ili lozinka.');
        }
        if ($user['status'] === 'banned') {
            Logger::error("LOGIN BLOCKED user={$user['id']}");
            throw new ForbiddenException('Vaš račun je blokiran.');
        }

        unset($user['password_hash']);
        $token = $this->createToken($user);

        Logger::info("LOGIN user={$user['id']} role={$user['role']}");
        return ['user' => $user, 'token' => $token];
    }

    public function getProfile(int $userId): array
    {
        $user = $this->userService->getById($userId);
        if ($user === null) {
            throw new UnauthorizedException('Račun više ne postoji.');
        }
        return $user;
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
            'exp' => time() + Config::JWT_EXPIRES_IN(),
        ];
        return JWT::encode($payload, Config::JWT_SECRET(), 'HS256');
    }
}
