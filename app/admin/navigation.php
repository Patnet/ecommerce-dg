<?php

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Lang;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\StoreNavigation;

$editNavigation = static function (Request $request) use ($requireAdmin): Response {
    if ($denied = $requireAdmin(true)) return $denied;
    $group = $request->query('zone', 'menu');
    $locale = $request->query('lang', 'fr');
    if (!is_string($group) || !isset(StoreNavigation::GROUPS[$group])
        || !is_string($locale) || !in_array($locale, Lang::SUPPORTED, true)) {
        return Response::notFound();
    }

    Lang::set($locale);
    $links = StoreNavigation::links($group);
    $adminPath = '/admin/navigation';
    $pageTitle = 'Navigation';
    $editorUrl = $adminPath . '?' . http_build_query(['zone' => $group, 'lang' => $locale]);
    $saved = $request->query('saved') === '1';
    $error = null;
    if ($request->method() === 'POST') {
        $token = $request->input('csrf_token');
        if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);
        $labels = $request->input('label', []);
        $urls = $request->input('url', []);
        $menus = $request->input('mega', []);
        if (!is_array($labels) || !is_array($urls) || !is_array($menus)
            || count($labels) !== count($urls) || count($labels) !== count($menus) || count($labels) > 30) {
            $error = 'Vérifiez les lignes de navigation. Trente liens maximum par zone.';
        } else {
            $links = [];
            $hasMega = false;
            foreach ($labels as $index => $label) {
                $label = is_string($label) ? trim($label) : '';
                $url = is_string($urls[$index] ?? null) ? trim($urls[$index]) : '';
                $mega = $group === 'menu' && ($menus[$index] ?? null) === '1';
                $links[] = compact('label', 'url', 'mega');
                if ($label === '' || mb_strlen($label) > 80 || !StoreNavigation::validUrl($url)) {
                    $error = 'Chaque lien doit avoir un libellé et une adresse interne ou HTTPS valide.';
                }
                if ($mega && ($hasMega || StoreNavigation::href($url) !== Lang::url('/boutique'))) {
                    $error = 'Associez le sous-menu à un seul lien pointant vers /boutique.';
                }
                $hasMega = $hasMega || $mega;
            }
        }
        if ($error === null) {
            Database::connection()->prepare('INSERT INTO settings (setting_key,setting_value) VALUES (?,?)
                ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')
                ->execute([StoreNavigation::key($group, $locale), json_encode($links, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
            return Response::redirect($editorUrl . '&saved=1', 303);
        }
    }

    return Response::html(View::render('admin/navigation', compact('links','group','locale','adminPath','pageTitle','editorUrl','saved','error')),
        $error === null ? 200 : 422);
};

$router->get('/admin/navigation', $editNavigation);
$router->post('/admin/navigation', $editNavigation);
