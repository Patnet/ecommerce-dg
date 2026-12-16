<?php

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Flash;
use App\Core\Lang;
use App\Core\Request;
use App\Core\PublicFormLimit;
use App\Core\Response;
use App\Core\View;
use App\Models\Order;
use App\Models\HomepageLayout;
use App\Models\Address;
use App\Models\PasswordReset;
use App\Models\StorefrontCampaign;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\CustomerAvatar;
use App\Models\NewsletterSubscriber;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\CartService;
use App\Services\MailService;
use App\Services\InsufficientStockException;
use App\Services\OrderService;
use App\Services\ShippingService;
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

require __DIR__ . '/admin/routes.php';

// Registers a static page under its bare (English, legacy/default) path,
// plus explicit /en and /fr prefixed variants, so every page is reachable
// in both languages while older unprefixed links keep working.
//
// $extraData, when given, receives (Request, route params) and returns the
// view's data array. It may add a '_pageTitle' key to override the page's
// default title (used for per-record pages like a product's name), or
// return null to render the themed 404 page instead (unknown slug, etc.),
// or a '_redirect' key to send the visitor elsewhere (e.g. to log in).
$registerPage = function (string $path, string $view, array $titles, ?callable $extraData = null, string $layout = 'layouts/base') use ($router, $renderNotFound) {
    $register = function (string $fullPath, string $lang, string $title) use ($router, $view, $extraData, $renderNotFound, $layout) {
        $router->get($fullPath, function (Request $request, array $params = []) use ($view, $lang, $title, $extraData, $renderNotFound, $layout) {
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
            $metaImage = $data['_metaImage'] ?? '/assets/images/og-image.jpg';
            unset($data['_pageTitle'], $data['_metaDescription'], $data['_metaImage']);
            $content = View::render($view, $data);
            $canonicalPath = ($data['_canonicalPath'] ?? Lang::canonicalPath($request->path())) . ($data['_canonicalQuery'] ?? '');
            $privatePage = preg_match('#^/(?:en|fr)/(?:compte|panier|commande)(?:/|$)#', $canonicalPath);
            if (!$privatePage) {
                \App\Models\CountryActivity::record('visit');
            }


            return Response::html(View::render($layout, [
                'title' => $pageTitle . ' - The Grace Collections by D&G',
                'metaDescription' => $metaDescription,
                'metaImage' => $metaImage,
                'canonicalPath' => $canonicalPath,
                'robots' => $privatePage ? 'noindex, nofollow' : 'index, follow',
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
    'en' => 'Everyday essentials',
    'fr' => 'Les essentiels du quotidien',
], static function (): array {
    $campaign = StorefrontCampaign::active();
    $layout = HomepageLayout::settings();
    $categories = Category::withProducts();
    foreach ($categories as &$category) {
        $featured = Product::paginate(['category_id' => (int) $category['id']], perPage: 1)[0] ?? null;
        $category['cover'] = $featured === null ? null : (ProductImage::forProduct((int) $featured['id'])[0]['url'] ?? null);
    }
    unset($category);

    $collections = array_filter($categories, static fn (array $category): bool => $category['cover'] !== null);
    usort($collections, static fn (array $a, array $b): int => (int) $b['product_count'] <=> (int) $a['product_count']);

    $collections = array_slice($collections, 0, 2);
    foreach ($collections as $index => &$collection) {
        $collection['cover'] = $layout['visuals']['collection_' . ($index + 1)] ?? $collection['cover'];
    }
    unset($collection);
    foreach ($categories as &$category) {
        $category['cover'] = $layout['visuals']['category_' . $category['id']] ?? $category['cover'];
    }
    unset($category);

    $essentials = array_filter(array_map([Product::class, 'findBySlug'], $layout['essentials']));

    return [
        'homeCategories' => $categories,
        'homeEssentials' => $essentials,
        'homeCollections' => $collections,
        'homeBlockOrder' => $layout['order'],
        'homeNewsletterImage' => $layout['visuals']['newsletter'] ?? null,
        'homeCampaign' => $campaign,
        'campaignProducts' => $campaign === null ? [] : StorefrontCampaign::products((int) $campaign['id']),
        'discountedProducts' => Product::discounted(),
        'featuredProducts' => Product::paginate(perPage: 4),
    ];
});

$shopSearchTerm = static fn (mixed $value): string => is_string($value) ? mb_substr(trim($value), 0, 100) : '';
$shopPerPage = 9;
$shopPageData = function (Request $request) use ($shopPerPage, $shopSearchTerm) {
    $categorySlug = (string) $request->query('categorie', '');
    $category = $categorySlug !== '' ? Category::findBySlug($categorySlug) : null;
    $filters = $category !== null ? ['category_id' => (int) $category['id']] : [];

    $search = $shopSearchTerm($request->query('q'));
    if ($search !== '') {
        $filters['search'] = $search;
    }

    $sort = (string) $request->query('sort', 'default');
    if (!in_array($sort, ['price_asc', 'price_desc'], true)) {
        $sort = 'default';
    }

    $page = max(1, (int) $request->query('page', '1'));
    $total = Product::count($filters);
    $totalPages = max(1, (int) ceil($total / $shopPerPage));
    $throughPage = filter_var($request->query('through'), FILTER_VALIDATE_INT);
    $lastLoadedPage = max($page, min($throughPage ?: $page, $totalPages));

    $currentUser = Auth::user();

    return [
        'products' => array_map([Product::class, 'storefrontText'], Product::paginate($filters, $sort, $page, $shopPerPage, $lastLoadedPage - $page + 1)),
        'categories' => Category::withProducts(),
        'selectedCategorySlug' => $category['slug'] ?? '',
        'selectedCategoryName' => $category === null ? '' : Lang::t('category.' . $category['slug'], $category['name']),
        'search' => $search,
        'sort' => $sort,
        'currentPage' => $page,
        'lastLoadedPage' => $lastLoadedPage,
        'totalPages' => $totalPages,
        'totalResults' => $total,
        'wishlistedProductIds' => $currentUser !== null
            ? array_column(Wishlist::forUser((int) $currentUser['id']), 'id')
            : [],
    ];
};

$registerPage('/boutique', 'pages/shop', [
    'en' => 'Shop',
    'fr' => 'Boutique',
], static function (Request $request) use ($shopPageData): array {
    $data = $shopPageData($request);
    if ($data['selectedCategorySlug'] !== '') {
        $data['_pageTitle'] = $data['selectedCategoryName'];
        $data['_canonicalQuery'] = '?' . http_build_query(['categorie' => $data['selectedCategorySlug']]);
    }
    return $data;
});

$registerShopFragment = function (string $fullPath, string $lang) use ($router, $shopPageData) {
    $router->get($fullPath, function (Request $request) use ($lang, $shopPageData) {
        Lang::set($lang);

        return Response::html(View::render('partials/shop-results', $shopPageData($request)));
    });
};
$registerShopFragment('/boutique/resultats', 'en');
$registerShopFragment('/en/boutique/resultats', 'en');
$registerShopFragment('/fr/boutique/resultats', 'fr');

$legacyProductRedirect = static function (Request $request, array $params): Response {
    $product = Product::findBySlug(rawurldecode($params['slug']));
    if ($product === null) {
        return Response::notFound();
    }

    $language = Lang::languageFromPath($request->path()) ?? 'en';
    return Response::redirect('/' . $language . '/produit/' . rawurlencode($product['slug']), 301);
};

foreach (['', '/en', '/fr'] as $prefix) {
    $router->get($prefix . '/products/{slug}', $legacyProductRedirect);
    $router->get($prefix . '/collections/{collection}/products/{slug}', $legacyProductRedirect);
}

$productPageData = function (Request $request, array $params) use ($shopPerPage, $shopSearchTerm) {
    $product = Product::findBySlug(rawurldecode($params['slug'] ?? ''));
    if ($product === null) {
        return null;
    }

    $category = $product['category_id'] === null ? null : Category::find((int) $product['category_id']);
    $shopUrl = Lang::url('/boutique');
    $fromCatalog = $request->query('shop_catalog') === '1';
    $sort = $request->query('shop_sort');
    $sortQuery = in_array($sort, ['price_asc', 'price_desc'], true) ? ['sort' => $sort] : [];
    $search = $shopSearchTerm($request->query('shop_q'));
    $returnQuery = ($search === '' ? [] : ['q' => $search]) + $sortQuery;
    $returnAnchor = '';
    $page = filter_var($request->query('shop_page'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($page !== false && ($fromCatalog || $category !== null)) {
        $filters = $fromCatalog ? [] : ['category_id' => (int) $category['id']];
        if ($search !== '') {
            $filters['search'] = $search;
        }
        $totalPages = (int) ceil(Product::count($filters) / $shopPerPage);
        if ($page <= $totalPages) {
            if ($page > 1) {
                $returnQuery['page'] = $page;
            }
            $throughPage = filter_var($request->query('shop_through'), FILTER_VALIDATE_INT);
            if ($throughPage !== false && min($throughPage, $totalPages) > $page) {
                $returnQuery['through'] = min($throughPage, $totalPages);
            }
            $returnAnchor = '#shop-product-' . (int) $product['id'];
        }
    }

    $catalogUrl = $shopUrl;
    if ($fromCatalog) {
        $catalogUrl .= ($returnQuery === [] ? '' : '?' . http_build_query($returnQuery)) . $returnAnchor;
    }

    $categoryUrl = null;
    if ($category !== null) {
        $categoryQuery = ['categorie' => $category['slug']] + ($fromCatalog ? $sortQuery : $returnQuery);
        $categoryUrl = $shopUrl . '?' . http_build_query($categoryQuery) . ($fromCatalog ? '' : $returnAnchor);
    }

    $product = Product::storefrontText($product);
    $currentUser = Auth::user();
    if (empty($_SESSION['admin_id'])) {
        Product::recordView((int) $product['id']);
    }
    $images = ProductImage::forProduct($product['id']);
    $description = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(\App\Services\ProductDescription::plainText((string) $product['description'])))) ?? '');
    $description = $description !== '' ? $description : $product['name'] . ' · ' . Lang::t('meta.default_description');

    return [
        '_pageTitle' => $product['name'],
        '_canonicalPath' => Lang::url('/produit/' . rawurlencode($product['slug'])),
        '_metaDescription' => mb_strimwidth($description, 0, 155, '…'),
        '_metaImage' => $images[0]['url'] ?? '/assets/images/og-image.jpg',
        'product' => $product,
        'category' => $category,
        'categoryUrl' => $categoryUrl,
        'catalogUrl' => $catalogUrl,
        'comparisonChoices' => array_map([Product::class, 'storefrontText'], Product::comparisonChoices((int) $product['id'])),
        'images' => $images,
        'seoDescription' => $description,
        'variants' => ProductVariant::forProduct($product['id']),
        'reviewAuthorName' => $currentUser === null ? null : User::publicName($currentUser),
        'reviews' => Product::approvedReviews($product['id']),
        'questions' => \App\Models\ProductQuestion::forProduct((int) $product['id'], Lang::current()),
        'relatedProducts' => array_map([Product::class, 'storefrontText'], Product::related($product['category_id'], $product['id'])),
        'wishlistedProductIds' => $currentUser !== null
            ? array_column(Wishlist::forUser((int) $currentUser['id']), 'id')
            : [],
    ];
};

$registerPage('/produit/{slug}', 'pages/product', [
    'en' => 'Product',
    'fr' => 'Produit',
], $productPageData);

$registerPage('/comparer', 'pages/product-compare', [
    'en' => 'Compare products',
    'fr' => 'Comparer les produits',
], static function (Request $request): ?array {
    $first = $request->query('article');
    $second = $request->query('avec');
    if (!is_string($first) || !is_string($second) || $first === '' || $second === ''
        || strlen($first) > 760 || strlen($second) > 760 || $first === $second) {
        return null;
    }

    $products = [];
    foreach ([$first, $second] as $slug) {
        $product = Product::findBySlug($slug);
        if ($product === null) {
            return null;
        }
        $id = (int) $product['id'];
        $product['image'] = ProductImage::forProduct($id)[0]['url'] ?? '/assets/images/product-image-1.jpg';
        $product['variants'] = ProductVariant::forProduct($id);
        $products[$id] = Product::storefrontText($product);
    }

    if (count($products) !== 2) {
        return null;
    }

    [$firstId, $secondId] = array_keys($products);
    $confirmation = $_SESSION['_comparison_cart_confirmation'] ?? null;
    if ($confirmation !== null && $confirmation['pair'] === [$first, $second]) {
        unset($_SESSION['_comparison_cart_confirmation']);
    } else {
        $confirmation = null;
    }

    return [
        'products' => array_values($products),
        'comparisonChoices' => Product::comparisonChoices($firstId, $secondId),
        'cartConfirmation' => $confirmation['item'] ?? null,
    ];
});

$registerReviewPost = function (string $fullPath, string $lang) use ($router, $renderNotFound) {
    $router->post($fullPath, function (Request $request, array $params) use ($lang, $renderNotFound) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $product = Product::findBySlug(rawurldecode($params['slug'] ?? ''));
        if ($product === null) {
            return $renderNotFound($lang);
        }

        $redirectTo = Lang::url('/produit/' . $product['slug']);
        $currentUser = Auth::user();
        $name = $currentUser === null ? trim((string) $request->input('name', '')) : User::publicName($currentUser);
        $body = trim((string) $request->input('review', ''));
        $rating = (int) $request->input('rating', 0);

        if ($name === '' || mb_strlen($name) > 190 || $body === '' || $rating < 1 || $rating > 5) {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => Lang::t('product.review_error')], 422);
            }

            Flash::error(Lang::t('product.review_error'));

            return Response::redirect($redirectTo);
        }

        Review::submit(
            (int) $product['id'],
            $currentUser !== null ? (int) $currentUser['id'] : null,
            $name,
            $rating,
            $body
        );
        \App\Models\CountryActivity::record('review');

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
foreach (Lang::SUPPORTED as $questionLanguage) {
    $router->post("/$questionLanguage/produit/{slug}/questions", static function (Request $request, array $params) use ($questionLanguage, $renderNotFound): Response {
        Lang::set($questionLanguage);
        $token = $request->input('csrf_token');
        if (!is_string($token) || !Csrf::verify($token)) return Response::html('', 419);
        $product = Product::findBySlug(rawurldecode($params['slug']));
        if ($product === null) return $renderNotFound($questionLanguage);
        $input = $request->input('question');
        $question = is_string($input) ? trim($input) : '';
        if (mb_strlen($question) < 5 || mb_strlen($question) > 1000) {
            Flash::error(Lang::t('question.invalid'));
        } elseif (!PublicFormLimit::allow('product-question', $_SERVER['REMOTE_ADDR'] ?? 'unknown', 5, 600)) {
            Flash::error(Lang::t('forms.rate_limited'));
        } else {
            \App\Models\ProductQuestion::submit((int) $product['id'], $questionLanguage, $question);
            \App\Models\CountryActivity::record('question');
            Flash::success(Lang::t('question.sent'));
        }
        return Response::redirect(Lang::url('/produit/' . rawurlencode($product['slug'])) . '#questions-produit', 303);
    });
}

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

$cartSummaryData = static function (): array {
    $cartItems = array_map(function (array $item) {
        $product = Product::find((int) $item['product_id']);
        $variant = $item['variant_id'] !== null ? ProductVariant::find((int) $item['variant_id']) : null;
        $images = ProductImage::forProduct((int) $item['product_id']);
        $unitPriceCents = (int) ($product['sale_price_cents'] ?? $product['price_cents'] ?? 0)
            + (int) ($variant['price_delta_cents'] ?? 0);

        return [
            'id' => (int) $item['id'],
            'product' => $product,
            'variant' => $variant,
            'image' => $images[0]['url'] ?? '/assets/images/og-image.jpg',
            'quantity' => (int) $item['quantity'],
            'unitPriceCents' => $unitPriceCents,
            'lineTotalCents' => $unitPriceCents * (int) $item['quantity'],
        ];
    }, CartService::items());

    return [
        'cartItems' => $cartItems,
        'cartSubtotalCents' => array_sum(array_column($cartItems, 'lineTotalCents')),
    ];
};

$cartPageData = static function () use ($cartSummaryData): array {
    $summary = $cartSummaryData();
    $cartProductIds = array_column(array_column($summary['cartItems'], 'product'), 'id');

    return $summary + [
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

foreach (Lang::SUPPORTED as $reminderLanguage) {
    $router->post('/' . $reminderLanguage . '/panier/rappel', static function (Request $request) use ($reminderLanguage): Response {
        Lang::set($reminderLanguage);
        $token = $request->input('csrf_token');
        if (!is_string($token) || !Csrf::verify($token)) {
            return Response::html($reminderLanguage === 'fr' ? 'La session a expiré.' : 'Your session has expired.', 419);
        }
        if (!Auth::check()) {
            return Response::redirect(Lang::url('/compte/connexion') . '?return_to=' . rawurlencode(Lang::url('/panier')), 303);
        }

        $cart = CartService::current();
        $db = Database::connection();
        if ($request->input('cancel') === '1') {
            $db->prepare('UPDATE carts SET reminder_requested_at = NULL, reminder_language = NULL WHERE id = ?')->execute([$cart['id']]);
        } else {
            $db->prepare('UPDATE carts c SET reminder_requested_at = NOW(), reminder_language = ?
                WHERE c.id = ? AND c.reminder_attempted_at IS NULL
                AND (c.reminder_requested_at IS NULL OR c.reminder_requested_at < DATE_SUB(NOW(), INTERVAL 7 DAY))
                AND EXISTS (SELECT 1 FROM cart_items i WHERE i.cart_id = c.id)')->execute([$reminderLanguage, $cart['id']]);
        }
        return Response::redirect(Lang::url('/panier'), 303);
    });
}

$registerCartQuantityPost = function (string $fullPath, string $lang) use ($router, $cartPageData) {
    $router->post($fullPath, function (Request $request) use ($lang, $cartPageData) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $change = $request->input('change');
        $updated = in_array($change, ['increase', 'decrease'], true)
            && CartService::changeItemQuantity((int) $request->input('item_id', 0), $change === 'increase');

        if ($request->isAjax()) {
            return Response::json([
                'success' => $updated,
                'message' => $updated ? '' : Lang::t('cart.quantity_unavailable'),
                'cartCount' => CartService::peekCount(),
                'cartHtml' => View::render('partials/cart-content', $cartPageData()),
            ], $updated ? 200 : 422);
        }

        if (!$updated) {
            Flash::error(Lang::t('cart.quantity_unavailable'));
        }
        return Response::redirect(Lang::url('/panier'));
    });
};
$registerCartQuantityPost('/panier/quantite', 'en');
$registerCartQuantityPost('/en/panier/quantite', 'en');
$registerCartQuantityPost('/fr/panier/quantite', 'fr');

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
        } catch (InsufficientStockException $e) {
            $message = Lang::t('product.stock_unavailable');
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => $message], 422);
            }
            Flash::error($message);
            return Response::redirect($redirectTo);
        } catch (\InvalidArgumentException $e) {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => Lang::t('product.variant_required')], 422);
            }

            Flash::error(Lang::t('product.variant_required'));

            return Response::redirect($redirectTo);
        }

        $comparisonItem = null;
        if ($request->input('source') === 'compare') {
            $product = Product::find($productId);
            $variant = $variantId !== null ? ProductVariant::find($variantId) : null;
            $comparisonItem = [
                'name' => $product['name'],
                'variant' => $variant['value'] ?? Lang::t('compare.standard'),
            ];
        }

        if ($request->isAjax()) {
            $response = [
                'success' => true,
                'message' => Lang::t('product.added_to_cart_toast'),
                'cartCount' => CartService::peekCount(),
            ];
            if ($comparisonItem !== null) {
                $response['comparisonItem'] = $comparisonItem;
            }
            return Response::json($response);
        }

        if ($comparisonItem !== null && parse_url($redirectTo, PHP_URL_PATH) === Lang::url('/comparer')) {
            parse_str(parse_url($redirectTo, PHP_URL_QUERY) ?? '', $query);
            $_SESSION['_comparison_cart_confirmation'] = [
                'pair' => [$query['article'] ?? null, $query['avec'] ?? null],
                'item' => $comparisonItem,
            ];
        } else {
            Flash::success(Lang::t('product.added_to_cart_toast'));
        }

        return Response::redirect($redirectTo);
    });
};
$registerAddToCartPost('/panier/ajouter', 'en');
$registerAddToCartPost('/en/panier/ajouter', 'en');
$registerAddToCartPost('/fr/panier/ajouter', 'fr');

