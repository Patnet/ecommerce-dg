<?php

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Category;
use App\Services\CatalogImportPreview;
use App\Services\EbayCsv;
use App\Services\EbayProductImport;

$editEbayCsv = static function (Request $request) use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) return $denied;
    $adminPath = '/admin/catalogue/ebay/csv';
    $pageTitle = 'Importer un fichier eBay';
    $categories = Category::tree();
    $report = $_SESSION['ebay_csv_preview'] ?? [];
    if (($report['expires'] ?? 0) <= time()) $report = [];
    $rows = $report['rows'] ?? [];
    $error = null;
    $imported = [];

    if ($request->method() === 'POST') {
        $token = $request->input('csrf_token');
        if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);
        try {
            if ($request->input('action') === 'import') {
                $selection = $request->input('records');
                $category = $request->input('category_id');
                if ($report === [] || $request->input('preview_id') !== $report['id']
                    || $request->input('confirm') !== '1' || !is_array($selection) || $selection === []
                    || count($selection) > 30 || !is_string($category) || !ctype_digit($category)
                    || Category::find((int) $category) === null) {
                    throw new InvalidArgumentException('Actualisez la simulation et sélectionnez une catégorie et jusqu’à 30 lignes admissibles.');
                }
                $selected = array_filter($selection, static fn ($value) => is_string($value) && ctype_digit($value));
                foreach ($rows as $row) {
                    if ($row['status'] !== 'ready' || !in_array((string) $row['record'], $selected, true)) continue;
                    try {
                        $id = EbayProductImport::create($row['listing'], (int) $category, false);
                        $imported[] = ['title' => $row['title'], 'id' => $id];
                    } catch (InvalidArgumentException $exception) {
                        $imported[] = ['title' => $row['title'], 'error' => $exception->getMessage()];
                    }
                }
                unset($_SESSION['ebay_csv_preview']);
                $rows = [];
                if ($imported === []) throw new InvalidArgumentException('Aucune ligne admissible sélectionnée.');
            } else {
                $upload = $_FILES['export'] ?? [];
                $path = $upload['tmp_name'] ?? '';
                if (($upload['error'] ?? null) !== UPLOAD_ERR_OK || !is_uploaded_file($path) || ($upload['size'] ?? 0) > 2 * 1024 * 1024) {
                    throw new InvalidArgumentException('Sélectionnez un export CSV de 2 Mo maximum.');
                }
                unset($_SESSION['ebay_csv_preview']);
                $rows = EbayCsv::analyse(EbayCsv::readExport($path), CatalogImportPreview::catalog(Database::connection()));
                $linked = array_fill_keys(Database::connection()->query('SELECT ebay_item_id FROM products WHERE ebay_item_id IS NOT NULL')->fetchAll(PDO::FETCH_COLUMN), true);
                foreach ($rows as &$row) {
                    if (isset($linked[$row['item_id']])) {
                        $row['status'] = 'linked';
                    } elseif ($row['status'] === 'possible_new_product') {
                        $row['listing'] = EbayCsv::importableListing($row);
                        $row['status'] = $row['listing'] === null ? 'missing_data' : 'ready';
                    }
                }
                unset($row);
                $report = ['id' => bin2hex(random_bytes(16)), 'expires' => time() + 1800, 'rows' => $rows];
                $_SESSION['ebay_csv_preview'] = $report;
            }
        } catch (RuntimeException|InvalidArgumentException $exception) {
            $error = $exception->getMessage();
        }
    }

    return Response::html(View::render('admin/ebay-csv', compact('adminPath','pageTitle','categories','rows','report','imported','error')),
        $error === null ? 200 : 422);
};

$router->get('/admin/catalogue/ebay/csv', $editEbayCsv);
$router->post('/admin/catalogue/ebay/csv', $editEbayCsv);
