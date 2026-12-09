<?php

namespace App\Models;

use PDO;

class ProductVariant
{
    public static function find(int $id): ?array
    {
        $pdo = \App\Core\Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM product_variants WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $variant = $stmt->fetch();

        return $variant === false ? null : $variant;
    }

    public static function forProduct(int $productId): array
    {
        $pdo = \App\Core\Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM product_variants WHERE product_id = :product_id');
        $stmt->execute(['product_id' => $productId]);

        return $stmt->fetchAll();
    }

    /**
     * Atomically decrements stock, failing (returning false) rather than
     * going negative — the guard that prevents overselling the last unit
     * under concurrent checkouts.
     */
    public static function decrementStock(PDO $pdo, int $variantId, int $qty): bool
    {
        $stmt = $pdo->prepare(
            'UPDATE product_variants SET stock_qty = stock_qty - :qty WHERE id = :id AND stock_qty >= :qty_check'
        );
        $stmt->execute(['qty' => $qty, 'id' => $variantId, 'qty_check' => $qty]);

        return $stmt->rowCount() === 1;
    }
}