$registerPage('/commande', 'pages/checkout', [
    'en' => 'Checkout',
    'fr' => 'Commande',
], static function () use ($cartSummaryData): array {
    $user = Auth::user();
    $checkoutAddresses = $user === null ? [] : Address::forUser((int) $user['id']);
    if ($user !== null) {
        $accountFullName = trim($user['first_name'] . ' ' . $user['last_name']);
        foreach (Address::KINDS as $kind) {
            if (($checkoutAddresses[$kind]['full_name'] ?? '') === '') {
                $checkoutAddresses[$kind]['full_name'] = $accountFullName;
            }
        }
    }
    return $cartSummaryData() + [
        'paymentAvailable' => StripeService::checkoutAvailable(),
        'testPayment' => StripeService::testCheckoutAvailable(),
        'checkoutAddresses' => $checkoutAddresses,
        'shippingStandardCents' => ShippingService::costCentsFor('standard'),
    ];
});

$registerCheckoutPost = static function (string $path, string $lang) use ($router, $cartSummaryData): void {
    $router->post($path, static function (Request $request) use ($lang, $cartSummaryData): Response {
        Lang::set($lang);
        $checkoutUrl = Lang::url('/commande');
        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $user = Auth::user();
        if ($user === null) {
            return Response::redirect(Lang::url('/compte/connexion') . '?return_to=' . rawurlencode($checkoutUrl));
        }
        if (!StripeService::checkoutAvailable()) {
            Flash::error(Lang::t('checkout.payment_unavailable'));
            return Response::redirect($checkoutUrl);
        }

        $addresses = [];
        $entries = $request->input('checkout_address', []);
        if (!is_array($entries)) {
            return Response::html('', 400);
        }
        foreach (Address::KINDS as $kind) {
            $entry = $entries[$kind] ?? [];
            if (!is_array($entry)) {
                return Response::html('', 400);
            }
            $address = [];
            foreach (Address::FIELD_LIMITS as $field => $limit) {
                $raw = $entry[$field] ?? '';
                if (!is_string($raw) || mb_strlen(trim($raw)) > $limit) {
                    Flash::error(Lang::t('account.invalid_address'));
                    return Response::redirect($checkoutUrl, 303);
                }
                $address[$field] = trim($raw);
            }
            if (array_filter($address) === []) {
                continue;
            }
            foreach (Address::REQUIRED as $field) {
                if ($address[$field] === '') {
                    Flash::error(Lang::t('account.invalid_address'));
                    return Response::redirect($checkoutUrl, 303);
                }
            }
            $addresses[$kind] = $address;
        }

        $userId = (int) $user['id'];
        if ($addresses !== []) {
            Address::saveManyForUser($userId, $addresses);
        }

        $shippingMethod = (string) $request->input('shipping_method', 'standard');
        if (!in_array($shippingMethod, ShippingService::METHODS, true)) {
            Flash::error(Lang::t('checkout.invalid_shipping_method'));
            return Response::redirect($checkoutUrl, 303);
        }
        $shippingCostCents = ShippingService::costCentsFor($shippingMethod);

        $baseUrl = config('app.url');
        $host = $request->header('HOST');
        if (config('app.env') === 'local' && StripeService::testCheckoutAvailable() && in_array($host, ['localhost:8892', '127.0.0.1:8892'], true)) {
            $baseUrl = 'http://' . $host;
        }

        $db = Database::connection();
        $lockName = 'dg-checkout:' . substr(hash('sha256', config('database.name') . ':' . $userId), 0, 40);
        $lock = $db->prepare('SELECT GET_LOCK(?, 5)');
        $lock->execute([$lockName]);
        if ((int) $lock->fetchColumn() !== 1) {
            Flash::error(Lang::t('checkout.payment_error'));
            return Response::redirect($checkoutUrl, 303);
        }

        try {
            $cart = CartService::current();
            $order = Order::pendingCheckout((int) $cart['id'], $userId);
            $summary = $cartSummaryData();
            if ($summary['cartItems'] === [] || $summary['cartSubtotalCents'] <= 0) {
                return Response::redirect($checkoutUrl, 303);
            }

            $lines = array_map(static fn (array $item) => [
                $item['product']['id'], $item['variant']['id'] ?? null, $item['quantity'], $item['unitPriceCents'],
            ], $summary['cartItems']);
            sort($lines);
            $fingerprint = hash('sha256', serialize([$lines, $addresses, $lang, $baseUrl, $shippingMethod]));

            if ($order !== null && $order['stripe_session_id'] !== null) {
                $existing = StripeService::retrieveCheckoutSession($order['stripe_session_id']);
                if ($existing->status === 'complete') {
                    return Response::redirect($checkoutUrl . '/confirmation?session_id=' . rawurlencode($existing->id), 303);
                }
                if ($existing->status === 'open' && $order['checkout_fingerprint'] === $fingerprint) {
                    return Response::redirect($existing->url, 303);
                }
                if ($existing->status === 'open') {
                    $existing = $existing->expire();
                }
                if ($existing->status !== 'expired') {
                    Flash::error(Lang::t('checkout.payment_error'));
                    return Response::redirect($checkoutUrl, 303);
                }
                $db->beginTransaction();
                try {
                    if ((Order::lockForUpdate($db, (int) $order['id'])['status'] ?? null) === 'pending') {
                        Order::updateStatus($db, (int) $order['id'], 'failed');
                    }
                    $db->commit();
                } catch (\Throwable $error) {
                    $db->rollBack();
                    throw $error;
                }
                $order = null;
            } elseif ($order !== null && ($order['checkout_fingerprint'] !== $fingerprint
                || strtotime($order['created_at']) <= time() - 23 * 3600)) {
                // A failed network response can leave a Stripe session alive.
                // Retry only with the original parameters and inside the idempotency window.
                Flash::error(Lang::t('checkout.payment_pending_retry'));
                return Response::redirect($checkoutUrl, 303);
            }

            $orderId = $order === null
                ? OrderService::createPendingOrder($cart, $fingerprint, $shippingMethod)
                : (int) $order['id'];

            $lineItems = array_map(static function (array $item): array {
                $product = Product::find((int) $item['product_id']);
                $variant = $item['variant_id'] === null ? null : ProductVariant::find((int) $item['variant_id']);
                return [
                    'name' => $product['name'] . ($variant === null ? '' : ' · ' . $variant['value']),
                    'unit_amount' => (int) $item['unit_price_cents'],
                    'quantity' => (int) $item['quantity'],
                ];
            }, OrderItem::forOrder($orderId));

            $persistedOrder = Order::find($orderId);
            $orderShippingCostCents = (int) ($persistedOrder['shipping_cost_cents'] ?? 0);
            if ($orderShippingCostCents > 0) {
                $lineItems[] = [
                    'name' => Lang::t('checkout.shipping_' . ($persistedOrder['shipping_method'] ?? $shippingMethod)),
                    'unit_amount' => $orderShippingCostCents,
                    'quantity' => 1,
                ];
            }

            $session = StripeService::createCheckoutSession(
                $orderId,
                $lineItems,
                $baseUrl . $checkoutUrl . '/confirmation?session_id={CHECKOUT_SESSION_ID}',
                $baseUrl . $checkoutUrl,
                $addresses
            );

            return Response::redirect($session->url, 303);
        } catch (InsufficientStockException) {
            Flash::error(Lang::t('checkout.stock_error'));
        } catch (\Stripe\Exception\ApiErrorException $error) {
            error_log('Stripe checkout: ' . $error::class . ' (' . ($error->getStripeCode() ?? 'no_code') . ')');
            Flash::error(Lang::t('checkout.payment_error'));
        } finally {
            $release = $db->prepare('SELECT RELEASE_LOCK(?)');
            $release->execute([$lockName]);
        }

        return Response::redirect($checkoutUrl);
    });
};

