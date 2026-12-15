<?php
$e = static fn ($value): string => htmlspecialchars((string) $value);
$csrf = $e(\App\Core\Csrf::token());
$labels = [
    'ready' => 'Admissible', 'linked' => 'Déjà importée', 'check_existing_product' => 'Correspondance à vérifier',
    'check_export_rows' => 'Variantes ou lignes à vérifier', 'repeated_export_row' => 'Ligne répétée',
    'invalid_row' => 'Ligne invalide', 'missing_data' => 'Données insuffisantes',
];
$counts = array_count_values(array_column($rows, 'status'));
$ready = $counts['ready'] ?? 0;
$linked = $counts['linked'] ?? 0;
ob_start();
?>
<div class="admin-ebay-layout">
    <section class="admin-heading">
        <i class="fa-solid fa-file-csv" aria-hidden="true"></i>
        <div><h1>Importer un fichier eBay</h1><p>Vérifiez les lignes de l’export avant de créer des fiches dans le catalogue D&amp;G.</p></div>
        <a class="admin-button admin-ghost admin-heading-action" href="/admin/catalogue/ebay"><i class="fa-solid fa-link" aria-hidden="true"></i> Importer par URL</a>
    </section>
    <?php if ($error !== null): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>
    <div class="admin-ebay-grid">
        <section class="admin-panel admin-catalogue">
            <div class="admin-card-header"><h2>Simuler l’import</h2></div>
            <form method="post" enctype="multipart/form-data" class="admin-fields supplier-upload">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <label class="admin-field">Export eBay
                    <input type="file" name="export" class="admin-stock-file" accept=".csv,text/csv" required aria-describedby="ebay-csv-format">
                </label>
                <p class="admin-hint" id="ebay-csv-format">Fichier CSV de 2 Mo maximum.</p>
                <button type="submit" class="admin-button admin-primary"><i class="fa-solid fa-eye" aria-hidden="true"></i><span>Analyser le fichier</span></button>
            </form>
        </section>
        <section class="admin-panel admin-catalogue">
            <div class="admin-card-header"><h2>Avant de publier</h2></div>
            <ul class="admin-fields ebay-csv-guidance">
                <li>L’analyse repère les annonces déjà importées et les titres similaires.</li>
                <li>Pour être admissible, une ligne doit contenir une photo eBay, un prix en GBP et un stock explicite.</li>
                <li>Les lignes avec variantes ou correspondances sont à vérifier individuellement.</li>
            </ul>
        </section>
    </div>

    <?php if ($rows !== []): ?>
        <section class="admin-panel admin-catalogue" aria-labelledby="ebay-csv-results">
            <div class="admin-card-header"><h2 id="ebay-csv-results">Résultat de la simulation</h2><span><?= count($rows) ?> lignes</span></div>
            <div class="admin-fields">
                <dl class="admin-ebay-metrics">
                    <div><dt>Admissibles</dt><dd><?= $ready ?></dd></div>
                    <div><dt>Déjà importées</dt><dd><?= $linked ?></dd></div>
                    <div><dt>Autres lignes</dt><dd><?= count($rows) - $ready - $linked ?></dd></div>
                </dl>
            </div>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <input type="hidden" name="action" value="import">
                <input type="hidden" name="preview_id" value="<?= $e($report['id']) ?>">
                <div class="admin-table-scroll supplier-preview-scroll" tabindex="0" role="region" aria-label="Résultat de la simulation">
                    <table class="ebay-csv-table">
                        <thead><tr><th scope="col">Importer</th><th scope="col">Annonce</th><th scope="col">Prix</th><th scope="col">Stock</th><th scope="col">Résultat</th></tr></thead>
                        <tbody>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td><?php if ($row['status'] === 'ready'): ?><input type="checkbox" name="records[]" value="<?= (int) $row['record'] ?>" aria-label="<?= $e('Importer ' . $row['title']) ?>"><?php else: ?>—<?php endif; ?></td>
                                    <th scope="row"><span><?= $e($row['title']) ?></span><small><?= $e($row['item_id']) ?></small></th>
                                    <td><?= $e($row['price'] ?? '—') ?></td>
                                    <td><?= $e($row['quantity'] ?? '—') ?></td>
                                    <td>
                                        <span class="admin-status<?= $row['status'] === 'ready' ? ' admin-status-paid' : '' ?>"><?= $e($labels[$row['status']] ?? $row['status']) ?></span>
                                        <?php foreach (array_slice($row['candidates'] ?? [], 0, 3) as $match): ?>
                                            <div><a href="/admin/produits/<?= (int) $match['product_id'] ?>"><?= $e($match['title']) ?></a></div>
                                        <?php endforeach; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($ready > 0): ?>
                    <div class="admin-fields admin-ebay-form ebay-csv-publish">
                        <label class="admin-field">Catégorie des articles sélectionnés
                            <select class="admin-ivory-select" name="category_id" required>
                                <option value="">Choisir une catégorie</option>
                                <?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>"><?= $e($category['name']) ?></option><?php endforeach; ?>
                            </select>
                        </label>
                        <p class="admin-hint">Vous pouvez sélectionner jusqu’à 30 lignes admissibles par lot.</p>
                        <label class="admin-ebay-check"><input type="checkbox" name="confirm" value="1" required> Publier les fiches sélectionnées</label>
                        <button class="admin-button admin-primary" type="submit"><span>Importer la sélection</span></button>
                    </div>
                <?php endif; ?>
            </form>
        </section>
    <?php endif; ?>

    <?php if ($imported !== []): ?>
        <section class="admin-panel admin-catalogue">
            <div class="admin-card-header"><h2>Résultat de l’import</h2></div>
            <ul class="admin-fields ebay-csv-guidance">
                <?php foreach ($imported as $result): ?>
                    <li><?php if (isset($result['id'])): ?><a href="/admin/produits/<?= (int) $result['id'] ?>"><?= $e($result['title']) ?></a>
                        <?php else: ?><?= $e($result['title']) ?> · <?= $e($result['error']) ?><?php endif; ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>
