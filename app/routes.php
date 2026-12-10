<?php

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Lang;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\StripeService;

/** @var App\Core\Router $router */

$router->setNotFoundHandler(function (Request $request) {
    $lang = Lang::languageFromPath($request->path()) ?? 'en';
    Lang::set($lang);
    $content = View::render('pages/404');

    return Response::html(View::render('layouts/base', [
        'title' => Lang::t('error404.title') . ' - The Grace Collections by D&G',
        'content' => $content,
    ]), 404);
});

// Registers a static page under its bare (English, legacy/default) path,
// plus explicit /en and /fr prefixed variants, so every page is reachable
// in both languages while older unprefixed links keep working.
$registerPage = function (string $path, string $view, array $titles, ?callable $extraData = null) use ($router) {
    $register = function (string $fullPath, string $lang, string $title) use ($router, $view, $extraData) {
        $router->get($fullPath, function (Request $request) use ($view, $lang, $title, $extraData) {
            Lang::set($lang);
            $data = $extraData !== null ? $extraData($request) : [];
            $content = View::render($view, $data);

            return Response::html(View::render('layouts/base', [
                'title' => $title . ' - The Grace Collections by D&G',
                'content' => $content,
            ]));
        });
    };

    $bare = $path === '' ? '/' : $path;
    $register($bare, 'en', $titles['en']);
    $register('/en' . $path, 'en', $titles['en']);
    $register('/fr' . $path, 'fr', $titles['fr']);
};

$registerPage('', 'pages/home', [
    'en' => 'Handcrafted Lifestyle Essentials',
    'fr' => 'Essentiels artisanaux pour une vie élégante',
]);

$registerPage('/boutique', 'pages/shop', [
    'en' => 'Shop',
    'fr' => 'Boutique',
]);

$registerPage('/produit', 'pages/product', [
    'en' => 'Traditional Handmade Trays',
    'fr' => 'Traditional Handmade Trays',
]);

$registerPage('/panier', 'pages/cart', [
    'en' => 'Cart',
    'fr' => 'Panier',
]);

$registerPage('/commande', 'pages/checkout', [
    'en' => 'Checkout',
    'fr' => 'Commande',
]);

$loginPageData = function (Request $request) {
    return [
        'returnTo' => $request->query('return_to', Lang::url('/compte')),
        'loginError' => null,
        'registerError' => null,
    ];
};

$registerPage('/compte/connexion', 'pages/login', [
    'en' => 'Login / Register',
    'fr' => 'Connexion / Inscription',
], $loginPageData);

$registerPage('/compte/inscription', 'pages/login', [
    'en' => 'Login / Register',
    'fr' => 'Connexion / Inscription',
], $loginPageData);

$registerLoginPost = function (string $fullPath, string $lang) use ($router) {
    $router->post($fullPath, function (Request $request) use ($lang) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $returnTo = $request->input('return_to');

        if (Auth::attempt((string) $request->input('email', ''), (string) $request->input('password', ''))) {
            return Response::redirect(Auth::safeRedirectTarget($returnTo, Lang::url('/compte')));
        }

        $content = View::render('pages/login', [
            'returnTo' => $returnTo ?? Lang::url('/compte'),
            'loginError' => Lang::t('auth.invalid_credentials'),
            'registerError' => null,
        ]);

        return Response::html(View::render('layouts/base', [
            'title' => 'Login / Register - The Grace Collections by D&G',
            'content' => $content,
        ]));
    });
};

$registerLoginPost('/compte/connexion', 'en');
$registerLoginPost('/en/compte/connexion', 'en');
$registerLoginPost('/fr/compte/connexion', 'fr');

$registerRegisterPost = function (string $fullPath, string $lang) use ($router) {
    $router->post($fullPath, function (Request $request) use ($lang) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $returnTo = $request->input('return_to');
        $email = (string) $request->input('email', '');

        if (User::findByEmail($email) !== null) {
            $content = View::render('pages/login', [
                'returnTo' => $returnTo ?? Lang::url('/compte'),
                'loginError' => null,
                'registerError' => Lang::t('auth.email_already_used'),
            ]);

            return Response::html(View::render('layouts/base', [
                'title' => 'Login / Register - The Grace Collections by D&G',
                'content' => $content,
            ]));
        }

        $userId = User::create(
            $email,
            (string) $request->input('password', ''),
            (string) $request->input('first_name', ''),
            (string) $request->input('last_name', '')
        );
        Auth::loginAs($userId);

        return Response::redirect(Auth::safeRedirectTarget($returnTo, Lang::url('/compte')));
    });
};

