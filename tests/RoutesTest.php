<?php

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Router;
use App\Core\Auth;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\CartService;
use App\Services\HttpClientInterface;
use App\Services\HttpResponse;
use App\Services\MailService;
use App\Services\WhatsAppService;
use Tests\TestCase;

class RoutesTest extends TestCase
{
    private function router(): Router
    {
        $router = new Router();
        require __DIR__ . '/../app/routes.php';

        return $router;
    }

    public function test_checkout_prefills_full_name_from_account_when_no_address_saved_yet(): void
    {
        $user = User::create('prefill-checkout@example.test', 'correct-password', 'Amara', 'Okafor');
        $cart = Cart::createForUser($user);
        CartItem::create($cart, $this->seedProduct(), null, 1);
        $_SESSION['cart_id'] = $cart;
        Auth::loginAs($user);

        $router = $this->router();
        $response = $router->dispatch(Request::fromArray('GET', '/en/commande'));

        $this->assertSame(200, $response->status());
        $this->assertStringContainsString('value="Amara Okafor"', $response->body());
    }

    public function test_customer_cannot_read_another_customers_cart_or_address(): void
    {
        $owner = User::create('isolation-owner@example.test', 'correct-password', 'Grace', 'D');
        $visitor = User::create('isolation-visitor@example.test', 'correct-password', 'Other', 'Customer');
        $ownerCart = Cart::createForUser($owner);
        $item = CartItem::create($ownerCart, $this->seedProduct(), null, 2);
        \App\Models\Address::saveForUser($owner, 'shipping', [
            'full_name' => 'Grace D', 'line1' => 'Unique private test address', 'line2' => '',
            'city' => 'London', 'postcode' => 'SW1A 1AA', 'phone' => '',
        ]);

        $_SESSION['cart_id'] = $ownerCart;
        $this->assertSame(0, CartService::peekCount());
        Auth::loginAs($visitor);
        $router = $this->router();
        $response = $router->dispatch(Request::fromArray('GET', '/en/compte/adresses'));
        $this->assertSame(200, $response->status());
        $this->assertStringNotContainsString('Unique private test address', $response->body());
        CartService::removeItem($item);
        $this->assertFalse(CartService::changeItemQuantity($item, false));
        $this->assertSame(2, (int) CartItem::forCart($ownerCart)[0]['quantity']);
        $this->assertSame([], CartService::items());
    }

    public function test_public_form_rate_limit_is_shared_across_languages(): void
    {
        $previousIp = $_SERVER['REMOTE_ADDR'] ?? null;
        $_SERVER['REMOTE_ADDR'] = '192.0.2.109';
        try {
            $router = $this->router();
            $body = ['csrf_token' => Csrf::token(), 'email' => 'limit@example.test'];
            for ($i = 0; $i < 10; $i++) {
                $result = $router->dispatch(Request::fromArray('POST', '/en/newsletter/abonner', [], $body, ['X-Requested-With' => 'XMLHttpRequest']));
                $this->assertSame(200, $result->status());
            }
            $result = $router->dispatch(Request::fromArray('POST', '/fr/newsletter/abonner', [], $body, ['X-Requested-With' => 'XMLHttpRequest']));
            $this->assertSame(429, $result->status());
        } finally {
            if ($previousIp === null) {
                unset($_SERVER['REMOTE_ADDR']);
            } else {
                $_SERVER['REMOTE_ADDR'] = $previousIp;
            }
        }
    }

    public function test_guest_order_detail_redirects_to_login_in_the_selected_language(): void
    {
        $router = $this->router();
        $response = $router->dispatch(Request::fromArray('GET', '/fr/compte/commandes/42'));

        $this->assertSame(302, $response->status());
        $this->assertSame('/fr/compte/connexion?return_to=%2Ffr%2Fcompte%2Fcommandes%2F42', $response->header('Location'));

        $login = $router->dispatch(Request::fromArray('GET', '/en/compte/connexion', [
            'return_to' => '/fr/compte/commandes/42',
        ]));
        $this->assertStringContainsString('name="return_to" value="/en/compte/commandes/42"', $login->body());
    }

