<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../utils/exceptions.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;

class AuthMiddleware
{
    public function before($params)
    {
        $token = $this->readToken();
        if ($token === null) {
            throw new UnauthorizedException('Niste prijavljeni.');
        }

        try {
            $decoded = JWT::decode($token, new Key(Config::JWT_SECRET(), 'HS256'));
        } catch (ExpiredException $e) {
            throw new UnauthorizedException('Sesija je istekla. Prijavite se ponovo.');
        } catch (Throwable $e) {
            throw new UnauthorizedException('Token nije ispravan.');
        }

        $userId = (int) ($decoded->user->id ?? 0);
        Flight::set('user', Flight::authService()->getActiveUser($userId));
    }

    private function readToken(): ?string
    {
        $header = Flight::request()->getHeader('Authorization');
        if ($header === '') {
            $header = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        }
        if (preg_match('/^Bearer\s+(\S+)$/i', $header, $matches)) {
            return $matches[1];
        }
        return null;
    }
}
