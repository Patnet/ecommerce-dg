<?php

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Lang;

$comparisonGuest = !Auth::check();
$compareUrl = Lang::url('/comparer') . '?' . http_build_query([
    'article' => $products[0]['slug'],
    'avec' => $products[1]['slug'],
]);
$formatPrice = static fn (int $cents): string => '£' . number_format($cents / 100, 2);

?>
<header class="compact-page-heading">
    <div class="container">
        <h1><?= htmlspecialchars(Lang::t('compare.title')) ?></h1>
    </div>
</header>

<main class="container product-comparison">
    <div class="product-comparison-sheet">
        <div class="product-comparison-grid product-comparison-headers">
            <?php foreach ($products as $index => $product): ?>
                <?php $productUrl = Lang::url('/produit/' . rawurlencode($product['slug'])); ?>
                <article class="product-comparison-card">
                    <div class="product-comparison-image">
                        <a class="product-comparison-photo" href="<?= $productUrl ?>" tabindex="-1" aria-hidden="true">
                            <img src="<?= htmlspecialchars($product['image']) ?>" alt="">
                        </a>
                        <a class="product-comparison-view" href="<?= $productUrl ?>"
                           aria-label="<?= htmlspecialchars(Lang::t('product.view_product_tooltip') . ' · ' . $product['name']) ?>"
                           title="<?= htmlspecialchars(Lang::t('product.view_product_tooltip')) ?>">
                            <img src="/assets/images/icon-preview-primary.svg" alt="" width="22" height="22">
                        </a>
                    </div>
                    <h2><a href="<?= $productUrl ?>"><?= htmlspecialchars($product['name']) ?></a></h2>
                    <div class="product-comparison-actions">
                        <?php if ($comparisonChoices !== []): ?>
                            <?php $otherProduct = $products[1 - $index]; ?>
                            <button type="button" class="shop-auth-switch product-comparison-replace"
                                    data-bs-toggle="modal" data-bs-target="#productCompare" aria-haspopup="dialog"
                                    data-compare-replace="<?= $index === 0 ? 'article' : 'avec' ?>"
                                    data-compare-keep-slug="<?= htmlspecialchars($otherProduct['slug']) ?>"
                                    data-compare-keep-name="<?= htmlspecialchars($otherProduct['name']) ?>"
                                    aria-label="<?= htmlspecialchars(Lang::t('compare.replace') . ' · ' . $product['name']) ?>">
                                <?= htmlspecialchars(Lang::t('compare.replace')) ?>
                            </button>
                        <?php endif; ?>
                        <?php
                        $variants = $product['variants'];
                        $hasStock = $variants === [] || max(array_column($variants, 'stock_qty')) > 0;
                        $basePrice = (int) ($product['sale_price_cents'] ?? $product['price_cents']);
                        ?>
                        <form class="js-ajax-cart-add product-comparison-cart" method="post" action="<?= Lang::url('/panier/ajouter') ?>">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
                            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                            <input type="hidden" name="qty" value="1">
                            <input type="hidden" name="source" value="compare">
                            <input type="hidden" name="redirect" value="<?= htmlspecialchars($compareUrl) ?>">
                            <?php if ($variants !== [] && $hasStock): ?>
                                <?php
                                $availableVariants = array_filter($variants, static fn ($variant) => (int) $variant['stock_qty'] > 0);
                                $firstAvailable = reset($availableVariants);
                                ?>
                                <fieldset class="product-comparison-variant">
                                    <legend><?= htmlspecialchars(Lang::t('compare.variant')) ?></legend>
                                    <details>
                                        <summary>
                                            <span data-variant-name><?= htmlspecialchars($firstAvailable['value']) ?></span>
                                            <strong data-variant-price><?= htmlspecialchars($formatPrice($basePrice + (int) $firstAvailable['price_delta_cents'])) ?></strong>
                                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                                        </summary>
                                        <div class="product-comparison-variant-options">
                                            <?php foreach ($variants as $variant): ?>
                                                <?php $inStock = (int) $variant['stock_qty'] > 0; ?>
                                                <label>
                                                    <input type="radio" name="variant_id" value="<?= (int) $variant['id'] ?>"
                                                        <?= $variant['id'] === $firstAvailable['id'] ? 'checked' : '' ?>
                                                        <?= $inStock ? '' : 'disabled' ?>>
                                                    <span>
                                                        <span data-variant-name><?= htmlspecialchars($variant['value']) ?></span>
                                                        <?php if (!$inStock): ?>
                                                            <small><?= htmlspecialchars(Lang::t('product.out_of_stock')) ?></small>
                                                        <?php endif; ?>
                                                    </span>
                                                    <strong data-variant-price><?= htmlspecialchars($formatPrice($basePrice + (int) $variant['price_delta_cents'])) ?></strong>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </details>
                                </fieldset>
                            <?php endif; ?>
                            <button type="<?= $comparisonGuest ? 'button' : 'submit' ?>" class="btn-default btn-accent"
                                    <?= !$hasStock ? 'disabled' : '' ?>
                                    <?= $comparisonGuest && $hasStock ? 'data-bs-toggle="modal" data-bs-target="#shopLogin" aria-haspopup="dialog"' : '' ?>>
                                <?= htmlspecialchars(Lang::t($hasStock ? 'product.add_to_cart' : 'wishlist.out_of_stock')) ?>
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <section class="product-comparison-section">
            <h2><?= htmlspecialchars(Lang::t('compare.price')) ?></h2>
            <div class="product-comparison-grid">
                <?php foreach ($products as $product): ?>
                    <p class="product-comparison-price">
                        <strong><?= htmlspecialchars($formatPrice((int) ($product['sale_price_cents'] ?? $product['price_cents']))) ?></strong>
                        <?php if ($product['sale_price_cents'] !== null): ?>
                            <del><?= htmlspecialchars($formatPrice((int) $product['price_cents'])) ?></del>
                        <?php endif; ?>
                    </p>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="product-comparison-section">
            <h2><?= htmlspecialchars(Lang::t('compare.options')) ?></h2>
            <div class="product-comparison-grid">
                <?php foreach ($products as $product): ?>
                    <?php
                    $basePrice = (int) ($product['sale_price_cents'] ?? $product['price_cents']);
                    $offers = $product['variants'] === [] ? [
                        ['value' => Lang::t('compare.standard'), 'price_delta_cents' => 0, 'stock_qty' => 1],
                    ] : $product['variants'];
                    ?>
                    <ul class="product-comparison-options" aria-label="<?= htmlspecialchars($product['name']) ?>">
                        <?php foreach ($offers as $variant): ?>
                            <?php $inStock = (int) $variant['stock_qty'] > 0; ?>
                            <li>
                                <div class="product-comparison-offer">
                                    <strong><?= htmlspecialchars($variant['value']) ?></strong>
                                    <span><?= htmlspecialchars($formatPrice($basePrice + (int) $variant['price_delta_cents'])) ?></span>
                                </div>
                                <span class="product-comparison-stock<?= $inStock ? ' is-in-stock' : '' ?>">
                                    <?= htmlspecialchars(Lang::t($inStock ? 'wishlist.in_stock' : 'wishlist.out_of_stock')) ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    <a class="btn-default" href="<?= Lang::url('/boutique') ?>"><?= htmlspecialchars(Lang::t('wishlist.back_to_shop')) ?></a>
