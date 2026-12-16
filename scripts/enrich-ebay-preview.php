<?php

declare(strict_types=1);

use App\Core\Database;
use App\Services\CatalogImportPreview;
use App\Services\EbayCsv;
use App\Services\EbayListingPreview;

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require dirname(__DIR__) . '/vendor/autoload.php';

$options = getopt('', ['fetch', 'offset:', 'limit:', 'help'], $fileIndex);
if (isset($options['help']) || count($argv) !== $fileIndex + 1) {
    fwrite(STDERR, "Usage : php scripts/enrich-ebay-preview.php [--fetch] [--offset=0] [--limit=10] export.csv\n");
    exit(isset($options['help']) ? 0 : 1);
}

try {
    $fetch = array_key_exists('fetch', $options);
    $offset = filter_var($options['offset'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    $limit = filter_var($options['limit'] ?? 10, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 30]]);
    if ($offset === false || $limit === false) {
        throw new InvalidArgumentException('Indiquez un début de lot positif ou nul et une taille comprise entre 1 et 30.');
    }
    if ($fetch && !\App\Services\EbayTokens::renewable() && trim((string) config('ebay.user_access_token')) === '') {
        throw new RuntimeException('EBAY_USER_ACCESS_TOKEN est absent. Lancez la simulation locale ou configurez le jeton vendeur.');
    }

    $db = Database::connection();
    $catalog = CatalogImportPreview::catalog($db);
    $linked = array_fill_keys($db->query('SELECT ebay_item_id FROM products WHERE ebay_item_id IS NOT NULL')->fetchAll(PDO::FETCH_COLUMN), true);
    $groups = [];
    foreach (EbayCsv::analyse(EbayCsv::readExport($argv[$fileIndex]), $catalog) as $row) {
        if (in_array($row['status'], ['invalid_row', 'repeated_export_row'], true)) {
            continue;
        }
        $groups[$row['item_id']][] = $row;
    }

    $sample = array_slice($groups, $offset, $limit, true);
    $results = [];
    $failed = 0;
    foreach ($sample as $id => $rows) {
        $id = (string) $id;
        $first = $rows[0];
        $result = [
            'id' => $id,
            'title' => $first['title'],
            'csv_rows' => count($rows),
            'csv_variant_details' => array_values(array_filter(array_column($rows, 'variation'))),
            'possible_matches' => $first['candidates'],
        ];

        if (isset($linked[$id])) {
            $result['status'] = 'already_linked';
        } elseif (!$fetch) {
            $result['status'] = 'awaiting_ebay_details';
        } else {
            try {
                $listing = EbayListingPreview::fetch('https://www.ebay.co.uk/itm/' . $id);
                $matches = CatalogImportPreview::candidates($listing['title'], $catalog);
                $result['possible_matches'] = $matches;
                $result['listing'] = $listing;
                $result['status'] = match (true) {
                    $matches !== [] => 'check_existing_product',
                    $listing['photos'] === [], $listing['description'] === '' => 'missing_media_or_description',
                    default => 'review_before_import',
                };
            } catch (RuntimeException $error) {
                $failed++;
                $result['status'] = 'ebay_error';
                $result['error'] = $error->getMessage();
            }
        }
        $results[] = $result;
    }

    echo json_encode([
        'mode' => $fetch ? 'enriched_preview' : 'local_preview',
        'listing_count' => count($groups),
        'offset' => $offset,
        'next_offset' => $offset + count($sample) < count($groups) ? $offset + count($sample) : null,
        'results' => $results,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), PHP_EOL;
    exit($failed > 0 ? 2 : 0);
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
