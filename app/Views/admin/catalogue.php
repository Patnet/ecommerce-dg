<?php
$e = static fn ($value): string => htmlspecialchars((string) $value);
$money = static fn ($cents): string => '£' . number_format((int) $cents / 100, 2);
ob_start();
?>
<section class="admin-heading">
    <i class="fa-solid fa-box" aria-hidden="true"></i>
    <div><h1>Produits</h1><p>Consultez le catalogue, les prix et les stocks de la boutique.</p></div>
    <a class="admin-button admin-primary admin-heading-action" href="/admin/produits/nouveau"><i class="fa-solid fa-plus" aria-hidden="true"></i> Ajouter un produit</a>
</section>
<section class="admin-panel admin-management admin-catalogue">
    <div class="admin-card-header"><h2>Catalogue</h2><span><?= $total ?> produit<?= $total === 1 ? '' : 's' ?></span></div>
    <form class="admin-toolbar catalogue-filters" method="get" action="/admin/produits" aria-label="Filtres du catalogue">
        <label><span>Rechercher</span><input type="search" name="q" value="<?= $e($search) ?>" placeholder="Nom du produit" maxlength="100"></label>
        <label><span>Catégorie</span><select class="admin-ivory-select" name="categorie">
            <option value="0">Toutes les catégories</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>"<?= (int) $category['id'] === $categoryId ? ' selected' : '' ?>><?= $e($category['name']) ?></option>
            <?php endforeach; ?>
        </select></label>
        <button class="admin-button">Filtrer</button>
        <?php if ($search !== '' || $categoryId > 0): ?><a class="admin-button admin-ghost" href="/admin/produits">Réinitialiser</a><?php endif; ?>
    </form>
    <?php if ($products === []): ?>
        <p class="admin-empty">Aucun produit ne correspond à la recherche.</p>
    <?php else: ?>
        <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Catalogue produits">
            <table>
                <thead><tr><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Vues</th><th>Questions en attente</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($products as $item): ?>
                        <tr>
                            <th scope="row">
                                <a class="admin-catalogue-product" href="/admin/produits/<?= (int) $item['id'] ?>">
                                    <?php if ($item['image'] !== null): ?>
                                        <img src="<?= $e($item['image']) ?>" alt="" width="42" height="42" loading="lazy">
                                    <?php else: ?><span class="admin-photo-placeholder" aria-hidden="true"><i class="fa-regular fa-image"></i></span><?php endif; ?>
                                    <span class="admin-product-label"><span class="admin-product-name"><?= $e($item['name']) ?></span><small><?= \App\Models\Product::reference((int) $item['id']) ?></small></span>
                                </a>
                            </th>
                            <td><?= $e($item['category'] ?? 'Sans catégorie') ?></td>
                            <td>
                                <?php if ($item['sale_price_cents'] !== null): ?>
                                    <?= $money($item['sale_price_cents']) ?> <del><?= $money($item['price_cents']) ?></del>
                                <?php else: ?>
                                    <?= $money($item['price_cents']) ?>
                                <?php endif; ?>
                            </td>
                            <td><span class="admin-status<?= (int) $item['stock'] > 0 ? ' admin-status-paid' : '' ?>"><?= (int) $item['stock'] > 0 ? (int) $item['stock'] : 'Rupture' ?></span></td>
                            <td><?= number_format((int) $item['view_count'], 0, ',', ' ') ?></td>
                            <td><a href="/admin/produits/<?= (int) $item['id'] ?>#admin-product-questions"><?= (int) $item['pending_questions'] ?></a></td>
                            <td><a class="admin-button admin-ghost admin-button-small" href="/admin/produits/<?= (int) $item['id'] ?>">Modifier</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    <?php require __DIR__ . '/pagination.php'; ?>
</section>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>
