<?php

use App\Core\Csrf;
use App\Models\HomepageLayout;

$e = static fn ($value): string => htmlspecialchars((string) $value);
ob_start();
?>
<section class="admin-heading">
    <i class="fa-solid fa-house" aria-hidden="true"></i>
    <div><h1>Accueil</h1><p>Configurez le contenu de l’accueil FR et EN.</p></div>
    <div class="admin-sale-actions admin-heading-action">
        <a class="admin-button admin-ghost" href="/admin/contenus?page=accueil">Modifier les textes</a>
        <a class="admin-button" href="/fr">Voir FR</a>
        <a class="admin-button" href="/en">Voir EN</a>
    </div>
</section>
<?php if ($saved): ?><p role="status" class="admin-notice">Accueil enregistré.</p><?php endif; ?>
<?php if ($error !== null): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>
<form method="post" class="admin-editor admin-home-editor">
    <input type="hidden" name="csrf_token" value="<?= $e(Csrf::token()) ?>">
    <div class="admin-editor-main">
        <section class="admin-panel">
            <div class="admin-card-header"><h2>Ordre des blocs</h2></div>
            <div class="admin-fields">
                <p class="admin-hint">La bannière reste en haut. Les offres et remises apparaissent quand elles sont actives.</p>
                <?php $blockLabels = HomepageLayout::BLOCKS; require __DIR__ . '/partials/layout-order.php'; ?>
            </div>
        </section>
        <section class="admin-panel">
            <div class="admin-card-header"><h2>Essentiels du quotidien</h2></div>
            <div class="admin-fields">
                <p class="admin-hint">Choisissez jusqu’à quatre produits dans leur ordre d’affichage.</p>
                <?php for ($index = 0; $index < 4; $index++): ?>
                    <label class="admin-field">Article <?= $index + 1 ?>
                        <select class="admin-ivory-select" name="essentials[]">
                            <option value="">Aucun article</option>
                            <?php foreach ($products as $slug => $name): ?>
                                <option value="<?= $e($slug) ?>"<?= ($layout['essentials'][$index] ?? '') === $slug ? ' selected' : '' ?>><?= $e($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                <?php endfor; ?>
            </div>
        </section>
    </div>
    <div class="admin-editor-side">
        <section class="admin-panel">
            <div class="admin-card-header"><h2>Visuels secondaires</h2></div>
            <div class="admin-fields">
                <p class="admin-hint">Choisissez une photo du catalogue ou conservez le visuel automatique.</p>
                <?php foreach ($visualSlots as $slot => $label): ?>
                    <?php require __DIR__ . '/partials/layout-visual.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    <div class="admin-editor-actions"><button class="admin-button admin-primary" type="submit">Enregistrer l’accueil</button></div>
</form>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>
