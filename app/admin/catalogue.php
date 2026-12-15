<?php

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\ProductImage;
use App\Models\ProductQuestion;
use App\Models\ProductVariant;

$router->get('/admin/produits', static function (Request $request) use ($requireAdmin, $adminPage): Response {
    if ($denied = $requireAdmin()) return $denied;
    $db = Database::connection();
    $adminPath = '/admin/produits';
    $pageTitle = 'Produits';
    $searchValue = $request->query('q');
    $search = is_string($searchValue) ? mb_substr(trim($searchValue), 0, 100) : '';
    $categoryValue = $request->query('categorie');
    $categoryId = is_scalar($categoryValue) ? max(0, (int) $categoryValue) : 0;
    $categories = $db->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
    $filters = [];
    $parameters = [];
    if ($search !== '') {
        $filters[] = "p.name LIKE ? ESCAPE '!' ";
        $parameters[] = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
    }
    if ($categoryId > 0) {
        $filters[] = 'p.category_id = ?';
        $parameters[] = $categoryId;
    }
    $where = $filters === [] ? '' : ' WHERE ' . implode(' AND ', $filters);
    $query = $db->prepare('SELECT COUNT(*) FROM products p' . $where);
    $query->execute($parameters);
    $total = (int) $query->fetchColumn();
    [$page, $pages, $offset, $limit] = $adminPage($request, $total);
    $query = $db->prepare("SELECT p.*, c.name AS category,
        (SELECT url FROM product_images WHERE product_id=p.id ORDER BY sort_order,id LIMIT 1) AS image,
        (SELECT COALESCE(SUM(stock_qty),0) FROM product_variants WHERE product_id=p.id) AS stock,
        (SELECT COUNT(*) FROM product_questions WHERE product_id=p.id AND answer IS NULL) AS pending_questions
        FROM products p LEFT JOIN categories c ON p.category_id=c.id $where
        ORDER BY p.created_at DESC,p.id DESC LIMIT $limit OFFSET $offset");
    $query->execute($parameters);
    $products = $query->fetchAll();
    $paginationFilters = array_filter(['q' => $search, 'categorie' => $categoryId]);
    return Response::html(View::render('admin/catalogue', compact(
        'adminPath', 'pageTitle', 'products', 'categories', 'categoryId', 'search', 'total', 'page', 'pages', 'paginationFilters'
    )));
});

$editProduct = static function (Request $request, array $route) use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) return $denied;
    $db = Database::connection();
    $id = isset($route['id']) ? (int) $route['id'] : 0;
    $product = [];
    $error = null;
    if (isset($route['id'])) {
        if (!ctype_digit($route['id']) || $id < 1) return Response::notFound();
        $query = $db->prepare('SELECT * FROM products WHERE id=?');
        $query->execute([$id]);
        $product = $query->fetch();
        if ($product === false) return Response::notFound();
    }

    $isNew = $id === 0;
    $questions = $isNew ? [] : ProductQuestion::forProduct($id);
    $reviews = $isNew ? [] : \App\Models\Review::forProduct($id);
    $adminPath = '/admin/produits';
    $formPath = $adminPath . '/' . ($isNew ? 'nouveau' : $id);
    $pageTitle = $isNew ? 'Ajouter un produit' : 'Modifier le produit';
    $categories = $db->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
    $variants = $isNew ? [] : ProductVariant::forProduct($id);
    $photos = $isNew ? [] : ProductImage::forProduct($id);
    $productFields = $product + ['name' => '', 'name_fr' => '', 'description_fr' => '', 'brand' => '', 'gtin' => '', 'gtin_variant_id' => '', 'description' => '', 'slug' => '', 'category_id' => '', 'variant_name' => '', 'variant_value' => '', 'stock' => '0'];
    $productFields['price'] = $isNew ? '' : number_format((int) $product['price_cents'] / 100, 2, '.', '');
    foreach (['purchase_cost' => 'purchase_cost_cents', 'target_margin' => 'target_margin_bps'] as $field => $column) {
        $productFields[$field] = isset($product[$column]) ? number_format((int) $product[$column] / 100, 2, '.', '') : '';
    }

    if ($request->method() === 'POST') {
        $token = $request->input('csrf_token');
        if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);
        try {
            $input = ['id' => (string) $id];
            foreach (['name','description','name_fr','description_fr','slug','category_id','price','variant_name','variant_value','stock','brand','gtin','gtin_variant_id','purchase_cost','target_margin'] as $field) {
                $value = $request->input($field, '');
                $input[$field] = is_string($value) ? $value : '';
            }
            $productFields = $input + $productFields;
            if ($request->input('translate') === '1') {
                if (trim($input['name']) === '' || mb_strlen($input['name']) > 190 || mb_strlen($input['description']) > 12000) {
                    throw new InvalidArgumentException('Vérifiez le titre et la description en anglais.');
                }
                try {
                    $productFields = \App\Services\ProductTranslation::toFrench($input['name'], \App\Services\ProductDescription::plainText($input['description'])) + $productFields;
                    $translated = true;
                } catch (RuntimeException $exception) {
                    $error = $exception->getMessage();
                }
            } else {
                $newId = saveAdminChange($db, 'produits', Request::fromArray('POST', $formPath, [], $input), [], $_FILES['photo'] ?? []);
                return Response::redirect($adminPath . '/' . $newId . '?saved=1', 303);
            }
        } catch (InvalidArgumentException $exception) {
            $error = $exception->getMessage();
        }
    }

    $saved = $request->query('saved') === '1';
    $questionSaved = $request->query('question_saved') === '1';
    $translated ??= false;
    return Response::html(View::render('admin/product-editor', compact(
        'adminPath', 'formPath', 'pageTitle', 'isNew', 'productFields', 'product', 'categories', 'variants', 'photos', 'reviews', 'questions', 'questionSaved', 'saved', 'error', 'translated'
    )), $error === null ? 200 : 422);
};

