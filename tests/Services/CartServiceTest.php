<?php

use App\Core\Auth;
use App\Models\User;
use App\Services\CartService;
use Tests\TestCase;

class CartServiceTest extends TestCase
{
    public function test_guest_cart_persists_across_calls_without_login(): void
    {
        $productId = $this->seedProduct();

        CartService::current();
        CartService::addItem($productId, null, 2);
        $items = CartService::items();

        $this->assertCount(1, $items);
        $this->assertSame(2, $items[0]['quantity']);
    }

    public function test_guest_cart_merges_into_user_cart_on_login(): void
    {
        $productId = $this->seedProduct();

        CartService::addItem($productId, null, 1);
        $userId = User::create('merge@example.test', 'pw', 'M', 'G');
        CartService::mergeGuestCartIntoUser($userId);
        Auth::loginAs($userId);

        $this->assertCount(1, CartService::items());
    }
}
