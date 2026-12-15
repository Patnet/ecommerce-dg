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
        return self::forProduct($productId, true);
    }

    public static function forProduct(int $productId, bool $approvedOnly = false): array
    {
        $statusFilter = $approvedOnly ? " AND r.status = 'approved'" : '';
        $stmt = Database::connection()->prepare(
            'SELECT r.*, a.token AS avatar_token, u.id AS account_id, u.display_name, u.first_name, u.last_name
             FROM reviews r
             LEFT JOIN users u ON u.id = r.user_id
             LEFT JOIN customer_avatars a ON a.user_id = u.id
             WHERE r.product_id = :product_id' . $statusFilter . ' ORDER BY r.created_at DESC, r.id DESC'
        );
        $stmt->execute(['product_id' => $productId]);

        return array_map(static function (array $review): array {
            if ($review['account_id'] !== null) {
                $name = User::publicName($review);
                if ($name !== '') $review['author_name'] = $name;
            }
            unset($review['account_id'], $review['display_name'], $review['first_name'], $review['last_name']);
            return $review;
        }, $stmt->fetchAll());
    }

    public static function latestApproved(int $limit): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            "SELECT reviews.*, products.name AS product_name, products.slug AS product_slug
             FROM reviews
             JOIN products ON products.id = reviews.product_id
             WHERE reviews.status = 'approved'
             ORDER BY reviews.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
