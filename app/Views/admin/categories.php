<?php
use App\Core\Csrf;

$e = static fn ($value): string => htmlspecialchars((string) $value);
$csrf = $e(Csrf::token());
$dialogOpen = $editId > 0 || ($error !== null && $categoryForm['name'] !== '');
ob_start();
?>
<section class="admin-heading">
    <i class="fa-solid fa-sitemap" aria-hidden="true"></i>
    <div><h1>Catégories</h1><p>Gérez les catégories du catalogue et leur hiérarchie.</p></div>
</section>
<?php if ($saved): ?><p role="status" class="admin-notice">Catégories mises à jour.</p><?php endif; ?>
<?php if ($error !== null && !$dialogOpen): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>
<section class="admin-panel admin-management">
    <div class="admin-users-header">
        <div><h2>Catégories du catalogue</h2><p>Une catégorie ne peut être supprimée que si aucun produit ne l’utilise.</p></div>
        <button type="button" class="admin-button admin-primary" data-admin-dialog="admin-category-dialog"><i class="fa-solid fa-sitemap" aria-hidden="true"></i> Créer une catégorie</button>
    </div>
    <dialog class="admin-dialog admin-category-dialog" id="admin-category-dialog" aria-labelledby="admin-category-dialog-title"<?= $dialogOpen ? ' data-reopen' : '' ?>>
        <div class="admin-user-dialog-header">
            <i class="fa-solid fa-sitemap" aria-hidden="true"></i>
            <div><h2 id="admin-category-dialog-title"><?= $editId > 0 ? 'Modifier la catégorie' : 'Créer une catégorie' ?></h2><p>Le nom affiché sur une catégorie d’origine du site peut nécessiter une mise à jour des traductions.</p></div>
            <button type="button" class="admin-button admin-ghost" data-admin-dismiss data-control-tooltip aria-label="Fermer"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
        <form class="admin-fields" method="post">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="action" value="<?= $editId > 0 ? 'update' : 'create' ?>">
            <input type="hidden" name="id" value="<?= (int) $editId ?>">
            <?php if ($error !== null && $dialogOpen): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>
            <label class="admin-field">Nom
                <input name="name" value="<?= $e($categoryForm['name']) ?>" placeholder="Ex. Maison &amp; Décoration" maxlength="190" required autofocus>
            </label>
            <label class="admin-field">Adresse (slug)
                <input name="slug" value="<?= $e($categoryForm['slug']) ?>" placeholder="Laisser vide pour la générer depuis le nom" maxlength="190">
            </label>
            <label class="admin-field">Catégorie parente
                <select name="parent_id" class="admin-ivory-select">
                    <option value="">Aucune (catégorie principale)</option>
                    <?php foreach ($categories as $parentOption): ?>
                        <?php if ((int) $parentOption['id'] === $editId) continue; ?>
                        <option value="<?= (int) $parentOption['id'] ?>"<?= (int) ($categoryForm['parent_id'] ?? 0) === (int) $parentOption['id'] ? ' selected' : '' ?>><?= $e($parentOption['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div class="admin-user-dialog-actions">
                <button type="button" class="admin-button admin-ghost" data-admin-dismiss>Annuler</button>
                <button type="submit" class="admin-button admin-primary"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><span><?= $editId > 0 ? 'Enregistrer' : 'Créer la catégorie' ?></span></button>
            </div>
        </form>
    </dialog>
    <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Catégories du catalogue">
        <table><thead><tr><th>Nom</th><th>Adresse</th><th>Catégorie parente</th><th>Produits</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($categories as $category): ?>
                <?php $parentName = $category['parent_id'] === null ? null : array_values(array_filter($categories, static fn ($c) => (int) $c['id'] === (int) $category['parent_id']))[0]['name'] ?? null; ?>
                <tr>
                    <th scope="row"><?= $e($category['name']) ?></th>
                    <td><?= $e($category['slug']) ?></td>
                    <td><?= $parentName !== null ? $e($parentName) : '—' ?></td>
                    <td><?= (int) $category['product_count'] ?></td>
                    <td>
                        <a class="admin-button admin-button-small" href="/admin/categories?edit=<?= (int) $category['id'] ?>"><i class="fa-solid fa-pen" aria-hidden="true"></i> Modifier</a>
                        <?php if ((int) $category['product_count'] === 0): ?>
                            <form method="post" style="display:inline">
                                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                                <button class="admin-button admin-button-small admin-ghost" type="submit" data-confirm-removal="category"><i class="fa-solid fa-trash" aria-hidden="true"></i> Supprimer</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody></table>
    </div>
</section>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>
