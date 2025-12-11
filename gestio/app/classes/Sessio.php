<?php

namespace App\Classes;

class Sessio
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set(string $key, $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get(string $key)
    {
        self::start();
        return $_SESSION[$key] ?? null;
    }

    public static function destroy(): void
    {
        self::start();
        session_destroy();
    }

    public static function isAuth(): bool
    {
        self::start();
        return isset($_SESSION['usuari']);
    }

    public static function checkRole(string $requiredRole): bool
    {
        self::start();
        return (isset($_SESSION['rol']) && $_SESSION['rol'] === $requiredRole);
    }
}
