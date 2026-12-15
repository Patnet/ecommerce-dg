<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use XMLWriter;

final class MerchantFeed
{
    public static function xml(string $origin): string
    {
        $xml = new XMLWriter();
        $xml->openMemory();
        $xml->setIndent(true);
        $xml->startDocument('1.0', 'UTF-8');
        $xml->startElement('rss');
        $xml->writeAttribute('version', '2.0');
        $xml->writeAttribute('xmlns:g', 'http://base.google.com/ns/1.0');
        $xml->startElement('channel');
        $xml->writeElement('title', 'The Grace Collections by D&G');
        $xml->writeElement('link', $origin . '/en');
        $xml->writeElement('description', 'D&G UK product catalogue');

        $products = Database::connection()->query('SELECT * FROM products ORDER BY id');
        foreach ($products as $product) {
            $id = (int) $product['id'];
            $images = array_values(array_filter(array_map(static function (array $image) use ($origin): ?string {
                $url = $image['url'];
                if (str_starts_with($url, '/assets/')) {
                    $segments = array_map(static fn (string $segment): string => rawurlencode(rawurldecode($segment)), explode('/', $url));
                    return $origin . implode('/', $segments);
                }
                return parse_url($url, PHP_URL_SCHEME) === 'https' ? $url : null;
            }, ProductImage::forProduct($id))));
            if ($images === []) continue;

            $variant = ProductVariant::storefrontDefault(ProductVariant::forProduct($id));
            $delta = (int) ($variant['price_delta_cents'] ?? 0);
            $normalPrice = (int) $product['price_cents'] + $delta;
            $actualPrice = (int) ($product['sale_price_cents'] ?? $product['price_cents']) + $delta;
            if ($normalPrice <= 0 || $actualPrice <= 0) continue;

            $description = html_entity_decode(strip_tags(\App\Services\ProductDescription::plainText((string) $product['description'])), ENT_QUOTES | ENT_HTML5);
            $description = trim(preg_replace('/[[:cntrl:]\s]+/u', ' ', $description) ?? '');
            $fields = [
                'id' => Product::reference($id),
                'title' => mb_substr($product['name'], 0, 150),
                'description' => mb_substr($description !== '' ? $description : $product['name'], 0, 5000),
                'link' => $origin . '/en/produit/' . rawurlencode($product['slug']),
                'image_link' => array_shift($images),
                'availability' => $variant === null || (int) $variant['stock_qty'] > 0 ? 'in_stock' : 'out_of_stock',
                'price' => number_format($normalPrice / 100, 2, '.', '') . ' GBP',
            ];
            if (!empty($product['brand'])) {
                $fields['brand'] = $product['brand'];
            }
            if (!empty($product['gtin']) && (int) $product['gtin_variant_id'] === (int) ($variant['id'] ?? 0)) {
                $fields['gtin'] = $product['gtin'];
            }
            if ($actualPrice < $normalPrice) {
                $fields['sale_price'] = number_format($actualPrice / 100, 2, '.', '') . ' GBP';
            }

            $xml->startElement('item');
            foreach ($fields as $tag => $value) {
                $xml->writeElement('g:' . $tag, $value);
            }
            foreach (array_slice($images, 0, 10) as $image) {
                $xml->writeElement('g:additional_image_link', $image);
            }
            // Keep restricted products in the catalogue feed, but do not submit
            // them for Shopping ads or free listings without eligibility review.
            if (preg_match('/\A(?:gaviscon|pepto-bismol)-/i', $product['slug'])) {
                foreach (['Shopping_ads', 'Free_listings'] as $destination) {
                    $xml->writeElement('g:excluded_destination', $destination);
                }
            }
            $xml->endElement();
        }

        $xml->endElement();
        $xml->endElement();
        $xml->endDocument();
        return $xml->outputMemory();
    }
}
