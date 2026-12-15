<?php

declare(strict_types=1);

use App\Core\Database;
use App\Services\CatalogImportPreview;
use App\Services\EbayCsv;

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require dirname(__DIR__) . '/vendor/autoload.php';


try {
    if ($argc > 2 || ($argv[1] ?? '') === '--help') {
        fwrite(STDERR, "Usage : php scripts/preview-ebay-import.php [export-ebay.csv]\n");
        exit($argc > 2 ? 1 : 0);
    }

    $rows = $argc === 2 ? EbayCsv::readExport($argv[1]) : null;
    $products = CatalogImportPreview::catalog(Database::connection());
    $report = [
        'local_products' => count($products),
        'local_variants' => array_sum(array_map(fn ($product) => count($product['variants']), $products)),
    ];

    if ($rows === null) {
        $report['catalog'] = $products;
    } else {
        $results = EbayCsv::analyse($rows, $products);
        $report['export_rows'] = count($rows);
        $report['statuses'] = array_count_values(array_column($results, 'status'));
        $report['rows'] = $results;
    }

    echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), "\n";
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
}
