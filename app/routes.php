<?php

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Lang;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\NewsletterSubscriber;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\CartService;
use App\Services\MailService;
use App\Services\StripeService;
use App\Services\WhatsAppService;

/** @var App\Core\Router $router */

$renderNotFound = function (string $lang) {
    Lang::set($lang);
    $content = View::render('pages/404');

    return Response::html(View::render('layouts/base', [
        'title' => Lang::t('error404.title') . ' - The Grace Collections by D&G',
        'robots' => 'noindex, follow',
        'content' => $content,
    ]), 404);
};

$router->setNotFoundHandler(function (Request $request) use ($renderNotFound) {
    $lang = Lang::languageFromPath($request->path()) ?? 'en';

    return $renderNotFound($lang);
});

// Registers a static page under its bare (English, legacy/default) path,
// plus explicit /en and /fr prefixed variants, so every page is reachable
// in both languages while older unprefixed links keep working.
//
// $extraData, when given, receives (Request, route params) and returns the
// view's data array. It may add a '_pageTitle' key to override the page's
// default title (used for per-record pages like a product's name), or
// return null to render the themed 404 page instead (unknown slug, etc.),
// or a '_redirect' key to send the visitor elsewhere (e.g. to log in).
$registerPage = function (string $path, string $view, array $titles, ?callable $extraData = null) use ($router, $renderNotFound) {
    $register = function (string $fullPath, string $lang, string $title) use ($router, $view, $extraData, $renderNotFound) {
        $router->get($fullPath, function (Request $request, array $params = []) use ($view, $lang, $title, $extraData, $renderNotFound) {
            Lang::set($lang);
            $data = $extraData !== null ? $extraData($request, $params) : [];

            if ($data === null) {
                return $renderNotFound($lang);
            }

            if (isset($data['_redirect'])) {
                return Response::redirect($data['_redirect']);
            }

            $pageTitle = $data['_pageTitle'] ?? $title;
            $metaDescription = $data['_metaDescription'] ?? Lang::t('meta.default_description');
            $metaImage = $data['_metaImage'] ?? '/assets/images/banner.avif';
            unset($data['_pageTitle'], $data['_metaDescription'], $data['_metaImage']);
            $content = View::render($view, $data);
            $canonicalPath = Lang::canonicalPath($request->path());

            return Response::html(View::render('layouts/base', [
                'title' => $pageTitle . ' - The Grace Collections by D&G',
                'metaDescription' => $metaDescription,
                'metaImage' => $metaImage,
                'canonicalPath' => $canonicalPath,
                'alternatePathEn' => Lang::switchUrl($canonicalPath, 'en'),
                'alternatePathFr' => Lang::switchUrl($canonicalPath, 'fr'),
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
], fn () => ['latestPosts' => BlogPost::paginate(1, 3)]);

$shopPerPage = 9;
$shopPageData = function (Request $request) use ($shopPerPage) {
    $categorySlug = (string) $request->query('categorie', '');
    $category = $categorySlug !== '' ? Category::findBySlug($categorySlug) : null;
    $filters = $category !== null ? ['category_id' => (int) $category['id']] : [];

    $sort = (string) $request->query('sort', 'default');
    if (!in_array($sort, ['price_asc', 'price_desc'], true)) {
        $sort = 'default';
    }

    $page = max(1, (int) $request->query('page', '1'));
    $total = Product::count($filters);

    $currentUser = Auth::user();

    return [
        'products' => Product::paginate($filters, $sort, $page, $shopPerPage),
        'categories' => Category::tree(),
        'selectedCategorySlug' => $categorySlug,
        'sort' => $sort,
        'currentPage' => $page,
        'totalPages' => max(1, (int) ceil($total / $shopPerPage)),
        'totalResults' => $total,
        'wishlistedProductIds' => $currentUser !== null
            ? array_column(Wishlist::forUser((int) $currentUser['id']), 'id')
            : [],
    ];
};

$registerPage('/boutique', 'pages/shop', [
    'en' => 'Shop',
    'fr' => 'Boutique',
], $shopPageData);

$registerShopFragment = function (string $fullPath, string $lang) use ($router, $shopPageData) {
    $router->get($fullPath, function (Request $request) use ($lang, $shopPageData) {
        Lang::set($lang);

        return Response::html(View::render('partials/shop-results', $shopPageData($request)));
    });
};
$registerShopFragment('/boutique/resultats', 'en');
$registerShopFragment('/en/boutique/resultats', 'en');
$registerShopFragment('/fr/boutique/resultats', 'fr');

$productPageData = function (Request $request, array $params) {
    $product = Product::findBySlug($params['slug'] ?? '');
    if ($product === null) {
        return null;
    }

    $currentUser = Auth::user();
    $images = ProductImage::forProduct($product['id']);

    return [
        '_pageTitle' => $product['name'],
        '_metaDescription' => mb_strimwidth((string) $product['description'], 0, 155, '...'),
        '_metaImage' => $images[0]['url'] ?? '/assets/images/banner.avif',
        'product' => $product,
        'images' => $images,
        'variants' => ProductVariant::forProduct($product['id']),
        'reviews' => Product::approvedReviews($product['id']),
        'relatedProducts' => Product::related($product['category_id'], $product['id']),
        'wishlistedProductIds' => $currentUser !== null
            ? array_column(Wishlist::forUser((int) $currentUser['id']), 'id')
            : [],
    ];
};

$registerPage('/produit/{slug}', 'pages/product', [
    'en' => 'Product',
    'fr' => 'Produit',
], $productPageData);

$registerReviewPost = function (string $fullPath, string $lang) use ($router, $renderNotFound) {
    $router->post($fullPath, function (Request $request, array $params) use ($lang, $renderNotFound) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $product = Product::findBySlug($params['slug'] ?? '');
        if ($product === null) {
            return $renderNotFound($lang);
        }

        $redirectTo = Lang::url('/produit/' . $product['slug']);
        $name = trim((string) $request->input('name', ''));
        $body = trim((string) $request->input('review', ''));
        $rating = (int) $request->input('rating', 0);

        if ($name === '' || $body === '' || $rating < 1 || $rating > 5) {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => Lang::t('product.review_error')], 422);
            }

            Flash::error(Lang::t('product.review_error'));

            return Response::redirect($redirectTo);
        }

        $currentUser = Auth::user();
        Review::submit(
            (int) $product['id'],
            $currentUser !== null ? (int) $currentUser['id'] : null,
            $name,
            $rating,
            $body
        );

        if ($request->isAjax()) {
            return Response::json(['success' => true, 'message' => Lang::t('product.review_submitted_toast')]);
        }

        Flash::success(Lang::t('product.review_submitted_toast'));

        return Response::redirect($redirectTo);
    });
};
$registerReviewPost('/produit/{slug}/avis', 'en');
$registerReviewPost('/en/produit/{slug}/avis', 'en');
$registerReviewPost('/fr/produit/{slug}/avis', 'fr');

// Transitional redirect: keeps every still-static "/produit" link on the
// site (shop grid, cart teasers, home sections not yet wired to the real
// catalogue) from 404ing by sending it to a real product's own page.
$makeRedirectToAProduct = function (string $prefix) {
    return function (Request $request) use ($prefix) {
        $pdo = \App\Core\Database::connection();
        $slug = $pdo->query('SELECT slug FROM products ORDER BY created_at DESC LIMIT 1')->fetchColumn();

        if ($slug === false) {
            return Response::notFound();
        }

        return Response::redirect($prefix . '/produit/' . $slug);
    };
};
$router->get('/produit', $makeRedirectToAProduct(''));
$router->get('/en/produit', $makeRedirectToAProduct('/en'));
$router->get('/fr/produit', $makeRedirectToAProduct('/fr'));

$cartPageData = function () {
    $cartItems = array_map(function (array $item) {
        $product = Product::find((int) $item['product_id']);
        $variant = $item['variant_id'] !== null ? ProductVariant::find((int) $item['variant_id']) : null;
        $images = ProductImage::forProduct((int) $item['product_id']);
        $unitPriceCents = (int) ($product['sale_price_cents'] ?? $product['price_cents'] ?? 0);

        return [
            'id' => (int) $item['id'],
            'product' => $product,
            'variant' => $variant,
            'image' => $images[0]['url'] ?? '/assets/images/banner.avif',
            'quantity' => (int) $item['quantity'],
            'unitPriceCents' => $unitPriceCents,
            'lineTotalCents' => $unitPriceCents * (int) $item['quantity'],
        ];
    }, CartService::items());

    $subtotalCents = array_sum(array_column($cartItems, 'lineTotalCents'));
    $cartProductIds = array_column(array_column($cartItems, 'product'), 'id');

    return [
        'cartItems' => $cartItems,
        'cartSubtotalCents' => $subtotalCents,
        'suggestedProducts' => array_slice(array_values(array_filter(
            Product::paginate([], 'default', 1, 3 + count($cartProductIds)),
            fn (array $product) => !in_array((int) $product['id'], $cartProductIds, true)
        )), 0, 3),
    ];
};

$registerPage('/panier', 'pages/cart', [
    'en' => 'Cart',
    'fr' => 'Panier',
], $cartPageData);

$registerCartRemovePost = function (string $fullPath, string $lang) use ($router, $cartPageData) {
    $router->post($fullPath, function (Request $request) use ($lang, $cartPageData) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        CartService::removeItem((int) $request->input('item_id', 0));

        if ($request->isAjax()) {
            return Response::json([
                'success' => true,
                'message' => Lang::t('cart.item_removed_toast'),
                'cartCount' => CartService::peekCount(),
                'cartHtml' => View::render('partials/cart-content', $cartPageData()),
            ]);
        }

        Flash::success(Lang::t('cart.item_removed_toast'));

        return Response::redirect(Lang::url('/panier'));
    });
};