    public function test_account_orders_only_list_and_open_orders_owned_by_the_signed_in_user(): void
    {
        $owner = User::create('orders-owner@example.test', 'correct-password', 'Grace', 'D');
        $otherUser = User::create('orders-other@example.test', 'correct-password', 'Other', 'Customer');
        $ownCart = Cart::createForUser($owner);
        $ownOrder = Order::create($owner, $ownCart, 1720);
        $otherOrder = Order::create($otherUser, Cart::createForUser($otherUser), 2999);
        $guestOrder = Order::create(null, $ownCart, 1100, 'orders-owner@example.test');
        $product = $this->seedProduct();
        $variant = $this->seedVariant($product);
        OrderItem::create($ownOrder, $product, $variant, 2, 860);

        Auth::loginAs($owner);
        $router = $this->router();
        $list = $router->dispatch(Request::fromArray('GET', '/fr/compte/commandes'));
        $this->assertSame(200, $list->status());
        $this->assertStringContainsString('href="/fr/compte/commandes/' . $ownOrder . '"', $list->body());
        $this->assertStringContainsString('2 articles', $list->body());
        $this->assertStringNotContainsString('href="/fr/compte/commandes/' . $otherOrder . '"', $list->body());
        $this->assertStringNotContainsString('href="/fr/compte/commandes/' . $guestOrder . '"', $list->body());

        $details = $router->dispatch(Request::fromArray('GET', '/en/compte/commandes/' . $ownOrder));
        $this->assertSame(200, $details->status());
        $this->assertStringContainsString('Traditional Handmade Trays', $details->body());
        $this->assertStringContainsString('Walnut', $details->body());
        $this->assertStringContainsString('£17.20', $details->body());
        $this->assertStringContainsString('href="/en/compte/commandes"', $details->body());

        foreach ([$otherOrder, $guestOrder] as $privateOrder) {
            $this->assertSame(404, $router->dispatch(Request::fromArray('GET', '/fr/compte/commandes/' . $privateOrder))->status());
        }
        Auth::loginAs($otherUser);
        $_SESSION['last_order_id'] = $ownOrder;
        $this->assertSame(404, $router->dispatch(Request::fromArray('GET', '/en/commande/confirmation'))->status());

    }

    public function test_shop_ajax_login_keeps_an_existing_wishlist_item_when_resuming_save(): void
    {
        $email = 'shop-signin@example.test';
        $userId = User::create($email, 'correct-password', 'Grace', 'D');
        $productId = $this->seedProduct();
        Wishlist::add($userId, $productId);
        $token = Csrf::token();
        $headers = ['X-Requested-With' => 'XMLHttpRequest'];
        $router = $this->router();

        $failed = $router->dispatch(Request::fromArray('POST', '/fr/compte/connexion', [], [
            'csrf_token' => $token,
            'email' => $email,
            'password' => 'incorrect-password',
        ], $headers));
        $this->assertSame(401, $failed->status());
        $this->assertSame('Email ou mot de passe incorrect.', json_decode($failed->body(), true)['message']);
        $this->assertFalse(Auth::check());

        $login = $router->dispatch(Request::fromArray('POST', '/fr/compte/connexion', [], [
            'csrf_token' => $token,
            'email' => $email,
            'password' => 'correct-password',
        ], $headers));
        $this->assertSame(200, $login->status());
        $this->assertSame(['success' => true], json_decode($login->body(), true));

        $saved = $router->dispatch(Request::fromArray('POST', '/fr/compte/liste-envies/basculer', [], [
            'csrf_token' => $token,
            'product_id' => $productId,
            'wishlisted' => '1',
            'redirect' => '/fr/boutique?page=2',
        ]));
        $this->assertSame('/fr/boutique?page=2', $saved->header('Location'));
        $this->assertTrue(Wishlist::contains($userId, $productId));
        $this->assertSame(1, Wishlist::countForUser($userId));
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
        $this->assertSame(['type' => 'success', 'message' => 'Welcome back!'], Flash::consume());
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
        \App\Core\Database::connection()
            ->prepare('INSERT INTO product_images (product_id, url, sort_order) VALUES (?, ?, 0)')
            ->execute([$productId, '/assets/images/traditional-tray-1.jpg']);
        $cartId = \App\Models\Cart::createForSession('sess-' . uniqid());
        CartItem::create($cartId, $productId, $variantId, 2);
        $orderId = \App\Services\OrderService::createPendingOrder(\App\Models\Cart::findById($cartId));
        \App\Services\OrderService::markPaidAndDecrementStock($orderId);

        $_SESSION['last_order_id'] = $orderId;

        $response = $this->router()->dispatch(Request::fromArray('GET', '/fr/commande/confirmation'));

        $this->assertSame(200, $response->status());
        $this->assertStringContainsString('COMMANDE #' . $orderId, $response->body());
        $this->assertStringContainsString('Traditional Handmade Trays', $response->body());
        $this->assertStringContainsString('/assets/images/traditional-tray-1.jpg', $response->body());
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
        $this->assertSame(['type' => 'success', 'message' => 'Account created — welcome!'], Flash::consume());
    }

    public function test_shop_registration_returns_json_and_signs_in_the_new_customer(): void
    {
        $email = 'shop-register@example.test';
        MailService::setFactoryForTests(function () {
            $http = $this->createMock(HttpClientInterface::class);
            $http->method('post')->willReturn(new HttpResponse(201));
            return new MailService($http);
        });

        try {
            $router = $this->router();
            $form = [
                'email' => $email,
                'password' => 'new-password',
                'first_name' => 'Nouvelle',
                'last_name' => 'Cliente',
                'csrf_token' => Csrf::token(),
            ];
            $headers = ['X-Requested-With' => 'XMLHttpRequest'];
            $response = $router->dispatch(Request::fromArray('POST', '/fr/compte/inscription', [], $form, $headers));
            $this->assertSame(201, $response->status());
            $this->assertSame(['success' => true], json_decode($response->body(), true));
            $this->assertSame($email, Auth::user()['email']);

            $duplicate = $router->dispatch(Request::fromArray('POST', '/fr/compte/inscription', [], $form, $headers));
            $this->assertSame(409, $duplicate->status());
            $this->assertSame('Un compte existe déjà avec cet email.', json_decode($duplicate->body(), true)['message']);
        } finally {
            MailService::setFactoryForTests(null);
        }
    }

