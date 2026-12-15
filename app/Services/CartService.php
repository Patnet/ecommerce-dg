<?php

namespace App\Services;

use App\Core\Auth;
use App\Core\Session;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use InvalidArgumentException;

class CartService
{
    public static function current(): array
    {
        Session::start();

        if (Auth::check()) {
            $userId = (int) $_SESSION['user_id'];
            $cart = Cart::findByUserId($userId);
            if ($cart !== null) {
                return $cart;
            }
            $cartId = Cart::createForUser($userId);
            return Cart::findById($cartId);
        }

        if (!empty($_SESSION['cart_id'])) {
            $cart = self::guestCart();
            if ($cart !== null) {
                return $cart;
            }
        }

        $cartId = Cart::createForSession(session_id());
        $_SESSION['cart_id'] = $cartId;

        return Cart::findById($cartId);
    }

    public static function addItem(int $productId, ?int $variantId, int $qty): void
    {
        if ($qty < 1) {
            throw new InvalidArgumentException('Quantity must be at least 1.');
        }

        $variant = null;
        if ($variantId !== null) {
            $variant = ProductVariant::find($variantId);
            if ($variant === null || (int) $variant['product_id'] !== $productId) {
                throw new InvalidArgumentException('Variant does not belong to this product.');
            }
        } elseif (ProductVariant::forProduct($productId) !== []) {
            throw new InvalidArgumentException('This product requires a variant to be selected.');
        }

        $cart = self::current();
        $existing = CartItem::findMatching((int) $cart['id'], $productId, $variantId);

        if ($variant !== null && $qty > (int) $variant['stock_qty'] - (int) ($existing['quantity'] ?? 0)) {
            throw new InsufficientStockException('Requested quantity exceeds available stock.');
        }

        if ($existing !== null) {
            CartItem::incrementQuantity((int) $existing['id'], $qty);
            return;
        }

        CartItem::create((int) $cart['id'], $productId, $variantId, $qty);
    }

    public static function items(): array
    {
        $cart = self::current();
        return CartItem::forCart((int) $cart['id']);
    }

    public static function count(): int
    {
        return array_sum(array_column(self::items(), 'quantity'));
    }

    /**
     * Like count(), but never creates a cart row for a visitor who
     * doesn't have one yet — safe to call on every page view (e.g. a
     * header badge) without littering the database with empty carts.
     */
    public static function peekCount(): int
    {
        Session::start();

        if (Auth::check()) {
            $cart = Cart::findByUserId((int) $_SESSION['user_id']);
        } elseif (!empty($_SESSION['cart_id'])) {
            $cart = self::guestCart();
        } else {
            $cart = null;
        }

        if ($cart === null) {
            return 0;
        }

        return array_sum(array_column(CartItem::forCart((int) $cart['id']), 'quantity'));
    }

    public static function changeItemQuantity(int $itemId, bool $increase): bool
    {
        $cart = self::current();
        return CartItem::changeQuantity($itemId, (int) $cart['id'], $increase);
    }

    public static function removeItem(int $cartItemId): void
    {
        $cart = self::current();
        CartItem::removeIfOwnedByCart($cartItemId, (int) $cart['id']);
    }

    public static function clear(): void
    {
        $cart = self::current();
        foreach (CartItem::forCart((int) $cart['id']) as $item) {
            CartItem::remove((int) $item['id']);
        }
    }

    private static function guestCart(): ?array
    {
        $cart = empty($_SESSION['cart_id']) ? null : Cart::findById((int) $_SESSION['cart_id']);
        return $cart !== null && $cart['user_id'] === null && $cart['session_id'] === session_id() ? $cart : null;
    }

    public static function mergeGuestCartIntoUser(int $userId): void
    {
        Session::start();

        $guestCart = self::guestCart();
        unset($_SESSION['cart_id']);
        if ($guestCart === null) {
            return;
        }

        $guestCartId = (int) $guestCart['id'];
        $userCart = Cart::findByUserId($userId);

        if ($userCart === null) {
            Cart::attachToUser($guestCartId, $userId);
            unset($_SESSION['cart_id']);
            return;
        }

        CartItem::reassignCart($guestCartId, (int) $userCart['id']);
        Cart::delete($guestCartId);
        unset($_SESSION['cart_id']);
    }
}
