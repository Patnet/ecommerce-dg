<?php

use App\Models\Address;
use App\Models\User;
use Tests\TestCase;

class AddressTest extends TestCase
{
    public function test_save_many_for_user_persists_every_kind_with_data(): void
    {
        $userId = User::create('address-save-many@example.test', 'correct-password', 'Amara', 'Okafor');

        Address::saveManyForUser($userId, [
            'billing' => ['full_name' => 'Amara Okafor', 'line1' => '12 Oak Street', 'line2' => '', 'city' => 'Leeds', 'postcode' => 'LS1 2AB', 'phone' => '07000000000'],
            'shipping' => ['full_name' => 'Amara Okafor', 'line1' => '34 Elm Road', 'line2' => 'Flat 2', 'city' => 'Leeds', 'postcode' => 'LS2 3CD', 'phone' => ''],
        ]);

        $saved = Address::forUser($userId);

        $this->assertSame('12 Oak Street', $saved['billing']['line1']);
        $this->assertSame('34 Elm Road', $saved['shipping']['line1']);
        $this->assertSame('Flat 2', $saved['shipping']['line2']);
    }

    public function test_save_many_for_user_ignores_kinds_with_no_data(): void
    {
        $userId = User::create('address-save-many-empty@example.test', 'correct-password', 'Amara', 'Okafor');

        Address::saveManyForUser($userId, [
            'billing' => ['full_name' => 'Amara Okafor', 'line1' => '12 Oak Street', 'line2' => '', 'city' => 'Leeds', 'postcode' => 'LS1 2AB', 'phone' => ''],
        ]);

        $saved = Address::forUser($userId);

        $this->assertArrayHasKey('billing', $saved);
        $this->assertArrayNotHasKey('shipping', $saved);
    }
}
