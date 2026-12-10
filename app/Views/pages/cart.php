<?php
/**
 * @var array $cartItems
 * @var int $cartSubtotalCents
 * @var array $suggestedProducts
 */
?>
    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::current() === 'fr' ? 'Panier' : 'Cart') ?></h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.home')) ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars(\App\Core\Lang::current() === 'fr' ? 'Panier' : 'Cart') ?></li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Cart Start -->
    <div class="page-cart">
        <div class="container" id="cart-content-root">
            <?= \App\Core\View::render('partials/cart-content', [
                'cartItems' => $cartItems,
                'cartSubtotalCents' => $cartSubtotalCents,
                'suggestedProducts' => $suggestedProducts,
            ]) ?>
        </div>
    </div>
    <!-- Page Cart End -->
