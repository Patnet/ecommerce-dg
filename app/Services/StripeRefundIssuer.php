<?php

namespace App\Services;

use Stripe\Refund;
use Stripe\Stripe;

class StripeRefundIssuer implements RefundIssuerInterface
{
    public function refund(string $paymentIntentId): bool
    {
        Stripe::setApiKey(config('stripe.secret_key'));

        try {
            Refund::create(['payment_intent' => $paymentIntentId]);
            return true;
        } catch (\Throwable $e) {
            error_log('Stripe refund failed for payment_intent ' . $paymentIntentId . ': ' . $e->getMessage());
            return false;
        }
    }
}