$registerCheckoutPost('/commande/payer', 'en');
$registerCheckoutPost('/en/commande/payer', 'en');
$registerCheckoutPost('/fr/commande/payer', 'fr');

$loginPageData = function (Request $request) {
    $returnTo = (string) $request->query('return_to', Lang::url('/compte'));
    return [
        'returnTo' => Lang::switchUrl($returnTo, Lang::current()),
        'register' => str_ends_with($request->path(), '/inscription'),
        'loginError' => null,
        'registerError' => null,
    ];
};

$registerPage('/compte/connexion', 'pages/login', [
    'en' => 'Login / Register',
    'fr' => 'Connexion / Inscription',
], $loginPageData, 'layouts/customer-auth');

$registerPage('/compte/inscription', 'pages/login', [
    'en' => 'Login / Register',
    'fr' => 'Connexion / Inscription',
], $loginPageData, 'layouts/customer-auth');

$registerLoginPost = function (string $fullPath, string $lang) use ($router) {
    $router->post($fullPath, function (Request $request) use ($lang) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $returnTo = $request->input('return_to');

        if (Auth::attempt((string) $request->input('email', ''), (string) $request->input('password', ''))) {
            if ($request->isAjax()) {
                return Response::json(['success' => true]);
            }
            Flash::success(Lang::t('auth.welcome_back'));

            return Response::redirect(Auth::safeRedirectTarget($returnTo, Lang::url('/compte')));
        }

        if ($request->isAjax()) {
            return Response::json(['success' => false, 'message' => Lang::t('auth.invalid_credentials')], 401);
        }

        $content = View::render('pages/login', [
            'returnTo' => $returnTo ?? Lang::url('/compte'),
            'loginError' => Lang::t('auth.invalid_credentials'),
            'registerError' => null,
        ]);

        return Response::html(View::render('layouts/customer-auth', [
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
        $email = trim((string) $request->input('email', ''));
        $firstName = trim((string) $request->input('first_name', ''));
        $lastName = trim((string) $request->input('last_name', ''));
        $password = (string) $request->input('password', '');
        if ($request->isAjax() && (
            !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || $password === ''
            || $firstName === '' || $lastName === '' || mb_strlen($firstName) > 100 || mb_strlen($lastName) > 100
        )) {
            return Response::json(['success' => false, 'message' => Lang::t('shop.register_fields')], 422);
        }

        if (User::findByEmail($email) !== null) {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => Lang::t('auth.email_already_used')], 409);
            }

            $content = View::render('pages/login', [
                'returnTo' => $returnTo ?? Lang::url('/compte'),
                'loginError' => null,
                'registerError' => Lang::t('auth.email_already_used'),
            ]);

            return Response::html(View::render('layouts/customer-auth', [
                'title' => 'Login / Register - The Grace Collections by D&G',
                'content' => $content,
            ]));
        }

        try {
            $userId = User::create($email, $password, $firstName, $lastName);
        } catch (\PDOException $error) {
            if ($request->isAjax() && ($error->errorInfo[1] ?? null) === 1062) {
                return Response::json(['success' => false, 'message' => Lang::t('auth.email_already_used')], 409);
            }
            throw $error;
        }
        Auth::loginAs($userId);
        MailService::make()->sendWelcomeEmail($email, $firstName);
        if ($request->isAjax()) {
            return Response::json(['success' => true], 201);
        }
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
    'en' => 'Forgot password',
    'fr' => 'Mot de passe oublié',
], static fn (Request $request) => ['requestSent' => $request->query('sent') === '1']);

