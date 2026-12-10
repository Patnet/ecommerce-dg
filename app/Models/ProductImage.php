<?php

namespace App\Models;

use App\Core\Database;

class ProductImage
{
    public static function forProduct(int $productId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM product_images WHERE product_id = :product_id ORDER BY sort_order ASC');
        $stmt->execute(['product_id' => $productId]);

        return $stmt->fetchAll();
    }
}
