<?php

class Roles
{
    const ADMIN = 'admin';
    const PHOTOGRAPHER = 'photographer';
    const CLIENT = 'client';

    const STAFF = [self::ADMIN, self::PHOTOGRAPHER];

    public static function all(): array
    {
        return [self::ADMIN, self::PHOTOGRAPHER, self::CLIENT];
    }
}
