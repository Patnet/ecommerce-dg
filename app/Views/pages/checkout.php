<?php

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Lang;
use App\Models\Address;

/** @var array $cartItems */
/** @var int $cartSubtotalCents */
/** @var bool $paymentAvailable */
?>
<main>
    <header class="compact-page-heading">
        <div class="container">
            <h1><?= htmlspecialchars(Lang::t('checkout.title')) ?></h1>
            <nav aria-label="<?= htmlspecialchars(Lang::t('nav.breadcrumb')) ?>">
                <ol class="breadcrumb store-breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= Lang::url('/') ?>"><?= htmlspecialchars(Lang::t('nav.home')) ?></a></li>
                    <li class="breadcrumb-item"><a href="<?= Lang::url('/panier') ?>"><?= htmlspecialchars(Lang::t('cart.title')) ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars(Lang::t('checkout.title')) ?></li>
                </ol>
            </nav>
        </div>
    </header>

    <div class="container checkout-content">
        <?php if ($cartItems === []): ?>
            <h2><?= htmlspecialchars(Lang::t('cart.empty_title')) ?></h2>
            <a class="btn-default btn-accent" href="<?= Lang::url('/boutique') ?>"><?= htmlspecialchars(Lang::t('cart.empty_cta')) ?></a>
        <?php else: ?>
            <section class="checkout-summary" aria-labelledby="checkout-summary-title">
                <h2 id="checkout-summary-title"><?= htmlspecialchars(Lang::t('cart.summary')) ?></h2>
                <ul class="checkout-lines">
                    <?php foreach ($cartItems as $item): ?>
                        <li class="checkout-line">
                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="" width="64" height="64">
                            <div>
                                <h3><?= htmlspecialchars($item['product']['name']) ?></h3>
                                <?php if ($item['variant'] !== null): ?>
                                    <p><?= htmlspecialchars(Lang::t('compare.variant')) ?> · <?= htmlspecialchars($item['variant']['value']) ?></p>
                                <?php endif; ?>
                                <p><?= htmlspecialchars(Lang::t('account.quantity')) ?> <?= $item['quantity'] ?> × £<?= number_format($item['unitPriceCents'] / 100, 2) ?></p>
                            </div>
                            <strong>£<?= number_format($item['lineTotalCents'] / 100, 2) ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="checkout-total">
                    <h3><?= htmlspecialchars(Lang::t('account.total')) ?></h3>
                    <strong>£<?= number_format($cartSubtotalCents / 100, 2) ?></strong>
                </div>
                <?php if ($paymentAvailable): ?>
                    <?php if (Auth::check()): ?>
                        <form class="checkout-pay" method="post" action="<?= Lang::url('/commande/payer') ?>">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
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
                            <button type="submit" class="btn-default btn-accent"><?= htmlspecialchars(Lang::t($testPayment ? 'checkout.test_pay' : 'checkout.pay')) ?></button>
                        </form>
                    <?php else: ?>
                        <a class="btn-default btn-accent" href="<?= Lang::url('/compte/connexion') ?>?return_to=<?= rawurlencode(Lang::url('/commande')) ?>"><?= htmlspecialchars(Lang::t('shop.login_title')) ?></a>
                    <?php endif; ?>
                <?php else: ?>
                    <p><?= htmlspecialchars(Lang::t('checkout.payment_unavailable')) ?></p>
                <?php endif; ?>
                <a class="checkout-edit" href="<?= Lang::url('/panier') ?>"><?= htmlspecialchars(Lang::t('checkout.edit_cart')) ?></a>
            </section>
        <?php endif; ?>
    </div>
</main>
