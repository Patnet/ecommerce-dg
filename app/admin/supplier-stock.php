<?php

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Services\SupplierStockSync;

$supplierStock = static function (Request $request) use ($requireAdmin, $adminPage): Response {
    if ($denied = $requireAdmin()) {
        return $denied;
    }

    $db = Database::connection();
    $adminPath = '/admin/catalogue/fournisseur';
    $pageTitle = 'Stock fournisseur';
    $error = null;
    $notice = null;

    if ($request->method() === 'POST') {
        $token = $request->input('csrf_token');
        if (!is_string($token) || !Csrf::verify($token)) {
            return Response::html('La session a expiré.', 419);
        }
        try {
            if ($request->input('action') === 'apply') {
                $staged = $_SESSION['supplier_stock_preview'] ?? null;
                if ($staged === null || $staged['expires'] < time() || $staged['token'] !== $request->input('preview_token')) {
                    throw new InvalidArgumentException('Prévisualisation expirée. Importez de nouveau le fichier.');
                }
                unset($_SESSION['supplier_stock_preview']);
                $changed = SupplierStockSync::apply($db, $staged['rows']);
                $notice = "$changed variante(s) mise(s) à jour.";
            } elseif ($request->input('action') === 'cancel') {
                unset($_SESSION['supplier_stock_preview']);
            } else {
                unset($_SESSION['supplier_stock_preview']);
                $upload = $_FILES['stock_csv'] ?? [];
                if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || $upload['size'] > 262144
                    || !is_uploaded_file($upload['tmp_name'])) {
                    throw new InvalidArgumentException('Sélectionnez un fichier CSV de 256 Ko maximum.');
                }
                $file = fopen($upload['tmp_name'], 'rb');
                if ($file === false) {
                    throw new InvalidArgumentException('Le fichier est illisible.');
                }
                try {
                    $preview = SupplierStockSync::preview($db, $file);
                } finally {
                    fclose($file);
                }
                $previewToken = bin2hex(random_bytes(16));
                $_SESSION['supplier_stock_preview'] = ['rows' => $preview, 'token' => $previewToken, 'expires' => time() + 900];
            }
        } catch (InvalidArgumentException $exception) {
            $error = $exception->getMessage();
        }
    }

    $staged = $_SESSION['supplier_stock_preview'] ?? null;
    $preview = $staged !== null && $staged['expires'] >= time() ? $staged['rows'] : [];
    $previewToken = $preview === [] ? '' : $staged['token'];
    $changedCount = count(array_filter($preview, static fn (array $row): bool => (int) $row['stock_qty'] !== $row['new_stock']));

    $query = $request->query('q');
    $search = is_string($query) ? mb_substr(trim($query), 0, 100) : '';
    $paginationFilters = $search === '' ? [] : ['q' => $search];
    $source = ' FROM product_variants v JOIN products p ON p.id = v.product_id';
    $params = [];
    if ($search !== '') {
        $source .= " WHERE CAST(v.id AS CHAR) = ? OR LOCATE(?, CONCAT_WS(' ', p.name, v.name, v.value, CONCAT('DG-P', LPAD(p.id, 6, '0')))) > 0";
        $params = [$search, $search];
    }
    $count = $db->prepare('SELECT COUNT(*)' . $source);
    $count->execute($params);
    $total = (int) $count->fetchColumn();
    [$page, $pages, $offset, $limit] = $adminPage($request, $total);
    $listing = $db->prepare("SELECT v.id, v.name AS variant, v.value, v.stock_qty, p.id AS product_id, p.name AS product
        $source ORDER BY p.name, v.id LIMIT $limit OFFSET $offset");
    $listing->execute($params);
    $variants = $listing->fetchAll();
    return Response::html(View::render('admin/supplier-stock', compact(
        'adminPath', 'pageTitle', 'preview', 'previewToken', 'changedCount', 'error', 'notice',
        'variants', 'search', 'total', 'page', 'pages', 'offset', 'paginationFilters'
    )), $error === null ? 200 : 422);
};

$router->get('/admin/catalogue/fournisseur', $supplierStock);
$router->post('/admin/catalogue/fournisseur', $supplierStock);
