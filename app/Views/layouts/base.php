<!DOCTYPE html>
<html lang="<?= htmlspecialchars(\App\Core\Lang::current()) ?>">
<head>
<?php require __DIR__ . '/head-assets.php'; ?>
    <title><?= htmlspecialchars($title ?? config('app.name')) ?></title>
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
<?= $content ?? '' ?>
<?php require __DIR__ . '/footer.php'; ?>
<?php require __DIR__ . '/../partials/removal-confirmation.php'; ?>
</body>
</html>
