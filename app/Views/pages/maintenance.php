<?php
$fr = $lang === 'fr';
$title = $fr ? 'La boutique est en maintenance' : 'The shop is undergoing maintenance';
$defaultMessage = $fr ? 'Nous préparons le retour de la boutique. Merci de revenir un peu plus tard.' : 'We’re getting the shop ready to reopen. Please check back soon.';
?>
<!doctype html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> | The Grace Collections by D&amp;G</title>
    <link rel="icon" href="/assets/images/favicon.png">
    <link rel="stylesheet" href="/assets/css/maintenance.css?v=preview">
</head>
<body>
    <main>
        <?php if (isset($previewPath)): ?><p class="maintenance-preview"><?= $fr ? 'Aperçu de la maintenance' : 'Maintenance preview' ?></p><?php endif; ?>
        <img src="/assets/images/logo-dg.png" alt="The Grace Collections by D&amp;G" width="172" height="70">
        <h1><?= htmlspecialchars($title) ?></h1>
        <p><?= htmlspecialchars($message === '' ? $defaultMessage : $message) ?></p>
        <?php if ($reopensAt !== null): ?>
            <?php $dateFormat = new IntlDateFormatter($fr ? 'fr_FR' : 'en_GB', IntlDateFormatter::LONG, IntlDateFormatter::SHORT, 'Europe/London'); ?>
            <p class="maintenance-reopening"><?= $fr ? 'Réouverture prévue' : 'Scheduled reopening' ?>
                <time datetime="<?= htmlspecialchars($reopensAt->format(DATE_ATOM)) ?>"><?= htmlspecialchars($dateFormat->format($reopensAt)) ?></time>
                <span><?= $fr ? 'Heure de Londres' : 'London time' ?></span>
            </p>
        <?php endif; ?>
        <nav aria-label="<?= $fr ? 'Langue' : 'Language' ?>">
            <a href="<?= isset($previewPath) ? htmlspecialchars($previewPath . '?lang=en') : '/en' ?>" lang="en"<?= $fr ? '' : ' aria-current="true"' ?>>English</a>
            <a href="<?= isset($previewPath) ? htmlspecialchars($previewPath . '?lang=fr') : '/fr' ?>" lang="fr"<?= $fr ? ' aria-current="true"' : '' ?>>Français</a>
        </nav>
    </main>
</body>
</html>
