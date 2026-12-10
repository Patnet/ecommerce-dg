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
        <div class="container">
            <?php if ($cartItems === []): ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="cart-empty wow fadeInUp" style="text-align:center; padding: 60px 0;">
                        <h2><?= htmlspecialchars(\App\Core\Lang::t('cart.empty_title')) ?></h2>
                        <p><a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default btn-accent" style="margin-top: 20px; display: inline-block;"><?= htmlspecialchars(\App\Core\Lang::t('cart.empty_cta')) ?></a></p>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="row">
                <div class="col-xl-8">
                    <!-- Cart Content Box Start -->
                    <div class="cart-content-box">
                        <!-- Cart Item Table Box Start -->
                        <div class="cart-item-table-box">
                            <!-- Cart Item Table Start -->
                            <div class="cart-item-table wow fadeInUp">
                                <!-- Cart Item Header Start -->
                                <div class="cart-item-header">
                                    <span class="product-header-tag">Product</span>
                                    <span class="price-header-tag">Price</span>
                                    <span class="quantity-header-tag">Quantity</span>
                                    <span class="subtotal-header-tag">Subtotal</span>
                                </div>
                                <!-- Cart Item Header End -->

                                <?php foreach ($cartItems as $item): ?>
                                <!-- Cart Item Start -->
                                <div class="cart-item">
                                    <div class="cart-item-image-content">
                                        <div class="cart-item-image">
                                            <?= tooltip(\App\Core\Lang::t('cart.remove_tooltip'), '<form method="post" action="' . \App\Core\Lang::url('/panier/retirer') . '" class="cart-item-remove-form">
                                                <input type="hidden" name="csrf_token" value="' . htmlspecialchars(\App\Core\Csrf::token()) . '">
                                                <input type="hidden" name="item_id" value="' . (int) $item['id'] . '">
                                                <button type="submit" aria-label="' . htmlspecialchars(\App\Core\Lang::t('cart.remove_tooltip')) . '"><i class="fa-solid fa-xmark"></i></button>
                                            </form>') ?>
                                            <figure>
                                                <img src="<?= htmlspecialchars($item['image']) ?>" alt="">
                                            </figure>
                                        </div>
                                        <div class="cart-item-info-content">
                                            <div class="cart-item-title">
                                                <p>
                                                    <a href="<?= \App\Core\Lang::url('/produit/' . $item['product']['slug']) ?>"><?= htmlspecialchars($item['product']['name']) ?></a>
                                                    <?php if ($item['variant'] !== null): ?>
                                                    <br><small><?= htmlspecialchars($item['variant']['value']) ?></small>
                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                            <div class="cart-item-price">
                                                <p>£<?= number_format($item['unitPriceCents'] / 100, 2) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="cart-item-quantity-total">
                                        <div class="cart-item-quantity">
                                            <div class="qty-box">
                                                <span class="qty-input"><?= $item['quantity'] ?></span>
                                            </div>
                                        </div>
                                        <div class="cart-item-subtotal">
                                            <p>£<?= number_format($item['lineTotalCents'] / 100, 2) ?></p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Cart Item End -->
                                <?php endforeach; ?>
                            </div>
                            <!-- Cart Item Table End -->

                            <!-- Cart Item Buttons Start -->
                            <div class="cart-item-buttons wow fadeInUp" data-wow-delay="0.2s">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default btn-update"><?= htmlspecialchars(\App\Core\Lang::t('cart.empty_cta')) ?></a>
                                <form method="post" action="<?= \App\Core\Lang::url('/panier/vider') ?>" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                    <button type="submit" class="btn-default btn-clear">Clear Cart</button>
                                </form>
                            </div>
                            <!-- Cart Item Buttons End -->
                        </div>
                        <!-- Cart Item Table Box End -->

                        <?php if ($suggestedProducts !== []): ?>
                        <!-- Interested Products Box Start -->
                        <div class="interested-products-box">
                            <!-- Section Title Start -->
                            <div class="section-title wow fadeInUp">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">You May Be Interested:</h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- Products Item List Start -->
                            <div class="product-item-list">
                                <?php foreach ($suggestedProducts as $index => $product): ?>
                                <?php $suggestedDisplayPriceCents = $product['sale_price_cents'] ?? $product['price_cents']; ?>
                                <!-- Product Item Start -->
                                <div class="product-item wow fadeInUp" data-wow-delay="<?= $index * 0.2 ?>s">
                                    <div class="product-item-header">
                                        <div class="product-item-image">
                                            <a href="<?= \App\Core\Lang::url('/produit/' . $product['slug']) ?>">
                                                <figure>
                                                    <img src="<?= htmlspecialchars((\App\Models\ProductImage::forProduct((int) $product['id'])[0]['url'] ?? '/assets/images/banner.avif')) ?>" alt="">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-item-content">
                                        <h2 class="product-item-title"><a href="<?= \App\Core\Lang::url('/produit/' . $product['slug']) ?>"><?= htmlspecialchars($product['name']) ?></a></h2>
                                        <h3>£<?= number_format($suggestedDisplayPriceCents / 100, 2) ?><?php if ($product['sale_price_cents'] !== null): ?> <span>£<?= number_format($product['price_cents'] / 100, 2) ?></span><?php endif; ?></h3>
                                    </div>
                                </div>
                                <!-- Product Item End -->
                                <?php endforeach; ?>
                            </div>
                            <!-- Products Item List End -->
                        </div>
                        <!-- Interested Products Box End -->
                        <?php endif; ?>
                    </div>
                    <!-- Cart Content Box End -->
                </div>

                <div class="col-xl-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar right-side-sidebar">
                        <!-- Order Summary Box Start -->
                        <div class="order-summary-box wow fadeInUp" data-wow-delay="0.2s">
                            <div class="order-summary-content-box">
                                <div class="order-summary-box-title">
                                    <h2>Order Summary</h2>
                                </div>
                                <div class="order-summary-total">
                                    <h3>Subtotal</h3>
                                    <h3>£<?= number_format($cartSubtotalCents / 100, 2) ?></h3>
                                </div>
                                <div class="order-summary-total">
                                    <h3>Total</h3>
                                    <h3>£<?= number_format($cartSubtotalCents / 100, 2) ?></h3>
                                </div>
                            </div>

                            <!-- Order Checkout Button Start -->
                            <div class="order-checkout-button">
                                <a href="<?= \App\Core\Lang::url('/commande') ?>" class="btn-default btn-accent">Proceed to Checkout</a>
                                <a href="<?= \App\Core\Lang::url('/compte/connexion') ?>?return_to=<?= urlencode(\App\Core\Lang::url('/commande')) ?>" class="btn-default">Se connecter</a>
                            </div>
                            <!-- Order Checkout Button End -->
                        </div>
                        <!-- Order Summary Box End -->
                    </div>
                    <!-- Page Single Sidebar End -->
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- Page Cart End -->
