<?php

use App\Core\Lang;
use App\Core\Auth;
use App\Models\EditorialContent;
use App\Models\Wishlist;
use App\Models\ProductImage;
?>
    <?php if ($featuredProducts !== []): ?>
        <?php
        $currentUser = Auth::user();
        $shopGuest = $currentUser === null;
        $wishlistedProductIds = $shopGuest ? [] : array_map('intval', array_column(Wishlist::forUser((int) $currentUser['id']), 'id'));
        $wishlistRedirect = Lang::url('/') . '#home-featured-title';
        $loginAttributes = $shopGuest ? ' data-bs-toggle="modal" data-bs-target="#shopLogin" aria-haspopup="dialog"' : '';
        ?>
        <section class="our-products home-new-arrivals" aria-labelledby="home-featured-title">
            <div class="container">
                <div class="section-title section-title-center">
                    <h2 id="home-featured-title"><?= htmlspecialchars(\App\Models\EditorialContent::text('home.featured_title')) ?></h2>
                </div>
                <div class="product-item-list">
                    <?php foreach ($featuredProducts as $product): $product = \App\Models\Product::storefrontText($product); ?>
                        <?php
                        $productUrl = Lang::url('/produit/' . rawurlencode($product['slug']));
                        $image = ProductImage::forProduct((int) $product['id'])[0]['url'] ?? '/assets/images/banner.avif';
                        $price = (int) $product['price_cents'];
                        $currentPrice = min($price, (int) ($product['sale_price_cents'] ?? $price));
                        ?>
                        <article class="product-item">
                            <div class="product-item-header">
                                <div class="product-item-image">
                                    <a href="<?= htmlspecialchars($productUrl) ?>" aria-label="<?= htmlspecialchars($product['name']) ?>">
                                        <figure><img src="<?= htmlspecialchars($image) ?>" alt="" loading="lazy" decoding="async"></figure>
                                    </a>
                                </div>
                                <?php require __DIR__ . '/../product-card-actions.php'; ?>
                            </div>
                            <div class="product-item-content">
                                <h3 class="home-arrival-name"><a href="<?= htmlspecialchars($productUrl) ?>"><?= htmlspecialchars($product['name']) ?></a></h3>
                                <p class="home-arrival-price">
                                    <strong>£<?= number_format($currentPrice / 100, 2) ?></strong>
                                    <?php if ($currentPrice < $price): ?>
                                        <del>£<?= number_format($price / 100, 2) ?></del>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="product-learn-more-btn text-center">
                    <a class="btn-default btn-accent" href="<?= Lang::url('/boutique') ?>"><?= htmlspecialchars(Lang::t('nav.view_all_products')) ?></a>
                </div>
            </div>
        </section>
    <?php endif; ?>

