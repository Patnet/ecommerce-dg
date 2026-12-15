<?php
$money = static fn ($value): string => number_format((int) $value / 100, 2, '.', '');
$london = new DateTimeZone('Europe/London');
$utc = new DateTimeZone('UTC');
$londonDate = static fn (?string $value, string $format): string => $value === null ? ''
    : (new DateTimeImmutable($value, $utc))->setTimezone($london)->format($format);
$currentFilter = $paginationFilters['filtre'] ?? '';
?>
<div class="admin-sales-layout">
<section class="admin-panel admin-management admin-catalogue sales-price-panel">
    <div class="admin-card-header sales-price-header">
        <div><h2>Remises par produit</h2><p><?= (int) $discountCount ?> en remise</p></div>
        <a class="admin-button admin-ghost" href="#campagnes"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i> Campagnes d’accueil</a>
    </div>
    <div class="admin-sale-tabs" aria-label="Filtrer les prix soldés">
        <a href="/admin/soldes"<?= $currentFilter === '' ? ' aria-current="true"' : '' ?>>Tous les produits</a>
        <a href="/admin/soldes?filtre=remises"<?= $currentFilter !== '' ? ' aria-current="true"' : '' ?>>En remise</a>
    </div>
    <?php if ($products === []): ?>
        <p class="admin-empty">Aucun produit en remise.</p>
    <?php else: ?>
        <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Prix des produits">
            <table class="sales-price-table">
                <thead><tr><th>Produit</th><th>Prix normal</th><th>Prix soldé</th><th>Réduction</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <?php $id = (int) $product['id'];
                        $normal = (int) $product['price_cents'];
                        $sale = $product['sale_price_cents'] !== null && (int) $product['sale_price_cents'] < $normal ? (int) $product['sale_price_cents'] : null; ?>
                        <tr>
                            <th scope="row">
                                <a class="admin-catalogue-product" href="/admin/produits/<?= $id ?>">
                                    <?php if ($product['image'] !== null): ?><img src="<?= $e($product['image']) ?>" alt="" width="42" height="42" loading="lazy"><?php endif; ?>
                                    <span class="admin-product-label"><span class="admin-product-name"><?= $e($product['name']) ?></span><small><?= \App\Models\Product::reference($id) ?></small></span>
                                </a>
                            </th>
                            <td class="sales-price-original<?= $sale !== null ? ' is-discounted' : '' ?>">£<?= $money($normal) ?></td>
                            <td class="sales-price-current"><?= $sale === null ? '—' : '£' . $money($sale) ?></td>
                            <td><?= $sale === null ? '—' : '<span class="admin-status admin-status-paid">−' . number_format(($normal - $sale) * 100 / $normal, 1, ',', '') . ' %</span>' ?></td>
                            <td><button type="button" class="admin-button admin-ghost admin-button-small" data-admin-dialog="admin-sale-<?= $id ?>"><i class="fa-solid <?= $sale === null ? 'fa-plus' : 'fa-pen' ?>" aria-hidden="true"></i> <?= $sale === null ? 'Ajouter une remise' : 'Modifier la remise' ?></button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php foreach ($products as $product): ?>
            <?php $id = (int) $product['id']; ?>
            <dialog class="admin-dialog admin-dialog-small" id="admin-sale-<?= $id ?>" aria-labelledby="admin-sale-title-<?= $id ?>"<?= $saleFormId === $id ? ' data-reopen' : '' ?>>
                <div class="admin-card-header">
                    <h2 id="admin-sale-title-<?= $id ?>">Prix soldé</h2>
                    <button type="button" class="admin-button admin-ghost" data-admin-dismiss data-control-tooltip aria-label="Fermer">×</button>
                </div>
                <form method="post" class="admin-fields">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <input type="hidden" name="action" value="sale">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <div><strong><?= $e($product['name']) ?></strong><p class="admin-hint">Prix normal · £<?= $money($product['price_cents']) ?></p></div>
                    <?php if ($saleFormId === $id): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>
                    <label class="admin-field">Prix soldé
                        <span class="admin-input-suffix">
                            <input name="sale" inputmode="decimal" placeholder="0.00" value="<?= $saleFormId === $id ? $e($submittedSale) : ($product['sale_price_cents'] === null ? '' : $money($product['sale_price_cents'])) ?>">
                            <span>GBP</span>
                        </span>
                    </label>
                    <p class="admin-hint">Laissez le prix soldé vide pour rétablir le prix normal.</p>
                    <div class="admin-sale-actions"><button class="admin-button admin-primary">Enregistrer</button></div>
                </form>
            </dialog>
        <?php endforeach; ?>
    <?php endif; ?>
    <?php require __DIR__ . '/pagination.php'; ?>