    public function test_post_register_sends_a_welcome_email(): void
    {
        $token = Csrf::token();
        $sentTo = [];

        MailService::setFactoryForTests(function () use (&$sentTo) {
            $http = $this->createMock(HttpClientInterface::class);
            $http->method('post')->willReturnCallback(function ($url, $body) use (&$sentTo) {
                $sentTo[] = $body;
                return new HttpResponse(201);
            });
            return new MailService($http);
        });

        try {
            $this->router()->dispatch(Request::fromArray('POST', '/compte/inscription', [], [
                'email' => 'welcome-user@example.test',
                'password' => 'new-password',
                'first_name' => 'Nouvelle',
                'last_name' => 'Cliente',
                'csrf_token' => $token,
            ]));
        } finally {
            MailService::setFactoryForTests(null);
        }

        $this->assertCount(1, $sentTo);
        $this->assertSame('welcome-user@example.test', $sentTo[0]['to'][0]['email']);
        $this->assertStringContainsString('Nouvelle', $sentTo[0]['htmlContent']);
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

    public function test_wishlist_page_redirects_guests_to_login_with_return_to(): void
    {
        $response = $this->router()->dispatch(Request::fromArray('GET', '/compte/liste-envies'));

        $this->assertSame(302, $response->status());
        $this->assertStringContainsString('/compte/connexion?return_to=', $response->header('Location'));
    }

    public function test_wishlist_page_lists_the_logged_in_users_products(): void
    {
        $userId = User::create('wishpage@example.test', 'pw', 'W', 'L');
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        Wishlist::add($userId, $productId);
        Auth::loginAs($userId);

        $response = $this->router()->dispatch(Request::fromArray('GET', '/compte/liste-envies'));

        $this->assertSame(200, $response->status());
        $this->assertStringContainsString('Traditional Handmade Trays', $response->body());
    }

    public function test_wishlist_toggle_requires_login(): void
    {
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/compte/liste-envies/basculer', [], [
            'product_id' => '1',
            'redirect' => '/produit/traditional-handmade-trays',
            'csrf_token' => $token,
        ]));

        $this->assertSame(302, $response->status());
        $this->assertStringContainsString('/compte/connexion?return_to=', $response->header('Location'));
    }

    public function test_wishlist_toggle_returns_requires_auth_json_for_ajax_guests(): void
    {
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/compte/liste-envies/basculer', [], [
            'product_id' => '1',
            'redirect' => '/produit/traditional-handmade-trays',
            'csrf_token' => $token,
        ], ['X-Requested-With' => 'XMLHttpRequest']));

        $this->assertSame(200, $response->status());
        $data = json_decode($response->body(), true);
        $this->assertTrue($data['requiresAuth']);
        $this->assertStringContainsString('/compte/connexion?return_to=', $data['redirectUrl']);
    }

    public function test_wishlist_toggle_returns_json_with_new_state_for_ajax_requests(): void
    {
        $userId = User::create('wishtoggleajax@example.test', 'pw', 'W', 'L');
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        Auth::loginAs($userId);
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/compte/liste-envies/basculer', [], [
            'product_id' => (string) $productId,
            'csrf_token' => $token,
        ], ['X-Requested-With' => 'XMLHttpRequest']));

        $this->assertSame(200, $response->status());
        $data = json_decode($response->body(), true);
        $this->assertTrue($data['success']);
        $this->assertTrue($data['wishlisted']);
        $this->assertSame(1, $data['wishlistCount']);
        $this->assertSame($productId, $data['productId']);
    }

    public function test_whatsapp_share_requires_international_phone(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        $token = Csrf::token();

        WhatsAppService::setFactoryForTests(function () {
            putenv('ULTRAMSG_INSTANCE_ID=instance123');
            putenv('ULTRAMSG_TOKEN=tok123');
            return new WhatsAppService();
        });

        try {
            $response = $this->router()->dispatch(Request::fromArray('POST', '/produit/whatsapp', [], [
                'csrf_token' => $token,
                'product_id' => (string) $productId,
                'phone' => '',
            ]));
        } finally {
            WhatsAppService::setFactoryForTests(null);
            putenv('ULTRAMSG_INSTANCE_ID');
            putenv('ULTRAMSG_TOKEN');
        }

        $this->assertSame(422, $response->status());
        $this->assertFalse(json_decode($response->body(), true)['success']);
    }

    public function test_whatsapp_share_sends_via_whatsapp_service_when_configured(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        $token = Csrf::token();
        $sentTo = [];

        WhatsAppService::setFactoryForTests(function () use (&$sentTo) {
            $http = $this->createMock(HttpClientInterface::class);
            $http->method('postForm')->willReturnCallback(function ($url, $body) use (&$sentTo) {
                $sentTo[] = $body;
                return new HttpResponse(200);
            });
            putenv('ULTRAMSG_INSTANCE_ID=instance123');
            putenv('ULTRAMSG_TOKEN=tok123');
            return new WhatsAppService($http);
        });

        try {
            $response = $this->router()->dispatch(Request::fromArray('POST', '/produit/whatsapp', [], [
                'csrf_token' => $token,
                'product_id' => (string) $productId,
                'phone' => '+447466548996',
            ]));
        } finally {
            WhatsAppService::setFactoryForTests(null);
            putenv('ULTRAMSG_INSTANCE_ID');
            putenv('ULTRAMSG_TOKEN');
        }

        $this->assertSame(200, $response->status());
        $data = json_decode($response->body(), true);
        $this->assertTrue($data['success']);
        $this->assertArrayNotHasKey('fallbackLink', $data);
        $this->assertCount(1, $sentTo);
        $this->assertSame('447466548996', $sentTo[0]['to']);
        $this->assertStringContainsString('/en/produit/traditional-handmade-trays', $sentTo[0]['body']);
    }

    public function test_whatsapp_share_uses_direct_link_instead_of_posting_when_not_configured(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/produit/whatsapp', [], [
            'csrf_token' => $token,
            'product_id' => (string) $productId,
            'phone' => '+447466548996',
        ]));

        $this->assertSame(503, $response->status());
        $this->assertFalse(json_decode($response->body(), true)['success']);
    }

    public function test_shop_page_lists_real_products(): void
    {
        $this->seedProduct(null, 'traditional-handmade-trays');

        $response = $this->router()->dispatch(Request::fromArray('GET', '/boutique'));

        $this->assertSame(200, $response->status());
        $this->assertStringContainsString('Traditional Handmade Trays', $response->body());
    }

    public function test_shop_page_filters_by_category(): void
    {
        $categoryId = $this->seedCategory('Kitchen', 'cuisine-table');
        $this->seedProduct($categoryId, 'in-category');
        $this->seedProduct($this->seedCategory('Other', 'other'), 'other-category');

        $response = $this->router()->dispatch(Request::fromArray('GET', '/boutique', ['categorie' => 'cuisine-table']));

        $this->assertStringContainsString('in-category', $response->body());
        $this->assertStringNotContainsString('other-category', $response->body());
    }

    public function test_shop_page_paginates_results(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $this->seedProduct(null, "product-{$i}");
        }

        $pageOne = $this->router()->dispatch(Request::fromArray('GET', '/boutique'));
        $pageTwo = $this->router()->dispatch(Request::fromArray('GET', '/boutique', ['page' => '2']));

        $this->assertStringContainsString('product-10', $pageOne->body());
        $this->assertStringNotContainsString('>product-1<', $pageOne->body());
        $this->assertStringContainsString('page=2', $pageOne->body());
    }

    public function test_shop_fragment_lists_real_products(): void
    {
        $this->seedProduct(null, 'traditional-handmade-trays');

        $response = $this->router()->dispatch(Request::fromArray('GET', '/boutique/resultats'));

        $this->assertSame(200, $response->status());
        $this->assertStringContainsString('product-item-list-box', $response->body());
        $this->assertStringContainsString('Traditional Handmade Trays', $response->body());
        $this->assertStringNotContainsString('page-header', $response->body());
        $this->assertStringNotContainsString('<html', $response->body());
    }

    public function test_shop_fragment_filters_by_category(): void
    {
        $categoryId = $this->seedCategory('Kitchen', 'cuisine-table');
        $this->seedProduct($categoryId, 'in-category');
        $this->seedProduct($this->seedCategory('Other', 'other'), 'other-category');

        $response = $this->router()->dispatch(Request::fromArray('GET', '/boutique/resultats', ['categorie' => 'cuisine-table']));

        $this->assertSame(200, $response->status());
        $this->assertStringContainsString('in-category', $response->body());
        $this->assertStringNotContainsString('other-category', $response->body());
    }

    public function test_shop_fragment_paginates_results(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $this->seedProduct(null, "product-{$i}");
        }

        $pageOne = $this->router()->dispatch(Request::fromArray('GET', '/boutique/resultats'));

        $this->assertStringContainsString('product-10', $pageOne->body());
        $this->assertStringNotContainsString('>product-1<', $pageOne->body());
        $this->assertStringContainsString('page=2', $pageOne->body());
    }

    public function test_wishlist_toggle_adds_then_removes_the_product(): void
    {
        $userId = User::create('wishtoggle@example.test', 'pw', 'W', 'L');
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        Auth::loginAs($userId);
        $token = Csrf::token();

        $addResponse = $this->router()->dispatch(Request::fromArray('POST', '/compte/liste-envies/basculer', [], [
            'product_id' => (string) $productId,
            'redirect' => '/produit/traditional-handmade-trays',
            'csrf_token' => $token,
        ]));
        $this->assertSame(302, $addResponse->status());
        $this->assertSame('/produit/traditional-handmade-trays', $addResponse->header('Location'));
        $this->assertTrue(Wishlist::contains($userId, $productId));
        $this->assertSame(['type' => 'success', 'message' => 'Added to your wishlist.'], Flash::consume());

        $removeResponse = $this->router()->dispatch(Request::fromArray('POST', '/compte/liste-envies/basculer', [], [
            'product_id' => (string) $productId,
            'redirect' => '/produit/traditional-handmade-trays',
            'csrf_token' => $token,
        ]));
        $this->assertSame(302, $removeResponse->status());
        $this->assertFalse(Wishlist::contains($userId, $productId));
        $this->assertSame(['type' => 'success', 'message' => 'Removed from your wishlist.'], Flash::consume());
    }

    public function test_add_to_cart_adds_a_simple_product_and_redirects_to_cart(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/panier/ajouter', [], [
            'product_id' => (string) $productId,
            'qty' => '2',
            'csrf_token' => $token,
        ]));

        $this->assertSame(302, $response->status());
        $this->assertSame('/en/panier', $response->header('Location'));
        $items = CartService::items();
        $this->assertCount(1, $items);
        $this->assertSame(2, $items[0]['quantity']);
        $this->assertSame(['type' => 'success', 'message' => 'Added to your cart.'], Flash::consume());
    }

    public function test_add_to_cart_respects_the_chosen_variant(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        $variantId = $this->seedVariant($productId, stockQty: 5);
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/panier/ajouter', [], [
            'product_id' => (string) $productId,
            'variant_id' => (string) $variantId,
            'qty' => '1',
            'csrf_token' => $token,
        ]));

        $this->assertSame(302, $response->status());
        $items = CartService::items();
        $this->assertCount(1, $items);
        $this->assertSame($variantId, (int) $items[0]['variant_id']);
    }

    public function test_add_to_cart_redirects_with_error_when_variant_required_but_missing(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        $this->seedVariant($productId, stockQty: 5);
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/panier/ajouter', [], [
            'product_id' => (string) $productId,
            'qty' => '1',
            'redirect' => '/produit/traditional-handmade-trays',
            'csrf_token' => $token,
        ]));

        $this->assertSame(302, $response->status());
        $this->assertSame('/produit/traditional-handmade-trays', $response->header('Location'));
        $this->assertCount(0, CartService::items());
        $this->assertSame(
            ['type' => 'error', 'message' => 'Please choose an option before adding this product to your cart.'],
            Flash::consume()
        );
    }

    public function test_add_to_cart_requires_csrf_token(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/panier/ajouter', [], [
            'product_id' => (string) $productId,
            'qty' => '1',
            'csrf_token' => 'wrong-token',
        ]));

        $this->assertSame(419, $response->status());
    }

    public function test_add_to_cart_returns_json_with_cart_count_for_ajax_requests(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/panier/ajouter', [], [
            'product_id' => (string) $productId,
            'qty' => '2',
            'csrf_token' => $token,
        ], ['X-Requested-With' => 'XMLHttpRequest']));

        $this->assertSame(200, $response->status());
        $data = json_decode($response->body(), true);
        $this->assertTrue($data['success']);
        $this->assertSame(2, $data['cartCount']);
    }

    public function test_cart_page_shows_the_real_cart_contents(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays', 1500);
        CartService::addItem($productId, null, 2);

        $response = $this->router()->dispatch(Request::fromArray('GET', '/en/panier'));

        $this->assertSame(200, $response->status());
        $this->assertStringContainsString('Traditional Handmade Trays', $response->body());
        $this->assertStringContainsString('£30.00', $response->body());
    }

    public function test_cart_page_shows_empty_state_when_cart_has_no_items(): void
    {
        $response = $this->router()->dispatch(Request::fromArray('GET', '/en/panier'));

        $this->assertSame(200, $response->status());
        $this->assertStringContainsString('cart-empty', $response->body());
    }

    public function test_cart_quantity_updates_only_its_own_line_within_available_stock(): void
    {
        $product = $this->seedProduct();
        $variant = $this->seedVariant($product, 2);
        $cart = CartService::current();
        $item = CartItem::create((int) $cart['id'], $product, $variant, 1);
        $otherCart = Cart::createForSession('another-cart');
        $otherItem = CartItem::create($otherCart, $product, $variant, 1);
        $token = Csrf::token();
        $router = $this->router();
        $send = fn (int $id, string $change) => $router->dispatch(Request::fromArray(
            'POST',
            '/fr/panier/quantite',
            [],
            ['csrf_token' => $token, 'item_id' => $id, 'change' => $change],
            ['X-Requested-With' => 'XMLHttpRequest']
        ));

        $increase = $send($item, 'increase');
        $this->assertSame(200, $increase->status());
        $this->assertSame(2, json_decode($increase->body(), true)['cartCount']);
        $this->assertSame(422, $send($item, 'increase')->status());
        $this->assertSame(422, $send($otherItem, 'increase')->status());
        $this->assertSame(1, (int) CartItem::forCart($otherCart)[0]['quantity']);

        $decrease = $send($item, 'decrease');
        $this->assertSame(200, $decrease->status());
        $this->assertSame(1, json_decode($decrease->body(), true)['cartCount']);
        $this->assertSame(422, $send($item, 'decrease')->status());
    }

    public function test_post_cart_remove_removes_the_line_and_redirects_to_cart(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        CartService::addItem($productId, null, 1);
        $itemId = (int) CartService::items()[0]['id'];
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/panier/retirer', [], [
            'csrf_token' => $token,
            'item_id' => (string) $itemId,
        ]));

        $this->assertSame(302, $response->status());
        $this->assertSame('/en/panier', $response->header('Location'));
        $this->assertCount(0, CartService::items());
        $this->assertSame(['type' => 'success', 'message' => 'Item removed from your cart.'], Flash::consume());
    }

    public function test_post_cart_remove_returns_json_with_updated_cart_html_for_ajax_requests(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        CartService::addItem($productId, null, 1);
        $itemId = (int) CartService::items()[0]['id'];
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/panier/retirer', [], [
            'csrf_token' => $token,
            'item_id' => (string) $itemId,
        ], ['X-Requested-With' => 'XMLHttpRequest']));

        $this->assertSame(200, $response->status());
        $data = json_decode($response->body(), true);
        $this->assertTrue($data['success']);
        $this->assertSame(0, $data['cartCount']);
        $this->assertStringContainsString('cart-empty', $data['cartHtml']);
    }

    public function test_post_cart_remove_requires_csrf_token(): void
    {
        $response = $this->router()->dispatch(Request::fromArray('POST', '/panier/retirer', [], [
            'csrf_token' => 'wrong-token',
            'item_id' => '1',
        ]));

        $this->assertSame(419, $response->status());
    }

    public function test_post_cart_clear_empties_the_cart_and_redirects_to_cart(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        CartService::addItem($productId, null, 1);
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/panier/vider', [], [
            'csrf_token' => $token,
        ]));

        $this->assertSame(302, $response->status());
        $this->assertSame('/en/panier', $response->header('Location'));
        $this->assertCount(0, CartService::items());
    }

    public function test_post_cart_clear_returns_json_for_ajax_requests(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        CartService::addItem($productId, null, 1);
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/panier/vider', [], [
            'csrf_token' => $token,
        ], ['X-Requested-With' => 'XMLHttpRequest']));

        $this->assertSame(200, $response->status());
        $data = json_decode($response->body(), true);
        $this->assertTrue($data['success']);
        $this->assertSame(0, $data['cartCount']);
        $this->assertStringContainsString('cart-empty', $data['cartHtml']);
    }

    public function test_submit_review_creates_a_pending_review_and_redirects_to_product(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/produit/traditional-handmade-trays/avis', [], [
            'name' => 'Grace Customer',
            'rating' => '4',
            'review' => 'Lovely tray, exactly as pictured.',
            'csrf_token' => $token,
        ]));

        $this->assertSame(302, $response->status());
        $this->assertSame('/en/produit/traditional-handmade-trays', $response->header('Location'));

        $pdo = \App\Core\Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM reviews WHERE product_id = :id');
        $stmt->execute(['id' => $productId]);
        $review = $stmt->fetch();

        $this->assertNotFalse($review);
        $this->assertSame('pending', $review['status']);
        $this->assertSame('Grace Customer', $review['author_name']);
        $this->assertSame(4, (int) $review['rating']);
        $this->assertCount(0, Review::approvedForProduct($productId));
        $this->assertSame(
            ['type' => 'success', 'message' => 'Thank you — your review has been submitted and is awaiting approval.'],
            Flash::consume()
        );
    }

    public function test_submit_review_rejects_missing_fields_without_creating_a_row(): void
    {
        $productId = $this->seedProduct(null, 'traditional-handmade-trays');
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/produit/traditional-handmade-trays/avis', [], [
            'name' => '',
            'rating' => '4',
            'review' => 'Lovely tray.',
            'csrf_token' => $token,
        ]));

        $this->assertSame(302, $response->status());
        $this->assertSame('/en/produit/traditional-handmade-trays', $response->header('Location'));

        $pdo = \App\Core\Database::connection();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM reviews WHERE product_id = :id');
        $stmt->execute(['id' => $productId]);
        $this->assertSame(0, (int) $stmt->fetchColumn());
        $this->assertSame(
            ['type' => 'error', 'message' => 'Please fill in your name, your review and a rating before submitting.'],
            Flash::consume()
        );
    }

    public function test_submit_review_returns_json_for_ajax_requests(): void
    {
        $this->seedProduct(null, 'traditional-handmade-trays');
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/produit/traditional-handmade-trays/avis', [], [
            'name' => 'Jane',
            'rating' => '5',
            'review' => 'Lovely tray.',
            'csrf_token' => $token,
        ], ['X-Requested-With' => 'XMLHttpRequest']));

        $this->assertSame(200, $response->status());
        $data = json_decode($response->body(), true);
        $this->assertTrue($data['success']);
    }

    public function test_submit_review_rejects_missing_fields_via_ajax(): void
    {
        $this->seedProduct(null, 'traditional-handmade-trays');
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/produit/traditional-handmade-trays/avis', [], [
            'name' => '',
            'rating' => '4',
            'review' => 'Lovely tray.',
            'csrf_token' => $token,
        ], ['X-Requested-With' => 'XMLHttpRequest']));

        $this->assertSame(422, $response->status());
        $data = json_decode($response->body(), true);
        $this->assertFalse($data['success']);
    }

    public function test_submit_review_requires_csrf_token(): void
    {
        $this->seedProduct(null, 'traditional-handmade-trays');
        Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/produit/traditional-handmade-trays/avis', [], [
            'name' => 'Grace Customer',
            'rating' => '4',
            'review' => 'Lovely tray.',
            'csrf_token' => 'wrong-token',
        ]));

        $this->assertSame(419, $response->status());
    }

    public function test_logout_logs_the_user_out_and_redirects_home(): void
    {
        $userId = User::create('logout-test@example.test', 'pw', 'L', 'T');
        Auth::loginAs($userId);
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/compte/deconnexion', [], [
            'csrf_token' => $token,
        ]));

        $this->assertSame(302, $response->status());
        $this->assertSame('/en', $response->header('Location'));
        $this->assertFalse(Auth::check());
        $this->assertSame(['type' => 'success', 'message' => 'You have been logged out.'], Flash::consume());
    }

    public function test_post_contact_sends_the_message_via_mail_service_and_returns_success(): void
    {
        $token = Csrf::token();
        $sent = [];

        MailService::setFactoryForTests(function () use (&$sent) {
            $http = $this->createMock(HttpClientInterface::class);
            $http->method('post')->willReturnCallback(function ($url, $body) use (&$sent) {
                $sent[] = $body;
                return new HttpResponse(201);
            });
            return new MailService($http);
        });

        try {
            $response = $this->router()->dispatch(Request::fromArray('POST', '/contact', [], [
                'csrf_token' => $token,
                'fname' => 'Jane',
                'lname' => 'Doe',
                'email' => 'jane@example.test',
                'message' => 'Hello there',
            ]));
        } finally {
            MailService::setFactoryForTests(null);
        }

        $this->assertSame(200, $response->status());
        $this->assertSame('success', $response->body());
        $this->assertCount(1, $sent);
        $this->assertSame('jane@example.test', $sent[0]['replyTo']['email']);
    }

    public function test_post_contact_rejects_missing_fields_without_sending_an_email(): void
    {
        $token = Csrf::token();
        $sent = [];

        MailService::setFactoryForTests(function () use (&$sent) {
            $http = $this->createMock(HttpClientInterface::class);
            $http->method('post')->willReturnCallback(function ($url, $body) use (&$sent) {
                $sent[] = $body;
                return new HttpResponse(201);
            });
            return new MailService($http);
        });

        try {
            $response = $this->router()->dispatch(Request::fromArray('POST', '/contact', [], [
                'csrf_token' => $token,
                'fname' => 'Jane',
                'lname' => '',
                'email' => 'jane@example.test',
                'phone' => '07000000000',
                'message' => 'Hello there',
            ]));
        } finally {
            MailService::setFactoryForTests(null);
        }

        $this->assertSame(200, $response->status());
        $this->assertSame('Enter your first name, last name, a valid email address and a message.', $response->body());
        $this->assertCount(0, $sent);
    }

    public function test_post_contact_reports_failure_when_brevo_send_fails(): void
    {
        $token = Csrf::token();

        MailService::setFactoryForTests(function () {
            $http = $this->createMock(HttpClientInterface::class);
            $http->method('post')->willReturn(new HttpResponse(500));
            return new MailService($http);
        });

        try {
            $response = $this->router()->dispatch(Request::fromArray('POST', '/contact', [], [
                'csrf_token' => $token,
                'fname' => 'Jane',
                'lname' => 'Doe',
                'email' => 'jane@example.test',
                'phone' => '07000000000',
                'message' => 'Hello there',
            ]));
        } finally {
            MailService::setFactoryForTests(null);
        }

        $this->assertSame(200, $response->status());
        $this->assertNotSame('success', $response->body());
    }

    public function test_post_contact_requires_a_valid_csrf_token(): void
    {
        $response = $this->router()->dispatch(Request::fromArray('POST', '/contact', [], [
            'csrf_token' => 'invalid',
            'fname' => 'Jane',
            'lname' => 'Doe',
            'email' => 'jane@example.test',
            'phone' => '07000000000',
            'message' => 'Hello there',
        ]));

        $this->assertSame(419, $response->status());
    }

    public function test_sitemap_lists_static_pages_products_and_categories_in_both_languages(): void
    {
        $categoryId = $this->seedCategory('Kitchen', 'kitchen');
        $this->seedProduct($categoryId, 'traditional-tray');
        $this->seedBlogPost('test-post');

        $response = $this->router()->dispatch(Request::fromArray('GET', '/sitemap.xml'));

        $this->assertSame(200, $response->status());
        $body = $response->body();
        $this->assertStringContainsString('<urlset', $body);
        $baseUrl = config('app.url');
        foreach (['en', 'fr'] as $lang) {
            foreach (['', '/boutique', '/produit/traditional-tray', '/boutique?categorie=kitchen'] as $path) {
                $this->assertStringContainsString("<loc>$baseUrl/$lang$path</loc>", $body);
            }
        }
        $this->assertStringContainsString('hreflang="fr" href="' . $baseUrl . '/fr/produit/traditional-tray"', $body);
        $this->assertStringNotContainsString('/blog/article/test-post', $body);
    }

    public function test_post_newsletter_subscribe_returns_json_for_ajax_requests(): void
    {
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/newsletter/abonner', [], [
            'csrf_token' => $token,
            'email' => 'grace@example.test',
        ], ['X-Requested-With' => 'XMLHttpRequest']));

        $this->assertSame(200, $response->status());
        $data = json_decode($response->body(), true);
        $this->assertTrue($data['success']);
        $this->assertSame('Thanks for subscribing!', $data['message']);

        $pdo = \App\Core\Database::connection();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM newsletter_subscribers')->fetchColumn();
        $this->assertSame(1, $count);
    }

    public function test_post_newsletter_subscribe_rejects_an_invalid_email_via_ajax(): void
    {
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/newsletter/abonner', [], [
            'csrf_token' => $token,
            'email' => 'not-an-email',
        ], ['X-Requested-With' => 'XMLHttpRequest']));

        $this->assertSame(422, $response->status());
        $data = json_decode($response->body(), true);
        $this->assertFalse($data['success']);
    }

    public function test_post_newsletter_subscribe_redirects_for_non_ajax_requests(): void
    {
        $token = Csrf::token();

        $response = $this->router()->dispatch(Request::fromArray('POST', '/newsletter/abonner', [], [
            'csrf_token' => $token,
            'email' => 'grace2@example.test',
        ]));

        $this->assertSame(302, $response->status());
    }

    public function test_post_newsletter_subscribe_requires_a_valid_csrf_token(): void
    {
        $response = $this->router()->dispatch(Request::fromArray('POST', '/newsletter/abonner', [], [
            'csrf_token' => 'invalid',
            'email' => 'grace@example.test',
        ], ['X-Requested-With' => 'XMLHttpRequest']));

        $this->assertSame(419, $response->status());
    }

    public function test_ebay_oauth_start_rejects_missing_or_wrong_setup_key(): void
    {
        putenv('EBAY_OAUTH_SETUP_KEY=correct-key');
        try {
            $router = $this->router();

            $this->assertSame(403, $router->dispatch(Request::fromArray('GET', '/_ebay-oauth/start'))->status());
            $this->assertSame(403, $router->dispatch(Request::fromArray('GET', '/_ebay-oauth/start', ['key' => 'wrong']))->status());
        } finally {
            putenv('EBAY_OAUTH_SETUP_KEY');
        }
    }

    public function test_ebay_oauth_start_redirects_to_ebay_with_the_right_key(): void
    {
        putenv('EBAY_OAUTH_SETUP_KEY=correct-key');
        putenv('EBAY_APP_ID=my-app-id');
        try {
            $response = $this->router()->dispatch(Request::fromArray('GET', '/_ebay-oauth/start', ['key' => 'correct-key']));

            $this->assertSame(302, $response->status());
        } finally {
            putenv('EBAY_OAUTH_SETUP_KEY');
            putenv('EBAY_APP_ID');
        }
    }

    public function test_ebay_oauth_callback_rejects_missing_or_wrong_setup_key(): void
    {
        putenv('EBAY_OAUTH_SETUP_KEY=correct-key');
        try {
            $this->assertSame(403, $this->router()->dispatch(Request::fromArray('GET', '/_ebay-oauth/callback'))->status());
        } finally {
            putenv('EBAY_OAUTH_SETUP_KEY');
        }
    }

    public function test_ebay_oauth_callback_saves_credentials_without_disclosing_them(): void
    {
        putenv('EBAY_APP_ID=demo-'.bin2hex(random_bytes(12)));
        parse_str(parse_url(\App\Services\EbayTokens::begin(), PHP_URL_QUERY), $params);
        \App\Services\EbayOAuth::setFactoryForTests(function () {
            $fake = $this->createMock(HttpClientInterface::class);
            $fake->method('postForm')->willReturn(new HttpResponse(200, json_encode([
                'access_token' => 'v^1.1#the-token',
                'expires_in' => 7200,
                'refresh_token' => 'fake-refresh',
            ])));

            return new \App\Services\EbayOAuth($fake);
        });

        try {
            $response = $this->router()->dispatch(Request::fromArray('GET', '/_ebay-oauth/callback', [
                'state' => $params['state'],
                'code' => 'some-code',
            ]));

            $this->assertSame(200, $response->status());
            $this->assertStringNotContainsString('v^1.1#the-token', $response->body());
            $this->assertStringNotContainsString('fake-refresh', $response->body());
            $this->assertSame('v^1.1#the-token', \App\Services\EbayTokens::access());
            $this->assertFalse(\App\Services\EbayTokens::consumeState($params['state']));
        } finally {
            putenv('EBAY_APP_ID');
            \App\Services\EbayOAuth::setFactoryForTests(null);
        }
    }
}
