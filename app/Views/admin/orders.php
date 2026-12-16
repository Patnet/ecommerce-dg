<?php
$money = static fn ($cents): string => '£' . number_format((int) $cents / 100, 2, '.', ',');
$statusLabels = ['paid' => 'Payée', 'pending' => 'En attente', 'failed' => 'Échouée', 'refunded' => 'Remboursée'];
ob_start();
?>
<section class="admin-heading">
    <?= \App\Core\AdminIcons::render('basket') ?>
    <div><h1>Commandes</h1><?php if ($queue !== null): ?><p><?= htmlspecialchars($queue[0]) ?></p><?php endif; ?></div>
    <?php if ($queue !== null): ?><a class="admin-button admin-ghost admin-heading-action" href="/admin/commandes">Toutes les commandes</a><?php endif; ?>
</section>
<section class="admin-panel admin-management">
    <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Commandes">
        <table><thead><tr><th>Articles commandés</th><th>Date</th><th>Statut</th><th>Total</th></tr></thead><tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <th scope="row" class="order-products">
                        <a href="/admin/commandes/<?= (int) $order['id'] ?>">
                            <?php foreach ($orderLabels[$order['id']] ?? [] as $label): ?>
                                <span><?= htmlspecialchars($label) ?></span>
                            <?php endforeach; ?>
                            <small>Commande n° <?= (int) $order['id'] ?></small>
                        </a>
                    </th>
                    <td><?= (new DateTimeImmutable($order['created_at']))->format('d/m/Y') ?></td>
                    <td><?= htmlspecialchars($statusLabels[$order['status']] ?? $order['status']) ?></td>
                    <td><?= $money($order['total_cents']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody></table>
    </div>
    <?php if ($orders === []): ?><p><?= $queue === null ? 'Aucune commande enregistrée.' : 'Aucune commande pour ce suivi.' ?></p><?php endif; ?>
    <?php require __DIR__ . '/pagination.php'; ?>
</section>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>
