<?php

namespace App\Core;

class Csrf
{
    public static function token(): string
    {
        Session::start();

        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf'];
    }

    public static function verify(string $submitted): bool
    {
        Session::start();

        if (empty($_SESSION['_csrf'])) {
            return false;
        }

        return hash_equals($_SESSION['_csrf'], $submitted);
    }
}
