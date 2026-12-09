<?php

namespace App\Services;

use App\Core\Response;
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

        return Session::create([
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
    }

    public static function handleWebhook(string $payload, string $sigHeader): Response
    {
        try {
            $event = Webhook::constructEvent($payload, $sigHeader, config('stripe.webhook_secret'));
        } catch (SignatureVerificationException|UnexpectedValueException $e) {
            return Response::html('', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $orderId = (int) $event->data->object->client_reference_id;
            OrderService::markPaidAndDecrementStock($orderId);
        }

        return Response::html('', 200);
    }
}
