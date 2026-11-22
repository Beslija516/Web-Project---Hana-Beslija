<?php
require_once __DIR__ . '/../utils/exceptions.php';

class RoleMiddleware
{
    public function __construct(private array $allowedRoles) {}

    public function before($params)
    {
        $user = Flight::get('user');
        if (!in_array($user['role'] ?? null, $this->allowedRoles, true)) {
            throw new ForbiddenException('Nemate dozvolu za ovu radnju.');
        }
    }
}
