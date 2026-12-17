<?php

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\StorefrontCampaign;
use App\Services\CatalogImportPreview;
use App\Services\EbayListingPreview;

$isLocalAdmin = static function (): bool {
    if (config('app.admin_public_access') === true) {
        return true;
    }

    $host = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '', 2)[0]);

    return config('app.env') === 'local'
        && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
        && in_array($host, ['dg.local', 'localhost', '127.0.0.1'], true);
};

require __DIR__ . '/access.php';

$router->get('/admin', static function (Request $request) use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) {
        return $denied;
    }

    $db = Database::connection();
    $stats = $db->query(
        "SELECT
            (SELECT COUNT(*) FROM products) AS products,
            (SELECT COUNT(*) FROM categories) AS categories,
            (SELECT COUNT(*) FROM users) AS customers,
            (SELECT COUNT(*) FROM products WHERE sale_price_cents < price_cents) AS discounts"
    )->fetch();
    $periods = \App\Models\Order::SALES_PERIODS;
    $period = $request->query('period');
    $period = is_string($period) && isset($periods[$period]) ? $period : 'all';
    $filter = "o.status = 'paid'";
    $params = [];
    if ($period !== 'all') {
        $filter .= ' AND o.created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)';
        $params[] = (int) $period;
    }

    $summary = $db->prepare("SELECT COUNT(*) AS order_count, COALESCE(SUM(o.total_cents), 0) AS total_cents,
        COALESCE(ROUND(AVG(o.total_cents)), 0) AS average_cents FROM orders o WHERE $filter");
    $summary->execute($params);
    $sales = $summary->fetch();
    $costs = $db->prepare("SELECT
        COALESCE(SUM(i.quantity), 0) AS total_units,
        COALESCE(SUM(CASE WHEN i.unit_purchase_cost_cents IS NOT NULL THEN i.quantity END), 0) AS known_units,
        COALESCE(SUM(CASE WHEN i.unit_purchase_cost_cents IS NOT NULL THEN i.quantity * i.unit_price_cents END), 0) AS known_sales_cents,
        COALESCE(SUM(i.quantity * i.unit_purchase_cost_cents), 0) AS known_cost_cents
        FROM orders o JOIN order_items i ON i.order_id = o.id WHERE $filter");
    $costs->execute($params);
    $margin = $costs->fetch();
    $ranking = $db->prepare("SELECT p.id, p.name, SUM(i.quantity) AS quantity,
        SUM(i.quantity * i.unit_price_cents) AS item_total_cents
        FROM orders o JOIN order_items i ON i.order_id = o.id JOIN products p ON p.id = i.product_id
        WHERE $filter GROUP BY p.id, p.name ORDER BY quantity DESC, p.id LIMIT 5");
    $ranking->execute($params);
    $topProducts = $ranking->fetchAll();
    $dailyTotals = $db->query("SELECT DATE(created_at) AS day, SUM(total_cents) AS total
        FROM orders WHERE status = 'paid' AND created_at >= CURRENT_DATE - INTERVAL 6 DAY
        GROUP BY DATE(created_at)")->fetchAll(PDO::FETCH_KEY_PAIR);
    $today = new DateTimeImmutable((string) $db->query('SELECT CURRENT_DATE')->fetchColumn());
    $dailySales = [];
    for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
        $day = $today->modify("-$daysAgo days");
        $dailySales[$day->format('d/m')] = (int) ($dailyTotals[$day->format('Y-m-d')] ?? 0);
    }
    $orders = $db->query('SELECT id, created_at, status, total_cents FROM orders ORDER BY id DESC LIMIT 6')->fetchAll();
    $orderLabels = \App\Models\OrderItem::labelsByOrder(array_column($orders, 'id'));
    $actions = [];
    foreach (\App\Models\Order::ADMIN_QUEUES as $key => [$label, $condition]) {
        $actions[$key] = [$label, (int) $db->query("SELECT COUNT(*) FROM orders WHERE $condition")->fetchColumn()];
    }
    $campaign = StorefrontCampaign::active();
    $countries = \App\Models\CountryActivity::breakdown($period, $filter, $params);
    $countryPerPage = 5;
    $pages = max(1, (int) ceil(count($countries) / $countryPerPage));
    $rawCountryPage = $request->query('pays', 1);
    $page = is_scalar($rawCountryPage) ? min($pages, max(1, (int) $rawCountryPage)) : 1;
    $countries = array_slice($countries, ($page - 1) * $countryPerPage, $countryPerPage, true);
    $adminPath = '/admin';
    $paginationPageParam = 'pays';
    $paginationFilters = $period === 'all' ? [] : ['period' => $period];
    $paginationAnchor = '#dashboard-country-title';
    $maintenance = \App\Services\StorefrontMaintenance::status();

    return Response::html(View::render('admin/dashboard', compact(
        'stats', 'orders', 'orderLabels', 'campaign', 'periods', 'period', 'sales', 'topProducts', 'margin', 'dailySales', 'actions', 'countries', 'maintenance',
        'page', 'pages', 'adminPath', 'paginationPageParam', 'paginationFilters', 'paginationAnchor'
    )));
});

$router->post('/admin/catalogue/ebay/connexion', static function (Request $request) use ($requireAdmin): Response {
    if ($denied = $requireAdmin(true)) return $denied;
    $token = $request->input('csrf_token');
    if (!is_string($token) || !Csrf::verify($token)) return Response::html('Session expirée.', 419);
    return Response::redirect(\App\Services\EbayTokens::begin(), 303)->withHeader('Referrer-Policy', 'no-referrer');
});

$ebayPreview = static function (Request $request) use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) {
        return $denied;
    }

    $categories = \App\Models\Category::tree();
    $existingId = null;
    $url = '';
    $listing = null;
    $matches = [];
    $error = null;
    $status = 200;
    if ($request->method() === 'POST') {
        $csrf = $request->input('csrf_token');
        if (!is_string($csrf) || !Csrf::verify($csrf)) {
            return Response::html('La session a expiré. Rechargez la page de prévisualisation.', 419);
        }
        $input = $request->input('url');
        if (!is_string($input) || strlen($input) > 2048) {
            $error = 'Saisissez une URL d’annonce eBay valide.';
            $status = 422;
        } else {
            $url = trim($input);
            try {
                $listing = EbayListingPreview::fetch($url);
                $existingId = \App\Services\EbayProductImport::linked($listing['id']);
                if ($request->input('action') === 'import') {
                    if ($existingId !== null) return Response::redirect('/admin/produits/' . $existingId, 303);
                    if ($request->input('confirmed') !== '1' || $request->input('item_id') !== $listing['id']
                        || $request->input('title') !== $listing['title']) {
                        throw new InvalidArgumentException('Vérifiez à nouveau l’annonce avant de confirmer l’import.');
                    }
                    $category = $request->input('category_id');
                    $id = \App\Services\EbayProductImport::create($listing, is_string($category) ? (int) $category : 0, $request->input('reviewed') === '1');
                    return Response::redirect('/admin/produits/' . $id . '?saved=1', 303);
                }
            } catch (InvalidArgumentException $exception) {
                $error = $exception->getMessage();
                $status = 422;
            } catch (RuntimeException $exception) {
                $error = $exception->getMessage();
                $status = 502;
            }

            if ($listing !== null) {
                $matches = CatalogImportPreview::candidates(
                    $listing['title'],
                    CatalogImportPreview::catalog(Database::connection())
                );
            }
        }
    }

    $ebayConnected = \App\Services\EbayTokens::renewable();
    return Response::html(View::render('admin/ebay-preview', compact('url', 'listing', 'matches', 'error', 'categories', 'existingId', 'ebayConnected')), $status);
};
$router->get('/admin/catalogue/ebay', $ebayPreview);
$router->post('/admin/catalogue/ebay', $ebayPreview);


require_once __DIR__ . '/management-actions.php';
require_once __DIR__ . '/operation-functions.php';
require __DIR__ . '/operations.php';
require __DIR__ . '/management.php';

require __DIR__ . '/catalogue.php';
require __DIR__ . '/categories.php';

require __DIR__ . '/editorial.php';
require __DIR__ . '/homepage.php';
require __DIR__ . '/about-page.php';
require __DIR__ . '/navigation.php';
require __DIR__ . '/ebay-csv.php';
require __DIR__ . '/supplier-stock.php';
