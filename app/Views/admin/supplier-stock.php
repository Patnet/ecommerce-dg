<?php
$e = static fn ($value): string => htmlspecialchars((string) $value);
$csrf = $e(\App\Core\Csrf::token());
ob_start();
?>
<div class="supplier-stock">
    <section class="admin-heading">
        <i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i>
        <div><h1>Stock fournisseur</h1><p>Vérifiez un relevé de stock avant de mettre à jour les quantités disponibles en boutique.</p></div>
        <a class="admin-button admin-ghost admin-heading-action" href="/admin/arrivages">Enregistrer un arrivage <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </section>
    <?php if ($error !== null): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>
    <?php if ($notice !== null): ?><p role="status" class="admin-notice"><?= $e($notice) ?></p><?php endif; ?>

    <div class="supplier-stock-intro">
        <section class="admin-panel admin-catalogue">
            <div class="admin-card-header"><h2>Importer un relevé de stock</h2></div>
            <form class="admin-fields supplier-upload" method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <label class="admin-field">Fichier CSV
                    <input name="stock_csv" type="file" accept=".csv,text/csv" class="admin-stock-file" required aria-describedby="supplier-upload-limit">
                </label>
                <p class="admin-hint" id="supplier-upload-limit">256 Ko et 200 variantes maximum par fichier.</p>
                <button type="submit" class="admin-button admin-primary"><i class="fa-solid fa-eye" aria-hidden="true"></i> Prévisualiser le relevé</button>
            </form>
        </section>
        <section class="admin-panel admin-catalogue">
            <div class="admin-card-header"><h2>Format du relevé CSV</h2></div>
            <div class="admin-fields supplier-example">
                <p>Utilisez l’identifiant de variante de la liste ci-dessous. La quantité renseigne le stock total à vendre. Indiquez <strong>0</strong> pour signaler une rupture.</p>
                <pre><code>variant_id,stock
<?= (int) ($variants[0]['id'] ?? 1) ?>,12</code></pre>
            </div>
        </section>
    </div>

    <?php if ($preview !== []): ?>
        <section class="admin-panel admin-catalogue" aria-labelledby="supplier-preview-title">
            <div class="admin-card-header">
                <h2 id="supplier-preview-title">Stock avant et après</h2>
                <span><?= $changedCount ?> modification<?= $changedCount === 1 ? '' : 's' ?> sur <?= count($preview) ?> variantes</span>
            </div>
            <div class="admin-table-scroll supplier-preview-scroll" tabindex="0" role="region" aria-label="Stock avant et après">
                <table class="supplier-table">
                    <thead><tr><th scope="col">Variante</th><th scope="col">Produit et option</th><th scope="col">Stock actuel</th><th scope="col">Stock proposé</th></tr></thead>
                    <tbody>
                        <?php foreach ($preview as $id => $row): ?>
                            <?php $wasChanged = (int) $row['stock_qty'] !== $row['new_stock']; ?>
                            <tr>
                                <th scope="row"><code>#<?= (int) $id ?></code></th>
                                <td><span class="supplier-product-name"><?= $e($row['product']) ?></span><small><?= $e($row['variant'] . ' · ' . $row['value']) ?></small></td>
                                <td class="supplier-stock-value"><?= (int) $row['stock_qty'] ?></td>
                                <td class="supplier-stock-value"><span<?= $wasChanged ? ' class="supplier-stock-change"' : '' ?>><?= (int) $row['new_stock'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <form class="supplier-preview-actions" method="post">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <input type="hidden" name="preview_token" value="<?= $e($previewToken) ?>">
                <button type="submit" name="action" value="cancel" class="admin-button admin-ghost">Annuler l’aperçu</button>
                <button type="submit" name="action" value="apply" class="admin-button admin-primary"<?= $changedCount === 0 ? ' disabled' : '' ?>>Appliquer les quantités</button>
            </form>
        </section>
    <?php endif; ?>

    <section class="admin-panel admin-catalogue" id="supplier-references" aria-labelledby="supplier-references-title">
        <div class="admin-card-header">
            <h2 id="supplier-references-title">Références des variantes</h2>
            <span><?= $total ?> variante<?= $total === 1 ? '' : 's' ?></span>
        </div>
        <form class="admin-toolbar" method="get" action="/admin/catalogue/fournisseur#supplier-references" aria-label="Recherche des variantes">
            <label>Rechercher <input type="search" name="q" value="<?= $e($search) ?>" maxlength="100" placeholder="Nom, variante ou référence"></label>
            <button type="submit" class="admin-button admin-primary">Filtrer</button>
            <?php if ($search !== ''): ?><a class="admin-button admin-ghost" href="/admin/catalogue/fournisseur#supplier-references">Réinitialiser</a><?php endif; ?>
        </form>
        <?php if ($variants === []): ?>
            <p class="admin-empty">Aucune variante trouvée.</p>
        <?php else: ?>
            <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Références des variantes">
                <table class="supplier-table">
                    <thead><tr><th scope="col">Identifiant CSV</th><th scope="col">Produit et option</th><th scope="col">Stock actuel</th></tr></thead>
                    <tbody>
                        <?php foreach ($variants as $variant): ?>
                            <tr>
                                <th scope="row"><code>#<?= (int) $variant['id'] ?></code></th>
                                <td>
                                    <a class="supplier-product-name" href="/admin/produits/<?= (int) $variant['product_id'] ?>"><?= $e($variant['product']) ?></a>
                                    <small><?= $e($variant['variant'] . ' · ' . $variant['value']) ?> · <?= \App\Models\Product::reference((int) $variant['product_id']) ?></small>
                                </td>
                                <td class="supplier-stock-value"><span class="admin-status<?= (int) $variant['stock_qty'] > 0 ? ' admin-status-paid' : '' ?>"><?= (int) $variant['stock_qty'] > 0 ? (int) $variant['stock_qty'] : 'Rupture' ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="supplier-pagination">
                <p class="admin-hint"><?= $offset + 1 ?>–<?= $offset + count($variants) ?> sur <?= $total ?></p>
                <?php $paginationAnchor = '#supplier-references'; require __DIR__ . '/pagination.php'; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
