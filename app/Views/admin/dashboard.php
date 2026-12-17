<?php
$money = static fn ($cents): string => '£' . number_format((int) $cents / 100, 2, '.', ',');
$e = static fn ($value): string => htmlspecialchars((string) $value);
$statusLabels = ['paid' => 'Payée', 'pending' => 'En attente', 'failed' => 'Échouée', 'refunded' => 'Remboursée'];
$metrics = [
    ['currency-gbp', 'Total payé', $money($sales['total_cents'])],
    ['bag', 'Commandes payées', (int) $sales['order_count']],
    ['basket', 'Panier moyen', $money($sales['average_cents'])],
];
$catalogueMetrics = [
    ['cube', 'Produits', $stats['products']],
    ['list', 'Catégories', $stats['categories']],
    ['people', 'Comptes clients', $stats['customers']],
];
$discounts = (int) $stats['discounts'];
ob_start();
?>
<div class="admin-dashboard">
    <header class="dashboard-intro">
        <div>
            <p>The Grace Collections by D&amp;G</p>
            <h1>Tableau de bord</h1>
        </div>
        <div class="dashboard-intro-actions">
            <a class="admin-button admin-ghost" href="/en/boutique">Voir la boutique <?= \App\Core\AdminIcons::render('arrow-right') ?></a>
            <a class="admin-button admin-primary" href="/admin/produits/nouveau"><?= \App\Core\AdminIcons::render('plus') ?> Ajouter un produit</a>
        </div>
    </header>

    <?php
    $maintenanceLabel = match ($maintenance['state']) {
        'scheduled' => 'Maintenance programmée',
        'maintenance' => 'En maintenance',
        default => 'Boutique ouverte',
    };
    $maintenanceZone = new DateTimeZone('Europe/London');
    ?>
    <section class="admin-panel dashboard-store-status" aria-labelledby="dashboard-store-status-title">
        <div class="dashboard-store-status-content">
            <h2 id="dashboard-store-status-title"><?= \App\Core\AdminIcons::render('storefront') ?> État de la boutique</h2>
            <span class="admin-status dashboard-store-badge" data-store-state="<?= $e($maintenance['state']) ?>"><?= $e($maintenanceLabel) ?></span>
            <?php if ($maintenance['start'] !== null): ?>
                <dl>
                    <?php foreach (['start' => 'Début', 'end' => 'Réouverture'] as $point => $label): ?>
                        <?php $date = $maintenance[$point]->setTimezone($maintenanceZone); ?>
                        <div>
                            <dt><?= $e($label) ?></dt>
                            <dd><time datetime="<?= $e($date->format(DATE_ATOM)) ?>"><?= $e($date->format('d/m/Y à H:i')) ?></time></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
                <small>Heure de Londres</small>
            <?php elseif ($maintenance['state'] === 'maintenance'): ?>
                <p>Réouverture manuelle depuis les Réglages.</p>
            <?php endif; ?>
        </div>
        <?php if (\App\Core\AdminRoles::isOwner($_SESSION['admin_role'] ?? '')): ?>
            <a class="admin-button admin-ghost" href="/admin/reglages#reglages-maintenance"><?= \App\Core\AdminIcons::render('gear') ?> Réglages de maintenance</a>
        <?php endif; ?>
    </section>

    <section class="admin-panel dashboard-queue" aria-labelledby="dashboard-queue-title">
        <div class="dashboard-panel-header"><h2 id="dashboard-queue-title">Commandes à traiter</h2></div>
        <div class="dashboard-queue-links">
            <?php foreach ($actions as $key => [$label, $count]): ?>
                <a href="/admin/commandes?suivi=<?= $e($key) ?>"><span><?= $e($label) ?></span><strong><?= $count ?></strong><?= \App\Core\AdminIcons::render('arrow-right') ?></a>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="dashboard-overview" id="ventes" aria-labelledby="admin-sales-title">
        <div class="dashboard-section-title">
            <h2 id="admin-sales-title">Analyse des ventes</h2>
            <span><?= $e($periods[$period]) ?></span>
        </div>
        <div class="dashboard-metrics">
            <?php foreach ($metrics as [$icon, $label, $value]): ?>
                <div class="admin-panel dashboard-metric">
                    <?= \App\Core\AdminIcons::render($icon) ?>
                    <div><p><?= $e($label) ?></p><strong><?= $e($value) ?></strong></div>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="admin-hint">Les commandes payées sont comptées à leur date de création.</p>
    </section>

    <div class="dashboard-grid">
        <section class="admin-panel dashboard-chart" aria-labelledby="dashboard-chart-title">
            <div class="dashboard-panel-header">
                <h2 id="dashboard-chart-title">Ventes des 7 derniers jours</h2>
                <span>GBP</span>
            </div>
            <canvas class="dashboard-sales-line" data-sales-line="<?= $e(json_encode(array_values($dailySales), JSON_THROW_ON_ERROR)) ?>" aria-hidden="true"></canvas>
            <ul class="dashboard-chart-values" aria-label="Montant payé par jour">
                <?php foreach ($dailySales as $day => $total): ?>
                    <li>
                        <strong><?= $money($total) ?></strong>
                        <span><?= $e($day) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="admin-panel" aria-labelledby="dashboard-top-title">
            <div class="dashboard-panel-header"><h2 id="dashboard-top-title">Produits les plus vendus</h2></div>
            <?php if ($topProducts === []): ?>
                <p class="admin-hint">Aucune vente sur la période sélectionnée.</p>
            <?php else: ?>
                <ol class="dashboard-ranking">
                    <?php foreach ($topProducts as $item): ?>
                        <li>
                            <div>
                                <a href="/admin/produits/<?= (int) $item['id'] ?>"><?= $e($item['name']) ?></a>
                                <small><?= (int) $item['quantity'] ?> unité(s) vendue(s)</small>
                            </div>
                            <strong><?= $money($item['item_total_cents']) ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>

        <section class="admin-panel" id="commandes" aria-labelledby="dashboard-orders-title">
            <div class="dashboard-panel-header">
                <h2 id="dashboard-orders-title">Dernières commandes</h2>
                <a class="dashboard-text-link" href="/admin/commandes">Tout voir <?= \App\Core\AdminIcons::render('arrow-right') ?></a>
            </div>
            <?php if ($orders === []): ?>
                <p class="admin-hint">Aucune commande enregistrée.</p>
            <?php else: ?>
                <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Dernières commandes">
                    <table class="dashboard-orders">
                        <thead><tr><th scope="col">Articles commandés</th><th scope="col">Date</th><th scope="col">Statut</th><th scope="col">Total</th></tr></thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <th scope="row" class="order-products">
                                        <a href="/admin/commandes/<?= (int) $order['id'] ?>">
                                            <?php foreach ($orderLabels[$order['id']] ?? [] as $label): ?>
                                                <span title="<?= $e($label) ?>"><?= $e($label) ?></span>
                                            <?php endforeach; ?>
                                            <small>Commande n° <?= (int) $order['id'] ?></small>
                                        </a>
                                    </th>
                                    <td><?= (new DateTimeImmutable($order['created_at']))->format('d/m/Y') ?></td>
                                    <td><span class="admin-status<?= $order['status'] === 'paid' ? ' admin-status-paid' : '' ?>"><?= $e($statusLabels[$order['status']] ?? $order['status']) ?></span></td>
                                    <td><?= $money($order['total_cents']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="admin-panel dashboard-management" aria-labelledby="dashboard-catalogue-title">
            <div class="dashboard-panel-header">
                <h2 id="dashboard-catalogue-title">Catalogue et promotions</h2>
                <a class="dashboard-text-link" href="/admin/produits">Voir les produits <?= \App\Core\AdminIcons::render('arrow-right') ?></a>
            </div>
            <dl class="dashboard-catalogue">
                <?php foreach ($catalogueMetrics as [$icon, $label, $total]): ?>
                    <div>
                        <dt><?= $e($label) ?></dt>
                        <dd><?= (int) $total ?></dd>
                        <?= \App\Core\AdminIcons::render($icon) ?>
                    </div>
                <?php endforeach; ?>
            </dl>
            <div class="dashboard-campaign" id="promotions">
                <?= \App\Core\AdminIcons::render('tag') ?>
                <div>
                    <h3><?= $campaign === null ? 'Aucune campagne active' : $e($campaign['title_fr']) ?></h3>
                    <p><?= $discounts ?> <?= $discounts === 1 ? 'produit' : 'produits' ?> en promotion</p>
                </div>
                <?php if ($campaign !== null): ?><span class="admin-status admin-status-paid">Active</span><?php endif; ?>
            </div>
            <div class="dashboard-management-actions">
                <a class="admin-button admin-ghost" href="/admin/arrivages"><?= \App\Core\AdminIcons::render('truck') ?> Enregistrer un arrivage</a>
                <a class="admin-button admin-primary" href="/admin/soldes">Gérer les soldes</a>
            </div>
        </section>
    </div>

    <section class="admin-panel dashboard-countries" aria-labelledby="dashboard-country-title">
        <div class="dashboard-panel-header"><h2 id="dashboard-country-title">Activité par pays</h2><span><?= $e($periods[$period]) ?></span></div>
        <p class="admin-hint">Commandes payées selon le pays de livraison. Les visites comptent les pages consultées et les contributions incluent les avis et les questions envoyés.</p>
        <?php if ($countries === []): ?>
            <p class="admin-hint">Aucune activité enregistrée sur cette période.</p>
        <?php else: ?>
            <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Activité par pays">
                <table>
                    <thead><tr><th scope="col">Pays</th><th scope="col">Commandes</th><th scope="col">Pages vues</th><th scope="col">Avis</th><th scope="col">Questions</th></tr></thead>
                    <tbody>
                        <?php foreach ($countries as $code => $counts): ?>
                            <tr>
                                <th scope="row" class="dashboard-country-cell">
                                    <?php if ($code !== 'ZZ'): ?><span class="dashboard-country-flag" aria-hidden="true"><?= \App\Models\CountryActivity::flagEmoji($code) ?></span><?php endif; ?>
                                    <?= $e($code === 'ZZ' ? 'Pays inconnu' : (Locale::getDisplayRegion('und_' . $code, 'fr') ?: $code)) ?>
                                </th>
                                <?php foreach (['orders', 'visit', 'review', 'question'] as $metric): ?>
                                    <td><?= number_format($counts[$metric] ?? 0, 0, ',', ' ') ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php require __DIR__ . '/pagination.php'; ?>
        <?php endif; ?>
    </section>
    <section class="admin-panel dashboard-margin" aria-labelledby="dashboard-margin-title">
        <div class="dashboard-panel-header"><h2 id="dashboard-margin-title">Marge brute sur les articles</h2></div>
        <?php if ((int) $margin['known_units'] > 0): ?>
            <?php $grossMargin = (int) $margin['known_sales_cents'] - (int) $margin['known_cost_cents']; ?>
            <p><strong><?= $money($grossMargin) ?></strong> avant frais et taxes.</p>
        <?php else: ?>
            <p>Marge indisponible sur cette période.</p>
        <?php endif; ?>
        <p class="admin-hint"><?= (int) $margin['known_units'] ?> sur <?= (int) $margin['total_units'] ?> unités vendues ont un coût d’achat enregistré à la commande.</p>
    </section>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
