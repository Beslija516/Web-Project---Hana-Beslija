<?php
require_once __DIR__ . '/../utils/Logger.php';
require_once __DIR__ . '/../utils/exceptions.php';

class ErrorMiddleware
{
    public function handle(Throwable $e): void
    {
        if ($e instanceof HttpException) {
            $status = $e->getStatus();
            $message = $e->getMessage();
            if (in_array($status, [401, 403, 429, 503], true)) {
                $this->log($status, $message);
            }
        } else {
            $status = 500;
            $message = 'Greška na serveru. Pokušajte ponovo.';
            $this->log($status, sprintf('%s: %s (%s:%d)', get_class($e), $e->getMessage(), basename($e->getFile()), $e->getLine()));
        }

        Flight::jsonHalt(['error' => $message], $status);
    }

    public function notFound(): void
    {
        Flight::jsonHalt(['error' => 'Ruta ne postoji'], 404);
    }

    private function log(int $status, string $message): void
    {
        $request = Flight::request();
        $user = Flight::has('user') ? Flight::get('user') : null;
        Logger::error(sprintf(
            '%s %s %d user=%s role=%s %s',
            $request->method,
            parse_url($request->url, PHP_URL_PATH),
            $status,
            $user['id'] ?? '-',
            $user['role'] ?? '-',
            $message
        ));
    }
}