$registerPage('/compte/reinitialiser', 'pages/forgot-password', [
    'en' => 'Reset password',
    'fr' => 'Réinitialiser le mot de passe',
], static function (Request $request): array {
    $incomingToken = $request->query('token');
    if ($incomingToken !== null) {
        unset($_SESSION['password_reset_token']);
        if (is_string($incomingToken) && PasswordReset::validUser($incomingToken) !== null) {
            $_SESSION['password_reset_token'] = $incomingToken;
        }
        return ['_redirect' => Lang::url('/compte/reinitialiser')];
    }

    $token = $_SESSION['password_reset_token'] ?? '';
    return ['resetPage' => true, 'validReset' => PasswordReset::validUser($token) !== null];
});

foreach (['' => 'en', '/en' => 'en', '/fr' => 'fr'] as $prefix => $language) {
    $router->post($prefix . '/compte/mot-de-passe-oublie', static function (Request $request) use ($language): Response {
        Lang::set($language);
        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $rawEmail = $request->input('email');
        $email = is_string($rawEmail) ? trim($rawEmail) : '';
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        if (!PublicFormLimit::allow('password-reset-ip', $ip, 10, 900)
            || !PublicFormLimit::allow('password-reset-email', strtolower($email), 3, 900)) {
            return Response::redirect(Lang::url('/compte/mot-de-passe-oublie') . '?sent=1', 303);
        }

        $user = strlen($email) <= 190 && filter_var($email, FILTER_VALIDATE_EMAIL) ? User::findByEmail($email) : null;
        if ($user !== null) {
            $token = PasswordReset::issue((int) $user['id']);
            if ($token !== null && !MailService::make()->sendPasswordReset($user['email'], $token)) {
                error_log('Password reset email could not be sent.');
            }
        }

        return Response::redirect(Lang::url('/compte/mot-de-passe-oublie') . '?sent=1', 303);
    });

    $router->post($prefix . '/compte/reinitialiser', static function (Request $request) use ($language): Response {
        Lang::set($language);
        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $password = $request->input('password');
        $confirmation = $request->input('password_confirmation');
        if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72
            || str_contains($password, "\0") || $password !== $confirmation) {
            Flash::error(Lang::t('account.invalid_password_change'));
            return Response::redirect(Lang::url('/compte/reinitialiser'), 303);
        }

        $token = $_SESSION['password_reset_token'] ?? '';
        if (!PasswordReset::consume($token, $password)) {
            unset($_SESSION['password_reset_token']);
            return Response::redirect(Lang::url('/compte/reinitialiser'), 303);
        }

        unset($_SESSION['password_reset_token'], $_SESSION['last_order_id']);
        Auth::logout();
        session_regenerate_id(true);
        Flash::success(Lang::t('auth.reset_done'));
        return Response::redirect(Lang::url('/compte/connexion'), 303);
    });
}

