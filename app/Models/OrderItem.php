<?php

namespace App\Models;

use App\Core\Database;

class OrderItem
{
    public static function forOrder(int $orderId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = :order_id');
        $stmt->execute(['order_id' => $orderId]);

        return $stmt->fetchAll();
    }

    public static function create(int $orderId, int $productId, ?int $variantId, int $quantity, int $unitPriceCents): int
    {
        $pdo = Database::connection();
        $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, variant_id, quantity, unit_price_cents) VALUES (:order_id, :product_id, :variant_id, :quantity, :unit_price_cents)'
        )->execute([
            'order_id' => $orderId,
            'product_id' => $productId,
            'variant_id' => $variantId,
            'quantity' => $quantity,
            'unit_price_cents' => $unitPriceCents,
        ]);

        return (int) $pdo->lastInsertId();
    }
}
