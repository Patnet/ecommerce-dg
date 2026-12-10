<?php

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Router;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Tests\TestCase;

class RoutesTest extends TestCase
{
    private function router(): Router
    {
        $router = new Router();
        require __DIR__ . '/../app/routes.php';

        return $router;
    }

    public function test_post_login_redirects_to_return_to_on_success(): void
    {
        User::create('grace@example.test', 'correct-password', 'Grace', 'D');
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/compte/connexion', [], [
            'email' => 'grace@example.test',
            'password' => 'correct-password',
            'return_to' => '/commande',
            'csrf_token' => $token,
        ]));

        $this->assertSame(302, $response->status());
        $this->assertSame('/commande', $response->header('Location'));
    }

    public function test_post_login_redirects_to_account_by_default(): void
    {
        User::create('grace2@example.test', 'correct-password', 'Grace', 'D');
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/compte/connexion', [], [
            'email' => 'grace2@example.test',
            'password' => 'correct-password',
            'csrf_token' => $token,
        ]));

        $this->assertSame(302, $response->status());
        $this->assertSame('/en/compte', $response->header('Location'));
    }

    public function test_post_login_rejects_open_redirect_return_to(): void
    {
        User::create('grace3@example.test', 'correct-password', 'Grace', 'D');
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/compte/connexion', [], [
            'email' => 'grace3@example.test',
            'password' => 'correct-password',
            'return_to' => '//evil.test',
            'csrf_token' => $token,
        ]));

        $this->assertSame(302, $response->status());
        $this->assertSame('/en/compte', $response->header('Location'));
    }

    public function test_post_login_fails_without_valid_csrf_token(): void
    {
        User::create('grace4@example.test', 'correct-password', 'Grace', 'D');
        Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/compte/connexion', [], [
            'email' => 'grace4@example.test',
            'password' => 'correct-password',
            'csrf_token' => 'wrong-token',
        ]));

        $this->assertSame(419, $response->status());
    }

    public function test_order_confirmation_page_shows_real_order_details(): void
    {
        $productId = $this->seedProduct(priceCents: 1500);
        $variantId = $this->seedVariant($productId);
        $cartId = \App\Models\Cart::createForSession('sess-' . uniqid());
        CartItem::create($cartId, $productId, $variantId, 2);
        $orderId = \App\Services\OrderService::createPendingOrder(\App\Models\Cart::findById($cartId));
        \App\Services\OrderService::markPaidAndDecrementStock($orderId);

        $_SESSION['last_order_id'] = $orderId;

        $response = $this->router()->dispatch(Request::fromArray('GET', '/commande/confirmation'));

        $this->assertSame(200, $response->status());
        $this->assertStringContainsString('COMMANDE #' . $orderId, $response->body());
        $this->assertStringContainsString('Traditional Handmade Trays', $response->body());
    }

    public function test_post_register_logs_in_and_redirects_to_return_to(): void
    {
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/compte/inscription', [], [
            'email' => 'new-user@example.test',
            'password' => 'new-password',
            'first_name' => 'Nouvelle',
            'last_name' => 'Cliente',
            'return_to' => '/commande',
            'csrf_token' => $token,
        ]));

        $this->assertSame(302, $response->status());
        $this->assertSame('/commande', $response->header('Location'));
        $this->assertNotNull(User::findByEmail('new-user@example.test'));
    }

    public function test_product_detail_page_renders_real_product(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');

        $response = $this->router()->dispatch(Request::fromArray('GET', '/produit/traditional-handmade-trays'));

        $this->assertSame(200, $response->status());
        $this->assertStringContainsString('Traditional Handmade Trays', $response->body());
    }

    public function test_product_detail_page_returns_404_for_unknown_slug(): void
    {
        $response = $this->router()->dispatch(Request::fromArray('GET', '/produit/does-not-exist'));

        $this->assertSame(404, $response->status());
    }

    public function test_product_detail_page_respects_language_prefix(): void
    {
        $this->seedProduct(null, 'traditional-handmade-trays');

        $response = $this->router()->dispatch(Request::fromArray('GET', '/fr/produit/traditional-handmade-trays'));

        $this->assertSame(200, $response->status());
        $this->assertStringContainsString('lang="fr"', $response->body());
    }

    public function test_bare_product_route_redirects_to_a_real_product(): void
    {
        $this->seedProduct(null, 'traditional-handmade-trays');

        $response = $this->router()->dispatch(Request::fromArray('GET', '/produit'));

        $this->assertSame(302, $response->status());
        $this->assertSame('/produit/traditional-handmade-trays', $response->header('Location'));
    }
}