$orderLoginRedirect = static function (string $path): array {
    return ['_redirect' => Lang::url('/compte/connexion') . '?return_to=' . rawurlencode(Lang::url($path))];
};

$registerPage('/compte', 'pages/account-dashboard', [
    'en' => 'My Account',
    'fr' => 'Mon compte',
], static function () use ($orderLoginRedirect): array {
    $user = Auth::user();
    return $user === null ? $orderLoginRedirect('/compte') : ['accountUser' => $user];
});

$registerPage('/compte/commandes', 'pages/account-orders', [
    'en' => 'My Orders',
    'fr' => 'Mes commandes',
], static function () use ($orderLoginRedirect): array {
    $user = Auth::user();
    if ($user === null) {
        return $orderLoginRedirect('/compte/commandes');
    }

    return ['orders' => Order::forUser((int) $user['id'])];
});

$registerPage('/compte/commandes/{id}', 'pages/account-order-details', [
    'en' => 'Order details',
    'fr' => 'Détail de la commande',
], static function (Request $request, array $params) use ($orderLoginRedirect): ?array {
    if (!preg_match('/^[1-9][0-9]{0,9}$/D', $params['id'])) {
        return null;
    }

    $id = (int) $params['id'];
    $user = Auth::user();
    if ($user === null) {
        return $orderLoginRedirect('/compte/commandes/' . $id);
    }

    $order = Order::findForUser($id, (int) $user['id']);
    if ($order === null) {
        return null;
    }

    return [
        'order' => $order,
        'items' => OrderItem::detailsForOrder($id),
        '_pageTitle' => sprintf(Lang::t('account.order_number'), $id),
    ];
});

