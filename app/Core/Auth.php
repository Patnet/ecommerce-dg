<?php

namespace App\Core;

use App\Models\User;
use App\Services\CartService;

class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        if (self::tooManyAttempts($email, $ip)) {
            return false;
        }

        $user = User::findByEmail($email);

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            self::recordFailedAttempt($email);
            return false;
        }

        self::loginAs((int) $user['id']);

        return true;
    }

    public static function loginAs(int $userId): void
    {
        Session::start();
        CartService::mergeGuestCartIntoUser($userId);
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
    }

    public static function tooManyAttempts(string $email, string $ip): bool
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM login_attempts WHERE email = :email AND ip = :ip AND created_at >= (NOW() - INTERVAL 15 MINUTE)'
        );
        $stmt->execute(['email' => $email, 'ip' => $ip]);

        return (int) $stmt->fetchColumn() >= 5;
    }

    public static function user(): ?array
    {
        Session::start();

        if (empty($_SESSION['user_id'])) {
            return null;
        }

        return User::find($_SESSION['user_id']);
    }

    public static function check(): bool
    {
        Session::start();

        return !empty($_SESSION['user_id']);
    }

    public static function logout(): void
    {
        Session::start();
        unset($_SESSION['user_id']);
    }

    public static function safeRedirectTarget(?string $returnTo, string $default = '/compte'): string
    {
        if ($returnTo === null) {
            return $default;
        }

        if ($returnTo === '' || $returnTo[0] !== '/' || str_starts_with($returnTo, '//')
            || str_contains($returnTo, chr(92)) || preg_match('/[\x00-\x20\x7f]/', $returnTo)) {
            return $default;
        }

        return $returnTo;
    }

    private static function recordFailedAttempt(string $email): void
    {
        $pdo = Database::connection();
        $pdo->prepare('INSERT INTO login_attempts (email, ip) VALUES (:email, :ip)')
            ->execute(['email' => $email, 'ip' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0']);
    }
}
