<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\MailService;
use App\Services\OrderService;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
    public function test_order_keeps_purchase_cost_at_creation(): void
    {
        $productId = $this->seedProduct();
        $unknownCostId = $this->seedProduct(slug: 'unknown-cost');
        $db = \App\Core\Database::connection();
        $updateCost = $db->prepare('UPDATE products SET purchase_cost_cents = ? WHERE id = ?');
        $updateCost->execute([250, $productId]);

        $cartId = Cart::createForSession('sess-order-cost');
        CartItem::create($cartId, $productId, null, 2);
        CartItem::create($cartId, $unknownCostId, null, 1);
        $orderId = OrderService::createPendingOrder(Cart::findById($cartId));

        $updateCost->execute([300, $productId]);
        $costs = array_column(OrderItem::forOrder($orderId), 'unit_purchase_cost_cents', 'product_id');
        $this->assertSame(250, $costs[$productId]);
        $this->assertNull($costs[$unknownCostId]);
    }

    public function test_pending_checkout_is_shared_by_the_cart_owner(): void
    {
        $user = User::create('checkout@example.test', 'pw', 'Grace', 'D');
        $otherUser = User::create('other@example.test', 'pw', 'Other', 'D');
        $cartId = Cart::createForUser($user);
        $product = $this->seedProduct();
        CartItem::create($cartId, $product, null, 1);
        $cart = Cart::findById($cartId);
        $fingerprint = hash('sha256', 'test checkout');
        $order = OrderService::createPendingOrder($cart, $fingerprint);
        OrderService::createPendingOrder($cart);

        $shared = Order::pendingCheckout($cartId, $user);
        $this->assertSame($order, $shared['id']);
        $this->assertSame($fingerprint, $shared['checkout_fingerprint']);
        $this->assertNull(Order::pendingCheckout($cartId, $otherUser));
    }

    public function test_mark_paid_is_idempotent_on_replayed_call(): void
    {
        $productId = $this->seedProduct();
        $variantId = $this->seedVariant($productId, stockQty: 5);
        $cartId = Cart::createForSession('sess-1');
        CartItem::create($cartId, $productId, $variantId, 1);

        $orderId = OrderService::createPendingOrder(Cart::findById($cartId));

        $this->assertTrue(OrderService::markPaidAndDecrementStock($orderId));
        // simulate a replayed webhook delivery for the same order
        $this->assertFalse(OrderService::markPaidAndDecrementStock($orderId));

        $variant = ProductVariant::forProduct($productId)[0];
        $this->assertSame(4, $variant['stock_qty']);
    }

    public function test_concurrent_last_unit_purchase_only_one_succeeds(): void
    {
        $productId = $this->seedProduct();
        $variantId = $this->seedVariant($productId, stockQty: 1);

        $cartAId = Cart::createForSession('sess-a');
        CartItem::create($cartAId, $productId, $variantId, 1);
        $orderA = OrderService::createPendingOrder(Cart::findById($cartAId));

        $cartBId = Cart::createForSession('sess-b');
        CartItem::create($cartBId, $productId, $variantId, 1);
        $orderB = OrderService::createPendingOrder(Cart::findById($cartBId));

        $this->assertTrue(OrderService::markPaidAndDecrementStock($orderA));
        $this->assertFalse(OrderService::markPaidAndDecrementStock($orderB));
        $this->assertSame('failed', Order::find($orderB)['status']);
    }

    public function test_mark_paid_sends_confirmation_email_once_not_on_replay(): void
    {
        $userId = User::create('grace@example.test', 'pw', 'Grace', 'D');
        $productId = $this->seedProduct();
        $variantId = $this->seedVariant($productId, stockQty: 5);
        $cartId = \App\Models\Cart::createForUser($userId);
        \App\Models\CartItem::create($cartId, $productId, $variantId, 1);
        $orderId = OrderService::createPendingOrder(\App\Models\Cart::findById($cartId));

        $mailService = $this->createMock(MailService::class);
        $mailService->expects($this->once())
            ->method('sendOrderConfirmation')
            ->with($orderId, 'grace@example.test');

        OrderService::markPaidAndDecrementStock($orderId, $mailService);
        OrderService::markPaidAndDecrementStock($orderId, $mailService); // replay: must not send again
    }

    public function test_failed_multiline_order_does_not_leak_stock_from_earlier_lines(): void
    {
        $productId = $this->seedProduct();
        $okVariantId = $this->seedVariant($productId, stockQty: 5);
        $raceVariantId = $this->seedVariant($productId, stockQty: 1);

        $cartId = Cart::createForSession('sess-multiline');
        CartItem::create($cartId, $productId, $okVariantId, 2);
        CartItem::create($cartId, $productId, $raceVariantId, 1);

        $orderId = OrderService::createPendingOrder(Cart::findById($cartId));

        // Simulate a concurrent sale depleting the second variant's stock
        // between order creation and payment confirmation.
        \App\Core\Database::connection()
            ->exec("UPDATE product_variants SET stock_qty = 0 WHERE id = {$raceVariantId}");

        $this->assertFalse(OrderService::markPaidAndDecrementStock($orderId));
        $this->assertSame('failed', Order::find($orderId)['status']);

        $okVariant = ProductVariant::find($okVariantId);
        $this->assertSame(5, $okVariant['stock_qty'], 'stock already decremented on an earlier line must be rolled back');
    }

    public function test_create_pending_order_rejects_insufficient_stock(): void
    {
        $productId = $this->seedProduct();
        $variantId = $this->seedVariant($productId, stockQty: 1);
        $cartId = Cart::createForSession('sess-insufficient');
        CartItem::create($cartId, $productId, $variantId, 5);

        $this->expectException(\App\Services\InsufficientStockException::class);
        OrderService::createPendingOrder(Cart::findById($cartId));
    }

    public function test_create_pending_order_adds_shipping_cost_to_total(): void
    {
        $productId = $this->seedProduct();
        $db = \App\Core\Database::connection();
        $db->prepare('UPDATE products SET price_cents = ? WHERE id = ?')->execute([1000, $productId]);

        $cartId = Cart::createForSession('sess-shipping');
        CartItem::create($cartId, $productId, null, 1);

        $orderId = OrderService::createPendingOrder(Cart::findById($cartId), null, 'standard');

        $order = Order::find($orderId);
        $this->assertSame('standard', $order['shipping_method']);
        $this->assertSame(399, $order['shipping_cost_cents']);
        $this->assertSame(1399, $order['total_cents']);
    }

    public function test_create_pending_order_defaults_to_no_shipping_cost(): void
    {
        $productId = $this->seedProduct();
        $db = \App\Core\Database::connection();
        $db->prepare('UPDATE products SET price_cents = ? WHERE id = ?')->execute([1000, $productId]);

        $cartId = Cart::createForSession('sess-no-shipping');
        CartItem::create($cartId, $productId, null, 1);

        $orderId = OrderService::createPendingOrder(Cart::findById($cartId));

        $order = Order::find($orderId);
        $this->assertNull($order['shipping_method']);
        $this->assertSame(0, $order['shipping_cost_cents']);
        $this->assertSame(1000, $order['total_cents']);
    }

    public function test_mark_paid_clears_the_cart(): void
    {
        $productId = $this->seedProduct();
        $variantId = $this->seedVariant($productId, stockQty: 5);
        $cartId = Cart::createForSession('sess-clear');
        CartItem::create($cartId, $productId, $variantId, 1);
        $orderId = OrderService::createPendingOrder(Cart::findById($cartId));

        OrderService::markPaidAndDecrementStock($orderId);

        $this->assertSame([], CartItem::forCart($cartId));
    }
}
