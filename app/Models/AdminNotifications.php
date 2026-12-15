<?php

namespace App\Models;

use App\Core\AdminRoles;
use App\Core\Database;

final class AdminNotifications
{
    public static function forRole(string $role): array
    {
        $sources = [];
        if (AdminRoles::allows($role, '/admin/produits')) {
            $sources[] = "SELECT 'review' AS kind, r.id, r.product_id, p.name, r.created_at
                          FROM reviews r JOIN products p ON p.id = r.product_id
                          WHERE r.status = 'pending'";
            $sources[] = "SELECT 'question' AS kind, q.id, q.product_id, p.name, q.created_at
                          FROM product_questions q JOIN products p ON p.id = q.product_id
                          WHERE q.answer IS NULL";
        }
        if (AdminRoles::allows($role, '/admin/commandes')) {
            $shippingFilter = Order::ADMIN_QUEUES['expedition'][1];
            $sources[] = "SELECT 'order' AS kind, id, NULL AS product_id, NULL AS name, created_at
                          FROM orders WHERE {$shippingFilter}";
        }
        if ($sources === []) {
            return ['count' => 0, 'items' => []];
        }

        $query = implode(' UNION ALL ', $sources);
        $items = Database::connection()->query(
            "SELECT queue.*, COUNT(*) OVER () AS total FROM ({$query}) queue
             ORDER BY created_at DESC, kind, id DESC LIMIT 25"
        )->fetchAll();

        $orders = array_filter($items, static fn ($item) => $item['kind'] === 'order');
        if ($orders) {
            $ids = array_column($orders, 'id');
            $slots = implode(',', array_fill(0, count($ids), '?'));
            $statement = Database::connection()->prepare(
                "SELECT i.order_id, i.quantity, p.name FROM order_items i
                 JOIN products p ON p.id = i.product_id
                 WHERE i.order_id IN ($slots) ORDER BY i.order_id, i.product_id"
            );
            $statement->execute($ids);
            $products = [];
            foreach ($statement as $row) {
                $products[$row['order_id']][] = $row['quantity'] . ' × ' . $row['name'];
            }
            foreach ($orders as $index => $order) {
                $items[$index]['name'] = implode(' · ', $products[$order['id']] ?? []);
            }
        }

        return ['count' => (int) ($items[0]['total'] ?? 0), 'items' => $items];
    }
}
