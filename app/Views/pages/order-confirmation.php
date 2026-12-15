<?php

use App\Core\Lang;

$orderId = (int) $order['id'];
?>
<main>
    <header class="compact-page-heading">
        <div class="container">
            <h1><?= htmlspecialchars(Lang::t('confirmation.title')) ?></h1>
            <p><?= htmlspecialchars(Lang::t('confirmation.thanks')) ?></p>
        </div>
    </header>

    <div class="container checkout-content">
        <section class="checkout-summary" aria-labelledby="confirmation-order-title">
            <h2 id="confirmation-order-title"><?= htmlspecialchars(sprintf(Lang::t('confirmation.number'), $orderId)) ?></h2>
            <p><?= htmlspecialchars(Lang::formatDate($order['created_at'])) ?> · <?= htmlspecialchars(Lang::t('account.order_status_' . $order['status'])) ?></p>
            <ul class="checkout-lines">
                <?php foreach ($items as $item): ?>
                    <li class="checkout-line checkout-line--confirmation">
                        <div>
                            <h3><?= htmlspecialchars($item['product_name']) ?></h3>
                            <?php if ($item['variant_value'] !== null): ?>
                                <p><?= htmlspecialchars(Lang::t('compare.variant')) ?> · <?= htmlspecialchars($item['variant_value']) ?></p>
                            <?php endif; ?>
                            <p><?= htmlspecialchars(Lang::t('account.quantity')) ?> <?= (int) $item['quantity'] ?> × £<?= number_format($item['unit_price_cents'] / 100, 2) ?></p>
                        </div>
                        <strong>£<?= number_format($item['unit_price_cents'] * $item['quantity'] / 100, 2) ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="checkout-total">
                <h3><?= htmlspecialchars(Lang::t('account.total')) ?></h3>
                <strong>£<?= number_format($order['total_cents'] / 100, 2) ?></strong>
            </div>
            <?php require __DIR__ . '/../partials/order-shipping-address.php'; ?>
            <a class="btn-default btn-accent" href="<?= Lang::url('/compte/commandes/' . $orderId) ?>"><?= htmlspecialchars(Lang::t('confirmation.view_order')) ?></a>
        </section>
    </div>
</main>
