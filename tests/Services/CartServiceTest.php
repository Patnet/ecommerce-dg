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

    public function test_login_does_not_crash_when_guest_cart_has_a_pending_order(): void
    {
        $productId = $this->seedProduct();
        $variantId = $this->seedVariant($productId, stockQty: 5);

        CartService::addItem($productId, $variantId, 1);
        $guestCart = CartService::current();
        // Simulate "went to Stripe Checkout, then cancelled": a pending
        // order still references the guest cart.
        \App\Services\OrderService::createPendingOrder($guestCart);

        $userId = User::create('cancelled@example.test', 'pw', 'C', 'G');
        $userCartId = \App\Models\Cart::createForUser($userId);
        \App\Models\CartItem::create($userCartId, $productId, $variantId, 1);

        CartService::mergeGuestCartIntoUser($userId);
        Auth::loginAs($userId);

        $this->assertTrue(Auth::check());
    }

    public function test_remove_item_ignores_an_item_belonging_to_another_cart(): void
    {
        $victimProductId = $this->seedProduct();
        CartService::addItem($victimProductId, null, 1);
        $victimCartId = (int) CartService::current()['id'];
        $victimItemId = (int) CartService::items()[0]['id'];

        // A different visitor (fresh session state, different cart) tries
        // to remove the victim's cart line by guessing its id.
        $_SESSION = [];
        $attackerProductId = $this->seedProduct(slug: 'other-tray');
        CartService::addItem($attackerProductId, null, 1);
        CartService::removeItem($victimItemId);

        $this->assertCount(1, \App\Models\CartItem::forCart($victimCartId), 'another cart must not be able to delete this item');
    }

    public function test_add_item_rejects_a_variant_from_a_different_product(): void
    {
        $productA = $this->seedProduct(slug: 'product-a');
        $productB = $this->seedProduct(slug: 'product-b');
        $variantOfB = $this->seedVariant($productB, stockQty: 5);

        $this->expectException(\InvalidArgumentException::class);
        CartService::addItem($productA, $variantOfB, 1);
    }

    public function test_add_item_rejects_non_positive_quantity(): void
    {
        $productId = $this->seedProduct();

        $this->expectException(\InvalidArgumentException::class);
        CartService::addItem($productId, null, 0);
    }
}
