<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\MailService;
use App\Services\OrderService;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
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
