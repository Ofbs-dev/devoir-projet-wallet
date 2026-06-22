<?php
namespace App\Core;

final class Validator
{
    private static array $errors = [];

    private function __construct() {}

    // Réinitialise les erreurs (important entre deux validations)
    public static function reset(): void
    {
        self::$errors = [];
    }

    public static function isEmpty(string $field, string $key, string $msg = "Le champ est obligatoire"): void
    {
        if (empty(trim($field))) {
            self::$errors[$key] = $msg;
        }
    }

    public static function isPositif(float $valeur, string $key, string $msg = "La valeur doit être positive"): void
    {
        if ($valeur <= 0) {
            self::$errors[$key] = $msg;
        }
    }

    public static function isPositifOuNul(float $valeur, string $key, string $msg = "La valeur doit être positive ou nulle"): void
    {
        if ($valeur < 0) {
            self::$errors[$key] = $msg;
        }
    }

    public static function addError(string $key, string $msg): void
    {
        self::$errors[$key] = $msg;
    }

    public static function validated(): bool
    {
        return count(self::$errors) === 0;
    }

    public static function getErrors(): array
    {
        return self::$errors;
    }
}
