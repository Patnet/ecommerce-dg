<?php
$e = static fn ($value): string => htmlspecialchars((string) $value);
$productDescriptionEditor = true;
ob_start();
?>
<div class="admin-crumbs"><a href="/admin/produits">Produits</a><span aria-hidden="true">›</span><span><?= $e($pageTitle) ?></span></div>
<section class="admin-heading">
    <i class="fa-solid fa-box" aria-hidden="true"></i>
    <div><h1><?= $e($pageTitle) ?></h1><?php if (!$isNew): ?><p><?= $e($product['name']) ?> · <?= \App\Models\Product::reference((int) $product['id']) ?></p><?php endif; ?></div>
    <?php if (!$isNew): ?>
        <a class="admin-button admin-ghost admin-heading-action" href="/en/produit/<?= rawurlencode($product['slug']) ?>">Voir en boutique</a>
    <?php endif; ?>
</section>
<?php if ($questionSaved): ?><p role="status" class="admin-notice">Question mise à jour.</p><?php endif; ?>
<?php if ($saved): ?><p role="status" class="admin-notice">Produit enregistré.</p><?php endif; ?>
<?php if ($translated): ?><p role="status" class="admin-notice">Traduction proposée. Relisez le texte avant d’enregistrer la fiche.</p><?php endif; ?>
<?php if ($error !== null): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>
<form id="admin-product-form" class="admin-editor" action="<?= $e($formPath) ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $e(\App\Core\Csrf::token()) ?>">
    <div class="admin-editor-main">
        <section class="admin-panel">
            <div class="admin-card-header"><h2>Informations produit</h2></div>
            <div class="admin-fields">
                <div class="admin-product-language">
                    <label class="admin-field">Nom du produit (EN) <input name="name" required maxlength="190" value="<?= $e($productFields['name']) ?>" data-product-name></label>
                    <div class="admin-field" data-description-field>
                        <label id="description-label" for="description">Description (EN)</label>
                        <textarea id="description" name="description" rows="5" maxlength="12000"><?= $e($productFields['description']) ?></textarea>
                        <div class="admin-description-editor" data-description-editor hidden>
                            <div data-description-surface></div>
                        </div>
                        <template><?= \App\Services\ProductDescription::editorHtml((string) $productFields['description']) ?></template>
                    </div>
                </div>
                <div class="admin-product-language">
                    <label class="admin-field">Nom du produit (FR) <input name="name_fr" maxlength="190" value="<?= $e($productFields['name_fr']) ?>" placeholder="Nom français du produit"></label>
                    <div class="admin-field" data-description-field>
                        <label id="description_fr-label" for="description_fr">Description (FR)</label>
                        <textarea id="description_fr" name="description_fr" rows="5" maxlength="12000"><?= $e($productFields['description_fr']) ?></textarea>
                        <div class="admin-description-editor" data-description-editor hidden>
                            <div data-description-surface></div>
                        </div>
                        <template><?= \App\Services\ProductDescription::editorHtml((string) $productFields['description_fr']) ?></template>
                    </div>
                </div>
                <p class="admin-hint">Les champs FR vides affichent le texte anglais.</p>
                <?php if (trim((string) config('translation.api_key')) !== ''): ?>
                    <button class="admin-button admin-ghost" type="submit" name="translate" value="1" formnovalidate>Proposer une traduction FR avec DeepL</button>
                    <p class="admin-hint">DeepL reçoit le titre et la description en anglais. La proposition remplace les champs FR du formulaire. Générez-la avant de sélectionner une photo.</p>
                <?php else: ?>
                    <p class="admin-hint">Configurez la clé DeepL côté serveur pour proposer une traduction française.</p>
                <?php endif; ?>
                <label class="admin-field">Identifiant URL <input name="slug" required maxlength="190" value="<?= $e($productFields['slug']) ?>" data-product-slug<?= $isNew ? ' data-generate="true"' : '' ?>></label>
            </div>
        </section>
        <section class="admin-panel">
            <div class="admin-card-header"><h2>Photos</h2></div>
            <div class="admin-fields">
                <?php if ($photos !== []): ?>
                    <div class="admin-gallery">
                        <?php foreach ($photos as $index => $photo): ?>
                            <figure><img src="<?= $e($photo['url']) ?>" alt="" width="112" height="112" loading="lazy">
                                <?php if ($index === 0): ?><figcaption>Photo principale</figcaption><?php endif; ?>
                            </figure>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <label class="admin-upload">
                    <i class="fa-solid fa-arrow-up-from-bracket" aria-hidden="true"></i>
                    <span><strong>Ajouter une photo</strong><small>JPEG, PNG ou WebP · 5 Mo maximum</small></span>
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-admin-photo>
                </label>
                <img class="admin-upload-preview" alt="Aperçu de la photo sélectionnée" width="112" height="112" data-photo-preview hidden>
            </div>
        </section>
        <div class="admin-editor-actions">
            <a class="admin-button admin-ghost" href="/admin/produits">Annuler</a>
            <button class="admin-button admin-primary" type="submit"><?= $isNew ? 'Créer le produit' : 'Enregistrer les modifications' ?></button>
        </div>
    </div>
    <div class="admin-editor-side">
        <section class="admin-panel">
            <div class="admin-card-header"><h2>Organisation et prix</h2></div>
            <div class="admin-fields">
                <label class="admin-field">Catégorie <select name="category_id">
                    <option value="">Sans catégorie</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>"<?= (int) $productFields['category_id'] === (int) $category['id'] ? ' selected' : '' ?>><?= $e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select></label>
                <label class="admin-field">Prix normal
                    <span class="admin-input-suffix">
                        <input name="price" inputmode="decimal" value="<?= $e($productFields['price']) ?>" required>
                        <span>GBP</span>
                    </span>
                </label>
                <label class="admin-field">Marque
                    <input name="brand" maxlength="70" value="<?= $e($productFields['brand']) ?>" placeholder="Marque indiquée sur le produit">
                </label>
                <label class="admin-field">GTIN
                    <input name="gtin" inputmode="numeric" maxlength="40" value="<?= $e($productFields['gtin']) ?>"
                           placeholder="Code-barres du produit ou du lot" aria-describedby="admin-gtin-help">
                </label>
                <?php if (count($variants) > 1): ?>
                    <label class="admin-field">Variante correspondant au GTIN
                        <select class="admin-ivory-select" name="gtin_variant_id">
                            <option value="">Choisir une variante</option>
                            <?php foreach ($variants as $variant): ?>
                                <option value="<?= (int) $variant['id'] ?>"<?= (int) $variant['id'] === (int) $productFields['gtin_variant_id'] ? ' selected' : '' ?>><?= $e($variant['name'] . ' · ' . $variant['value']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                <?php endif; ?>
                <p class="admin-hint" id="admin-gtin-help">Recopiez le code fabricant de l’article ou du lot exact. Laissez le champ vide si le code est inconnu.</p>
                <?php if (isset($product['sale_price_cents'])): ?>
                    <p class="admin-hint">Prix soldé actuel : £<?= number_format((int) $product['sale_price_cents'] / 100, 2) ?></p>
                <?php endif; ?>
            </div>
        </section>
        <section class="admin-panel" data-smart-pricing>
            <div class="admin-card-header"><h2>Calcul du prix de vente</h2></div>
            <div class="admin-fields">
                <label class="admin-field">Coût d’achat unitaire
                    <span class="admin-input-suffix">
                        <input name="purchase_cost" inputmode="decimal" maxlength="10" value="<?= $e($productFields['purchase_cost']) ?>" placeholder="Ex. 10,00">
                        <span>GBP</span>
                    </span>
                </label>
                <label class="admin-field">Marge brute cible
                    <span class="admin-input-suffix">
                        <input name="target_margin" inputmode="decimal" maxlength="5" value="<?= $e($productFields['target_margin']) ?>" placeholder="Ex. 40">
                        <span>%</span>
                    </span>
                </label>
                <p class="admin-hint">La marge est calculée sur le prix de vente, avant frais, taxes et remises.</p>
                <output class="admin-hint" data-price-suggestion aria-live="polite"></output>
                <button class="admin-button" type="button" data-apply-price disabled>Utiliser comme prix normal</button>
            </div>
        </section>
        <section class="admin-panel">
            <div class="admin-card-header"><h2>Variantes et stock</h2></div>
            <div class="admin-fields">
                <?php if ($variants !== []): ?>
                    <ul class="admin-variant-list">
                        <?php foreach ($variants as $variant): ?>
                            <li><span><?= $e($variant['name'] . ' · ' . $variant['value']) ?></span><span class="admin-status"><?= (int) $variant['stock_qty'] ?> en stock</span></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="/admin/arrivages">Gérer le stock</a>
                <?php endif; ?>
                <?php if (!$isNew): ?><details class="admin-record"<?= $error && $productFields['variant_value'] !== '' ? ' open' : '' ?>><summary>Ajouter une variante</summary><?php endif; ?>
                <div class="admin-fields admin-fields-inner">
                    <label class="admin-field">Type de variante <input name="variant_name" maxlength="100" placeholder="Ex. Taille" value="<?= $e($productFields['variant_name']) ?>"></label>
                    <label class="admin-field">Option <input name="variant_value" maxlength="100" placeholder="Ex. Standard" value="<?= $e($productFields['variant_value']) ?>"></label>
                    <label class="admin-field">Stock initial <input name="stock" type="number" min="0" max="99999" value="<?= $e($productFields['stock']) ?>"<?= $isNew ? ' required' : '' ?>></label>
                </div>
                <?php if (!$isNew): ?></details><?php endif; ?>
            </div>
        </section>
    </div>
</form>
<?php if (!$isNew): ?>
    <?php $views = (int) $product['view_count']; ?>
    <section class="admin-panel admin-catalogue admin-product-reviews" aria-labelledby="admin-product-reviews-title">
        <div class="admin-card-header">
            <h2 id="admin-product-reviews-title">Vues et avis</h2>
            <span><i class="fa-solid fa-eye" aria-hidden="true"></i> <?= number_format($views, 0, ',', ' ') ?> vue<?= $views > 1 ? 's' : '' ?></span>
        </div>
        <div class="admin-fields">
            <?php if ($reviews === []): ?>
                <p class="admin-hint">Aucun avis pour ce produit.</p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <article class="admin-product-review" id="avis-<?= (int) $review['id'] ?>">
                        <div>
                            <strong><?= $e($review['author_name']) ?> · <?= (int) $review['rating'] ?>/5</strong>
                            <span class="admin-status<?= $review['status'] === 'approved' ? ' admin-status-paid' : '' ?>"><?= $review['status'] === 'approved' ? 'Publié' : 'En attente' ?></span>
                        </div>
                        <p><?= $e($review['body']) ?></p>
                        <?php if ($review['status'] === 'pending'): ?>
                            <form method="post" action="<?= $e($formPath) ?>/avis/<?= (int) $review['id'] ?>">
                                <input type="hidden" name="csrf_token" value="<?= $e(\App\Core\Csrf::token()) ?>">
                                <button class="admin-button admin-primary" type="submit">Publier l’avis</button>
                            </form>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
    <section class="admin-panel admin-catalogue admin-product-reviews" id="admin-product-questions" aria-labelledby="admin-product-questions-title">
        <div class="admin-card-header"><h2 id="admin-product-questions-title">Questions produit</h2><span><?= count($questions) ?></span></div>
        <div class="admin-fields">
            <?php if ($questions === []): ?>
                <p class="admin-hint">Aucune question pour ce produit.</p>
            <?php endif; ?>
            <?php foreach ($questions as $question): ?>
                <form method="post" class="admin-fields admin-product-review" id="question-<?= (int) $question['id'] ?>" action="<?= $e($formPath) ?>/questions/<?= (int) $question['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= $e(\App\Core\Csrf::token()) ?>">
                    <div><span class="admin-status"><?= $question['answer'] === null ? 'En attente' : 'Publiée' ?></span><span><?= $e(strtoupper($question['language'])) ?></span></div>
                    <label class="admin-field">Question <textarea name="question" maxlength="1000" minlength="5" rows="2" required><?= $e($question['question']) ?></textarea></label>
                    <label class="admin-field">Réponse <textarea name="answer" maxlength="1600" rows="3" placeholder="Répondez dans la langue de la question"><?= $e($question['answer'] ?? '') ?></textarea></label>
                    <div>
                        <button class="admin-button admin-primary" type="submit" name="action" value="publish">Publier la réponse</button>
                        <?php if ($question['answer'] !== null): ?><button class="admin-button admin-ghost" type="submit" name="action" value="hide" data-confirm-removal="question">Retirer de la boutique</button><?php endif; ?>
                    </div>
                </form>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>
