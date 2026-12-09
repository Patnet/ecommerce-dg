<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\StripeService;
use Tests\TestCase;

class StripeServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        putenv('STRIPE_WEBHOOK_SECRET=whsec_test_secret');
    }

    public function test_handle_webhook_rejects_bad_signature(): void
    {
        $response = StripeService::handleWebhook('{}', 'invalid-signature');
        $this->assertSame(400, $response->status());
    }

    public function test_handle_webhook_marks_order_paid_on_valid_event(): void
    {
        $productId = $this->seedProduct();
        $variantId = $this->seedVariant($productId, stockQty: 5);
        $cartId = Cart::createForSession('sess-stripe');
        CartItem::create($cartId, $productId, $variantId, 1);
        $orderId = OrderService::createPendingOrder(Cart::findById($cartId));

        $payload = json_encode([
            'id' => 'evt_test_1',
            'type' => 'checkout.session.completed',
            'data' => ['object' => ['client_reference_id' => (string) $orderId]],
        ]);
        $timestamp = time();
        $signature = hash_hmac('sha256', "{$timestamp}.{$payload}", 'whsec_test_secret');
        $sigHeader = "t={$timestamp},v1={$signature}";

        $response = StripeService::handleWebhook($payload, $sigHeader);

        $this->assertSame(200, $response->status());
        $this->assertSame('paid', Order::find($orderId)['status']);
    }
}
