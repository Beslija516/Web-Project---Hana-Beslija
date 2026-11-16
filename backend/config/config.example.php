<?php

class Config
{
    public static function DB_HOST(): string
    {
        return 'localhost';
    }
    public static function DB_NAME(): string
    {
        return 'emir_photography';
    }
    public static function DB_USER(): string
    {
        return '';
    }
    public static function DB_PASSWORD(): string
    {
        return '';
    }

    public static function JWT_SECRET(): string
    {
        return '';
    }
    public static function JWT_EXPIRES_IN(): int
    {
        return 3600;
    }

    public static function MAILTRAP_URL(): string
    {
        return 'https://sandbox.api.mailtrap.io/api/send/';
    }
    public static function MAILTRAP_INBOX_ID(): string
    {
        return '';
    }
    public static function MAILTRAP_API_KEY(): string
    {
        return '';
    }
    public static function MAILTRAP_FROM(): string
    {
        return 'termini@photo.ba';
    }
    public static function MAILTRAP_FROM_NAME(): string
    {
        return 'Emir Sijerčić Photography';
    }
    public static function MAILTRAP_TIMEOUT(): int
    {
        return 5;
    }
}
