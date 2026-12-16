<?php

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Lang;
use App\Models\Address;

/** @var array $cartItems */
/** @var int $cartSubtotalCents */
/** @var bool $paymentAvailable */
?>
<?= \App\Core\View::render('partials/compact-breadcrumb-heading', [
    'headingTitle' => Lang::t('checkout.title'),
    'headingParents' => ['/panier' => Lang::t('cart.title')],
]) ?>

<div class="page-cart">
    <div class="container">
        <?php if ($cartItems === []): ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="cart-empty">
                        <span class="cart-empty-icon" aria-hidden="true"><img src="/assets/images/icon-cart-primary.svg" alt="" width="34" height="34"></span>
                        <h2><?= htmlspecialchars(Lang::t('cart.empty_title')) ?></h2>
                        <p><a href="<?= Lang::url('/boutique') ?>" class="btn-default btn-accent"><?= htmlspecialchars(Lang::t('cart.empty_cta')) ?></a></p>
                    </div>
                </div>
            </div>
        <?php else: ?>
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
                                <?php foreach ($cartItems as $item): ?>
                                    <div class="cart-item">
                                        <div class="cart-item-image-content">
                                            <div class="cart-item-image">
                                                <figure><img src="<?= htmlspecialchars($item['image']) ?>" alt=""></figure>
                                            </div>
                                            <div class="cart-item-info-content">
                                                <div class="cart-item-title">
                                                    <p><?= htmlspecialchars($item['product']['name']) ?></p>
                                                    <?php if ($item['variant'] !== null): ?>
                                                        <span class="cart-variant-label"><?= htmlspecialchars(Lang::t('compare.variant')) ?> · <?= htmlspecialchars($item['variant']['value']) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="cart-item-price">
                                                    <p><small class="cart-mobile-price-label"><?= htmlspecialchars(Lang::t('cart.unit_price')) ?></small> £<?= number_format($item['unitPriceCents'] / 100, 2) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="cart-item-quantity-total">
                                            <span><?= htmlspecialchars(Lang::t('account.quantity')) ?> <?= (int) $item['quantity'] ?></span>
                                            <div class="cart-item-subtotal">
                                                <small class="cart-mobile-price-label"><?= htmlspecialchars(Lang::t('cart.subtotal')) ?></small>
                                                <p>£<?= number_format($item['lineTotalCents'] / 100, 2) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <?php if ($paymentAvailable && Auth::check()): ?>
                        <form method="post" action="<?= Lang::url('/commande/payer') ?>" id="checkout-pay-form">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
                            <div class="cart-content-box mt-4">
                                <h2><?= htmlspecialchars(Lang::t('checkout.shipping_method')) ?></h2>
                                <div class="checkout-shipping-methods" id="checkout-shipping-methods" data-subtotal-cents="<?= (int) $cartSubtotalCents ?>">
                                    <label class="checkout-shipping-method">
                                        <input type="radio" name="shipping_method" value="pickup" data-cost-cents="0">
                                        <span><?= htmlspecialchars(Lang::t('checkout.shipping_pickup')) ?></span>
                                    </label>
                                    <label class="checkout-shipping-method">
                                        <input type="radio" name="shipping_method" value="standard" data-cost-cents="<?= (int) $shippingStandardCents ?>" checked>
                                        <span><?= htmlspecialchars(Lang::t('checkout.shipping_standard')) ?> &middot; £<?= number_format($shippingStandardCents / 100, 2) ?></span>
                                    </label>
                                </div>
                            </div>
                            <div class="cart-content-box mt-4">
                                <h2><?= htmlspecialchars(Lang::t('account.addresses_title')) ?></h2>
                                <div class="checkout-addresses">
                                    <?php foreach (Address::KINDS as $kind): ?>
                                        <?php $address = $checkoutAddresses[$kind] ?? []; ?>
                                        <fieldset class="checkout-address">
                                            <legend><?= htmlspecialchars(Lang::t('account.' . $kind . '_address')) ?></legend>
                                            <?php foreach (Address::FIELD_LIMITS as $field => $limit): ?>
                                                <div>
                                                    <label for="checkout-<?= $kind . '-' . $field ?>"><?= htmlspecialchars(Lang::t('account.address_' . $field)) ?></label>
                                                    <input class="form-control" id="checkout-<?= $kind . '-' . $field ?>"
                                                           name="checkout_address[<?= $kind ?>][<?= $field ?>]"
                                                           placeholder="<?= htmlspecialchars(Lang::t('account.address_' . $field)) ?>" maxlength="<?= $limit ?>"
                                                           type="<?= $field === 'phone' ? 'tel' : 'text' ?>" value="<?= htmlspecialchars($address[$field] ?? '') ?>">
                                                </div>
                                            <?php endforeach; ?>
                                            <p><?= htmlspecialchars(Lang::t('account.address_country')) ?></p>
                                        </fieldset>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>

                <div class="col-xl-4">
                    <div class="page-single-sidebar right-side-sidebar">
                        <div class="order-summary-box">
                            <div class="order-summary-content-box">
                                <div class="order-summary-box-title">
                                    <h2><?= htmlspecialchars(Lang::t('cart.summary')) ?></h2>
                                    <p class="mt-2 mb-0"><a class="checkout-edit" href="<?= Lang::url('/panier') ?>"><?= htmlspecialchars(Lang::t('checkout.edit_cart')) ?></a></p>
                                </div>
                                <div class="order-summary-total">
                                    <h3><?= htmlspecialchars(Lang::t('cart.subtotal')) ?></h3>
                                    <h3>£<?= number_format($cartSubtotalCents / 100, 2) ?></h3>
                                </div>
                                <?php if ($paymentAvailable && Auth::check()): ?>
                                    <div class="order-summary-total">
                                        <h3><?= htmlspecialchars(Lang::t('cart.shipping')) ?></h3>
                                        <h3 id="checkout-shipping-cost">£<?= number_format($shippingStandardCents / 100, 2) ?></h3>
                                    </div>
                                <?php endif; ?>
                                <div class="order-summary-total">
                                    <h3><?= htmlspecialchars(Lang::t('account.total')) ?></h3>
                                    <h3 id="checkout-order-total">£<?= number_format((($paymentAvailable && Auth::check()) ? $cartSubtotalCents + $shippingStandardCents : $cartSubtotalCents) / 100, 2) ?></h3>
                                </div>
                            </div>
                            <div class="order-checkout-button">
                                <?php if ($paymentAvailable): ?>
                                    <?php if (Auth::check()): ?>
                                        <button type="submit" form="checkout-pay-form" class="btn-default btn-accent"><?= htmlspecialchars(Lang::t($testPayment ? 'checkout.test_pay' : 'checkout.pay')) ?></button>
                                    <?php else: ?>
                                        <a href="<?= Lang::url('/compte/connexion') ?>?return_to=<?= rawurlencode(Lang::url('/commande')) ?>" class="btn-default btn-accent"><?= htmlspecialchars(Lang::t('shop.login_title')) ?></a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p><?= htmlspecialchars(Lang::t('checkout.payment_unavailable')) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php if ($cartItems !== [] && $paymentAvailable && Auth::check()): ?>
<script>
(function () {
    var methods = document.getElementById('checkout-shipping-methods');
    if (!methods) {
        return;
    }
    var subtotalCents = parseInt(methods.dataset.subtotalCents, 10) || 0;
    var shippingEl = document.getElementById('checkout-shipping-cost');
    var totalEl = document.getElementById('checkout-order-total');

    function formatGbp(cents) {
        return '£' + (cents / 100).toFixed(2);
    }

    function update() {
        var checked = methods.querySelector('input[name="shipping_method"]:checked');
        var costCents = checked ? parseInt(checked.dataset.costCents, 10) || 0 : 0;
        shippingEl.textContent = formatGbp(costCents);
        totalEl.textContent = formatGbp(subtotalCents + costCents);
    }

    methods.addEventListener('change', update);
})();
</script>
<?php endif; ?>
