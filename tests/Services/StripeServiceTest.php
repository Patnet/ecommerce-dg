<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Services\OrderService;
use App\Services\RefundIssuerInterface;
use App\Services\StripeService;
use Tests\TestCase;

class StripeServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        putenv('STRIPE_WEBHOOK_SECRET=whsec_test_secret');
    }

    private function signedWebhook(array $sessionObject, string $type = 'checkout.session.completed'): array
    {
        $payload = json_encode([
            'id' => 'evt_' . uniqid(),
            'type' => $type,
            'data' => ['object' => $sessionObject],
        ]);
        $timestamp = time();
        $signature = hash_hmac('sha256', "{$timestamp}.{$payload}", 'whsec_test_secret');

        return [$payload, "t={$timestamp},v1={$signature}"];
    }

    private function makeOrder(int $stockQty = 5, int $qty = 1): array
    {
        $productId = $this->seedProduct();
        $variantId = $this->seedVariant($productId, stockQty: $stockQty);
        $cartId = Cart::createForSession('sess-' . uniqid());
        CartItem::create($cartId, $productId, $variantId, $qty);
        $orderId = OrderService::createPendingOrder(Cart::findById($cartId));

        return ['orderId' => $orderId, 'variantId' => $variantId, 'order' => Order::find($orderId)];
    }

    public function test_handle_webhook_rejects_bad_signature(): void
    {
        $response = StripeService::handleWebhook('{}', 'invalid-signature');
        $this->assertSame(400, $response->status());
    }

    public function test_handle_webhook_marks_order_paid_on_valid_event(): void
    {
        $data = $this->makeOrder();

        [$payload, $sigHeader] = $this->signedWebhook([
            'client_reference_id' => (string) $data['orderId'],
            'payment_status' => 'paid',
            'amount_total' => $data['order']['total_cents'],
            'payment_intent' => 'pi_test_1',
        ]);

        $response = StripeService::handleWebhook($payload, $sigHeader);

        $this->assertSame(200, $response->status());
        $this->assertSame('paid', Order::find($data['orderId'])['status']);
    }

    public function test_handle_webhook_does_not_mark_paid_when_payment_status_not_paid(): void
    {
        $data = $this->makeOrder();

        [$payload, $sigHeader] = $this->signedWebhook([
            'client_reference_id' => (string) $data['orderId'],
            'payment_status' => 'unpaid',
            'amount_total' => $data['order']['total_cents'],
        ]);

        $response = StripeService::handleWebhook($payload, $sigHeader);

        $this->assertSame(200, $response->status());
        $this->assertSame('pending', Order::find($data['orderId'])['status']);
    }

    public function test_handle_webhook_rejects_amount_mismatch(): void
    {
        $data = $this->makeOrder();

        [$payload, $sigHeader] = $this->signedWebhook([
            'client_reference_id' => (string) $data['orderId'],
            'payment_status' => 'paid',
            'amount_total' => $data['order']['total_cents'] + 500, // tampered
        ]);

        $response = StripeService::handleWebhook($payload, $sigHeader);

        $this->assertSame(400, $response->status());
        $this->assertSame('pending', Order::find($data['orderId'])['status']);
    }

    public function test_handle_webhook_rejects_session_id_mismatch(): void
    {
        $data = $this->makeOrder();
        Order::setStripeSessionId($data['orderId'], 'cs_real_session');

        [$payload, $sigHeader] = $this->signedWebhook([
            'id' => 'cs_spoofed_session',
            'client_reference_id' => (string) $data['orderId'],
            'payment_status' => 'paid',
            'amount_total' => $data['order']['total_cents'],
        ]);

        $response = StripeService::handleWebhook($payload, $sigHeader);

        $this->assertSame(400, $response->status());
        $this->assertSame('pending', Order::find($data['orderId'])['status']);
    }

    public function test_handle_webhook_captures_guest_email_from_session(): void
    {
        $data = $this->makeOrder();
        $this->assertNull($data['order']['email']);

        [$payload, $sigHeader] = $this->signedWebhook([
            'client_reference_id' => (string) $data['orderId'],
            'payment_status' => 'paid',
            'amount_total' => $data['order']['total_cents'],
            'customer_details' => ['email' => 'guest@example.test'],
        ]);

        StripeService::handleWebhook($payload, $sigHeader);

        $this->assertSame('guest@example.test', Order::find($data['orderId'])['email']);
    }

    public function test_handle_webhook_refunds_when_stock_decrement_fails_after_payment(): void
    {
        $data = $this->makeOrder(stockQty: 1);
        // Simulate a concurrent sale depleting stock between checkout
        // start and the webhook firing.
        \App\Core\Database::connection()
            ->exec("UPDATE product_variants SET stock_qty = 0 WHERE id = {$data['variantId']}");

        [$payload, $sigHeader] = $this->signedWebhook([
            'client_reference_id' => (string) $data['orderId'],
            'payment_status' => 'paid',
            'amount_total' => $data['order']['total_cents'],
            'payment_intent' => 'pi_test_refund_me',
        ]);

        $refundIssuer = $this->createMock(RefundIssuerInterface::class);
        $refundIssuer->expects($this->once())->method('refund')->with('pi_test_refund_me');

        StripeService::handleWebhook($payload, $sigHeader, $refundIssuer);

        $this->assertSame('failed', Order::find($data['orderId'])['status']);
    }

    public function test_handle_webhook_does_not_refund_again_on_replay_of_already_failed_order(): void
    {
        $data = $this->makeOrder(stockQty: 1);
        \App\Core\Database::connection()
            ->exec("UPDATE product_variants SET stock_qty = 0 WHERE id = {$data['variantId']}");

        [$payload, $sigHeader] = $this->signedWebhook([
            'client_reference_id' => (string) $data['orderId'],
            'payment_status' => 'paid',
            'amount_total' => $data['order']['total_cents'],
            'payment_intent' => 'pi_test_no_double_refund',
        ]);

        $refundIssuer = $this->createMock(RefundIssuerInterface::class);
        $refundIssuer->expects($this->once())->method('refund');

        StripeService::handleWebhook($payload, $sigHeader, $refundIssuer); // fails, refunds once
        StripeService::handleWebhook($payload, $sigHeader, $refundIssuer); // replay, must not refund again
    }
}
