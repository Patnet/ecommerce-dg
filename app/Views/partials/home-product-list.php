<?php

use App\Core\Lang;
use App\Models\ProductImage;

?>
<ul class="home-store-grid home-product-grid<?= !empty($promotionCards) ? ' home-promotion-grid' : '' ?>">
    <?php foreach ($items as $item): ?>
        <?php
        $item = \App\Models\Product::storefrontText($item);
        $salePrice = $item['sale_price_cents'] !== null && (int) $item['sale_price_cents'] < (int) $item['price_cents']
            ? (int) $item['sale_price_cents']
            : null;
        $image = ProductImage::forProduct((int) $item['id'])[0]['url'] ?? '/assets/images/banner.avif';
        ?>
        <li class="home-store-card">
            <a href="<?= htmlspecialchars(Lang::url('/produit/' . rawurlencode($item['slug']))) ?>">
                <?php if (!empty($promotionCards) && $salePrice !== null): ?>
                    <span class="home-discount-badge">−<?= number_format((1 - $salePrice / (int) $item['price_cents']) * 100, 1, Lang::current() === 'fr' ? ',' : '.', '') ?> %</span>
                <?php endif; ?>
                <img src="<?= htmlspecialchars($image) ?>" alt="" loading="lazy" decoding="async">
                <h3><?= htmlspecialchars($item['name']) ?></h3>
                <p class="home-product-prices">
                    <?php if ($salePrice !== null): ?>
                        <del aria-label="<?= htmlspecialchars(Lang::t('home.original_price') . ' £' . number_format($item['price_cents'] / 100, 2)) ?>">£<?= number_format($item['price_cents'] / 100, 2) ?></del>
                    <?php endif; ?>
                    <strong>£<?= number_format(($salePrice ?? (int) $item['price_cents']) / 100, 2) ?></strong>
                </p>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
