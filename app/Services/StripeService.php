<?php

namespace App\Services;

use App\Core\Response;
use App\Core\Lang;
use App\Models\Order;
use Stripe\Checkout\Session;
use Stripe\Customer;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Exception\UnexpectedValueException;
use Stripe\Stripe;
use Stripe\StripeObject;
use Stripe\Webhook;

class StripeService
{
    public static function testCheckoutAvailable(): bool
    {
        if (!str_starts_with((string) config('stripe.secret_key'), 'sk_test_')) {
            return false;
        }
        return config('app.env') === 'local' || (
            config('app.env') === 'staging'
            && str_starts_with((string) config('stripe.webhook_secret'), 'whsec_')
            && parse_url((string) config('app.url'), PHP_URL_SCHEME) === 'https'
        );
    }

    public static function checkoutAvailable(): bool
    {
        return self::testCheckoutAvailable() || self::liveCheckoutAvailable();
    }

    private static function liveCheckoutAvailable(): bool
    {
        return config('app.env') === 'production'
            && str_starts_with((string) config('stripe.secret_key'), 'sk_live_')
            && str_starts_with((string) config('stripe.webhook_secret'), 'whsec_')
            && parse_url((string) config('app.url'), PHP_URL_SCHEME) === 'https';
    }

    public static function acceptsCheckoutId(string $id): bool
    {
        return (self::testCheckoutAvailable() && preg_match('/\Acs_test_[a-zA-Z0-9]{1,190}\z/', $id))
            || (self::liveCheckoutAvailable() && preg_match('/\Acs_live_[a-zA-Z0-9]{1,190}\z/', $id));
    }

    public static function retrieveCheckoutSession(string $sessionId): Session
    {
        Stripe::setApiKey(config('stripe.secret_key'));

        return Session::retrieve($sessionId);
    }

    public static function confirmCheckout(array $order, string $sessionId): bool
    {
        if (!self::acceptsCheckoutId($sessionId) || $order['stripe_session_id'] !== $sessionId) {
            return false;
        }

        $session = self::retrieveCheckoutSession($sessionId);
        if ($session->id !== $sessionId || $session->livemode !== self::liveCheckoutAvailable() || $session->mode !== 'payment'
            || $session->currency !== 'gbp' || $session->status !== 'complete'
            || $session->client_reference_id !== (string) $order['id']) {
            return false;
        }

        return self::settleCheckout($order, $session)->status() === 200
            && (Order::find((int) $order['id'])['status'] ?? null) === 'paid';
    }

    /**
     * @param array<int, array{name:string, unit_amount:int, quantity:int}> $lineItems
     */
    public static function createCheckoutSession(int $orderId, array $lineItems, string $successUrl, string $cancelUrl, array $addresses = []): Session
    {
        Stripe::setApiKey(config('stripe.secret_key'));

        $customerOptions = [];
        if ($addresses !== []) {
            $customerData = [];
            foreach ($addresses as $kind => $savedAddress) {
                $address = array_filter([
                    'line1' => $savedAddress['line1'],
                    'line2' => $savedAddress['line2'],
                    'city' => $savedAddress['city'],
                    'postal_code' => $savedAddress['postcode'],
                    'country' => 'GB',
                ], static fn ($value) => $value !== null && $value !== '');
                if ($kind === 'billing') {
                    $customerData['name'] = $savedAddress['full_name'];
                    $customerData['address'] = $address;
                } else {
                    $customerData['shipping'] = array_filter([
                        'name' => $savedAddress['full_name'],
                        'address' => $address,
                        'phone' => $savedAddress['phone'],
                    ]);
                }
            }

            $customer = Customer::create($customerData, ['idempotency_key' => 'dg-checkout-customer-' . $orderId]);
            $customerOptions = [
                'customer' => $customer->id,
                'customer_update' => ['shipping' => 'auto', 'address' => 'auto'],
            ];
        }

        $session = Session::create($customerOptions + [
            'mode' => 'payment',
            'payment_method_types' => config('stripe.paypal') === '1' ? ['card', 'paypal'] : ['card'],
            'locale' => Lang::current() === 'fr' ? 'fr' : 'en-GB',
            'metadata' => ['language' => Lang::current()],
            'shipping_address_collection' => ['allowed_countries' => ['GB']],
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
        ], ['idempotency_key' => 'dg-checkout-' . $orderId]);

        Order::setStripeSessionId($orderId, $session->id);

        return $session;
    }

    public static function handleWebhook(string $payload, string $sigHeader, ?RefundIssuerInterface $refundIssuer = null): Response
    {
        $secret = (string) config('stripe.webhook_secret');
        if (!str_starts_with($secret, 'whsec_')) {
            return Response::html('', 503);
        }
        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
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
        if (empty($order['stripe_session_id'])) {
            return Response::html('', 503);
        }
        if ($order['stripe_session_id'] !== ($session->id ?? null)
            || ($session->currency ?? null) !== 'gbp'
            || ($session->livemode ?? null) !== (config('app.env') === 'production')
            || ($session->mode ?? null) !== 'payment') {
            return Response::html('', 400);
        }

        if ($event->type === 'checkout.session.async_payment_failed') {
            if ($order['status'] === 'pending') {
                \App\Core\Database::connection()->beginTransaction();
                $locked = Order::lockForUpdate(\App\Core\Database::connection(), $orderId);
                if (($locked['status'] ?? null) === 'pending') {
                    Order::updateStatus(\App\Core\Database::connection(), $orderId, 'failed');
                }
                \App\Core\Database::connection()->commit();
            }
            return Response::html('', 200);
        }

        return self::settleCheckout($order, $session, $refundIssuer);
    }

    private static function settleCheckout(array $order, StripeObject $session, ?RefundIssuerInterface $refundIssuer = null): Response
    {
        $orderId = (int) $order['id'];
        if (($session->payment_status ?? null) !== 'paid') {
            // Not yet paid (e.g. a delayed payment method) — wait for the
            // async_payment_succeeded event instead.
            return Response::html('', 200);
        }

        if ((int) ($session->amount_total ?? -1) !== (int) $order['total_cents']) {
            return Response::html('', 400);
        }

        $shipping = $session->collected_information->shipping_details ?? $session->shipping_details ?? null;
        if (!empty($shipping->address->line1)) {
            Order::recordShippingAddress($orderId, [
                'name' => (string) ($shipping->name ?? ''),
                'line1' => (string) $shipping->address->line1,
                'line2' => (string) ($shipping->address->line2 ?? ''),
                'city' => (string) ($shipping->address->city ?? ''),
                'state' => (string) ($shipping->address->state ?? ''),
                'postcode' => (string) ($shipping->address->postal_code ?? ''),
                'country' => (string) ($shipping->address->country ?? ''),
            ]);
        }

        $email = $session->customer_details->email ?? $session->customer_email ?? null;
        if ($email !== null && empty($order['email'])) {
            Order::updateEmail($orderId, $email);
        }

        $language = $session->metadata->language ?? null;
        if (!in_array($language, Lang::SUPPORTED, true)) {
            $language = match ($session->locale ?? null) {
                'fr' => 'fr',
                'en', 'en-GB' => 'en',
                default => Lang::current(),
            };
        }

        OrderService::markPaidAndDecrementStock($orderId, stockFailed: $stockFailed, language: $language);
        if ($stockFailed && !empty($session->payment_intent)) {
            ($refundIssuer ?? new StripeRefundIssuer())->refund($session->payment_intent);
        }

        return Response::html('', 200);
    }
}