</main>
<?php if ($comparisonChoices !== []): ?>
    <?php
    $compareAnchor = $products[0];
    $compareModalTitle = 'compare.replace_title';
    require __DIR__ . '/../partials/product-compare-modal.php';
    ?>
<?php endif; ?>
<?php if ($comparisonGuest) require __DIR__ . '/../partials/shop-auth-modal.php'; ?>
<div class="modal fade language-modal" id="compareCartConfirmation" tabindex="-1"
     aria-labelledby="compareCartConfirmationTitle" aria-hidden="true"<?= $cartConfirmation !== null ? ' data-show-on-load' : '' ?>>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="compareCartConfirmationTitle"><?= htmlspecialchars(Lang::t('compare.cart_confirmation')) ?></h2>
                <button class="language-close" type="button" data-bs-dismiss="modal" aria-label="<?= htmlspecialchars(Lang::t('shop.login_close')) ?>">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
            <div class="compare-cart-summary">
                <strong data-confirmation-product><?= htmlspecialchars($cartConfirmation['name'] ?? '') ?></strong>
                <p class="mb-0"><?= htmlspecialchars(Lang::t('compare.variant')) ?> · <span data-confirmation-variant><?= htmlspecialchars($cartConfirmation['variant'] ?? '') ?></span></p>
            </div>
            <div class="compare-cart-confirmation-actions">
                <a class="btn-default" href="<?= Lang::url('/panier') ?>"><?= htmlspecialchars(Lang::t('compare.view_cart')) ?></a>
                <button type="button" class="shop-auth-switch" data-bs-dismiss="modal"><?= htmlspecialchars(Lang::t('compare.continue')) ?></button>
            </div>
        </div>
    </div>
</div>
<script src="/assets/js/compare-cart.js?v=variants" defer></script>
