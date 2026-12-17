<?php

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Setting;
use App\Services\StorefrontMaintenance;

$settings = [
    'contact_email' => ['E-mail de contact', 'thegracecollectionsbydg@gmail.com', 'email'],
    'contact_phone_tel' => ['Téléphone international et WhatsApp du footer', '+447466548996', 'tel'],
    'contact_phone_display' => ['Téléphone affiché', '07466 548996', 'tel'],
    'storefront_maintenance_start' => ['Début', '', 'datetime-local'],
    'storefront_maintenance_end' => ['Fin et réouverture', '', 'datetime-local'],
    'storefront_maintenance' => ['Mode maintenance', '0', 'select'],
    'storefront_maintenance_message_fr' => ['Message en français', '', 'text'],
    'storefront_maintenance_message_en' => ['Message en anglais', '', 'text'],
    'admin_totp_enabled' => ['Double authentification', '1', 'select'],
    'return_policy_days' => ['Délai de retour (jours)', '14', 'number'],
    'shipping_flat_rate_cents' => ['Tarif livraison standard (en pence, ex. 399 = £3.99)', '399', 'number'],
    'home_banner_image' => ['Visuel d’accueil (chemin dans /assets/images/)', '/assets/images/home-banner-dg.webp', 'text'],
    'contact_editorial_image' => ['Visuel Contact (chemin dans /assets/images/)', '/assets/images/contact-dg-gi.webp', 'text'],
    'analytics_ga_id' => ['Identifiant Google Analytics (ex. G-XXXXXXXXXX)', '', 'text'],
    'analytics_meta_pixel_id' => ['Identifiant Meta Pixel (ex. 123456789012345)', '', 'text'],
];

foreach (\App\Models\SocialLinks::NETWORKS as $network => [$label]) {
    $settings['social_' . $network] = [$label, '', 'url'];
}

