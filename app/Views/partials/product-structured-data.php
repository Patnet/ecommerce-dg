<?php

use App\Core\Lang;
use App\Models\Product;

$origin = config('app.url');
$productCanonical = $origin . Lang::url('/produit/' . rawurlencode($product['slug']));
$productImages = [];
foreach ($images as $image) {
    $path = (string) $image['url'];
    if (str_starts_with($path, '/assets/')) {
        $productImages[] = $origin . implode('/', array_map(
            static fn (string $segment): string => rawurlencode(rawurldecode($segment)),
            explode('/', $path)
        ));
    } elseif (parse_url($path, PHP_URL_SCHEME) === 'https') {
        $productImages[] = $path;
    }
}

$productData = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    '@id' => $productCanonical . '#product',
    'url' => $productCanonical,
    'name' => $product['name'],
    'description' => $seoDescription,
    'sku' => Product::reference((int) $product['id']),
];
if ($productImages !== []) {
    $productData['image'] = $productImages;
}
if ($category !== null) {
    $productData['category'] = Lang::t('category.' . $category['slug'], $category['name']);
}
if (!empty($product['brand'])) {
    $productData['brand'] = ['@type' => 'Brand', 'name' => $product['brand']];
}
if (!empty($product['gtin']) && (int) $product['gtin_variant_id'] === (int) ($selectedVariant['id'] ?? 0)) {
    $productData['gtin'] = $product['gtin'];
}

if ($displayPriceCents > 0) {
    $productData['offers'] = [
        '@type' => 'Offer',
        'url' => $productCanonical,
        'priceCurrency' => 'GBP',
        'price' => number_format($displayPriceCents / 100, 2, '.', ''),
        'availability' => $soldOut ? 'https://schema.org/OutOfStock' : 'https://schema.org/InStock',
    ];
}
?>
<script type="application/ld+json"><?= json_encode($productData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) ?></script>
