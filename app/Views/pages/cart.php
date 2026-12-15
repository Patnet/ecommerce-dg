<?php
/**
 * @var array $cartItems
 * @var int $cartSubtotalCents
 * @var array $suggestedProducts
 */
?>
    <?= \App\Core\View::render('partials/compact-breadcrumb-heading', [
        'headingTitle' => \App\Core\Lang::t('cart.title'),
    ]) ?>

    <!-- Page Cart Start -->
    <div class="page-cart">
        <div class="container" id="cart-content-root" tabindex="-1">
            <?= \App\Core\View::render('partials/cart-content', [
                'cartItems' => $cartItems,
                'cartSubtotalCents' => $cartSubtotalCents,
                'suggestedProducts' => $suggestedProducts,
            ]) ?>
        </div>
    </div>
    <!-- Page Cart End -->
