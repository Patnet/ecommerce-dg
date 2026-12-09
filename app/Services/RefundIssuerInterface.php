<?php

namespace App\Services;

interface RefundIssuerInterface
{
    public function refund(string $paymentIntentId): bool;
}
