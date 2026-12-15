<?php
/**
 * @var array $wishlistItems
 */
?>
    <header class="compact-page-heading">
        <div class="container">
            <h1><?= htmlspecialchars(\App\Core\Lang::t('wishlist.title')) ?></h1>
            <p><?= htmlspecialchars(\App\Core\Lang::t('account.wishlist_intro')) ?></p>
        </div>
    </header>

    <!-- Page Account Wishlist Start -->
    <div class="page-account-wishlist">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
<?php require __DIR__ . '/../layouts/account-sidebar.php'; ?>
                </div>

                <div class="col-lg-8 account-content">
                    <!-- Wishlist Content Box Start -->
                    <div class="wishlist-content-box">
                        <?php if ($wishlistItems === []): ?>
                        <p class="wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('wishlist.empty')) ?></p>
                        <?php else: ?>
                        <!-- Wishlist Item Table Start -->
                        <div class="wishlist-item-table wow fadeInUp">
                            <!-- Wishlist Item Header Start -->
                            <div class="wishlist-item-header">
                                <span class="wishlist-product-tag"><?= htmlspecialchars(\App\Core\Lang::t('wishlist.product')) ?></span>
                                <span class="wishlist-price-tag"><?= htmlspecialchars(\App\Core\Lang::t('wishlist.unit_price')) ?></span>
                                <span class="wishlist-status-tag"><?= htmlspecialchars(\App\Core\Lang::t('wishlist.stock_status')) ?></span>
                                <span class="wishlist-action-tag"><?= htmlspecialchars(\App\Core\Lang::t('wishlist.action')) ?></span>
                            </div>
                            <!-- Wishlist Item Header End -->

                            <?php foreach ($wishlistItems as $item): ?>
                            <?php
                                $displayPriceCents = $item['sale_price_cents'] ?? $item['price_cents'];
                                $variants = \App\Models\ProductVariant::forProduct((int) $item['id']);
                                $inStock = $variants === [] || array_sum(array_column($variants, 'stock_qty')) > 0;
                                $image = \App\Models\ProductImage::forProduct((int) $item['id'])[0]['url'] ?? '/assets/images/product-image-1.jpg';
                            ?>
                            <!-- Wishlist Item Start -->
                            <div class="wishlist-item">
                                <div class="wishlist-item-image-content">
                                    <div class="wishlist-item-image">
                                        <figure>
                                            <img src="<?= htmlspecialchars($image) ?>" alt="">
                                        </figure>
                                    </div>
                                    <div class="wishlist-item-info-content">
                                        <div class="wishlist-item-title">
                                            <p><a href="<?= \App\Core\Lang::url('/produit/' . $item['slug']) ?>"><?= htmlspecialchars($item['name']) ?></a></p>
                                        </div>
                                        <div class="wishlist-item-price">
                                            <p>
                                                <?php if ($item['sale_price_cents'] !== null): ?>
                                                <span>£<?= number_format($item['price_cents'] / 100, 2) ?></span>
                                                <?php endif; ?>
                                                £<?= number_format($displayPriceCents / 100, 2) ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="wishlist-item-status-action">
                                    <div class="wishlist-item-status">
                                        <p><?= htmlspecialchars(\App\Core\Lang::t($inStock ? 'wishlist.in_stock' : 'wishlist.out_of_stock')) ?></p>
                                    </div>
                                    <div class="wishlist-item-action">
                                        <?= tooltip(\App\Core\Lang::t('wishlist.remove_tooltip'), '<form method="post" class="js-ajax-wishlist js-ajax-wishlist-remove-row" action="' . \App\Core\Lang::url('/compte/liste-envies/basculer') . '">
                                            <input type="hidden" name="csrf_token" value="' . htmlspecialchars(\App\Core\Csrf::token()) . '">
                                            <input type="hidden" name="product_id" value="' . (int) $item['id'] . '">
                                            <input type="hidden" name="redirect" value="' . htmlspecialchars(\App\Core\Lang::url('/compte/liste-envies')) . '">
                                            <button type="submit" aria-label="' . htmlspecialchars(\App\Core\Lang::t('wishlist.remove')) . '"><i class="fa-solid fa-trash-can" aria-hidden="true"></i></button>
                                        </form>') ?>
                                    </div>
                                </div>
                            </div>
                            <!-- Wishlist Item End -->
                            <?php endforeach; ?>
                        </div>
                        <!-- Wishlist Item Table End -->
                        <?php endif; ?>

                        <!-- Wishlist Content Button Start -->
                        <div class="wishlist-content-button wow fadeInUp" data-wow-delay="0.2s">
                            <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default"><?= htmlspecialchars(\App\Core\Lang::t('wishlist.back_to_shop')) ?></a>
                        </div>
                        <!-- Wishlist Content Button End -->
                    </div>
                    <!-- Wishlist Content Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Account Wishlist End -->