$registerCartRemovePost('/panier/retirer', 'en');
$registerCartRemovePost('/en/panier/retirer', 'en');
$registerCartRemovePost('/fr/panier/retirer', 'fr');

$registerCartClearPost = function (string $fullPath, string $lang) use ($router, $cartPageData) {
    $router->post($fullPath, function (Request $request) use ($lang, $cartPageData) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        CartService::clear();

        if ($request->isAjax()) {
            return Response::json([
                'success' => true,
                'message' => Lang::t('cart.cleared_toast'),
                'cartCount' => CartService::peekCount(),
                'cartHtml' => View::render('partials/cart-content', $cartPageData()),
            ]);
        }

        Flash::success(Lang::t('cart.cleared_toast'));

        return Response::redirect(Lang::url('/panier'));
    });
};

$registerCartClearPost('/panier/vider', 'en');
$registerCartClearPost('/en/panier/vider', 'en');
$registerCartClearPost('/fr/panier/vider', 'fr');

$registerAddToCartPost = function (string $fullPath, string $lang) use ($router) {
    $router->post($fullPath, function (Request $request) use ($lang) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $redirectTo = Auth::safeRedirectTarget((string) $request->input('redirect', ''), Lang::url('/panier'));
        $productId = (int) $request->input('product_id', 0);
        $variantIdRaw = (string) $request->input('variant_id', '');
        $variantId = $variantIdRaw !== '' ? (int) $variantIdRaw : null;
        $qty = max(1, (int) $request->input('qty', 1));

        try {
            CartService::addItem($productId, $variantId, $qty);
        } catch (\InvalidArgumentException $e) {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => Lang::t('product.variant_required')], 422);
            }

            Flash::error(Lang::t('product.variant_required'));

            return Response::redirect($redirectTo);
        }

        if ($request->isAjax()) {
            return Response::json([
                'success' => true,
                'message' => Lang::t('product.added_to_cart_toast'),
                'cartCount' => CartService::peekCount(),
            ]);
        }

        Flash::success(Lang::t('product.added_to_cart_toast'));

        return Response::redirect($redirectTo);
    });
};
$registerAddToCartPost('/panier/ajouter', 'en');
$registerAddToCartPost('/en/panier/ajouter', 'en');
$registerAddToCartPost('/fr/panier/ajouter', 'fr');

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
            Flash::success(Lang::t('auth.welcome_back'));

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

        $firstName = (string) $request->input('first_name', '');

        $userId = User::create(
            $email,
            (string) $request->input('password', ''),
            $firstName,
            (string) $request->input('last_name', '')
        );
        Auth::loginAs($userId);
        MailService::make()->sendWelcomeEmail($email, $firstName);
        Flash::success(Lang::t('auth.account_created'));

        return Response::redirect(Auth::safeRedirectTarget($returnTo, Lang::url('/compte')));
    });
};

