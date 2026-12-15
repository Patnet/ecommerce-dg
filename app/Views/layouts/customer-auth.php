<!DOCTYPE html>
<html lang="<?= htmlspecialchars(\App\Core\Lang::current()) ?>">
<head>
<?php require __DIR__ . '/head-assets.php'; ?>
    <title><?= htmlspecialchars($title ?? config('app.name')) ?></title>
</head>
<body>
<?= $content ?? '' ?>
</body>
</html>
