<div class="product-item-action shop-card-actions">
    <?php
        $isWishlisted = in_array((int) $product['id'], $wishlistedProductIds, true);
        $wishlistTooltipLabel = \App\Core\Lang::t('wishlist.title');
        $previewLabel = htmlspecialchars(\App\Core\Lang::t('product.view_product_tooltip'));
        $purchaseLabel = htmlspecialchars(\App\Core\Lang::t('shop.purchase_options'));
    ?>
    <ul>
        <li>
            <?= tooltip($wishlistTooltipLabel, '<form method="post" class="js-ajax-wishlist" action="' . \App\Core\Lang::url('/compte/liste-envies/basculer') . '">
                <input type="hidden" name="csrf_token" value="' . htmlspecialchars(\App\Core\Csrf::token()) . '">
                <input type="hidden" name="product_id" value="' . (int) $product['id'] . '">
                <input type="hidden" name="redirect" value="' . htmlspecialchars($wishlistRedirect) . '">
                <button type="' . ($shopGuest ? 'button' : 'submit') . '" data-save-wishlist' . $loginAttributes . ' class="' . ($isWishlisted ? 'active' : '') . '" aria-label="' . htmlspecialchars($wishlistTooltipLabel) . '" aria-pressed="' . ($isWishlisted ? 'true' : 'false') . '"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></button>
            </form>') ?>
        </li>
        <li><?= tooltip(\App\Core\Lang::t('product.view_product_tooltip'), '<a data-shop-product-link href="' . htmlspecialchars($productUrl) . '" aria-label="' . $previewLabel . '"><img src="/assets/images/icon-preview-primary.svg" alt=""></a>') ?></li>
        <li><?= tooltip(\App\Core\Lang::t('shop.purchase_options'), '<a data-shop-product-link href="' . htmlspecialchars($productUrl) . '#add-to-cart-form" aria-label="' . $purchaseLabel . '"' . $loginAttributes . '><img src="/assets/images/icon-cart-primary.svg" alt=""></a>') ?></li>
    </ul>
</div>
