<?php

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Lang;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\EditorialContent;

$editContent = static function (Request $request) use ($requireAdmin, $adminPage): Response {
    if ($denied = $requireAdmin(true)) return $denied;
    $group = $request->query('page', 'accueil');
    $locale = $request->query('lang', 'fr');
    if (!is_string($group) || !isset(EditorialContent::GROUPS[$group])
        || !is_string($locale) || !in_array($locale, Lang::SUPPORTED, true)) {
        return Response::notFound();
    }

    $defaults = EditorialContent::defaults($group, $locale);
    $lookup = Database::connection()->prepare('SELECT content_key, body FROM editorial_content WHERE language=?');
    $lookup->execute([$locale]);
    $texts = array_replace($defaults, array_intersect_key($lookup->fetchAll(PDO::FETCH_KEY_PAIR), $defaults));
    $error = null;
    $entry = $request->query('texte');
    if ($entry !== null && (!is_string($entry) || !array_key_exists($entry, $defaults))) return Response::notFound();
    $saved = $request->query('saved') === '1';
    $adminPath = '/admin/contenus';
    $paginationFilters = ['page' => $group, 'lang' => $locale];
    $paginationPageParam = 'p';
    [$page, $pages, $offset, $limit] = $adminPage($request, count($defaults), 10, $paginationPageParam);
    $listUrl = $adminPath . '?' . http_build_query($paginationFilters + ['p' => $page]);
    $entries = array_slice($texts, $offset, $limit, true);

    if ($request->method() === 'POST') {
        $token = $request->input('csrf_token');
        if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);
        $key = $request->input('key');
        $body = $request->input('body');
        if (!is_string($key) || !array_key_exists($key, $defaults) || !is_string($body)) {
            return Response::html('Champ inconnu.', 422);
        }

        $body = trim($body);
        $texts[$key] = $body;
        $formats = static function (string $value): array {
            preg_match_all('/%(?:[1-9][0-9]*\$)?[sd]/', $value, $matches);
            sort($matches[0]);
            return $matches[0];
        };
        $expected = $formats($defaults[$key]);
        // These strings are consumed by sprintf. Only permit the original
        // substitutions and literal escaped percent signs.
        $remaining = preg_replace('/%%|%(?:[1-9][0-9]*\$)?[sd]/', '', $body);
        if ($body === '' || mb_strlen($body) > 16000
            || ($expected !== [] && ($formats($body) !== $expected || str_contains($remaining, '%')))) {
            $error = 'Saisissez un texte valide et conservez les variables affichées.';
            $entry = $key;
        } else {
            Database::connection()->prepare('INSERT INTO editorial_content (language,content_key,body) VALUES (?,?,?)
                ON DUPLICATE KEY UPDATE body=VALUES(body)')->execute([$locale, $key, $body]);
            return Response::redirect($listUrl . '&' . http_build_query(['texte' => $key, 'saved' => '1']), 303);
        }
    }

    $pageTitle = 'Contenus du site';
    return Response::html(View::render('admin/editorial', compact(
        'group', 'locale', 'defaults', 'texts', 'pageTitle', 'adminPath', 'listUrl', 'entries', 'entry',
        'error', 'saved', 'page', 'pages', 'offset', 'paginationFilters', 'paginationPageParam'
    )), $error === null ? 200 : 422);
};
$router->get('/admin/contenus', $editContent);
$router->post('/admin/contenus', $editContent);
