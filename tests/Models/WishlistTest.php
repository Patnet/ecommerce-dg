<?php

use App\Models\User;
use App\Models\Wishlist;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    public function test_add_then_contains_is_true(): void
    {
        $userId = User::create('wish1@example.test', 'pw', 'W', 'L');
        $productId = $this->seedProduct();

        Wishlist::add($userId, $productId);

        $this->assertTrue(Wishlist::contains($userId, $productId));
    }

    public function test_contains_is_false_when_not_added(): void
    {
        $userId = User::create('wish2@example.test', 'pw', 'W', 'L');
        $productId = $this->seedProduct();

        $this->assertFalse(Wishlist::contains($userId, $productId));
    }

    public function test_add_twice_does_not_duplicate(): void
    {
        $userId = User::create('wish3@example.test', 'pw', 'W', 'L');
        $productId = $this->seedProduct();

        Wishlist::add($userId, $productId);
        Wishlist::add($userId, $productId);

        $this->assertSame(1, Wishlist::countForUser($userId));
    }

    public function test_remove_deletes_the_entry(): void
    {
        $userId = User::create('wish4@example.test', 'pw', 'W', 'L');
        $productId = $this->seedProduct();
        Wishlist::add($userId, $productId);

        Wishlist::remove($userId, $productId);

        $this->assertFalse(Wishlist::contains($userId, $productId));
    }

    public function test_for_user_returns_the_products(): void
    {
        $userId = User::create('wish5@example.test', 'pw', 'W', 'L');
        $productId = $this->seedProduct();
        Wishlist::add($userId, $productId);

        $products = Wishlist::forUser($userId);

        $this->assertCount(1, $products);
        $this->assertSame($productId, (int) $products[0]['id']);
    }

    public function test_for_user_is_scoped_to_that_user(): void
    {
        $userIdA = User::create('wish6@example.test', 'pw', 'W', 'L');
        $userIdB = User::create('wish7@example.test', 'pw', 'W', 'L');
        $productId = $this->seedProduct();
        Wishlist::add($userIdA, $productId);

        $this->assertSame([], Wishlist::forUser($userIdB));
    }
}
