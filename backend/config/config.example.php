<?php

class Config
{
    public static function DB_HOST()
    {
        return self::get_env('DB_HOST', '127.0.0.1');
    }
    public static function DB_PORT()
    {
        return self::get_env('DB_PORT', 3306);
    }
    public static function DB_NAME()
    {
        return self::get_env('DB_NAME', 'emir_photography');
    }
    public static function DB_USER()
    {
        return self::get_env('DB_USER', 'root');
    }
    public static function DB_PASSWORD()
    {
        return self::get_env('DB_PASSWORD', '');
    }

    public static function JWT_SECRET()
    {
        return self::get_env('JWT_SECRET', 'paste-a-random-string-of-at-least-64-characters-here-and-never-commit-it');
    }
    public static function JWT_EXPIRATION()
    {
        return self::get_env('JWT_EXPIRATION', 60 * 60 * 24);
    }

    public static function APP_URL()
    {
        return self::get_env('APP_URL', 'http://localhost/Web-Project---Hana-Beslija/frontend/');
    }

    // Test inbox: https://sandbox.api.mailtrap.io/api/send/ (needs the inbox id)
    // Real emails: https://send.api.mailtrap.io/api/send (no inbox id, the domain must be verified in Mailtrap)
    public static function MAILTRAP_URL()
    {
        return self::get_env('MAILTRAP_URL', 'https://sandbox.api.mailtrap.io/api/send/');
    }
    public static function MAILTRAP_INBOX_ID()
    {
        return self::get_env('MAILTRAP_INBOX_ID', '');
    }
    public static function MAILTRAP_API_KEY()
    {
        return self::get_env('MAILTRAP_API_KEY', '');
    }
    public static function MAILTRAP_FROM()
    {
        return self::get_env('MAILTRAP_FROM', 'termini@fotografsarajevo.ba');
    }
    public static function MAILTRAP_FROM_NAME()
    {
        return self::get_env('MAILTRAP_FROM_NAME', 'Emir Sijerčić Photography');
    }
    public static function MAILTRAP_TIMEOUT()
    {
        return self::get_env('MAILTRAP_TIMEOUT', 5);
    }

    public static function get_env($name, $default)
    {
        $value = getenv($name);
        return ($value !== false && trim($value) !== '') ? $value : $default;
    }
}
