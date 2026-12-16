<?php

namespace App\Models;

use App\Core\Database;

class OrderItem
{
    /** @return array<int, list<string>> */
    public static function labelsByOrder(array $ids): array
    {
        if (!$ids) return [];
        $slots = implode(',', array_fill(0, count($ids), '?'));
        $statement = Database::connection()->prepare(
            "SELECT i.order_id, i.quantity, p.name FROM order_items i
             JOIN products p ON p.id = i.product_id
             WHERE i.order_id IN ($slots) ORDER BY i.order_id, i.id"
        );
        $statement->execute($ids);
        $products = [];
        foreach ($statement as $row) {
            $products[$row['order_id']][] = $row['quantity'] . ' × ' . $row['name'];
        }
        return $products;
    }

    public static function forOrder(int $orderId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = :order_id');
        $stmt->execute(['order_id' => $orderId]);

        return $stmt->fetchAll();
    }

    public static function detailsForOrder(int $orderId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT i.product_id, i.quantity, i.unit_price_cents, p.name AS product_name, v.value AS variant_value
             FROM order_items i
             JOIN products p ON p.id = i.product_id
             LEFT JOIN product_variants v ON v.id = i.variant_id
             WHERE i.order_id = :order_id
             ORDER BY i.id'
        );
        $stmt->execute(['order_id' => $orderId]);

        return $stmt->fetchAll();
    }

    public static function create(
        int $orderId,
        int $productId,
        ?int $variantId,
        int $quantity,
        int $unitPriceCents,
        ?int $unitPurchaseCostCents = null
    ): int {
        $pdo = Database::connection();
        $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, variant_id, quantity, unit_price_cents, unit_purchase_cost_cents)
             VALUES (:order_id, :product_id, :variant_id, :quantity, :unit_price_cents, :unit_purchase_cost_cents)'
        )->execute([
            'order_id' => $orderId,
            'product_id' => $productId,
            'variant_id' => $variantId,
            'quantity' => $quantity,
            'unit_price_cents' => $unitPriceCents,
            'unit_purchase_cost_cents' => $unitPurchaseCostCents,
        ]);

        return (int) $pdo->lastInsertId();
    }
}
