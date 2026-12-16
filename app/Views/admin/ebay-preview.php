<?php
$escape = static fn ($value): string => htmlspecialchars((string) $value);
$adminPath = '/admin/catalogue/ebay';
$pageTitle = 'Importer une annonce eBay';
$csrf = $escape(\App\Core\Csrf::token());
ob_start();
?>
<div class="admin-ebay-layout">
    <section class="admin-heading">
        <i class="fa-solid fa-box-open" aria-hidden="true"></i>
        <div><h1>Importer une annonce eBay</h1><p>Vérifiez les données de l’annonce et les doublons avant de créer une fiche D&amp;G.</p></div>
        <a class="admin-button admin-ghost admin-heading-action" href="/admin/catalogue/ebay/csv"><i class="fa-solid fa-file-csv" aria-hidden="true"></i> Importer un fichier CSV</a>
    </section>
    <?php if ($error !== null): ?><p role="alert" class="admin-notice admin-error"><?= $escape($error) ?></p><?php endif; ?>

    <div class="admin-ebay-grid">
        <section class="admin-panel admin-catalogue">
            <div class="admin-card-header"><h2>Annonce eBay UK</h2></div>
            <form method="post" action="<?= $adminPath ?>" class="admin-fields admin-ebay-form">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <label for="ebay-url" class="admin-field">Lien de l’annonce
                    <span class="admin-ebay-url">
                        <i class="fa-solid fa-link" aria-hidden="true"></i>
                        <input type="url" name="url" id="ebay-url" required maxlength="2048"
                            placeholder="https://www.ebay.co.uk/itm/…" value="<?= $escape($url) ?>">
                    </span>
                </label>
                <button type="submit" class="admin-button admin-primary"><i class="fa-solid fa-eye" aria-hidden="true"></i><span>Prévisualiser</span></button>
            </form>
        </section>
        <section class="admin-panel admin-catalogue">
            <div class="admin-card-header"><h2>Connexion eBay</h2></div>
            <div class="admin-fields admin-ebay-connection">
                <div>
                    <span class="admin-status<?= $ebayConnected ? ' admin-status-paid' : '' ?>"><?= $ebayConnected ? 'Renouvellement automatique activé' : 'Autorisation vendeur requise' ?></span>
                </div>
                <p><?= $ebayConnected ? 'Le jeton est renouvelé automatiquement lors de la lecture des annonces.' : 'Le propriétaire doit autoriser D&amp;G à accéder au compte vendeur eBay pour activer le renouvellement automatique.' ?></p>
                <?php if (\App\Core\AdminRoles::isOwner($_SESSION['admin_role'] ?? '')): ?>
                    <form action="/admin/catalogue/ebay/connexion" method="post">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <button class="admin-button admin-primary"><?= $ebayConnected ? 'Reconnecter eBay' : 'Connecter eBay' ?></button>
                    </form>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <?php if ($listing !== null): ?>
        <section class="admin-panel admin-catalogue">
            <div class="admin-card-header"><h2><?= $escape($listing['title']) ?></h2><span>Annonce #<?= $escape($listing['id']) ?></span></div>
            <div class="admin-fields admin-ebay-preview">
                <dl class="admin-ebay-metrics">
                    <div><dt>Prix eBay</dt><dd><?= $escape($listing['price'] ?: 'Indisponible') ?></dd></div>
                    <div><dt>Quantité disponible</dt><dd><?= (int) $listing['stock'] ?></dd></div>
                    <div><dt>Photos</dt><dd><?= count($listing['photos']) ?></dd></div>
                </dl>
                <?php if ($listing['photos'] !== []): ?>
                    <div class="admin-gallery">
                        <?php foreach ($listing['photos'] as $index => $photo): ?>
                            <img src="<?= $escape($photo) ?>" alt="Photo <?= $index + 1 ?> de l’annonce"
                                width="120" height="120" class="admin-ebay-photo" loading="lazy" referrerpolicy="no-referrer">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?php if ($listing['description'] !== ''): ?>
                    <details class="admin-ebay-description">
                        <summary>Description de l’annonce</summary>
                        <p><?= $escape($listing['description']) ?></p>
                    </details>
                <?php endif; ?>
                <h3>Variantes</h3>
                <?php if ($listing['variants'] === []): ?>
                    <p class="admin-hint">Aucune variante transmise par eBay.</p>
                <?php else: ?>
                    <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Variantes eBay">
                        <table>
                            <thead><tr><th scope="col">Option</th><th scope="col">SKU eBay</th><th scope="col">Prix</th><th scope="col">Stock</th></tr></thead>
                            <tbody>
                                <?php foreach ($listing['variants'] as $variant): ?>
                                    <tr>
                                        <td><?= $escape($variant['label'] ?: '—') ?></td>
                                        <td><?= $escape($variant['sku'] ?: '—') ?></td>
                                        <td><?= $escape($variant['price']) ?></td>
                                        <td><?= (int) $variant['stock'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <div class="admin-ebay-grid">
            <section class="admin-panel admin-catalogue">
                <div class="admin-card-header"><h2>Correspondances dans le catalogue</h2><span><?= count($matches) ?></span></div>
                <div class="admin-fields admin-ebay-matches">
                    <?php if ($matches === []): ?>
                        <p class="admin-hint">Aucun titre similaire. Vérifiez la référence et le conditionnement avant de créer le produit.</p>
                    <?php else: ?>
                        <p class="admin-hint">Comparez le format, la quantité par lot et les options.</p>
                        <?php foreach ($matches as $match): ?>
                            <div>
                                <a href="/fr/produit/<?= rawurlencode($match['slug']) ?>"><?= $escape($match['title']) ?></a>
                                <span class="admin-status"><?= $match['exact_title'] ? 'Titre identique' : 'Titre similaire' ?></span>
                                <?php if ($match['variants'] !== []): ?>
                                    <ul>
                                        <?php foreach ($match['variants'] as $variant): ?>
                                            <li><?= $escape($variant['name']) ?> · <?= $escape($variant['value']) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
            <section class="admin-panel admin-catalogue">
                <div class="admin-card-header"><h2>Importer dans D&amp;G</h2></div>
                <?php if ($existingId !== null): ?>
                    <div class="admin-fields admin-ebay-form">
                        <p>Cette annonce est déjà reliée à une fiche D&amp;G.</p>
                        <a class="admin-button admin-ghost" href="/admin/produits/<?= (int) $existingId ?>">Ouvrir la fiche existante</a>
                    </div>
                <?php elseif (!in_array(true, array_column($matches, 'exact_title'), true)): ?>
                    <form method="post" class="admin-fields admin-ebay-form" action="<?= $adminPath ?>">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <input type="hidden" name="url" value="<?= $escape($url) ?>">
                        <input type="hidden" name="action" value="import">
                        <input type="hidden" name="item_id" value="<?= $escape($listing['id']) ?>">
                        <input type="hidden" name="title" value="<?= $escape($listing['title']) ?>">
                        <label class="admin-field">Catégorie
                            <select class="admin-ivory-select" name="category_id" required>
                                <option value="">Choisir une catégorie</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= (int) $category['id'] ?>"><?= $escape($category['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <?php if ($matches !== []): ?>
                            <label class="admin-ebay-check"><input type="checkbox" name="reviewed" value="1" required> J’ai vérifié que les correspondances sont d’autres articles.</label>
                        <?php endif; ?>
                        <label class="admin-ebay-check"><input type="checkbox" name="confirmed" value="1" required> Créer une fiche visible dans le catalogue D&amp;G.</label>
                        <button class="admin-button admin-primary" type="submit"><span>Créer la fiche produit</span></button>
                    </form>
                <?php else: ?>
                    <div class="admin-fields"><p>Un titre identique a été détecté. Consultez la fiche existante.</p></div>
                <?php endif; ?>
            </section>
        </div>
    <?php endif; ?>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>
