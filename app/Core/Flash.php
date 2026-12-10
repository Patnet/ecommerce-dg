<?php

namespace App\Core;

class Flash
{
    public static function success(string $message): void
    {
        self::set('success', $message);
    }

    public static function error(string $message): void
    {
        self::set('error', $message);
    }

    /**
     * @return array{type: string, message: string}|null
     */
    public static function consume(): ?array
    {
        Session::start();

        $flash = $_SESSION['_flash'] ?? null;
        unset($_SESSION['_flash']);

        return $flash;
    }

    private static function set(string $type, string $message): void
    {
        Session::start();

        $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
    }
}
