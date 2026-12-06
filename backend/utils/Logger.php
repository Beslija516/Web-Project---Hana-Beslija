<?php

class Logger
{
    const INFO_FILE = __DIR__ . '/../logs/info.log';
    const ERROR_FILE = __DIR__ . '/../logs/error.log';

    public static function info(string $message): void
    {
        self::write(self::INFO_FILE, 'INFO', $message);
    }

    public static function error(string $message): void
    {
        self::write(self::ERROR_FILE, 'ERROR', $message);
    }

    private static function write(string $file, string $level, string $message): void
    {
        if (!is_dir(dirname($file))) {
            @mkdir(dirname($file), 0775, true);
        }
        $message = str_replace(["\r", "\n"], ' ', $message);
        $line = sprintf('[%s] %s %s%s', date('Y-m-d H:i:s'), $level, $message, PHP_EOL);
        @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
    }
}