$registerPage('/compte/adresses', 'pages/account-addresses', [
    'en' => 'My Addresses',
    'fr' => 'Mes adresses',
], static function () use ($orderLoginRedirect): array {
    $user = Auth::user();
    return $user === null ? $orderLoginRedirect('/compte/adresses') : [
        'addresses' => Address::forUser((int) $user['id']),
        'accountUser' => $user,
    ];
});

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

        $wishlisted = $request->input('wishlisted') === '1' || !Wishlist::contains($userId, $productId);
        if ($wishlisted) {
            Wishlist::add($userId, $productId);
            $message = Lang::t('wishlist.added_toast');
        } else {
            Wishlist::remove($userId, $productId);
            $message = Lang::t('wishlist.removed_toast');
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

$registerWhatsAppSharePost = function (string $fullPath, string $lang) use ($router) {
    $router->post($fullPath, function (Request $request) use ($lang) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        $product = Product::find((int) $request->input('product_id', 0));
        if ($product === null) {
            return Response::json(['success' => false, 'message' => Lang::t('whatsapp.product_error')], 422);
        }

        $whatsapp = WhatsAppService::make();
        if (!$whatsapp->isConfigured()) {
            return Response::json(['success' => false, 'message' => Lang::t('whatsapp.fallback')], 503);
        }

        $phone = preg_replace('/[\s().-]/', '', trim((string) $request->input('phone', '')));
        if (!preg_match('/\A\+[1-9][0-9]{6,14}\z/', $phone)) {
            return Response::json(['success' => false, 'message' => Lang::t('whatsapp.form_error')], 422);
        }

        if (!PublicFormLimit::allow('whatsapp-share-ip', $_SERVER['REMOTE_ADDR'] ?? '', 5, 600)
            || !PublicFormLimit::allow('whatsapp-share-recipient', $phone, 3, 600)) {
            return Response::json(['success' => false, 'message' => Lang::t('forms.rate_limited')], 429);
        }

        if (!$whatsapp->sendProductShare(substr($phone, 1), $product)) {
            return Response::json(['success' => false, 'message' => Lang::t('whatsapp.fallback')], 502);
        }

        return Response::json(['success' => true, 'message' => Lang::t('whatsapp.sent')]);

    });
};

