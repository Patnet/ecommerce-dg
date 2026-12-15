<?php

$shippingAddress = json_decode($order['shipping_address'] ?? 'null', true);
if (!is_array($shippingAddress)) {
    return;
}

$country = ($shippingAddress['country'] ?? '') === 'GB'
    ? \App\Core\Lang::t('account.address_country')
    : ($shippingAddress['country'] ?? '');
$locality = implode(', ', array_filter([
    ($shippingAddress['city'] ?? ''),
    ($shippingAddress['state'] ?? ''),
    ($shippingAddress['postcode'] ?? ''),
]));
?>
<section class="order-shipping-address">
    <h3><?= htmlspecialchars(\App\Core\Lang::t('account.shipping_address')) ?></h3>
    <address>
        <?php foreach (array_filter([$shippingAddress['name'] ?? '', $shippingAddress['line1'] ?? '', $shippingAddress['line2'] ?? '', $locality, $country]) as $line): ?>
            <div><?= htmlspecialchars($line) ?></div>
        <?php endforeach; ?>
    </address>
</section>
