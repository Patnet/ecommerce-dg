<?php
use App\Core\Lang;

if ($order['status'] !== 'paid' || !empty($order['stripe_refund_id'])) return;
$stage = !empty($order['delivered_at']) ? 2 : (!empty($order['shipped_at']) ? 1 : 0);
$steps = [
    ['preparing', null],
    ['dispatched', $order['shipped_at'] ?? null],
    [$stage === 2 ? 'delivered' : 'delivery', $order['delivered_at'] ?? null],
];
?>
<section class="shipment-progress" aria-labelledby="shipment-title">
    <h2 id="shipment-title"><?= htmlspecialchars(Lang::t('account.shipment')) ?></h2>
    <ol>
        <?php foreach ($steps as $index => [$key, $date]): ?>
            <li class="<?= $index <= $stage ? 'reached' : '' ?>" <?= $index === $stage ? 'aria-current="step"' : '' ?>>
                <span aria-hidden="true"><?= $index < $stage || $stage === 2 ? '✓' : $index + 1 ?></span>
                <?= htmlspecialchars(Lang::t('account.' . $key)) ?>
                <?php if ($date): ?>
                    <?php $instant = new DateTimeImmutable($date, new DateTimeZone('UTC')); ?>
                    <time datetime="<?= $instant->format('c') ?>"><?= $instant->setTimezone(new DateTimeZone('Europe/London'))->format('d/m/Y · H:i') ?></time>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
