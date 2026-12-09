<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? config('app.name')) ?></title>
    <!--
        Handix header/mega-menu/footer markup and its CSS/JS asset links are
        dropped in here pixel-for-pixel, unmodified, once that HTML is
        supplied page by page — not part of this plan (see design doc's
        "Processus de travail").
    -->
</head>
<body>
<?= $content ?? '' ?>
</body>
</html>