foreach (['arrivages' => 'Arrivages', 'soldes' => 'Soldes et campagnes', 'reglages' => 'Réglages'] as $section => $pageTitle) {
    $manage = static function (Request $request) use ($requireAdmin, $adminPage, $section, $pageTitle, $settings): Response {
        if ($denied = $requireAdmin($section === 'reglages')) {
            return $denied;
        }

        $db = Database::connection();
        $adminPath = '/admin/' . $section;
        $error = null;
        $telegramChatIds = null;
        $b2TestError = null;
        $saved = $request->query('saved') === '1';

        if ($request->method() === 'POST') {
            $token = $request->input('csrf_token');
            if (!is_string($token) || !Csrf::verify($token)) {
                return Response::html('La session a expiré. Rechargez la page.', 419);
            }

            try {
                $integration = $request->input('integration');
                if ($section === 'reglages' && $integration === 'telegram_discover') {
                    $telegramChatIds = \App\Services\TelegramOrderAlert::discoverChatIds();
                } elseif ($section === 'reglages' && is_string($integration)) {
                    if ($integration === 'telegram_test') {
                        if (!\App\Services\TelegramOrderAlert::send('D&G · Réglages Telegram opérationnels.')) {
                            throw new InvalidArgumentException('Le test Telegram a échoué. Vérifiez le jeton, la conversation et les droits du bot.');
                        }
                    } elseif ($integration === 'b2_test') {
                        try {
                            (new \App\Services\B2Client(
                                (string) config('b2.key_id'),
                                (string) config('b2.app_key'),
                                (string) config('b2.bucket_id')
                            ))->verifyWriteAccess();
                        } catch (RuntimeException $exception) {
                            throw new InvalidArgumentException($exception->getMessage(), 0, $exception);
                        }
                        return Response::redirect($adminPath . '?b2=ok#integration-b2', 303);
                    } else {
                        \App\Services\IntegrationSettings::save($db, $request, $integration);
                    }
                } else {
                    saveAdminChange($db, $section, $request, $settings);
                }
                if ($telegramChatIds === null) {
                    $returnPage = max(1, (int) $request->query('page', 1));
                    $redirect = ['page' => $returnPage, 'saved' => '1'];
                    if ($section === 'soldes' && $request->query('filtre') === 'remises') $redirect['filtre'] = 'remises';
                    $anchor = $section === 'reglages' && is_string($integration)
                        ? '#integration-' . ($integration === 'telegram_test' ? 'telegram' : $integration)
                        : '';
                    return Response::redirect($adminPath . '?' . http_build_query($redirect) . $anchor, 303);
                }
            } catch (InvalidArgumentException $exception) {
                $error = $exception->getMessage();
                if ($section === 'reglages' && in_array($integration ?? null, ['b2', 'b2_test'], true)) {
                    $b2TestError = $error;
                }
            }
        }

        $page = $pages = 1;
        $products = $campaignProducts = $variants = $campaigns = $paginationFilters = $linkedProducts = [];
        $campaign = [];
        $campaignFormOpen = false;
        $saleFormId = 0;
        $submittedSale = '';
        $discountCount = 0;
        $stockInput = [];
        if ($section === 'soldes') {
            $filter = $request->query('filtre') === 'remises';
            $where = $filter ? ' WHERE sale_price_cents < price_cents' : '';
            $discountCount = (int) $db->query('SELECT COUNT(*) FROM products WHERE sale_price_cents < price_cents')->fetchColumn();
            [$page, $pages, $offset, $limit] = $adminPage($request, (int) $db->query('SELECT COUNT(*) FROM products' . $where)->fetchColumn());
            $products = $db->query("SELECT p.*, (SELECT url FROM product_images WHERE product_id=p.id ORDER BY sort_order,id LIMIT 1) AS image
                FROM products p $where ORDER BY created_at DESC, id DESC LIMIT $limit OFFSET $offset")->fetchAll();
            $paginationFilters = $filter ? ['filtre' => 'remises'] : [];
            $campaignProducts = $db->query('SELECT id, name FROM products ORDER BY name, id')->fetchAll();
            $campaigns = $db->query('SELECT *, UTC_TIMESTAMP() AS current_utc FROM storefront_campaigns ORDER BY starts_at DESC, id DESC')->fetchAll();
            $requestedId = $request->query('campagne');
            $action = $request->input('action');
            $campaignFormOpen = $requestedId !== null || ($error !== null && $action === 'campaign');
            $submittedSale = is_string($request->input('sale')) ? $request->input('sale') : '';
            $saleFormId = $error !== null && $action === 'sale' ? (int) $request->input('id') : 0;
            foreach ($campaigns as $record) {
                if ((string) $record['id'] === $requestedId) {
                    $campaign = $record;
                    $links = $db->prepare('SELECT product_id FROM storefront_campaign_products WHERE campaign_id=? ORDER BY sort_order');
                    $links->execute([(int) $record['id']]);
                    $linkedProducts = array_map('intval', $links->fetchAll(PDO::FETCH_COLUMN));
                    break;
                }
            }
        }
        if ($section === 'arrivages') {
            $variants = $db->query('SELECT v.id, v.name, v.value, v.stock_qty, p.id AS product_id, p.name AS product FROM product_variants v JOIN products p ON p.id = v.product_id ORDER BY p.name, v.id')->fetchAll();
            $idInput = $request->input('id');
            $quantityInput = $request->input('quantity');
            $stockInput = [
                'id' => is_string($idInput) ? $idInput : '',
                'action' => $request->input('stock_action') === 'set' ? 'set' : 'add',
                'quantity' => is_string($quantityInput) ? $quantityInput : '',
            ];
        }
        $values = $section === 'reglages'
            ? array_map(static fn ($key, $field) => Setting::get($key, $field[1]), array_keys($settings), array_values($settings))
            : [];

        $adminLogins = [];
        $loginPage = $loginPages = 1;
        if ($section === 'reglages') {
            $loginPerPage = 5;
            $loginPages = max(1, (int) ceil(\App\Models\AdminLoginHistory::count() / $loginPerPage));
            $rawLoginPage = $request->query('connexions', 1);
            $loginPage = is_scalar($rawLoginPage) ? min($loginPages, max(1, (int) $rawLoginPage)) : 1;
            $adminLogins = \App\Models\AdminLoginHistory::recent($loginPerPage, ($loginPage - 1) * $loginPerPage);
        }

        return Response::html(View::render('admin/management', compact(
            'section', 'pageTitle', 'adminPath', 'saved', 'error', 'products', 'campaignProducts', 'page', 'pages', 'variants', 'campaigns', 'campaign', 'linkedProducts', 'campaignFormOpen', 'saleFormId', 'submittedSale', 'discountCount', 'paginationFilters', 'settings', 'values', 'stockInput', 'telegramChatIds', 'b2TestError', 'adminLogins', 'loginPage', 'loginPages'
        )), $error === null ? 200 : 422);
    };

    $router->get('/admin/' . $section, $manage);
    $router->post('/admin/' . $section, $manage);
}

$maintenancePreviewPath = '/admin/reglages/maintenance/apercu';
$router->post($maintenancePreviewPath, static function (Request $request) use ($requireAdmin, $maintenancePreviewPath): Response {
    if ($denied = $requireAdmin(true)) return $denied;
    $token = $request->input('csrf_token');
    if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);

    $preview = [];
    foreach (['fr', 'en'] as $lang) {
        $message = $request->input('storefront_maintenance_message_' . $lang);
        $preview[$lang] = is_string($message) ? mb_substr(trim($message), 0, 190) : '';
    }
    $end = $request->input('storefront_maintenance_end');
    try {
        $preview['end'] = StorefrontMaintenance::utcFromLondon(is_string($end) ? $end : '');
    } catch (InvalidArgumentException $exception) {
        return Response::html(htmlspecialchars($exception->getMessage()), 422);
    }
    $_SESSION['admin_maintenance_preview'] = $preview;
    return Response::redirect($maintenancePreviewPath . '?lang=fr', 303);
});

$router->get($maintenancePreviewPath, static function (Request $request) use ($requireAdmin, $maintenancePreviewPath): Response {
    if ($denied = $requireAdmin(true)) return $denied;
    $lang = $request->query('lang') === 'en' ? 'en' : 'fr';
    $preview = $_SESSION['admin_maintenance_preview'] ?? [];
    $message = $preview[$lang] ?? Setting::get('storefront_maintenance_message_' . $lang, '');
    $end = $preview['end'] ?? Setting::get('storefront_maintenance_end', '');
    $reopensAt = $end === '' ? null : new DateTimeImmutable($end, new DateTimeZone('UTC'));
    $previewPath = $maintenancePreviewPath;

    return Response::html(View::render('pages/maintenance', compact('lang', 'message', 'reopensAt', 'previewPath')))
        ->withHeader('Cache-Control', 'no-store')
        ->withHeader('X-Robots-Tag', 'noindex');
});
