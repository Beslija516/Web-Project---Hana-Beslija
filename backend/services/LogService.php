<?php
require_once __DIR__ . '/../utils/exceptions.php';
require_once __DIR__ . '/../utils/Logger.php';

class LogService
{
    private const FILES = ['info' => Logger::INFO_FILE, 'error' => Logger::ERROR_FILE];
    private const MAX_LINES = 200;

    public function getLatest(mixed $name): array
    {
        if (!is_string($name) || !isset(self::FILES[$name])) {
            throw new ValidationException('Log mora biti info ili error');
        }
        $file = self::FILES[$name];
        if (!is_file($file)) {
            return [];
        }

        $lines = array_slice(file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES), -self::MAX_LINES);
        $entries = [];
        foreach (array_reverse($lines) as $line) {
            if (preg_match('/^\[(.+?)\] (\w+) (.*)$/', $line, $m)) {
                $entries[] = ['time' => $m[1], 'level' => $m[2], 'message' => $m[3]];
            }
        }
        return $entries;
    }
}
