<?php

use App\Core\Lang;

?>
<header class="compact-page-heading">
    <div class="container">
        <h1><?= htmlspecialchars(sprintf(Lang::t('account.order_number'), (int) $order['id'])) ?></h1>
        <nav aria-label="<?= htmlspecialchars(Lang::t('nav.breadcrumb')) ?>">
            <ol class="breadcrumb store-breadcrumb">
                <li class="breadcrumb-item"><a href="<?= Lang::url('/compte') ?>"><?= htmlspecialchars(Lang::t('nav.account')) ?></a></li>
                <li class="breadcrumb-item"><a href="<?= Lang::url('/compte/commandes') ?>"><?= htmlspecialchars(Lang::t('account.orders_title')) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page">#<?= (int) $order['id'] ?></li>
            </ol>
        </nav>
        <p class="mt-2"><?= htmlspecialchars(Lang::formatDate($order['created_at'])) ?></p>
    </div>
</header>

<div class="page-account-order">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <?php require __DIR__ . '/../layouts/account-sidebar.php'; ?>
            </div>
            <div class="col-lg-8 account-content">
                <?php require __DIR__ . '/../partials/shipment.php'; ?>
<div class="account-order-card">
                    <?php if (!empty($order['tracking_number'])): ?>
                        <div class="order-shipping-address">
                            <h3><?= htmlspecialchars(Lang::t('account.tracking_title')) ?></h3>
                            <p><?= htmlspecialchars($order['shipping_carrier'] . ' · ' . $order['tracking_number']) ?></p>
                        </div>
                    <?php endif; ?>
                    <dl class="account-order-facts">
                        <div>
                            <dt><?= htmlspecialchars(Lang::t('account.status')) ?></dt>
                            <dd><?= htmlspecialchars(Lang::t('account.order_status_' . $order['status'])) ?></dd>
                        </div>
                        <?php if (!empty($order['stripe_session_id'])): ?>
                            <div>
                                <dt><?= htmlspecialchars(Lang::t('account.payment_method')) ?></dt>
                                <dd><?= htmlspecialchars(Lang::t('account.payment_stripe')) ?></dd>
                            </div>
                        <?php endif; ?>
                        <div>
                            <dt><?= htmlspecialchars(Lang::t('account.total')) ?></dt>
                            <dd>£<?= number_format($order['total_cents'] / 100, 2) ?></dd>
                        </div>
                    </dl>
                    <?php require __DIR__ . '/../partials/order-shipping-address.php'; ?>
                    <h2><?= htmlspecialchars(Lang::t('account.order_items_title')) ?></h2>
                    <?php if ($items === []): ?>
                        <p class="mb-0"><?= htmlspecialchars(Lang::t('account.order_items_empty')) ?></p>
                    <?php else: ?>
                        <ul class="account-order-items">
                            <?php foreach ($items as $item): ?>
                                <li>
                                    <div>
                                        <strong><?= htmlspecialchars($item['product_name']) ?></strong>
                                        <?php if ($item['variant_value'] !== null): ?>
                                            <div><?= htmlspecialchars($item['variant_value']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div><?= (int) $item['quantity'] ?> × £<?= number_format($item['unit_price_cents'] / 100, 2) ?></div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
