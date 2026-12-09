<?php

namespace App\Services;

use App\Core\Response;
use App\Models\Order;
use Stripe\Checkout\Session;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Exception\UnexpectedValueException;
use Stripe\Stripe;
use Stripe\Webhook;

class StripeService
{
    /**
     * @param array<int, array{name:string, unit_amount:int, quantity:int}> $lineItems
     */
    public static function createCheckoutSession(int $orderId, array $lineItems, string $successUrl, string $cancelUrl): Session
    {
        Stripe::setApiKey(config('stripe.secret_key'));

        $session = Session::create([
            'mode' => 'payment',
            'client_reference_id' => (string) $orderId,
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'line_items' => array_map(static fn (array $item) => [
                'quantity' => $item['quantity'],
                'price_data' => [
                    'currency' => 'gbp',
                    'unit_amount' => $item['unit_amount'],
                    'tax_behavior' => 'inclusive',
                    'product_data' => ['name' => $item['name']],
                ],
            ], $lineItems),
        ]);

        Order::setStripeSessionId($orderId, $session->id);

        return $session;
    }

    public static function handleWebhook(string $payload, string $sigHeader, ?RefundIssuerInterface $refundIssuer = null): Response
    {
        $refundIssuer ??= new StripeRefundIssuer();

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, config('stripe.webhook_secret'));
        } catch (SignatureVerificationException|UnexpectedValueException $e) {
            return Response::html('', 400);
        }

        if (!in_array($event->type, ['checkout.session.completed', 'checkout.session.async_payment_succeeded', 'checkout.session.async_payment_failed'], true)) {
            return Response::html('', 200);
        }

        $session = $event->data->object;
        $orderId = (int) ($session->client_reference_id ?? 0);
        $order = $orderId > 0 ? Order::find($orderId) : null;

        if ($order === null) {
            return Response::html('', 200);
        }

        // The session id was stored on the order when checkout started; a
        // mismatch means this event does not belong to this order.
        if (!empty($order['stripe_session_id']) && $order['stripe_session_id'] !== $session->id) {
            return Response::html('', 400);
        }

        if ($event->type === 'checkout.session.async_payment_failed') {
            if ($order['status'] === 'pending') {
                \App\Core\Database::connection()->beginTransaction();
                Order::updateStatus(\App\Core\Database::connection(), $orderId, 'failed');
                \App\Core\Database::connection()->commit();
            }
            return Response::html('', 200);
        }

        if (($session->payment_status ?? null) !== 'paid') {
            // Not yet paid (e.g. a delayed payment method) — wait for the
            // async_payment_succeeded event instead.
            return Response::html('', 200);
        }

        if ((int) ($session->amount_total ?? -1) !== (int) $order['total_cents']) {
            return Response::html('', 400);
        }

        $email = $session->customer_details->email ?? $session->customer_email ?? null;
        if ($email !== null && empty($order['email'])) {
            Order::updateEmail($orderId, $email);
        }

        $wasPending = $order['status'] === 'pending';
        $paid = OrderService::markPaidAndDecrementStock($orderId);

        // Only refund when THIS call is the one that attempted (and failed)
        // the pending->paid transition — never on a replay of an order
        // already resolved (paid or previously failed), which would
        // otherwise trigger a duplicate refund.
        if (!$paid && $wasPending && !empty($session->payment_intent)) {
            $refundIssuer->refund($session->payment_intent);
        }

        return Response::html('', 200);
    }
}
