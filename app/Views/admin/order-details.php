<?php
$money = static fn ($cents): string => '£' . number_format((int) $cents / 100, 2, '.', ',');
$statusLabels = ['paid' => 'Payée', 'pending' => 'En attente', 'failed' => 'Échouée', 'refunded' => 'Remboursée'];
ob_start();
?>
<header class="admin-order-header">
    <a class="admin-order-back" href="/admin/commandes"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Toutes les commandes</a>
    <div class="admin-order-summary">
        <div class="admin-order-title">
            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
            <h1><?= htmlspecialchars($pageTitle) ?></h1>
            <span class="admin-status<?= $order['status'] === 'paid' ? ' admin-status-paid' : '' ?>"><?= htmlspecialchars($statusLabels[$order['status']] ?? $order['status']) ?></span>
        </div>
        <div class="admin-order-date">
            <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
            <?php $createdAt = new DateTimeImmutable($order['created_at']); ?>
            <time datetime="<?= $createdAt->format('Y-m-d') ?>"><?= $createdAt->format('d/m/Y') ?></time>
        </div>
    </div>
</header>
<?php if ($saved): ?><p role="status" class="admin-notice">Commande mise à jour.</p><?php endif; ?>
<?php if ($error !== null): ?><p role="alert" class="admin-notice admin-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php require __DIR__ . '/../partials/shipment.php'; ?>
<div class="admin-panels">
    <section class="admin-panel">
        <h2>Articles commandés</h2>
        <?php if ($items === []): ?>
            <p>Aucun article enregistré pour cette commande.</p>
        <?php else: ?>
            <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Articles commandés">
                <table>
                    <thead><tr><th>Article</th><th>Référence</th><th>Variante</th><th>Qté</th><th>Prix unitaire</th></tr></thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <th scope="row"><a href="/admin/produits/<?= (int) $item['product_id'] ?>"><?= htmlspecialchars($item['product_name']) ?></a></th>
                                <td><code><?= \App\Models\Product::reference((int) $item['product_id']) ?></code></td>
                                <td><?= htmlspecialchars($item['variant_value'] ?? '—') ?></td>
                                <td><?= (int) $item['quantity'] ?></td>
                                <td><?= $money($item['unit_price_cents']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        <p><strong>Total <?= $money($order['total_cents']) ?></strong></p>
    </section>
    <section class="admin-panel">
        <h2>Client</h2>
        <p><?= htmlspecialchars($order['email'] ?? 'Adresse e-mail indisponible') ?></p>
        <?php require __DIR__ . '/../partials/order-shipping-address.php'; ?>
    </section>
</div>
<div class="admin-panels">
    <section class="admin-panel">
        <h2>Expédition</h2>
        <?php if (!empty($order['shipped_at'])): ?>
            <p>Expédiée le <?= htmlspecialchars((new DateTimeImmutable($order['shipped_at'], new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Europe/London'))->format('d/m/Y à H:i')) ?></p>
        <?php endif; ?>
        <?php if ($order['status'] === 'paid' && empty($order['stripe_refund_id']) && empty($order['delivered_at'])): ?>
            <form method="post" class="admin-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                <input type="hidden" name="action" value="ship">
                <label>Transporteur <input name="carrier" maxlength="100" required placeholder="Royal Mail" value="<?= htmlspecialchars($order['shipping_carrier'] ?? '') ?>"></label>
                <label>Numéro de suivi <input name="tracking" maxlength="120" required placeholder="Numéro fourni par le transporteur" value="<?= htmlspecialchars($order['tracking_number'] ?? '') ?>"></label>
                <button class="admin-button admin-primary"><?= empty($order['shipped_at']) ? 'Marquer comme expédiée' : 'Mettre à jour le suivi' ?></button>
            </form>
            <?php if (!empty($order['shipped_at'])): ?>
                <form method="post" class="admin-form admin-form-deliver">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                    <input type="hidden" name="action" value="deliver">
                    <label class="admin-check"><input type="checkbox" name="received" value="1" required> Le colis a été reçu</label>
                    <button class="admin-button admin-primary">Confirmer la livraison</button>
                </form>
            <?php endif; ?>
        <?php elseif (!empty($order['delivered_at'])): ?>
            <div class="admin-delivery-confirmed">
                <span class="admin-delivery-confirmed-icon" aria-hidden="true"><i class="fa-solid fa-circle-check"></i></span>
                <div>
                    <p class="admin-delivery-confirmed-title">Livraison confirmée</p>
                    <p class="admin-delivery-confirmed-meta"><?= htmlspecialchars($order['shipping_carrier'] . ' · ' . $order['tracking_number']) ?></p>
                    <p class="admin-delivery-confirmed-date">Reçue le <?= htmlspecialchars((new DateTimeImmutable($order['delivered_at'], new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Europe/London'))->format('d/m/Y à H:i')) ?></p>
                </div>
            </div>
        <?php elseif (!empty($order['tracking_number'])): ?>
            <p><?= htmlspecialchars($order['shipping_carrier'] . ' · ' . $order['tracking_number']) ?></p>
        <?php else: ?>
            <p>Aucun suivi enregistré.</p>
        <?php endif; ?>
    </section>
    <?php if (\App\Core\AdminRoles::isOwner($_SESSION['admin_role'] ?? '')): ?>
        <?php $canRefundTestOrder = $order['status'] === 'paid' && str_starts_with((string) $order['stripe_session_id'], 'cs_test_') && \App\Services\StripeService::testCheckoutAvailable(); ?>
        <section class="admin-panel admin-refund-panel" aria-labelledby="admin-refund-title">
            <div class="admin-refund-heading">
                <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                <h2 id="admin-refund-title">Remboursement Stripe</h2>
            </div>
            <?php if (!empty($order['stripe_refund_status'])): ?>
                <p class="admin-refund-status"><span class="admin-status<?= $order['stripe_refund_status'] === 'succeeded' ? ' admin-status-paid' : '' ?>"><?= htmlspecialchars(match ($order['stripe_refund_status']) {
                    'succeeded' => 'Remboursement confirmé',
                    'pending', 'requires_action' => 'En attente de Stripe',
                    'failed', 'canceled' => 'Remboursement non abouti',
                    default => 'État à vérifier dans Stripe',
                }) ?></span></p>
            <?php endif; ?>
            <?php if ($canRefundTestOrder): ?>
                <form method="post" class="admin-refund-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                    <input type="hidden" name="action" value="refund">
                    <?php if (empty($order['stripe_refund_id'])): ?>
                        <div class="admin-refund-summary">
                            <span>Montant du remboursement intégral</span>
                            <strong><?= $money($order['total_cents']) ?></strong>
                        </div>
                        <label class="admin-refund-confirm">
                            <input name="confirm_refund" type="checkbox" value="1" required>
                            <span>Je confirme le remboursement en mode test.</span>
                        </label>
                        <button class="admin-button admin-refund-submit" type="submit"><span>Rembourser en mode test</span></button>
                    <?php else: ?>
                        <input type="hidden" name="confirm_refund" value="1">
                        <button class="admin-button admin-ghost" type="submit"><span>Actualiser le statut Stripe</span></button>
                    <?php endif; ?>
                </form>
            <?php elseif (empty($order['stripe_refund_status'])): ?>
                <p class="admin-hint">Le remboursement de test est disponible pour les commandes payées en mode test Stripe.</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>
