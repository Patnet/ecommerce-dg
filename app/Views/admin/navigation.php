<?php

use App\Core\Csrf;
use App\Models\StoreNavigation;

$e = static fn ($value): string => htmlspecialchars((string) $value);
ob_start();
?>
<section class="admin-heading">
    <?= \App\Core\AdminIcons::render('chevron-down') ?>
    <div><h1>Navigation</h1><p>Modifiez les liens du menu et du footer dans chaque langue.</p></div>
    <a class="admin-button admin-heading-action" href="/<?= $locale ?>">Voir la boutique <?= strtoupper($locale) ?></a>
</section>
<?php if ($saved): ?><p role="status" class="admin-notice">Navigation enregistrée.</p><?php endif; ?>
<?php if ($error !== null): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>
<section class="admin-panel admin-management admin-catalogue">
    <div class="admin-card-header"><h2><?= $e(StoreNavigation::GROUPS[$group]) ?></h2></div>
    <form method="get" action="/admin/navigation" class="admin-toolbar">
        <label>Zone <select class="admin-ivory-select" name="zone">
            <?php foreach (StoreNavigation::GROUPS as $key => $label): ?>
                <option value="<?= $key ?>"<?= $key === $group ? ' selected' : '' ?>><?= $e($label) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Langue <select class="admin-ivory-select" name="lang">
            <option value="fr"<?= $locale === 'fr' ? ' selected' : '' ?>>Français</option>
            <option value="en"<?= $locale === 'en' ? ' selected' : '' ?>>English</option>
        </select></label>
        <button class="admin-button">Ouvrir</button>
    </form>
    <form method="post" class="admin-fields" action="<?= $e($editorUrl) ?>" data-navigation-editor>
        <input type="hidden" name="csrf_token" value="<?= $e(Csrf::token()) ?>">
        <ol class="admin-navigation-list" data-navigation-list>
            <?php foreach ($links as $link): require __DIR__ . '/navigation-row.php'; endforeach; ?>
        </ol>
        <template data-navigation-template>
            <?php $link = []; require __DIR__ . '/navigation-row.php'; ?>
        </template>
        <div class="admin-sale-actions">
            <button type="button" class="admin-button admin-ghost" data-navigation-add>Ajouter un lien</button>
            <button class="admin-button admin-primary">Enregistrer les liens</button>
        </div>
    </form>
</section>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>
