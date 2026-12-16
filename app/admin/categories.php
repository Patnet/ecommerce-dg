<?php

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Category;

$slugify = static function (string $value): string {
    $slug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $value), '-'));

    return $slug === '' ? 'categorie' : $slug;
};

$router->get('/admin/categories', static function (Request $request) use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) return $denied;

    $adminPath = '/admin/categories';
    $pageTitle = 'Catégories';
    $categories = Category::all();
    $editId = (int) $request->query('edit', 0);
    $editing = $editId > 0 ? Category::find($editId) : null;
    $categoryForm = $editing ?? ['name' => '', 'slug' => '', 'parent_id' => null];
    $error = null;
    $saved = $request->query('saved') === '1';

    return Response::html(View::render('admin/categories', compact(
        'adminPath', 'pageTitle', 'categories', 'categoryForm', 'editId', 'error', 'saved'
    )));
});

$router->post('/admin/categories', static function (Request $request) use ($requireAdmin, $slugify): Response {
    if ($denied = $requireAdmin()) return $denied;

    $token = $request->input('csrf_token');
    if (!is_string($token) || !Csrf::verify($token)) {
        return Response::html('La session a expiré.', 419);
    }

    $adminPath = '/admin/categories';
    $pageTitle = 'Catégories';
    $action = $request->input('action');
    $editId = (int) $request->input('id', 0);
    $categories = Category::all();
    $categoryForm = ['name' => '', 'slug' => '', 'parent_id' => null];
    $error = null;
    $saved = false;

    try {
        if ($action === 'delete') {
            if ($editId < 1 || !Category::delete($editId)) {
                throw new InvalidArgumentException('Cette catégorie contient des produits : elle ne peut pas être supprimée.');
            }
            return Response::redirect('/admin/categories?saved=1', 303);
        }

        $name = trim((string) $request->input('name'));
        $slugInput = trim((string) $request->input('slug'));
        $parentInput = $request->input('parent_id');
        $parentId = is_scalar($parentInput) && (int) $parentInput > 0 ? (int) $parentInput : null;

        if ($name === '' || mb_strlen($name) > 190) {
            throw new InvalidArgumentException('Indiquez un nom de catégorie valide.');
        }
        $slug = $slugify($slugInput !== '' ? $slugInput : $name);
        if ($parentId === $editId && $editId > 0) {
            throw new InvalidArgumentException('Une catégorie ne peut pas être sa propre catégorie parente.');
        }

        if ($action === 'update' && $editId > 0) {
            Category::update($editId, $name, $slug, $parentId);
        } else {
            Category::create($name, $slug, $parentId);
        }

        return Response::redirect('/admin/categories?saved=1', 303);
    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();
        $categoryForm = ['name' => $request->input('name'), 'slug' => $request->input('slug'), 'parent_id' => $parentId ?? null];
    } catch (PDOException $exception) {
        $error = str_contains($exception->getMessage(), 'Duplicate entry')
            ? 'Ce nom (ou cette adresse) de catégorie existe déjà.'
            : 'Impossible d’enregistrer cette catégorie.';
        $categoryForm = ['name' => $request->input('name'), 'slug' => $request->input('slug'), 'parent_id' => $parentId ?? null];
    }

    return Response::html(View::render('admin/categories', compact(
        'adminPath', 'pageTitle', 'categories', 'categoryForm', 'editId', 'error', 'saved'
    )), 422);
});
