<?php

use App\Core\Csrf;
use App\Models\AboutPageLayout;

$e = static fn ($value): string => htmlspecialchars((string) $value);
ob_start();
?>
<section class="admin-heading">
    <i class="fa-solid fa-file-lines" aria-hidden="true"></i>
    <div><h1>À propos</h1><p>Configurez les visuels, les catégories et l’ordre des blocs en FR et EN.</p></div>
    <div class="admin-sale-actions admin-heading-action">
        <a class="admin-button admin-ghost" href="/admin/contenus?page=a-propos">Modifier les textes</a>
        <a class="admin-button" href="/fr/a-propos">Voir FR</a>
        <a class="admin-button" href="/en/a-propos">Voir EN</a>
    </div>
</section>
<?php if ($saved): ?><p role="status" class="admin-notice">Page À propos enregistrée.</p><?php endif; ?>
<?php if ($error !== null): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>
<form method="post" class="admin-editor admin-home-editor">
    <input type="hidden" name="csrf_token" value="<?= $e(Csrf::token()) ?>">
    <div class="admin-editor-main">
        <section class="admin-panel">
            <div class="admin-card-header"><h2>Ordre des blocs</h2></div>
            <div class="admin-fields">
                <?php $blockLabels = AboutPageLayout::BLOCKS; require __DIR__ . '/partials/layout-order.php'; ?>
            </div>
        </section>
        <section class="admin-panel">
            <div class="admin-card-header"><h2>Liens des catégories</h2></div>
            <div class="admin-fields">
                <?php foreach (AboutPageLayout::CATEGORIES as $slot => $default): ?>
                    <label class="admin-field"><?= $e(AboutPageLayout::VISUALS[$slot][0]) ?>
                        <select class="admin-ivory-select" name="categories[<?= $slot ?>]" required>
                            <?php foreach ($categories as $slug => $name): ?>
                                <option value="<?= $e($slug) ?>"<?= $layout['categories'][$slot] === $slug ? ' selected' : '' ?>><?= $e($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    <div class="admin-editor-side">
        <section class="admin-panel">
            <div class="admin-card-header"><h2>Visuels</h2></div>
            <div class="admin-fields">
                <?php foreach (AboutPageLayout::VISUALS as $slot => [$label]): ?>
                    <?php require __DIR__ . '/partials/layout-visual.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    <div class="admin-editor-actions"><button class="admin-button admin-primary" type="submit">Enregistrer la page À propos</button></div>
</form>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>