$registerRegisterPost('/compte/inscription', 'en');
$registerRegisterPost('/en/compte/inscription', 'en');
$registerRegisterPost('/fr/compte/inscription', 'fr');

$registerLogoutPost = function (string $fullPath, string $lang) use ($router) {
    $router->post($fullPath, function (Request $request) use ($lang) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        Auth::logout();
        Flash::success(Lang::t('auth.logged_out'));

        return Response::redirect(Lang::url('/'));
    });
};

$registerLogoutPost('/compte/deconnexion', 'en');
$registerLogoutPost('/en/compte/deconnexion', 'en');
$registerLogoutPost('/fr/compte/deconnexion', 'fr');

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

$wishlistPageData = function (Request $request) {
    $currentUser = Auth::user();

    if ($currentUser === null) {
        return ['_redirect' => Lang::url('/compte/connexion') . '?return_to=' . urlencode(Lang::url('/compte/liste-envies'))];
    }

    return ['wishlistItems' => Wishlist::forUser((int) $currentUser['id'])];
};

$registerPage('/compte/liste-envies', 'pages/account-wishlist', [
    'en' => 'My Wishlist',
    'fr' => 'Ma liste d\'envies',
], $wishlistPageData);

$registerWishlistTogglePost = function (string $fullPath, string $lang) use ($router) {
    $router->post($fullPath, function (Request $request) use ($lang) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $redirectTo = Auth::safeRedirectTarget((string) $request->input('redirect', ''), Lang::url('/compte/liste-envies'));
        $currentUser = Auth::user();

        if ($currentUser === null) {
            $loginUrl = Lang::url('/compte/connexion') . '?return_to=' . urlencode($redirectTo);

            if ($request->isAjax()) {
                return Response::json(['requiresAuth' => true, 'redirectUrl' => $loginUrl]);
            }

            return Response::redirect($loginUrl);
        }

        $productId = (int) $request->input('product_id', 0);
        $userId = (int) $currentUser['id'];

        if (Wishlist::contains($userId, $productId)) {
            Wishlist::remove($userId, $productId);
            $message = Lang::t('wishlist.removed_toast');
            $wishlisted = false;
        } else {
            Wishlist::add($userId, $productId);
            $message = Lang::t('wishlist.added_toast');
            $wishlisted = true;
        }

        if ($request->isAjax()) {
            return Response::json([
                'success' => true,
                'message' => $message,
                'wishlisted' => $wishlisted,
                'wishlistCount' => Wishlist::countForUser($userId),
                'productId' => $productId,
            ]);
        }

        Flash::success($message);

        return Response::redirect($redirectTo);
    });
};