$registerWhatsAppSharePost('/produit/whatsapp', 'en');
$registerWhatsAppSharePost('/en/produit/whatsapp', 'en');
$registerWhatsAppSharePost('/fr/produit/whatsapp', 'fr');

$registerPage('/compte/details', 'pages/account-details', [
    'en' => 'Account Details',
    'fr' => 'Détails du compte',
], static function () use ($orderLoginRedirect): array {
    $user = Auth::user();
    return $user === null ? $orderLoginRedirect('/compte/details') : [
        'accountUser' => $user,
        'avatarToken' => CustomerAvatar::tokenForUser((int) $user['id']),
    ];
});

$router->get('/avatars/{token}', static function (Request $request, array $route): Response {
    $image = CustomerAvatar::image($route['token']);
    if ($image === null) return Response::notFound();

    return Response::html($image)
        ->withHeader('Content-Type', 'image/jpeg')
        ->withHeader('X-Content-Type-Options', 'nosniff')
        ->withHeader('Cache-Control', 'public, max-age=300');
});

$saveAccountAvatar = static function (Request $request, array $user): string {
    if (!PublicFormLimit::allow('customer-avatar', (string) $user['id'], 8, 600)) {
        return 'forms.rate_limited';
    }

    return CustomerAvatar::saveUpload((int) $user['id'], $_FILES['avatar'] ?? [])
        ? '' : 'account.avatar_error';
};

$saveAccountDetails = static function (Request $request, array $user): string {
    $fields = [
        'first_name' => trim((string) $request->input('fname', '')),
        'last_name' => trim((string) $request->input('lname', '')),
        'display_name' => trim((string) $request->input('dname', '')),
        'email' => trim((string) $request->input('email', '')),
    ];

    if ($fields['first_name'] === '' || $fields['last_name'] === '' || $fields['display_name'] === ''
        || mb_strlen($fields['first_name']) > 100 || mb_strlen($fields['last_name']) > 100
        || mb_strlen($fields['display_name']) > 100 || strlen($fields['email']) > 190
        || !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
        return 'account.invalid_details';
    }

    $currentPassword = (string) $request->input('cpassword', '');
    $newPassword = (string) $request->input('npassword', '');
    $confirmation = (string) $request->input('cnpassword', '');
    if ($newPassword !== '' || $confirmation !== '') {
        if (strlen($newPassword) < 8 || strlen($newPassword) > 72 || str_contains($newPassword, "\0") || $newPassword !== $confirmation) {
            return 'account.invalid_password_change';
        }
    }

    if (($newPassword !== '' || $fields['email'] !== $user['email'])
        && !password_verify($currentPassword, $user['password_hash'])) {
        return 'account.invalid_current_password';
    }

    try {
        return User::updateProfile($user, $fields, $newPassword) ? '' : 'account.retry_details';
    } catch (\PDOException $error) {
        if (($error->errorInfo[1] ?? null) === 1062) {
            return 'auth.email_already_used';
        }
        throw $error;
    }
};

$saveAccountAddress = static function (Request $request, array $user): string {
    $kind = $request->input('kind');
    if (!in_array($kind, Address::KINDS, true)) {
        return 'account.invalid_address';
    }

    $fields = [];
    foreach (Address::FIELD_LIMITS as $field => $limit) {
        $raw = $request->input($field);
        if (!is_string($raw)) {
            return 'account.invalid_address';
        }
        $value = trim($raw);
        if (mb_strlen($value) > $limit || ($value === '' && in_array($field, Address::REQUIRED, true))) {
            return 'account.invalid_address';
        }

        $fields[$field] = $value === '' ? null : $value;
    }

    Address::saveForUser((int) $user['id'], $kind, $fields);
    return '';
};

foreach (['' => 'en', '/en' => 'en', '/fr' => 'fr'] as $prefix => $language) {
    foreach (['/compte/details' => $saveAccountDetails, '/compte/details/avatar' => $saveAccountAvatar, '/compte/adresses' => $saveAccountAddress] as $path => $save) {
        $router->post($prefix . $path, static function (Request $request) use ($language, $path, $save, $orderLoginRedirect): Response {
            Lang::set($language);
            $returnPath = $path === '/compte/details/avatar' ? '/compte/details' : $path;
            $user = Auth::user();
            if ($user === null) {
                return Response::redirect($orderLoginRedirect($returnPath)['_redirect'], 303);
            }
            if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
                return Response::html('', 419);
            }

            $error = $save($request, $user);
            if ($error === '') {
                Flash::success(Lang::t('account.changes_saved'));
            } else {
                Flash::error(Lang::t($error));
            }

            $kind = $request->input('kind');
            $fragment = $path === '/compte/adresses' && in_array($kind, Address::KINDS, true) ? '#address-' . $kind : '';
            return Response::redirect(Lang::url($returnPath) . ($path === '/compte/details/avatar' ? '#profile-avatar' : $fragment), 303);
        });
    }
}

foreach (['' => 'en', '/en' => 'en', '/fr' => 'fr'] as $prefix => $language) {
    $router->get($prefix . '/compte/telechargements', static function () use ($language): Response {
        Lang::set($language);
        return Response::redirect(Lang::url('/compte/commandes'));
    });
}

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
        '_metaImage' => $post['featured_image'] ?? '/assets/images/og-image.jpg',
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
], fn () => [
    '_metaDescription' => \App\Models\EditorialContent::text('about.why_choose_intro'),
    'aboutLayout' => \App\Models\AboutPageLayout::settings(),
]);

foreach (['' => 'en', '/en' => 'en', '/fr' => 'fr'] as $prefix => $language) {
    $router->get($prefix . '/temoignages', static function () use ($language): Response {
        Lang::set($language);
        return Response::redirect(Lang::url('/boutique'), 301);
    });
}

$registerPage('/faq', 'pages/faqs', [
    'en' => 'FAQ',
    'fr' => 'FAQ',
]);

$registerPage('/contact', 'pages/contact', [
    'en' => 'Contact Us',
    'fr' => 'Contact',
], fn () => ['_metaDescription' => \App\Models\EditorialContent::text('contact.intro')]);

