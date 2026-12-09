<?php

namespace App\Models;

use App\Core\Database;

class Cart
{
    public static function findByUserId(int $userId): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM carts WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);
        $cart = $stmt->fetch();

        return $cart === false ? null : $cart;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM carts WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $cart = $stmt->fetch();

        return $cart === false ? null : $cart;
    }

    public static function createForUser(int $userId): int
    {
        $pdo = Database::connection();
        $pdo->prepare('INSERT INTO carts (user_id) VALUES (:user_id)')->execute(['user_id' => $userId]);

        return (int) $pdo->lastInsertId();
    }

    public static function createForSession(string $sessionId): int
    {
        $pdo = Database::connection();
        $pdo->prepare('INSERT INTO carts (session_id) VALUES (:session_id)')->execute(['session_id' => $sessionId]);

        return (int) $pdo->lastInsertId();
    }

    public static function attachToUser(int $cartId, int $userId): void
    {
        $pdo = Database::connection();
        $pdo->prepare('UPDATE carts SET user_id = :user_id, session_id = NULL WHERE id = :id')
            ->execute(['user_id' => $userId, 'id' => $cartId]);
    }

    public static function delete(int $cartId): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM carts WHERE id = :id')->execute(['id' => $cartId]);
    }
}