$registerWishlistTogglePost('/compte/liste-envies/basculer', 'en');
$registerWishlistTogglePost('/en/compte/liste-envies/basculer', 'en');
$registerWishlistTogglePost('/fr/compte/liste-envies/basculer', 'fr');

$registerWhatsAppInquiryPost = function (string $fullPath, string $lang) use ($router) {
    $router->post($fullPath, function (Request $request) use ($lang) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $name = trim((string) $request->input('name', ''));
        $phone = trim((string) $request->input('phone', ''));
        $product = Product::find((int) $request->input('product_id', 0));

        if ($name === '' || $phone === '' || $product === null) {
            return Response::json(['success' => false, 'message' => Lang::t('whatsapp.form_error')], 422);
        }

        $whatsapp = WhatsAppService::make();
        $sent = $whatsapp->sendProductInquiry($name, $phone, (string) $product['name']);

        if ($sent) {
            return Response::json(['success' => true, 'message' => Lang::t('whatsapp.sent')]);
        }

        $shopPhone = (string) Setting::get('contact_phone_tel', '+447466548996');

        return Response::json([
            'success' => true,
            'message' => Lang::t('whatsapp.fallback'),
            'fallbackLink' => $whatsapp->fallbackLink($shopPhone, $name, (string) $product['name']),
        ]);
    });
};

$registerWhatsAppInquiryPost('/produit/whatsapp', 'en');
$registerWhatsAppInquiryPost('/en/produit/whatsapp', 'en');
$registerWhatsAppInquiryPost('/fr/produit/whatsapp', 'fr');

$registerPage('/compte/details', 'pages/account-details', [
    'en' => 'Account Details',
    'fr' => 'Détails du compte',
]);

$registerPage('/compte/telechargements', 'pages/account-downloads', [
    'en' => 'My Downloads',
    'fr' => 'Mes téléchargements',
]);

$blogPerPage = 6;
$blogPageData = function (Request $request) use ($blogPerPage) {
    $page = max(1, (int) $request->query('page', '1'));

    return [
        'posts' => BlogPost::paginate($page, $blogPerPage),
        'currentPage' => $page,
        'totalPages' => max(1, (int) ceil(BlogPost::countPublished() / $blogPerPage)),
    ];
};

$registerPage('/blog', 'pages/blog', [
    'en' => 'Blog',
    'fr' => 'Blog',
], $blogPageData);

