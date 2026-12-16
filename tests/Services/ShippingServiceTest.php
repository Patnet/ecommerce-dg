<?php

use App\Models\Setting;
use App\Services\ShippingService;
use Tests\TestCase;

class ShippingServiceTest extends TestCase
{
    public function test_pickup_is_always_free(): void
    {
        $this->assertSame(0, ShippingService::costCentsFor('pickup'));
    }

    public function test_standard_uses_the_configured_flat_rate(): void
    {
        $pdo = \App\Core\Database::connection();
        $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)')
            ->execute(['shipping_flat_rate_cents', '499']);

        $this->assertSame(499, ShippingService::costCentsFor('standard'));
    }

    public function test_standard_falls_back_to_399_when_unconfigured(): void
    {
        $this->assertSame(399, ShippingService::costCentsFor('standard'));
    }

    public function test_unknown_method_is_rejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ShippingService::costCentsFor('teleport');
    }
}
