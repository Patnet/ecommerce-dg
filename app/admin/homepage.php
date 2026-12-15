<?php

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Category;
use App\Models\HomepageLayout;

$editHomepage = static function (Request $request) use ($requireAdmin): Response {
    if ($denied = $requireAdmin(true)) return $denied;
    $db = Database::connection();
    $layout = HomepageLayout::settings();
    $products = $db->query('SELECT slug,name FROM products ORDER BY name,id')->fetchAll(PDO::FETCH_KEY_PAIR);
    $photos = editorCataloguePhotos($db);
    $photos += [
        '/assets/images/home-banner-dg.webp' => 'Bannière D&G',
        '/assets/images/contact-dg-gi.webp' => 'Visuel Contact D&G',
    ];
    $visualSlots = ['collection_1' => 'Première collection', 'collection_2' => 'Deuxième collection', 'newsletter' => 'Fenêtre newsletter'];
    foreach (Category::withProducts() as $category) {
        $visualSlots['category_' . $category['id']] = 'Catégorie · ' . $category['name'];
    }

    $adminPath = '/admin/accueil';
    $pageTitle = 'Accueil';
    $saved = $request->query('saved') === '1';
    $error = null;
    if ($request->method() === 'POST') {
        $token = $request->input('csrf_token');
        if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);
        $order = $request->input('order', []);
        $essentials = $request->input('essentials', []);
        $visuals = $request->input('visuals', []);
        try {
            if (!is_array($order) || count($order) !== count(HomepageLayout::BLOCKS)) {
                throw new InvalidArgumentException('L’ordre de tous les blocs est requis.');
            }
            $cleanOrder = [];
            foreach ($order as $block) {
                if (!is_string($block) || !isset(HomepageLayout::BLOCKS[$block]) || in_array($block, $cleanOrder, true)) {
                    throw new InvalidArgumentException('Chaque bloc doit apparaître une seule fois.');
                }
                $cleanOrder[] = $block;
            }
            if (!is_array($essentials) || count($essentials) > 4 || !is_array($visuals)) {
                throw new InvalidArgumentException('Sélectionnez jusqu’à quatre articles et des visuels du catalogue.');
            }
            $cleanProducts = [];
            foreach ($essentials as $slug) {
                if ($slug === '') continue;
                if (!is_string($slug) || !isset($products[$slug]) || in_array($slug, $cleanProducts, true)) {
                    throw new InvalidArgumentException('Sélectionnez des articles distincts du catalogue.');
                }
                $cleanProducts[] = $slug;
            }
            $cleanPhotos = [];
            foreach ($visuals as $slot => $url) {
                if (!isset($visualSlots[$slot]) || !is_string($url) || ($url !== '' && !isset($photos[$url]))) {
                    throw new InvalidArgumentException('Sélectionnez un visuel de la liste.');
                }
                if ($url !== '') $cleanPhotos[$slot] = $url;
            }
            $layout = ['order' => $cleanOrder, 'essentials' => $cleanProducts, 'visuals' => $cleanPhotos];
            $db->prepare("INSERT INTO settings (setting_key,setting_value) VALUES ('homepage_layout',?)
                ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)")
                ->execute([json_encode($layout, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
            return Response::redirect($adminPath . '?saved=1', 303);
        } catch (InvalidArgumentException $exception) {
            $error = $exception->getMessage();
        }
    }
    return Response::html(View::render('admin/homepage', compact(
        'adminPath', 'pageTitle', 'layout', 'products', 'photos', 'visualSlots', 'saved', 'error'
    )), $error === null ? 200 : 422);
};

$router->get('/admin/accueil', $editHomepage);
$router->post('/admin/accueil', $editHomepage);
