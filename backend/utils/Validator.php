<?php
require_once __DIR__ . '/exceptions.php';

class Validator
{
    public static function required(array $data, array $fields): void
    {
        foreach ($fields as $field => $label) {
            $value = $data[$field] ?? null;
            if (!is_scalar($value) || trim((string) $value) === '') {
                throw new ValidationException("$label je obavezno polje");
            }
        }
    }

    public static function text(mixed $value, string $label, int $min, int $max): string
    {
        if ($value !== null && !is_scalar($value)) {
            throw new ValidationException("$label nije ispravan tekst");
        }
        $text = trim((string) $value);
        $length = mb_strlen($text);
        if ($length < $min || $length > $max) {
            throw new ValidationException("$label mora imati od $min do $max znakova");
        }
        return $text;
    }

    public static function optionalText(mixed $value, string $label, int $max): ?string
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return null;
        }
        return self::text($value, $label, 1, $max);
    }

    public static function email(mixed $value): string
    {
        $email = strtolower(trim(is_scalar($value) ? (string) $value : ''));
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 150) {
            throw new ValidationException('Email nije ispravan');
        }
        return $email;
    }

    public static function integer(mixed $value, string $label, int $min, int $max): int
    {
        $number = filter_var($value, FILTER_VALIDATE_INT);
        if ($number === false || $number < $min || $number > $max) {
            throw new ValidationException("$label mora biti cijeli broj od $min do $max");
        }
        return $number;
    }

    public static function money(mixed $value, string $label, float $min, float $max): float
    {
        if (!is_numeric($value) || $value < $min || $value > $max) {
            throw new ValidationException("$label mora biti broj od $min do $max");
        }
        return round((float) $value, 2);
    }

    public static function oneOf(mixed $value, string $label, array $allowed): string
    {
        if (!is_string($value) || !in_array($value, $allowed, true)) {
            throw new ValidationException("$label mora biti jedno od: " . implode(', ', $allowed));
        }
        return $value;
    }

    public static function futureDatetime(mixed $value, string $label): string
    {
        $raw = is_string($value) ? trim($value) : '';
        $date = DateTime::createFromFormat('!Y-m-d\TH:i', $raw)
            ?: DateTime::createFromFormat('!Y-m-d H:i:s', $raw)
            ?: DateTime::createFromFormat('!Y-m-d H:i', $raw);
        $errors = DateTime::getLastErrors();
        if ($date === false || ($errors !== false && $errors['warning_count'] > 0)) {
            throw new ValidationException("$label nije ispravan datum i vrijeme");
        }
        if ((int) $date->format('i') % 30 !== 0 || $date->format('s') !== '00') {
            throw new ValidationException("$label mora biti na pun sat ili na pola sata, npr. 12:30 ili 13:00");
        }
        if ($date <= new DateTime()) {
            throw new ValidationException("$label mora biti u budućnosti");
        }
        if ($date > (new DateTime('+2 years'))->setTime(23, 59, 59)) {
            throw new ValidationException("$label može biti najviše 2 godine unaprijed");
        }
        return $date->format('Y-m-d H:i:s');
    }

    public static function password(mixed $value): string
    {
        if (!is_string($value) || mb_strlen($value) < 8 || mb_strlen($value) > 72
            || !preg_match('/[A-Za-z]/', $value) || !preg_match('/\d/', $value)) {
            throw new ValidationException('Lozinka mora imati od 8 do 72 znaka, barem jedno slovo i jedan broj');
        }
        return $value;
    }

    public static function phone(mixed $value): ?string
    {
        $phone = trim(is_scalar($value) ? (string) $value : '');
        if ($phone === '') {
            return null;
        }
        if (!preg_match('/^[0-9 +\/-]{6,30}$/', $phone) || preg_match_all('/\d/', $phone) < 6) {
            throw new ValidationException('Broj telefona nije ispravan, potrebno je najmanje 6 cifara');
        }
        return $phone;
    }
}
