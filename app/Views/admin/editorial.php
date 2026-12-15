<?php

use App\Core\Csrf;
use App\Models\EditorialContent;

$e = static fn (string $value): string => htmlspecialchars($value);
$csrf = $e(Csrf::token());
$previewPaths = [
    'accueil' => '', 'a-propos' => '/a-propos', 'faq' => '/faq', 'contact' => '/contact',
    'livraison' => '/livraison', 'retours' => '/retours', 'cgv' => '/cgv', 'confidentialite' => '/confidentialite',
];
$language = $locale === 'fr' ? 'Français' : 'English';
ob_start();
?>
<div class="admin-editorial">
    <section class="admin-heading">
        <i class="fa-solid fa-file-lines" aria-hidden="true"></i>
        <div><h1>Contenus du site</h1><p>Modifiez les textes de la boutique en français et en anglais.</p></div>
        <?php if (array_key_exists($group, $previewPaths)): ?>
            <a class="admin-button admin-ghost admin-heading-action" href="/<?= $locale . $previewPaths[$group] ?>">
                Voir la page <?= strtoupper($locale) ?> <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            </a>
        <?php endif; ?>
    </section>
    <?php if ($saved): ?><p role="status" class="admin-notice">Texte enregistré.</p><?php endif; ?>
    <?php if ($error !== null): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>

    <?php if ($entry === null): ?>
    <section class="admin-panel admin-catalogue" aria-labelledby="editorial-page-title">
        <div class="admin-card-header"><h2 id="editorial-page-title">Choisir les contenus</h2></div>
        <form class="admin-toolbar admin-editorial-filters" method="get" action="/admin/contenus">
            <label>Page
                <select class="admin-ivory-select" name="page">
                    <?php foreach (EditorialContent::GROUPS as $slug => [$name]): ?>
                        <option value="<?= $e($slug) ?>"<?= $slug === $group ? ' selected' : '' ?>><?= $e($name) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Langue
                <select class="admin-ivory-select" name="lang">
                    <option value="fr"<?= $locale === 'fr' ? ' selected' : '' ?>>Français</option>
                    <option value="en"<?= $locale === 'en' ? ' selected' : '' ?>>English</option>
                </select>
            </label>
            <button type="submit" class="admin-button admin-primary"><span>Ouvrir</span></button>
        </form>
    </section>

    <section class="admin-panel admin-catalogue" aria-labelledby="editorial-texts-title">
        <div class="admin-card-header"><h2 id="editorial-texts-title"><?= $e(EditorialContent::GROUPS[$group][0]) ?></h2>
            <span class="admin-hint"><?= count($defaults) ?> textes · <?= $e($language) ?></span>
        </div>
        <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Textes de la page">
            <table class="editorial-table">
                <thead><tr><th scope="col">Texte</th><th scope="col">Action</th></tr></thead>
                <tbody>
                    <?php foreach ($entries as $key => $body): ?>
                        <?php $editUrl = $listUrl . '&texte=' . rawurlencode($key); ?>
                        <tr>
                            <th scope="row"><a href="<?= $e($editUrl) ?>"><?= $e(mb_strimwidth(trim(preg_replace('/\s+/u', ' ', strip_tags($body)) ?? ''), 0, 110, '…')) ?></a></th>
                            <td><a class="admin-button admin-ghost" href="<?= $e($editUrl) ?>">Modifier</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="supplier-pagination">
            <?php if ($entries !== []): ?><span class="admin-hint"><?= $offset + 1 ?>–<?= $offset + count($entries) ?> sur <?= count($defaults) ?></span><?php endif; ?>
            <?php require __DIR__ . '/pagination.php'; ?>
        </div>
    </section>
    <?php else: ?>
        <section class="admin-panel admin-catalogue">
            <div class="admin-card-header">
                <div><h2>Modifier le texte</h2><span class="admin-hint"><?= $e(EditorialContent::GROUPS[$group][0]) ?> · <?= $e($language) ?></span></div>
                <a class="dashboard-text-link" href="<?= $e($listUrl) ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Tous les textes</a>
            </div>
            <form method="post" class="admin-fields editorial-edit-form" action="<?= $e($listUrl . '&texte=' . rawurlencode($entry)) ?>">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <input type="hidden" name="key" value="<?= $e($entry) ?>">
                <label class="admin-field">Texte en <?= $locale === 'fr' ? 'français' : 'anglais' ?>
                    <textarea name="body" rows="<?= mb_strlen($texts[$entry]) > 120 ? 12 : 4 ?>" maxlength="16000" required><?= $e($texts[$entry]) ?></textarea>
                </label>
                <?php if (preg_match_all('/%(?:[1-9][0-9]*\$)?[sd]/', $defaults[$entry], $variables)): ?>
                    <p class="admin-hint">Conservez les variables <code><?= $e(implode(' · ', $variables[0])) ?></code>.</p>
                <?php endif; ?>
                <button class="admin-button admin-primary" type="submit"><span>Enregistrer le texte</span></button>
            </form>
        </section>
    <?php endif; ?>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>
