<?php $campaignTitle = isset($campaign['id']) ? 'Modifier la campagne' : 'Nouvelle campagne'; ?>
<dialog class="admin-dialog" id="admin-campaign-form" aria-labelledby="admin-campaign-title"<?= $campaignFormOpen ? ' data-reopen' : '' ?>>
    <div class="admin-card-header"><h2 id="admin-campaign-title"><?= $campaignTitle ?></h2>
        <button type="button" class="admin-button admin-ghost" data-admin-dismiss data-control-tooltip aria-label="Fermer">×</button>
    </div>
    <form method="post" class="admin-fields">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <input type="hidden" name="action" value="campaign">
        <input type="hidden" name="id" value="<?= (int) ($campaign['id'] ?? 0) ?>">
        <?php if ($campaignFormOpen && $error !== null): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>
        <div class="admin-campaign-fields">
            <?php foreach (['fr' => 'Français', 'en' => 'Anglais'] as $locale => $label): ?>
                <fieldset class="admin-campaign-fieldset">
                    <legend><?= $label ?></legend>
                    <label class="admin-field">Titre <?= strtoupper($locale) ?> <input name="title_<?= $locale ?>" value="<?= $e($campaign['title_' . $locale] ?? '') ?>" required maxlength="190"></label>
                    <label class="admin-field">Description <?= strtoupper($locale) ?> <textarea name="description_<?= $locale ?>" maxlength="2000"><?= $e($campaign['description_' . $locale] ?? '') ?></textarea></label>
                    <label class="admin-field">Bouton <?= strtoupper($locale) ?> <input name="button_<?= $locale ?>" value="<?= $e($campaign['button_' . $locale] ?? '') ?>" maxlength="100"></label>
                </fieldset>
            <?php endforeach; ?>
        </div>
        <div class="admin-campaign-fields">
            <label class="admin-field">Début (Londres) <input name="starts_at" type="datetime-local" value="<?= $e($londonDate($campaign['starts_at'] ?? null, 'Y-m-d\TH:i')) ?>" required></label>
            <label class="admin-field">Fin (Londres) <input name="ends_at" type="datetime-local" value="<?= $e($londonDate($campaign['ends_at'] ?? null, 'Y-m-d\TH:i')) ?>"></label>
        </div>
        <label class="admin-field">Visuel de campagne <input name="campaign_image" value="<?= $e($campaign['image_url'] ?? '') ?>" placeholder="/assets/images/…" maxlength="255"></label>
        <fieldset class="admin-campaign-fieldset">
            <legend>Produits de l’offre · 6 au maximum</legend>
            <div class="admin-campaign-products">
                <?php foreach ($campaignProducts as $product): ?>
                    <label><input type="checkbox" name="product_ids[]" value="<?= (int) $product['id'] ?>"<?= in_array((int) $product['id'], $linkedProducts, true) ? ' checked' : '' ?>> <?= $e($product['name']) ?></label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <label><input name="enabled" type="checkbox" value="1"<?= !empty($campaign['enabled']) ? ' checked' : '' ?>> Activer selon les dates choisies</label>
        <div class="admin-sale-actions"><button class="admin-button admin-primary"><?= $campaignTitle === 'Modifier la campagne' ? 'Enregistrer la campagne' : 'Créer la campagne' ?></button></div>
    </form>
</dialog>
