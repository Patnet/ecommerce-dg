<?php

namespace App\Models;

use App\Core\Database;

class CartItem
{
    public static function forCart(int $cartId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM cart_items WHERE cart_id = :cart_id');
        $stmt->execute(['cart_id' => $cartId]);

        return $stmt->fetchAll();
    }

    public static function findMatching(int $cartId, int $productId, ?int $variantId): ?array
    {
        $pdo = Database::connection();
        $sql = 'SELECT * FROM cart_items WHERE cart_id = :cart_id AND product_id = :product_id AND variant_id '
            . ($variantId === null ? 'IS NULL' : '= :variant_id');
        $stmt = $pdo->prepare($sql);
        $params = ['cart_id' => $cartId, 'product_id' => $productId];
        if ($variantId !== null) {
            $params['variant_id'] = $variantId;
        }
        $stmt->execute($params);
        $item = $stmt->fetch();

        return $item === false ? null : $item;
    }

    public static function create(int $cartId, int $productId, ?int $variantId, int $quantity): int
    {
        $pdo = Database::connection();
        $pdo->prepare(
            'INSERT INTO cart_items (cart_id, product_id, variant_id, quantity) VALUES (:cart_id, :product_id, :variant_id, :quantity)'
        )->execute([
            'cart_id' => $cartId,
            'product_id' => $productId,
            'variant_id' => $variantId,
            'quantity' => $quantity,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function incrementQuantity(int $cartItemId, int $by): void
    {
        $pdo = Database::connection();
        $pdo->prepare('UPDATE cart_items SET quantity = quantity + :by WHERE id = :id')
            ->execute(['by' => $by, 'id' => $cartItemId]);
    }

    public static function changeQuantity(int $itemId, int $cartId, bool $increase): bool
    {
        $sql = $increase
            ? 'UPDATE cart_items i
               LEFT JOIN product_variants v ON v.id = i.variant_id
               SET i.quantity = i.quantity + 1
               WHERE i.id = :id AND i.cart_id = :cart_id
                 AND (i.variant_id IS NULL OR i.quantity < v.stock_qty)'
            : 'UPDATE cart_items SET quantity = quantity - 1
               WHERE id = :id AND cart_id = :cart_id AND quantity > 1';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['id' => $itemId, 'cart_id' => $cartId]);

        return $stmt->rowCount() === 1;
    }

    public static function remove(int $cartItemId): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM cart_items WHERE id = :id')->execute(['id' => $cartItemId]);
    }

    public static function removeIfOwnedByCart(int $cartItemId, int $cartId): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM cart_items WHERE id = :id AND cart_id = :cart_id')
            ->execute(['id' => $cartItemId, 'cart_id' => $cartId]);
    }

    public static function clearCart(\PDO $pdo, int $cartId): void
    {
        $pdo->prepare('DELETE FROM cart_items WHERE cart_id = :cart_id')->execute(['cart_id' => $cartId]);
        $pdo->prepare('UPDATE carts SET reminder_requested_at = NULL, reminder_language = NULL, reminder_attempted_at = NULL WHERE id = :id')
            ->execute(['id' => $cartId]);
    }

    public static function reassignCart(int $fromCartId, int $toCartId): void
    {
        $pdo = Database::connection();
        $pdo->prepare('UPDATE cart_items SET cart_id = :to WHERE cart_id = :from')
            ->execute(['to' => $toCartId, 'from' => $fromCartId]);
    }
}
