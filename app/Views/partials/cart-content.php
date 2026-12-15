<?php
/**
 * @var array $cartItems
 * @var int $cartSubtotalCents
 * @var array $suggestedProducts
 */
?>
            <?php if ($cartItems === []): ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="cart-empty">
                        <span class="cart-empty-icon" aria-hidden="true"><img src="/assets/images/icon-cart-primary.svg" alt="" width="34" height="34"></span>
                        <h2><?= htmlspecialchars(\App\Core\Lang::t('cart.empty_title')) ?></h2>
                        <p><a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default btn-accent"><?= htmlspecialchars(\App\Core\Lang::t('cart.empty_cta')) ?></a></p>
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
                            <div class="cart-item-table">
                                <div class="cart-item-header">
                                    <span><?= htmlspecialchars(\App\Core\Lang::t('cart.column_product')) ?></span>
                                    <span><?= htmlspecialchars(\App\Core\Lang::t('cart.column_price')) ?></span>
                                    <span><?= htmlspecialchars(\App\Core\Lang::t('account.quantity')) ?></span>
                                    <span><?= htmlspecialchars(\App\Core\Lang::t('cart.subtotal')) ?></span>
                                </div>
                                <?php foreach ($cartItems as $item): ?>
                                    <div class="cart-item" data-cart-item="<?= $item['id'] ?>">
                                        <div class="cart-item-image-content">
                                            <div class="cart-item-image">
                                                <figure><img src="<?= htmlspecialchars($item['image']) ?>" alt=""></figure>
                                            </div>
                                            <div class="cart-item-info-content">
                                                <div class="cart-item-title">
                                                    <p><a href="<?= \App\Core\Lang::url('/produit/' . rawurlencode($item['product']['slug'])) ?>"><?= htmlspecialchars($item['product']['name']) ?></a></p>
                                                    <?php if ($item['variant'] !== null): ?>
                                                        <span class="cart-variant-label"><?= htmlspecialchars(\App\Core\Lang::t('compare.variant')) ?> · <?= htmlspecialchars($item['variant']['value']) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="cart-item-price">
                                                    <p><small class="cart-mobile-price-label"><?= htmlspecialchars(\App\Core\Lang::t('cart.unit_price')) ?></small> £<?= number_format($item['unitPriceCents'] / 100, 2) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="cart-item-quantity-total">
                                            <form class="cart-quantity-form js-ajax-cart-quantity" method="post" action="<?= \App\Core\Lang::url('/panier/quantite') ?>">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                                <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                                <button type="submit" name="change" value="decrease"
                                                        aria-label="<?= htmlspecialchars(\App\Core\Lang::t('product.quantity_less')) ?>"<?= $item['quantity'] <= 1 ? ' disabled' : '' ?>>−</button>
                                                <output aria-label="<?= htmlspecialchars(\App\Core\Lang::t('account.quantity')) ?>"><?= $item['quantity'] ?></output>
                                                <button type="submit" name="change" value="increase"
                                                        aria-label="<?= htmlspecialchars(\App\Core\Lang::t('product.quantity_more')) ?>"
                                                        <?= $item['variant'] !== null && $item['quantity'] >= (int) $item['variant']['stock_qty'] ? 'disabled' : '' ?>>+</button>
                                            </form>
                                            <div class="cart-item-subtotal">
                                                <small class="cart-mobile-price-label"><?= htmlspecialchars(\App\Core\Lang::t('cart.subtotal')) ?></small>
                                                <p>£<?= number_format($item['lineTotalCents'] / 100, 2) ?></p>
                                            </div>
                                            <form method="post" action="<?= \App\Core\Lang::url('/panier/retirer') ?>" class="cart-line-remove js-ajax-cart-remove">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                                <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                                <button type="submit" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('cart.remove_tooltip') . ' · ' . $item['product']['name']) ?>">
                                                    <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <!-- Cart Item Table End -->

                            <!-- Cart Item Buttons Start -->
                            <div class="cart-item-buttons">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default btn-update"><?= htmlspecialchars(\App\Core\Lang::t('cart.empty_cta')) ?></a>
                                <form method="post" action="<?= \App\Core\Lang::url('/panier/vider') ?>" class="js-ajax-cart-clear" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                    <button type="submit" class="btn-default btn-clear"><?= htmlspecialchars(\App\Core\Lang::t('cart.clear')) ?></button>
                                </form>
                            </div>
                            <!-- Cart Item Buttons End -->
                        </div>
                        <!-- Cart Item Table Box End -->

                    </div>
                    <!-- Cart Content Box End -->
                </div>

                <div class="col-xl-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar right-side-sidebar">
                        <!-- Order Summary Box Start -->
                        <div class="order-summary-box">
                            <div class="order-summary-content-box">
                                <div class="order-summary-box-title">
                                    <h2><?= htmlspecialchars(\App\Core\Lang::t('cart.summary')) ?></h2>
                                </div>
                                <div class="order-summary-total">
                                    <h3><?= htmlspecialchars(\App\Core\Lang::t('cart.subtotal')) ?></h3>
                                    <h3>£<?= number_format($cartSubtotalCents / 100, 2) ?></h3>
                                </div>
                                <div class="order-summary-total">
                                    <h3><?= htmlspecialchars(\App\Core\Lang::t('account.total')) ?></h3>
                                    <h3>£<?= number_format($cartSubtotalCents / 100, 2) ?></h3>
                                </div>
                            </div>

                            <!-- Order Checkout Button Start -->
                            <div class="order-checkout-button">
                                <a href="<?= (\App\Core\Auth::check() ? \App\Core\Lang::url('/commande') : \App\Core\Lang::url('/compte/connexion') . '?return_to=' . urlencode(\App\Core\Lang::url('/commande'))) ?>" class="btn-default btn-accent"><?= htmlspecialchars(\App\Core\Lang::t('cart.checkout')) ?></a>
                            </div>
                            <!-- Order Checkout Button End -->
                            <?php if (\App\Core\Auth::check() && $cartItems !== []): ?>
                                <?php $reminderCart = \App\Services\CartService::current(); ?>
                                <?php if ($reminderCart['reminder_attempted_at'] === null): ?>
                                    <?php $scheduled = $reminderCart['reminder_requested_at'] !== null && strtotime($reminderCart['reminder_requested_at']) >= time() - 7 * 86400; ?>
                                    <form class="order-checkout-button mt-3" method="post" action="<?= \App\Core\Lang::url('/panier/rappel') ?>">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                        <?php if ($scheduled): ?>
                                            <p role="status"><?= htmlspecialchars(\App\Core\Lang::t('cart.reminder_scheduled')) ?></p>
                                            <input type="hidden" name="cancel" value="1">
                                        <?php endif; ?>
                                        <button class="btn-default" type="submit"><?= htmlspecialchars(\App\Core\Lang::t($scheduled ? 'cart.reminder_cancel' : 'cart.reminder_request')) ?></button>
                                    </form>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <!-- Order Summary Box End -->
                    </div>
                    <!-- Page Single Sidebar End -->
                </div>
            </div>
                        <?php if ($suggestedProducts !== []): ?>
                        <!-- Interested Products Box Start -->
                        <div class="interested-products-box">
                            <!-- Section Title Start -->
                            <div class="section-title wow fadeInUp">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('cart.suggestions')) ?></h2>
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
            <?php endif; ?>
