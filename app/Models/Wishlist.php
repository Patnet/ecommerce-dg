<?php

namespace App\Models;

use App\Core\Database;

class Wishlist
{
    public static function forUser(int $userId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT p.* FROM wishlists w JOIN products p ON p.id = w.product_id WHERE w.user_id = :user_id ORDER BY w.id DESC'
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public static function contains(int $userId, int $productId): bool
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT 1 FROM wishlists WHERE user_id = :user_id AND product_id = :product_id');
        $stmt->execute(['user_id' => $userId, 'product_id' => $productId]);

        return $stmt->fetchColumn() !== false;
    }

    public static function add(int $userId, int $productId): void
    {
        $pdo = Database::connection();
        $pdo->prepare('INSERT IGNORE INTO wishlists (user_id, product_id) VALUES (:user_id, :product_id)')
            ->execute(['user_id' => $userId, 'product_id' => $productId]);
    }

    public static function remove(int $userId, int $productId): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM wishlists WHERE user_id = :user_id AND product_id = :product_id')
            ->execute(['user_id' => $userId, 'product_id' => $productId]);
    }

    public static function countForUser(int $userId): int
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM wishlists WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);

        return (int) $stmt->fetchColumn();
    }
}
