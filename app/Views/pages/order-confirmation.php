<?php

use App\Core\Lang;

$orderId = (int) $order['id'];
?>
<?= \App\Core\View::render('partials/compact-breadcrumb-heading', [
    'headingTitle' => Lang::t('confirmation.title'),
    'headingMeta' => Lang::t('confirmation.thanks'),
]) ?>

<div class="page-cart">
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <div class="cart-content-box">
                    <div class="cart-item-table-box">
                        <div class="cart-item-table">
                            <div class="cart-item-header">
                                <span><?= htmlspecialchars(Lang::t('cart.column_product')) ?></span>
                                <span><?= htmlspecialchars(Lang::t('cart.column_price')) ?></span>
                                <span><?= htmlspecialchars(Lang::t('account.quantity')) ?></span>
                                <span><?= htmlspecialchars(Lang::t('cart.subtotal')) ?></span>
                            </div>
                            <?php foreach ($items as $item): ?>
                                <div class="cart-item">
                                    <div class="cart-item-image-content">
                                        <div class="cart-item-image">
                                            <figure><img src="<?= htmlspecialchars($item['image']) ?>" alt=""></figure>
                                        </div>
                                        <div class="cart-item-info-content">
                                            <div class="cart-item-title">
                                                <p><?= htmlspecialchars($item['product_name']) ?></p>
                                                <?php if ($item['variant_value'] !== null): ?>
                                                    <span class="cart-variant-label"><?= htmlspecialchars(Lang::t('compare.variant')) ?> · <?= htmlspecialchars($item['variant_value']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="cart-item-price">
                                                <p><small class="cart-mobile-price-label"><?= htmlspecialchars(Lang::t('cart.unit_price')) ?></small> £<?= number_format($item['unit_price_cents'] / 100, 2) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="cart-item-quantity-total">
                                        <span><?= htmlspecialchars(Lang::t('account.quantity')) ?> <?= (int) $item['quantity'] ?></span>
                                        <div class="cart-item-subtotal">
                                            <small class="cart-mobile-price-label"><?= htmlspecialchars(Lang::t('cart.subtotal')) ?></small>
                                            <p>£<?= number_format($item['unit_price_cents'] * $item['quantity'] / 100, 2) ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php require __DIR__ . '/../partials/order-shipping-address.php'; ?>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="page-single-sidebar right-side-sidebar">
                    <div class="order-summary-box">
                        <div class="order-summary-content-box">
                            <div class="order-summary-box-title">
                                <h2><?= htmlspecialchars(sprintf(Lang::t('confirmation.number'), $orderId)) ?></h2>
                            </div>
                            <p><?= htmlspecialchars(Lang::formatDate($order['created_at'])) ?> · <?= htmlspecialchars(Lang::t('account.order_status_' . $order['status'])) ?></p>
                            <?php if (!empty($order['shipping_method'])): ?>
                                <div class="order-summary-total">
                                    <h3><?= htmlspecialchars(Lang::t('checkout.shipping_method')) ?></h3>
                                    <h3><?= htmlspecialchars(Lang::t('checkout.shipping_' . $order['shipping_method'])) ?></h3>
                                </div>
                            <?php endif; ?>
                            <div class="order-summary-total">
                                <h3><?= htmlspecialchars(Lang::t('account.total')) ?></h3>
                                <h3>£<?= number_format($order['total_cents'] / 100, 2) ?></h3>
                            </div>
                        </div>
                        <div class="order-checkout-button">
                            <a class="btn-default btn-accent" href="<?= Lang::url('/compte/commandes/' . $orderId) ?>"><?= htmlspecialchars(Lang::t('confirmation.view_order')) ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
