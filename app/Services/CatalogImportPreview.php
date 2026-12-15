<?php

declare(strict_types=1);

namespace App\Services;

use PDO;

final class CatalogImportPreview
{
    public static function normalise(string $value): string
    {
        $value = mb_strtolower($value, 'UTF-8');
        // Keep numbers and units, including pack sizes. Treat "75 ml" like "75ml".
        $value = preg_replace('/(\d)\s+(?=[a-z])/u', '$1', $value);
        return trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', $value));
    }

    public static function catalog(PDO $db): array
    {
        $products = $db->query(
            'SELECT id, name, slug, price_cents FROM products ORDER BY id'
        )->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);

        foreach ($products as &$product) {
            $product['variants'] = [];
        }
        unset($product);

        $variants = $db->query(
            'SELECT id, product_id, name, value, stock_qty, price_delta_cents
             FROM product_variants ORDER BY id'
        );
        foreach ($variants as $variant) {
            $productId = $variant['product_id'];
            unset($variant['product_id']);
            $products[$productId]['variants'][] = $variant;
        }

        return $products;
    }

    public static function candidates(string $title, array $products): array
    {
        $normalised = self::normalise($title);
        $words = array_unique(explode(' ', $normalised));
        $matches = [];
        foreach ($products as $id => $product) {
            $localTitle = self::normalise($product['name']);
            $localWords = array_unique(explode(' ', $localTitle));
            $shared = count(array_intersect($words, $localWords));
            $score = 2 * $shared / (count($words) + count($localWords));
            $exact = $localTitle === $normalised;
            if ($exact || ($shared >= 2 && $score >= 0.50)) {
                $matches[] = [
                    'product_id' => $id,
                    'title' => $product['name'],
                    'slug' => $product['slug'],
                    'price_cents' => $product['price_cents'],
                    'variants' => $product['variants'],
                    'exact_title' => $exact,
                    'similarity' => round($score, 3),
                ];
            }
        }
        usort($matches, static fn ($a, $b) =>
            [$b['exact_title'], $b['similarity']] <=> [$a['exact_title'], $a['similarity']]
        );

        return $matches;
    }
}
