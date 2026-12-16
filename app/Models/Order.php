<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Order
{
    public const SALES_PERIODS = ['all' => 'Depuis le début', '30' => '30 derniers jours', '90' => '90 derniers jours'];

    public const ADMIN_QUEUES = [
        'expedition' => ['À expédier', "status = 'paid' AND shipped_at IS NULL AND stripe_refund_id IS NULL"],
        'remboursement' => ['Remboursements à vérifier', "stripe_refund_status IN ('pending', 'requires_action', 'failed')"],
    ];

    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $order = $stmt->fetch();

        return $order === false ? null : $order;
    }

    public static function findByStripeSessionId(string $sessionId, int $userId): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM orders WHERE stripe_session_id = :session_id AND user_id = :user_id'
        );
        $stmt->execute(['session_id' => $sessionId, 'user_id' => $userId]);
        $order = $stmt->fetch();

        return $order === false ? null : $order;
    }

    public static function forUser(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT o.id, o.created_at, o.status, o.total_cents,
                    COALESCE(SUM(i.quantity), 0) AS quantity
             FROM orders o
             LEFT JOIN order_items i ON i.order_id = o.id
             WHERE o.user_id = :user_id
             GROUP BY o.id, o.created_at, o.status, o.total_cents
             ORDER BY o.created_at DESC, o.id DESC'
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public static function findForUser(int $id, int $userId): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, created_at, status, total_cents, stripe_session_id, shipping_address, shipping_carrier, tracking_number, shipped_at, delivered_at, stripe_refund_id FROM orders WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $order = $stmt->fetch();

        return $order === false ? null : $order;
    }

    public static function lockForUpdate(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id FOR UPDATE');
        $stmt->execute(['id' => $id]);
        $order = $stmt->fetch();

        return $order === false ? null : $order;
    }

    public static function pendingCheckout(int $cartId, int $userId): ?array
    {
        $query = Database::connection()->prepare("SELECT * FROM orders WHERE cart_id = ? AND user_id = ? AND status = 'pending'
            AND (checkout_fingerprint IS NOT NULL OR stripe_session_id IS NOT NULL) ORDER BY id DESC LIMIT 1");
        $query->execute([$cartId, $userId]);
        return $query->fetch() ?: null;
    }

    public static function create(
        ?int $userId,
        int $cartId,
        int $totalCents,
        ?string $email = null,
        ?string $fingerprint = null,
        ?string $shippingMethod = null,
        int $shippingCostCents = 0
    ): int {
        $pdo = Database::connection();
        $pdo->prepare(
            "INSERT INTO orders (user_id, cart_id, email, status, total_cents, checkout_fingerprint, shipping_method, shipping_cost_cents) VALUES (?, ?, ?, 'pending', ?, ?, ?, ?)"
        )->execute([$userId, $cartId, $email, $totalCents, $fingerprint, $shippingMethod, $shippingCostCents]);

        return (int) $pdo->lastInsertId();
    }

    public static function setStripeSessionId(int $id, string $stripeSessionId): void
    {
        $pdo = Database::connection();
        $pdo->prepare('UPDATE orders SET stripe_session_id = :stripe_session_id WHERE id = :id')
            ->execute(['stripe_session_id' => $stripeSessionId, 'id' => $id]);
    }

    public static function recordShippingAddress(int $id, array $address): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE orders SET shipping_address = :address WHERE id = :id AND shipping_address IS NULL'
        );
        $stmt->execute(['id' => $id, 'address' => json_encode($address, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
    }

    public static function updateEmail(int $id, string $email): void
    {
        $pdo = Database::connection();
        $pdo->prepare('UPDATE orders SET email = :email WHERE id = :id')
            ->execute(['email' => $email, 'id' => $id]);
    }

    public static function updateStatus(PDO $pdo, int $id, string $status): void
    {
        $pdo->prepare('UPDATE orders SET status = :status WHERE id = :id')
            ->execute(['status' => $status, 'id' => $id]);
        $pdo->prepare('INSERT INTO order_status_history (order_id, status) VALUES (:order_id, :status)')
            ->execute(['order_id' => $id, 'status' => $status]);
    }
}
