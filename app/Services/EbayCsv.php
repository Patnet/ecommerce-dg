<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

final class EbayCsv
{
    public static function readExport(string $path): array
    {
        $handle = is_file($path) ? @fopen($path, 'rb') : false;
        if ($handle === false) {
            throw new RuntimeException("Impossible de lire le fichier : $path");
        }

        $aliases = [
            'item_id' => ['item number', 'item id', 'listing id', 'ebay item number', 'ebay item id', 'itemid'],
            'title' => ['title', 'item title', 'listing title'],
            'sku' => ['sku', 'custom label', 'custom label sku', 'variation sku'],
            'variation' => ['variation', 'variations', 'variation details', 'relationship details'],
            'price' => ['price', 'current price', 'start price', 'buy it now price', 'current price gbp', 'price gbp'],
            'currency' => ['currency', 'currency code'],
            'quantity' => ['available quantity', 'quantity available', 'quantity'],
            'description' => ['description', 'item description'],
            'photos' => ['picture url', 'picture urls', 'image url', 'item photo url', 'photos'],
        ];

        try {
            foreach ([',', ';', "\t"] as $delimiter) {
                rewind($handle);
                // Some reports include metadata lines before the header.
                for ($record = 1; $record <= 15; $record++) {
                    $header = fgetcsv($handle, 0, $delimiter, '"', '');
                    if ($header === false) {
                        break;
                    }
                    $header = array_map(fn ($column) => CatalogImportPreview::normalise((string) $column), $header);
                    $columns = [];
                    foreach ($aliases as $field => $names) {
                        foreach ($names as $name) {
                            $index = array_search($name, $header, true);
                            if ($index !== false) {
                                $columns[$field] = $index;
                                break;
                            }
                        }
                    }
                    if (!isset($columns['item_id'], $columns['title'])) {
                        continue;
                    }

                    $rows = [];
                    while (($cells = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) {
                        $record++;
                        if ($cells === [null]) {
                            continue;
                        }
                        $row = ['record' => $record];
                        foreach ($columns as $field => $index) {
                            $row[$field] = trim((string) ($cells[$index] ?? ''));
                        }
                        $row['valid_width'] = count($cells) === count($header);
                        $row['source_signature'] = hash('sha256', serialize($cells));
                        $rows[] = $row;
                        if (count($rows) > 2000) throw new RuntimeException('Limitez chaque fichier à 2 000 lignes.');
                    }
                    return $rows;
                }
            }
        } finally {
            fclose($handle);
        }

        throw new RuntimeException(
            'En-tête introuvable. Utilisez un export CSV UTF-8 avec les colonnes Item number et Title.'
        );
    }

    public static function analyse(array $rows, array $products): array
    {
        $seen = [];
        $byListing = [];
        $byTitle = [];
        $bySku = [];
        foreach ($rows as $row) {
            if (!$row['valid_width'] || !ctype_digit($row['item_id']) || CatalogImportPreview::normalise($row['title']) === '') {
                continue;
            }
            $byListing[$row['item_id']] = ($byListing[$row['item_id']] ?? 0) + 1;
            $byTitle[CatalogImportPreview::normalise($row['title'])][$row['item_id']] = true;
            if (($row['sku'] ?? '') !== '') {
                $bySku[mb_strtolower($row['sku'], 'UTF-8')][$row['item_id']] = true;
            }
        }

        $results = [];
        foreach ($rows as $row) {
            $key = $row['source_signature'];
            unset($row['source_signature']);
            if (!$row['valid_width'] || !ctype_digit($row['item_id']) || CatalogImportPreview::normalise($row['title']) === '') {
                $results[] = $row + ['status' => 'invalid_row'];
                continue;
            }
            $matches = CatalogImportPreview::candidates($row['title'], $products);
            $flags = [];
            if ($byListing[$row['item_id']] > 1) {
                $flags[] = 'listing_has_multiple_rows';
            }
            if (count($byTitle[CatalogImportPreview::normalise($row['title'])]) > 1) {
                $flags[] = 'title_shared_by_listings';
            }
            if (count($bySku[mb_strtolower($row['sku'] ?? '', 'UTF-8')] ?? []) > 1) {
                $flags[] = 'sku_shared_by_listings';
            }

            $status = match (true) {
                isset($seen[$key]) => 'repeated_export_row',
                $matches !== [] => 'check_existing_product',
                $flags !== [] => 'check_export_rows',
                default => 'possible_new_product',
            };
            $results[] = $row + [
                'status' => $status,
                'flags' => $flags,
                'first_record' => $seen[$key] ?? $row['record'],
                'candidates' => $matches,
            ];
            $seen[$key] ??= $row['record'];
        }

        return $results;
    }

    public static function importableListing(array $row): ?array
    {
        if (!preg_match('/\A[0-9]{1,20}\z/', $row['item_id'])
            || ($row['variation'] ?? '') !== ''
            || !preg_match('/\A[0-9]{1,5}\z/', $row['quantity'] ?? '')) {
            return null;
        }
        $price = trim($row['price'] ?? '');
        $currency = strtoupper($row['currency'] ?? '');
        if ($currency === 'GBP' && preg_match('/\A[0-9]{1,7}(?:\.[0-9]{1,2})?\z/', $price)) $price .= ' GBP';
        if (!preg_match('/\A[0-9]{1,7}(?:\.[0-9]{1,2})? GBP\z/i', $price) || (float) $price <= 0
            || ($currency !== '' && $currency !== 'GBP')) return null;
        $photos = [];
        foreach (explode('|', $row['photos'] ?? '') as $url) {
            $url = trim($url);
            $parts = parse_url($url);
            if (strlen($url) <= 255 && ($parts['scheme'] ?? '') === 'https'
                && str_ends_with(strtolower($parts['host'] ?? ''), '.ebayimg.com')
                && !isset($parts['user']) && !isset($parts['port'])) {
                $photos[] = $url;
            }
        }
        if ($photos === []) return null;
        return [
            'id' => $row['item_id'], 'title' => $row['title'], 'price' => strtoupper($price),
            'description' => mb_substr(trim(strip_tags($row['description'] ?? '')), 0, 12000),
            'stock' => (int) $row['quantity'], 'photos' => array_values(array_unique($photos)), 'variants' => [],
        ];
    }

}
