<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Order
{
    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id');
        $stmt->execute(['id' => $id]);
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

    public static function create(?int $userId, int $cartId, int $totalCents, ?string $email = null): int
    {
        $pdo = Database::connection();
        $pdo->prepare(
            'INSERT INTO orders (user_id, cart_id, email, status, total_cents) VALUES (:user_id, :cart_id, :email, \'pending\', :total_cents)'
        )->execute(['user_id' => $userId, 'cart_id' => $cartId, 'email' => $email, 'total_cents' => $totalCents]);

        return (int) $pdo->lastInsertId();
    }

    public static function setStripeSessionId(int $id, string $stripeSessionId): void
    {
        $pdo = Database::connection();
        $pdo->prepare('UPDATE orders SET stripe_session_id = :stripe_session_id WHERE id = :id')
            ->execute(['stripe_session_id' => $stripeSessionId, 'id' => $id]);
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
