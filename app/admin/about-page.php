<?php

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\AboutPageLayout;
use App\Models\Category;

$editAbout = static function (Request $request) use ($requireAdmin): Response {
    if ($denied = $requireAdmin(true)) return $denied;
    $db = Database::connection();
    $layout = AboutPageLayout::settings();
    $categories = array_column(Category::withProducts(), 'name', 'slug');
    $photos = editorCataloguePhotos($db);
    foreach (AboutPageLayout::VISUALS as [$label, $path]) {
        $photos[$path] = 'Visuel d’origine · ' . $label;
    }
    $adminPath = '/admin/a-propos';
    $pageTitle = 'À propos';
    $error = null;
    $saved = $request->query('saved') === '1';

    if ($request->method() === 'POST') {
        $token = $request->input('csrf_token');
        if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);
        $order = $request->input('order', []);
        $links = $request->input('categories', []);
        $visuals = $request->input('visuals', []);
        $expectedOrder = array_keys(AboutPageLayout::BLOCKS);
        $providedOrder = is_array($order) ? $order : [];
        sort($expectedOrder);
        sort($providedOrder);
        if ($providedOrder !== $expectedOrder || !is_array($links) || !is_array($visuals)) {
            $error = 'Vérifiez l’ordre des blocs et les champs de la page.';
        } else {
            $cleanLinks = [];
            $cleanVisuals = [];
            foreach (AboutPageLayout::CATEGORIES as $slot => $default) {
                $slug = $links[$slot] ?? '';
                if (!is_string($slug) || !isset($categories[$slug])) {
                    $error = 'Choisissez une catégorie du catalogue pour chaque encart.';
                    break;
                }
                $cleanLinks[$slot] = $slug;
            }
            foreach (AboutPageLayout::VISUALS as $slot => $definition) {
                $url = $visuals[$slot] ?? '';
                if (!is_string($url) || ($url !== '' && !isset($photos[$url]))) {
                    $error = 'Choisissez les photos dans la bibliothèque proposée.';
                    break;
                }
                if ($url !== '') $cleanVisuals[$slot] = $url;
            }
            if ($error === null) {
                $db->prepare("INSERT INTO settings (setting_key,setting_value) VALUES ('about_page_layout',?)
                    ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)")
                    ->execute([json_encode(['order' => array_values($order), 'categories' => $cleanLinks, 'visuals' => $cleanVisuals], JSON_THROW_ON_ERROR)]);
                return Response::redirect($adminPath . '?saved=1', 303);
            }
        }
    }

    return Response::html(View::render('admin/about-page', compact('adminPath','pageTitle','layout','categories','photos','saved','error')),
        $error === null ? 200 : 422);
};

$router->get('/admin/a-propos', $editAbout);
$router->post('/admin/a-propos', $editAbout);