$blogSinglePageData = function (Request $request, array $params) {
    $post = BlogPost::findBySlug($params['slug'] ?? '');
    if ($post === null) {
        return null;
    }

    return [
        '_pageTitle' => $post['title'],
        '_metaDescription' => mb_strimwidth((string) $post['excerpt'], 0, 155, '...'),
        '_metaImage' => $post['featured_image'] ?? '/assets/images/banner.avif',
        'post' => $post,
        'relatedPosts' => BlogPost::related((int) $post['id']),
    ];
};

$registerPage('/blog/article/{slug}', 'pages/blog-single', [
    'en' => 'Blog Post',
    'fr' => 'Article de blog',
], $blogSinglePageData);

$registerPage('/a-propos', 'pages/about', [
    'en' => 'About Us',
    'fr' => 'À propos',
], fn () => ['_metaDescription' => Lang::t('about.why_choose_intro')]);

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
], fn () => ['_metaDescription' => Lang::t('contact.intro')]);

$registerContactPost = function (string $fullPath, string $lang) use ($router) {
    $router->post($fullPath, function (Request $request) use ($lang) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $firstName = trim((string) $request->input('fname', ''));
        $lastName = trim((string) $request->input('lname', ''));
        $email = trim((string) $request->input('email', ''));
        $phone = trim((string) $request->input('phone', ''));
        $message = trim((string) $request->input('message', ''));

        if ($firstName === '' || $lastName === '' || $email === '' || $phone === '' || $message === '') {
            return Response::html(Lang::t('contact.form_error'));
        }

        $sent = MailService::make()->sendContactMessage(
            $firstName . ' ' . $lastName,
            $email,
            $phone,
            $message,
            (string) Setting::get('contact_email', 'thegracecollectionsbydg@gmail.com')
        );

        if (!$sent) {
            return Response::html(Lang::t('contact.form_send_failed'));
        }

        return Response::html('success');
    });
};

$registerContactPost('/contact', 'en');
$registerContactPost('/en/contact', 'en');
$registerContactPost('/fr/contact', 'fr');

$registerNewsletterPost = function (string $fullPath, string $lang) use ($router) {
    $router->post($fullPath, function (Request $request) use ($lang) {
        Lang::set($lang);

        $isAjax = $request->isAjax();

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $email = trim((string) $request->input('email', ''));
        $redirectTo = Auth::safeRedirectTarget((string) $request->input('redirect', ''), Lang::url('/'));

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            if ($isAjax) {
                return Response::json(['success' => false, 'message' => Lang::t('footer.newsletter_invalid_email')], 422);
            }

            Flash::error(Lang::t('footer.newsletter_invalid_email'));

            return Response::redirect($redirectTo);
        }

        NewsletterSubscriber::subscribe($email);

        if ($isAjax) {
            return Response::json(['success' => true, 'message' => Lang::t('footer.newsletter_success')]);
        }

        Flash::success(Lang::t('footer.newsletter_success'));

        return Response::redirect($redirectTo);
    });
};
$registerNewsletterPost('/newsletter/abonner', 'en');
$registerNewsletterPost('/en/newsletter/abonner', 'en');
$registerNewsletterPost('/fr/newsletter/abonner', 'fr');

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

$router->get('/sitemap.xml', function () {
    $baseUrl = config('app.url');
    $staticPaths = [
        '/', '/boutique', '/a-propos', '/temoignages', '/faq', '/contact',
        '/blog', '/cgv', '/confidentialite', '/livraison', '/retours',
    ];

    $urls = [];
    foreach ($staticPaths as $path) {
        $urls[] = $baseUrl . Lang::switchUrl(Lang::canonicalPath($path), 'en');
        $urls[] = $baseUrl . Lang::switchUrl(Lang::canonicalPath($path), 'fr');
    }

    foreach (Category::tree() as $category) {
        $urls[] = $baseUrl . '/en/boutique?categorie=' . urlencode($category['slug']);
        $urls[] = $baseUrl . '/fr/boutique?categorie=' . urlencode($category['slug']);
    }

    foreach (Product::allSlugs() as $slug) {
        $urls[] = $baseUrl . '/en/produit/' . urlencode($slug);
        $urls[] = $baseUrl . '/fr/produit/' . urlencode($slug);
    }

    foreach (BlogPost::allPublishedSlugs() as $slug) {
        $urls[] = $baseUrl . '/en/blog/article/' . urlencode($slug);
        $urls[] = $baseUrl . '/fr/blog/article/' . urlencode($slug);
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    foreach ($urls as $url) {
        $xml .= '<url><loc>' . htmlspecialchars($url) . '</loc></url>' . "\n";
    }

    $xml .= '</urlset>';

    return Response::xml($xml);
});
