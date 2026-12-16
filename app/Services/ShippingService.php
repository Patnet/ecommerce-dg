<?php

namespace App\Services;

use App\Models\Setting;

class ShippingService
{
    public const METHODS = ['pickup', 'standard'];

    public static function costCentsFor(string $method): int
    {
        return match ($method) {
            'pickup' => 0,
            'standard' => (int) Setting::get('shipping_flat_rate_cents', '399'),
            default => throw new \InvalidArgumentException('Unknown shipping method: ' . $method),
        };
    }
}
