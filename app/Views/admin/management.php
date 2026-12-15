<?php

use App\Core\Csrf;

$e = static fn ($value): string => htmlspecialchars((string) $value);
$money = static fn ($cents): string => number_format((int) $cents / 100, 2, '.', '');
$csrf = $e(Csrf::token());
ob_start();
?>
<?php [$sectionIcon, $summary] = match ($section) {
    'arrivages' => ['fa-truck', 'Enregistrez une livraison ou corrigez le stock après un inventaire.'],
    'soldes' => ['fa-tags', 'Ajustez les prix soldés et planifiez les campagnes de l’accueil.'],
    default => ['fa-gear', 'Gérez les coordonnées publiques, les retours et les intégrations de la boutique.'],
}; ?>
<section class="admin-heading"><i class="fa-solid <?= $sectionIcon ?>" aria-hidden="true"></i><div><h1><?= $e($pageTitle) ?></h1><p><?= $e($summary) ?></p></div></section>
<?php if ($saved): ?><p role="status" class="admin-notice">Modifications enregistrées.</p><?php endif; ?>
<?php if ($error !== null && $b2TestError === null): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>

<?php if ($section === 'arrivages'): ?>
    <div class="admin-stock-grid" data-admin-stock-layout>
        <section class="admin-panel admin-stock-panel">
            <div class="admin-card-header"><h2>Mouvement de stock</h2><a href="/admin/produits" class="dashboard-text-link">Voir les produits <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
            <?php if ($variants === []): ?>
                <p>Aucune variante disponible. <a href="/admin/produits">Ajouter un produit</a></p>
            <?php else: ?>
                <form method="post" class="admin-fields admin-stock-form" data-admin-stock>
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <div class="admin-field">
                        <label id="stock-variant-label" for="stock-variant">Produit et variante</label>
                        <select id="stock-variant" name="id" class="admin-ivory-select" required>
                            <option value="">Choisir une variante</option>
                            <?php foreach ($variants as $variant): ?>
                                <option value="<?= (int) $variant['id'] ?>" data-stock="<?= (int) $variant['stock_qty'] ?>"<?= (string) $variant['id'] === $stockInput['id'] ? ' selected' : '' ?>><?= $e($variant['product'] . ' · ' . $variant['value']) ?> · <?= \App\Models\Product::reference((int) $variant['product_id']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <details class="admin-stock-picker" data-stock-picker hidden>
                            <summary aria-labelledby="stock-variant-label stock-variant-choice">
                                <span id="stock-variant-choice" data-stock-choice>Choisir une variante</span>
                                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                            </summary>
                            <div class="admin-stock-picker-menu">
                                <label for="stock-variant-search">Rechercher une variante</label>
                                <span class="admin-stock-search">
                                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                                    <input id="stock-variant-search" type="search" placeholder="Nom, référence ou variante" autocomplete="off">
                                </span>
                                <p data-stock-no-results hidden>Aucune variante trouvée.</p>
                                <div class="admin-stock-picker-results" data-stock-results></div>
                            </div>
                        </details>
                    </div>
                    <div class="admin-stock-fields">
                        <label class="admin-field">Opération
                            <select name="stock_action" class="admin-ivory-select">
                                <option value="add"<?= $stockInput['action'] === 'add' ? ' selected' : '' ?>>Ajouter un arrivage</option>
                                <option value="set"<?= $stockInput['action'] === 'set' ? ' selected' : '' ?>>Corriger le stock total</option>
                            </select>
                        </label>
                        <label class="admin-field"><span data-stock-quantity-label><?= $stockInput['action'] === 'set' ? 'Stock total relevé' : 'Quantité reçue' ?></span>
                            <input name="quantity" type="number" min="0" max="99999" step="1" value="<?= $e($stockInput['quantity']) ?>" placeholder="Ex. 10" required>
                        </label>
                    </div>
                    <p class="admin-hint">Un arrivage s’ajoute au stock actuel. Une correction remplace la quantité totale et accepte zéro.</p>
                    <button class="admin-button admin-primary">Enregistrer le stock</button>
                </form>
            <?php endif; ?>
        </section>
        <?php if ($variants !== []): ?>
            <section class="admin-panel admin-stock-preview-card" data-stock-preview hidden aria-labelledby="stock-preview-title">
                <div class="admin-card-header"><h2 id="stock-preview-title">Aperçu du stock</h2></div>
                <div class="admin-stock-preview" aria-live="polite">
                    <div><span>Stock actuel</span><strong data-stock-current>—</strong></div>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    <div><span>Stock après enregistrement</span><strong data-stock-next>—</strong></div>
                </div>
            </section>
        <?php endif; ?>
    </div>
<?php elseif ($section === 'soldes'): ?>
    <?php require __DIR__ . '/sales.php'; ?>
<?php else: ?>
    <?php require __DIR__ . '/settings.php'; ?>
<?php endif; ?>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