$registerContactPost = function (string $fullPath, string $lang) use ($router) {
    $router->post($fullPath, function (Request $request) use ($lang) {
        Lang::set($lang);

        if (!Csrf::verify((string) $request->input('csrf_token', ''))) {
            return Response::html('', 419);
        }

        if (!PublicFormLimit::allow('contact-ip', $_SERVER['REMOTE_ADDR'] ?? '', 5, 600)) {
            return Response::html(Lang::t('forms.rate_limited'));
        }

        $firstName = trim((string) $request->input('fname', ''));
        $lastName = trim((string) $request->input('lname', ''));
        $email = trim((string) $request->input('email', ''));
        $phone = trim((string) $request->input('phone', ''));
        $message = trim((string) $request->input('message', ''));

        if ($firstName === '' || $lastName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === ''
            || mb_strlen($firstName) > 100 || mb_strlen($lastName) > 100 || strlen($email) > 190
            || mb_strlen($phone) > 40 || mb_strlen($message) > 5000) {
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

        if (!PublicFormLimit::allow('newsletter-ip', $_SERVER['REMOTE_ADDR'] ?? '', 10, 600)) {
            $message = Lang::t('forms.rate_limited');
            if ($isAjax) {
                return Response::json(['success' => false, 'message' => $message], 429);
            }
            Flash::error($message);
            return Response::redirect($redirectTo, 303);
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

        $sessionId = $request->query('session_id');
        if (is_string($sessionId) && StripeService::acceptsCheckoutId($sessionId)) {
            $user = Auth::user();
            if ($user === null) {
                $returnTo = Lang::url('/commande/confirmation') . '?session_id=' . rawurlencode($sessionId);
                return Response::redirect(Lang::url('/compte/connexion') . '?return_to=' . rawurlencode($returnTo));
            }
            $order = Order::findByStripeSessionId($sessionId, (int) $user['id']);
            if ($order === null) {
                return Response::notFound();
            }
            try {
                if (StripeService::confirmCheckout($order, $sessionId)) {
                    $_SESSION['last_order_id'] = (int) $order['id'];

                    return Response::redirect(Lang::url('/commande/confirmation'), 303);
                }
            } catch (\Stripe\Exception\ApiErrorException $error) {
                error_log('Stripe checkout confirmation: ' . $error::class . ' (' . ($error->getStripeCode() ?? 'no_code') . ')');
            }

            Flash::error(Lang::t('checkout.confirmation_error'));
            return Response::redirect(Lang::url('/commande'));
        }
        if ($sessionId !== null) {
            return Response::notFound();
        }

        $orderId = $_SESSION['last_order_id'] ?? null;
        $order = $orderId !== null ? Order::find((int) $orderId) : null;

        if ($order === null || ($order['user_id'] !== null && (int) $order['user_id'] !== (int) ($_SESSION['user_id'] ?? 0))) {
            return Response::notFound();
        }

        $items = array_map(static function (array $item): array {
            $images = ProductImage::forProduct((int) $item['product_id']);
            $item['image'] = $images[0]['url'] ?? '/assets/images/og-image.jpg';
            return $item;
        }, OrderItem::detailsForOrder((int) $order['id']));

        $content = View::render('pages/order-confirmation', [
            'order' => $order,
            'items' => $items,
        ]);

        return Response::html(View::render('layouts/base', [
            'title' => Lang::t('confirmation.title') . ' - The Grace Collections by D&G',
            'robots' => 'noindex, nofollow',
            'content' => $content,
        ]));
    });
};

$registerConfirmation('/commande/confirmation', 'en');
$registerConfirmation('/en/commande/confirmation', 'en');
$registerConfirmation('/fr/commande/confirmation', 'fr');

$router->get('/products/{slug}', static function (Request $request, array $params) use ($renderNotFound): Response {
    $product = Product::findBySlug(rawurldecode($params['slug']));
    if ($product === null) {
        return $renderNotFound('en');
    }

    return Response::redirect('/en/produit/' . rawurlencode($product['slug']), 301);
});

$router->get('/sitemap.xml', function () {
    $baseUrl = config('app.url');
    $staticPaths = [
        '/', '/boutique', '/a-propos', '/faq', '/contact',
        '/cgv', '/confidentialite', '/livraison', '/retours',
    ];

    foreach (Category::withProducts() as $category) {
        $staticPaths[] = '/boutique?categorie=' . rawurlencode($category['slug']);
    }

    foreach (Product::allSlugs() as $slug) {
        $staticPaths[] = '/produit/' . rawurlencode($slug);
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

    foreach ($staticPaths as $path) {
        $urls = [];
        foreach (Lang::SUPPORTED as $language) {
            $urls[$language] = htmlspecialchars($baseUrl . '/' . $language . ($path === '/' ? '' : $path), ENT_QUOTES | ENT_XML1, 'UTF-8');
        }
        $alternates = '';
        foreach ($urls + ['x-default' => $urls[Lang::DEFAULT]] as $language => $url) {
            $alternates .= '<xhtml:link rel="alternate" hreflang="' . $language . '" href="' . $url . '"/>';
        }
        foreach ($urls as $url) {
            $xml .= '<url><loc>' . $url . '</loc>' . $alternates . '</url>' . "\n";
        }
    }

    $xml .= '</urlset>';

    return Response::xml($xml);
});

$router->get('/merchant-feed.xml', static fn (): Response =>
    Response::xml(\App\Services\MerchantFeed::xml((string) config('app.url')))
);

$router->get('/_ebay-oauth/start', function (Request $request): Response {
    $setupKey = (string) config('ebay.oauth_setup_key');
    if ($setupKey === '' || !hash_equals($setupKey, (string) $request->query('key', ''))) {
        return Response::html('Forbidden', 403);
    }

    return Response::redirect(\App\Services\EbayTokens::begin())->withHeader('Referrer-Policy', 'no-referrer');
});

$router->get('/_ebay-oauth/callback', function (Request $request): Response {
    $state = $request->query('state');
    if (!is_string($state) || !\App\Services\EbayTokens::consumeState($state)) {
        return Response::html('Autorisation expirée ou inconnue. Relancez la connexion depuis D&amp;G.', 403);
    }
    $code = $request->query('code');
    if (!is_string($code) || $code === '' || $request->query('error')) {
        return Response::html('Autorisation eBay annulée ou refusée.', 400);
    }
    try {
        $tokens = \App\Services\EbayOAuth::make()->exchangeCode($code);
        \App\Services\EbayTokens::connect($tokens);
    } catch (\RuntimeException $e) {
        return Response::html('<p>' . htmlspecialchars($e->getMessage()) . '</p>', 502);
    }
    return Response::html('Compte eBay connecté. Renouvellement automatique activé. Retournez dans l’administration D&amp;G.')
        ->withHeader('Cache-Control', 'no-store')->withHeader('Referrer-Policy', 'no-referrer');
});
