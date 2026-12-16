<?php

namespace App\Services;

use App\Core\Database;
use App\Core\Lang;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;

class OrderService
{
    public static function createPendingOrder(array $cart, ?string $fingerprint = null, ?string $shippingMethod = null): int
    {
        $items = CartItem::forCart((int) $cart['id']);

        $lines = [];
        $total = 0;
        foreach ($items as $item) {
            $product = Product::find((int) $item['product_id']);
            $unitPrice = (int) ($product['sale_price_cents'] ?? $product['price_cents']);

            if ($item['variant_id'] !== null) {
                $variant = ProductVariant::find((int) $item['variant_id']);
                if ($variant === null || (int) $variant['stock_qty'] < (int) $item['quantity']) {
                    throw new InsufficientStockException(
                        "Insufficient stock for variant {$item['variant_id']}"
                    );
                }
                $unitPrice += (int) $variant['price_delta_cents'];
            }

            $lines[] = [
                'product_id' => (int) $item['product_id'],
                'variant_id' => $item['variant_id'] !== null ? (int) $item['variant_id'] : null,
                'quantity' => (int) $item['quantity'],
                'unit_price_cents' => $unitPrice,
                'unit_purchase_cost_cents' => isset($product['purchase_cost_cents']) ? (int) $product['purchase_cost_cents'] : null,
            ];
            $total += $unitPrice * (int) $item['quantity'];
        }

        $shippingCostCents = $shippingMethod !== null ? ShippingService::costCentsFor($shippingMethod) : 0;
        $total += $shippingCostCents;

        $userId = $cart['user_id'] !== null ? (int) $cart['user_id'] : null;
        $email = $userId !== null ? (User::find($userId)['email'] ?? null) : null;
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $orderId = Order::create($userId, (int) $cart['id'], $total, $email, $fingerprint, $shippingMethod, $shippingCostCents);
            foreach ($lines as $line) {
                OrderItem::create(
                    $orderId,
                    $line['product_id'],
                    $line['variant_id'],
                    $line['quantity'],
                    $line['unit_price_cents'],
                    $line['unit_purchase_cost_cents']
                );
            }
            $pdo->commit();
        } catch (\Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }

        return $orderId;
    }

    public static function markPaidAndDecrementStock(
        int $orderId,
        ?MailService $mailService = null,
        ?bool &$stockFailed = null,
        ?string $language = null
    ): bool {
        $stockFailed = false;
        $mailService ??= MailService::make();
        $pdo = Database::connection();
        $pdo->beginTransaction();

        $order = Order::lockForUpdate($pdo, $orderId);

        if ($order === null || $order['status'] !== 'pending') {
            $pdo->rollBack();
            return false;
        }

        $pdo->exec('SAVEPOINT before_stock_change');
        foreach (OrderItem::forOrder($orderId) as $item) {
            if ($item['variant_id'] === null) {
                continue;
            }

            if (!ProductVariant::decrementStock($pdo, (int) $item['variant_id'], (int) $item['quantity'])) {
                // Roll back any stock already decremented by earlier lines
                // in this same order before recording the failure.
                $pdo->exec('ROLLBACK TO SAVEPOINT before_stock_change');
                Order::updateStatus($pdo, $orderId, 'failed');
                $pdo->commit();
                $stockFailed = true;
                return false;
            }
        }

        Order::updateStatus($pdo, $orderId, 'paid');
        CartItem::clearCart($pdo, (int) $order['cart_id']);
        $pdo->commit();

        TelegramOrderAlert::paid($order);

        if (!empty($order['email'])) {
            $previousLanguage = Lang::current();
            try {
                Lang::set($language ?? $previousLanguage);
                $mailService->sendOrderConfirmation($orderId, $order['email']);
            } finally {
                Lang::set($previousLanguage);
            }
        }

        return true;
    }
}
