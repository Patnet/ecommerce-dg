<?php

namespace App\Models;

use App\Core\Database;

class Review
{
    public static function submit(int $productId, ?int $userId, string $authorName, int $rating, string $body): int
    {
        $pdo = Database::connection();
        $pdo->prepare(
            "INSERT INTO reviews (product_id, user_id, author_name, rating, body, status) VALUES (:product_id, :user_id, :author_name, :rating, :body, 'pending')"
        )->execute([
            'product_id' => $productId,
            'user_id' => $userId,
            'author_name' => $authorName,
            'rating' => $rating,
            'body' => $body,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function approvedForProduct(int $productId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            "SELECT * FROM reviews WHERE product_id = :product_id AND status = 'approved' ORDER BY created_at DESC"
        );
        $stmt->execute(['product_id' => $productId]);

        return $stmt->fetchAll();
    }
}
