<?php

use App\Core\Database;
use App\Models\Setting;
use Tests\TestCase;

class SettingTest extends TestCase
{
    public function test_get_returns_stored_value(): void
    {
        $pdo = Database::connection();
        $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value)')
            ->execute(['key' => 'contact_email', 'value' => 'shop@example.com']);

        $this->assertSame('shop@example.com', Setting::get('contact_email'));
    }

    public function test_get_returns_default_when_missing(): void
    {
        $this->assertSame('fallback', Setting::get('missing_key', 'fallback'));
    }

    public function test_get_returns_null_when_missing_and_no_default(): void
    {
        $this->assertNull(Setting::get('missing_key'));
    }
}
