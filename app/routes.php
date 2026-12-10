<?php

use App\Core\Auth;
use App\Core\Csrf;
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
    $content = View::render('pages/404');

    return Response::html(View::render('layouts/base', [
        'title' => 'Page non trouvée - The Grace Collections by D&G',
        'content' => $content,
    ]), 404);
});

$router->get('/', function (Request $request) {
    $content = View::render('pages/home');

    return Response::html(View::render('layouts/base', [
        'title' => 'The Grace Collections by D&G - Créations artisanales',
        'content' => $content,
    ]));
});

$router->get('/boutique', function (Request $request) {
    $content = View::render('pages/shop');

    return Response::html(View::render('layouts/base', [
        'title' => 'Boutique - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/produit', function (Request $request) {
    $content = View::render('pages/product');

    return Response::html(View::render('layouts/base', [
        'title' => 'Traditional Handmade Trays - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/panier', function (Request $request) {
    $content = View::render('pages/cart');

    return Response::html(View::render('layouts/base', [
        'title' => 'Panier - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/commande', function (Request $request) {
    $content = View::render('pages/checkout');

    return Response::html(View::render('layouts/base', [
        'title' => 'Commande - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/compte/connexion', function (Request $request) {
    $content = View::render('pages/login', [
        'returnTo' => $request->query('return_to', '/compte'),
        'loginError' => null,
        'registerError' => null,
    ]);

    return Response::html(View::render('layouts/base', [
        'title' => 'Connexion / Inscription - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/compte/inscription', function (Request $request) {
    $content = View::render('pages/login', [
        'returnTo' => $request->query('return_to', '/compte'),
        'loginError' => null,
        'registerError' => null,
    ]);

    return Response::html(View::render('layouts/base', [
        'title' => 'Connexion / Inscription - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->post('/compte/connexion', function (Request $request) {
    if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
        return Response::html('', 419);
    }

    $returnTo = $request->input('return_to');

    if (Auth::attempt((string) $request->input('email', ''), (string) $request->input('password', ''))) {
        return Response::redirect(Auth::safeRedirectTarget($returnTo));
    }

    $content = View::render('pages/login', [
        'returnTo' => $returnTo ?? '/compte',
        'loginError' => 'Email ou mot de passe incorrect.',
        'registerError' => null,
    ]);

    return Response::html(View::render('layouts/base', [
        'title' => 'Connexion / Inscription - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->post('/compte/inscription', function (Request $request) {
    if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
        return Response::html('', 419);
    }

    $returnTo = $request->input('return_to');
    $email = (string) $request->input('email', '');

    if (User::findByEmail($email) !== null) {
        $content = View::render('pages/login', [
            'returnTo' => $returnTo ?? '/compte',
            'loginError' => null,
            'registerError' => 'Un compte existe déjà avec cet email.',
        ]);

        return Response::html(View::render('layouts/base', [
            'title' => 'Connexion / Inscription - The Grace Collections by D&G',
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

    return Response::redirect(Auth::safeRedirectTarget($returnTo));
});

$router->get('/compte/mot-de-passe-oublie', function (Request $request) {
    $content = View::render('pages/forgot-password');

    return Response::html(View::render('layouts/base', [
        'title' => 'Mot de passe oublié - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/compte', function (Request $request) {
    $content = View::render('pages/account-dashboard');

    return Response::html(View::render('layouts/base', [
        'title' => 'Mon compte - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/compte/commandes', function (Request $request) {
    $content = View::render('pages/account-orders');

    return Response::html(View::render('layouts/base', [
        'title' => 'Mes commandes - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/compte/adresses', function (Request $request) {
    $content = View::render('pages/account-addresses');

    return Response::html(View::render('layouts/base', [
        'title' => 'Mes adresses - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/compte/liste-envies', function (Request $request) {
    $content = View::render('pages/account-wishlist');

    return Response::html(View::render('layouts/base', [
        'title' => 'Ma liste d\'envies - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/compte/details', function (Request $request) {
    $content = View::render('pages/account-details');

    return Response::html(View::render('layouts/base', [
        'title' => 'Détails du compte - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/compte/telechargements', function (Request $request) {
    $content = View::render('pages/account-downloads');

    return Response::html(View::render('layouts/base', [
        'title' => 'Mes téléchargements - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/blog', function (Request $request) {
    $content = View::render('pages/blog');

    return Response::html(View::render('layouts/base', [
        'title' => 'Blog - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/blog/article', function (Request $request) {
    $content = View::render('pages/blog-single');

    return Response::html(View::render('layouts/base', [
        'title' => 'Transform Your Home with Timeless Handmade Decor - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/a-propos', function (Request $request) {
    $content = View::render('pages/about');

    return Response::html(View::render('layouts/base', [
        'title' => 'À propos - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/temoignages', function (Request $request) {
    $content = View::render('pages/testimonials');

    return Response::html(View::render('layouts/base', [
        'title' => 'Témoignages - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/faq', function (Request $request) {
    $content = View::render('pages/faqs');

    return Response::html(View::render('layouts/base', [
        'title' => 'FAQ - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/contact', function (Request $request) {
    $content = View::render('pages/contact');

    return Response::html(View::render('layouts/base', [
        'title' => 'Contact - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/cgv', function (Request $request) {
    $content = View::render('pages/terms-conditions');

    return Response::html(View::render('layouts/base', [
        'title' => 'Conditions générales de vente - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/confidentialite', function (Request $request) {
    $content = View::render('pages/privacy-policy');

    return Response::html(View::render('layouts/base', [
        'title' => 'Politique de confidentialité - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/livraison', function (Request $request) {
    $content = View::render('pages/delivery-policy');

    return Response::html(View::render('layouts/base', [
        'title' => 'Politique de livraison - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->get('/retours', function (Request $request) {
    $content = View::render('pages/refund-return');

    return Response::html(View::render('layouts/base', [
        'title' => 'Politique de retours - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

$router->post('/webhooks/stripe', function (Request $request) {
    return StripeService::handleWebhook($request::rawBody(), $request->header('STRIPE-SIGNATURE') ?? '');
});

$router->get('/commande/confirmation', function (Request $request) {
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
        'title' => 'Commande reçue - The Grace Collections by D&G',
        'content' => $content,
    ]));
});

// Remaining page routes (home, catalog, product, cart, checkout, account,
// blog, static pages) are registered incrementally as each Handix page's
// HTML is supplied, pixel-for-pixel, in follow-up iterations.
