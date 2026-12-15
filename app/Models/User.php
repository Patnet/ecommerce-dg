<?php

namespace App\Models;

use App\Core\Database;

class User
{
    public static function publicName(array $user): string
    {
        $name = trim((string) ($user['display_name'] ?? ''));
        if ($name === '') {
            $name = trim($user['first_name'] . ' ' . $user['last_name']);
        }

        return preg_replace_callback('/(?:^|[\s\p{Pd}\x{27}\x{2019}])\p{Ll}/u',
            static fn (array $match): string => mb_strtoupper($match[0], 'UTF-8'),
            $name
        ) ?? $name;
    }

    public static function create(string $email, string $password, string $firstName, string $lastName): int
    {
        $pdo = Database::connection();
        $pdo->prepare(
            'INSERT INTO users (email, password_hash, first_name, last_name) VALUES (:email, :password_hash, :first_name, :last_name)'
        )->execute([
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'first_name' => $firstName,
            'last_name' => $lastName,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function updateProfile(array $user, array $fields, string $newPassword): bool
    {
        $params = $fields + ['id' => $user['id'], 'current_hash' => $user['password_hash']];
        $passwordUpdate = '';
        if ($newPassword !== '') {
            $params['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
            $passwordUpdate = ', password_hash = :password_hash';
        }

        $stmt = Database::connection()->prepare(
            'UPDATE users SET first_name = :first_name, last_name = :last_name,
                display_name = :display_name, email = :email' . $passwordUpdate
            . ' WHERE id = :id AND password_hash = :current_hash'
        );
        $stmt->execute($params);

        return $stmt->rowCount() > 0 || self::find((int) $user['id'])['password_hash'] === $user['password_hash'];
    }

    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }
}