$registerRegisterPost('/compte/inscription', 'en');
$registerRegisterPost('/en/compte/inscription', 'en');
$registerRegisterPost('/fr/compte/inscription', 'fr');

$registerPage('/compte/mot-de-passe-oublie', 'pages/forgot-password', [
    'en' => 'Forgot Password',
    'fr' => 'Mot de passe oublié',
]);

$registerPage('/compte', 'pages/account-dashboard', [
    'en' => 'My Account',
    'fr' => 'Mon compte',
]);

$registerPage('/compte/commandes', 'pages/account-orders', [
    'en' => 'My Orders',
    'fr' => 'Mes commandes',
]);

$registerPage('/compte/adresses', 'pages/account-addresses', [
    'en' => 'My Addresses',
    'fr' => 'Mes adresses',
]);

$registerPage('/compte/liste-envies', 'pages/account-wishlist', [
    'en' => 'My Wishlist',
    'fr' => 'Ma liste d\'envies',
]);

$registerPage('/compte/details', 'pages/account-details', [
    'en' => 'Account Details',
    'fr' => 'Détails du compte',
]);

$registerPage('/compte/telechargements', 'pages/account-downloads', [
    'en' => 'My Downloads',
    'fr' => 'Mes téléchargements',
]);

$registerPage('/blog', 'pages/blog', [
    'en' => 'Blog',
    'fr' => 'Blog',
]);

$registerPage('/blog/article', 'pages/blog-single', [
    'en' => 'Transform Your Home with Timeless Handmade Decor',
    'fr' => 'Transform Your Home with Timeless Handmade Decor',
]);

$registerPage('/a-propos', 'pages/about', [
    'en' => 'About Us',
    'fr' => 'À propos',
]);

$registerPage('/temoignages', 'pages/testimonials', [
    'en' => 'Testimonials',
    'fr' => 'Témoignages',
]);

$registerPage('/faq', 'pages/faqs', [
    'en' => 'FAQ',
    'fr' => 'FAQ',
]);

$registerPage('/contact', 'pages/contact', [
    'en' => 'Contact Us',
    'fr' => 'Contact',
]);

$registerPage('/cgv', 'pages/terms-conditions', [
    'en' => 'Terms & Conditions',
    'fr' => 'Conditions générales de vente',
]);

$registerPage('/confidentialite', 'pages/privacy-policy', [
    'en' => 'Privacy Policy',
    'fr' => 'Politique de confidentialité',
]);

$registerPage('/livraison', 'pages/delivery-policy', [
    'en' => 'Delivery Policy',
    'fr' => 'Politique de livraison',
]);

$registerPage('/retours', 'pages/refund-return', [
    'en' => 'Refund & Return Policy',
    'fr' => 'Politique de retours',
]);

$router->post('/webhooks/stripe', function (Request $request) {
    return StripeService::handleWebhook($request::rawBody(), $request->header('STRIPE-SIGNATURE') ?? '');
});

$registerConfirmation = function (string $fullPath, string $lang) use ($router) {
    $router->get($fullPath, function (Request $request) use ($lang) {
        Lang::set($lang);

        $orderId = $_SESSION['last_order_id'] ?? null;
        $order = $orderId !== null ? Order::find((int) $orderId) : null;

        if ($order === null) {
            return Response::notFound();
        }

        $items = array_map(function (array $item) {
            $product = Product::find((int) $item['product_id']);
            $item['product_name'] = $product['name'] ?? '';

            return $item;
        }, OrderItem::forOrder((int) $order['id']));

        $content = View::render('pages/order-confirmation', [
            'order' => $order,
            'items' => $items,
        ]);

        return Response::html(View::render('layouts/base', [
            'title' => 'Order Received - The Grace Collections by D&G',
            'content' => $content,
        ]));
    });
};

$registerConfirmation('/commande/confirmation', 'en');
$registerConfirmation('/en/commande/confirmation', 'en');
$registerConfirmation('/fr/commande/confirmation', 'fr');
