<?php

use App\Core\Lang;

?>
<header class="compact-page-heading">
    <div class="container">
        <h1><?= htmlspecialchars(Lang::t('account.orders_title')) ?></h1>
        <p><?= htmlspecialchars(Lang::t('account.orders_intro')) ?></p>
    </div>
</header>

<div class="page-account-order">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <?php require __DIR__ . '/../layouts/account-sidebar.php'; ?>
            </div>
            <div class="col-lg-8 account-content">
                <?php if ($orders === []): ?>
                    <div class="account-orders-empty">
                        <p><?= htmlspecialchars(Lang::t('account.orders_empty')) ?></p>
                        <a class="btn-default" href="<?= Lang::url('/boutique') ?>"><?= htmlspecialchars(Lang::t('wishlist.back_to_shop')) ?></a>
                    </div>
                <?php else: ?>
                    <ul class="account-order-list">
                        <?php foreach ($orders as $order): ?>
                            <?php
                            $orderNumber = sprintf(Lang::t('account.order_number'), (int) $order['id']);
                            $statusLabel = Lang::t('account.order_status_' . $order['status']);
                            $quantity = (int) $order['quantity'];
                            ?>
                            <li class="account-order-card">
                                <div class="account-order-card-heading">
                                    <h2><?= htmlspecialchars($orderNumber) ?></h2>
                                    <div class="account-order-card-actions">
                                        <span class="account-order-status<?= $order['status'] === 'paid' ? ' is-paid' : '' ?>">
                                            <?= htmlspecialchars($statusLabel) ?>
                                        </span>
                                        <a class="account-order-view"
                                           href="<?= Lang::url('/compte/commandes/' . (int) $order['id']) ?>"
                                           aria-label="<?= htmlspecialchars(Lang::t('account.view_order') . ' · ' . $orderNumber) ?>">
                                            <?= htmlspecialchars(Lang::t('account.view_order')) ?>
                                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                                <dl class="account-order-facts">
                                    <div>
                                        <dt><?= htmlspecialchars(Lang::t('account.date')) ?></dt>
                                        <dd><?= htmlspecialchars(Lang::formatDate($order['created_at'])) ?></dd>
                                    </div>
                                    <div>
                                        <dt><?= htmlspecialchars(Lang::t('account.quantity')) ?></dt>
                                        <dd><?= htmlspecialchars(sprintf(Lang::t($quantity === 1 ? 'account.one_item' : 'account.items'), $quantity)) ?></dd>
                                    </div>
                                    <div>
                                        <dt><?= htmlspecialchars(Lang::t('account.total')) ?></dt>
                                        <dd>£<?= number_format($order['total_cents'] / 100, 2) ?></dd>
                                    </div>
                                </dl>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