foreach (['/admin/produits/nouveau', '/admin/produits/{id}'] as $route) {
    $router->get($route, $editProduct);
    $router->post($route, $editProduct);
}

$router->post('/admin/produits/{id}/questions/{questionId}', static function (Request $request, array $route) use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) return $denied;
    $token = $request->input('csrf_token');
    if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);
    if (!ctype_digit($route['id']) || !ctype_digit($route['questionId'])) return Response::notFound();

    $question = $request->input('question');
    $answer = $request->input('answer');
    $action = $request->input('action');
    if (!is_string($question) || mb_strlen(trim($question)) < 5 || mb_strlen(trim($question)) > 1000
        || !in_array($action, ['hide', 'publish'], true)
        || ($action === 'publish' && (!is_string($answer) || trim($answer) === '' || mb_strlen(trim($answer)) > 1600))) {
        return Response::html('Vérifiez la question et la réponse.', 422);
    }

    ProductQuestion::answer((int) $route['id'], (int) $route['questionId'], trim($question), $action === 'publish' ? trim($answer) : null);
    return Response::redirect('/admin/produits/' . (int) $route['id'] . '?question_saved=1#admin-product-questions', 303);
});

$router->post('/admin/produits/{id}/avis/{reviewId}', static function (Request $request, array $route) use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) return $denied;
    $token = $request->input('csrf_token');
    if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);
    if (!ctype_digit($route['id']) || !ctype_digit($route['reviewId'])) return Response::notFound();

    $productId = (int) $route['id'];
    $reviewId = (int) $route['reviewId'];
    Database::connection()->prepare("UPDATE reviews SET status = 'approved' WHERE id = ? AND product_id = ? AND status = 'pending'")
        ->execute([$reviewId, $productId]);

    return Response::redirect('/admin/produits/' . $productId . '#avis-' . $reviewId, 303);
});