</section>

<section class="admin-panel admin-management admin-catalogue sales-campaigns" id="campagnes">
    <div class="admin-card-header"><h2>Campagnes d’accueil</h2>
        <?php if (isset($campaign['id'])): ?>
            <a class="admin-button admin-primary" href="<?= $e($adminPath . '?' . http_build_query(['campagne' => 'nouvelle', 'page' => $page] + $paginationFilters)) ?>"><i class="fa-solid fa-plus" aria-hidden="true"></i> Nouvelle campagne</a>
        <?php else: ?>
            <button type="button" class="admin-button admin-primary" data-admin-dialog="admin-campaign-form"><i class="fa-solid fa-plus" aria-hidden="true"></i> Nouvelle campagne</button>
        <?php endif; ?>
    </div>
    <?php if ($campaigns === []): ?>
        <div class="sales-campaign-empty">
            <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
            <div><strong>Aucune campagne programmée</strong><p>Planifiez une campagne pour afficher une offre et son compte à rebours sur l’accueil.</p></div>
        </div>
    <?php else: ?>
        <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Campagnes">
            <table>
                <thead><tr><th>Campagne</th><th>Période (Londres)</th><th>État et compte à rebours</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($campaigns as $record): ?>
                        <?php $state = match (true) {
                            !(bool) $record['enabled'] => 'Désactivée',
                            $record['ends_at'] !== null && $record['ends_at'] <= $record['current_utc'] => 'Terminée',
                            $record['starts_at'] > $record['current_utc'] => 'Programmée',
                            default => 'En cours',
                        }; ?>
                        <tr>
                            <th scope="row"><?= $e($record['title_fr']) ?></th>
                            <td><?= $e($londonDate($record['starts_at'], 'd/m/Y H:i')) ?> → <?= $record['ends_at'] ? $e($londonDate($record['ends_at'], 'd/m/Y H:i')) : 'Sans date de fin' ?></td>
                            <td>
                                <span class="admin-status<?= $state === 'En cours' ? ' admin-status-paid' : '' ?>"><?= $state ?></span>
                                <?php $deadline = $state === 'Programmée' ? $record['starts_at'] : ($state === 'En cours' ? $record['ends_at'] : null); ?>
                                <?php if ($deadline !== null): ?>
                                    <div class="admin-campaign-timer">
                                        <span><?= $state === 'Programmée' ? 'Débute dans' : 'Se termine dans' ?></span>
                                        <?= \App\Core\View::render('partials/campaign-countdown', [
                                            'clockEnd' => new DateTimeImmutable($deadline, $utc),
                                            'clockClass' => 'admin-countdown',
                                            'clockLabels' => ['days' => 'Jours', 'hours' => 'Heures', 'minutes' => 'Min', 'seconds' => 'Sec'],
                                        ]) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><div class="admin-sale-actions">
                                <a class="admin-button admin-ghost admin-button-small" href="<?= $e($adminPath . '?' . http_build_query(['campagne' => $record['id'], 'page' => $page] + $paginationFilters)) ?>">Modifier</a>
                                <form method="post">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                    <input type="hidden" name="action" value="campaign-toggle">
                                    <input type="hidden" name="id" value="<?= (int) $record['id'] ?>">
                                    <input type="hidden" name="enabled" value="<?= $record['enabled'] ? '0' : '1' ?>">
                                    <button class="admin-button admin-ghost admin-button-small"><?= $record['enabled'] ? 'Désactiver' : 'Activer' ?></button>
                                </form>
                            </div></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    <?php require __DIR__ . '/campaign-form.php'; ?>
</section>
</div>
