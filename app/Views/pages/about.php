<?php

use App\Models\AboutPageLayout;

$aboutImage = static fn (string $slot): string => htmlspecialchars($aboutLayout['visuals'][$slot] ?? AboutPageLayout::VISUALS[$slot][1]);
?>
    <?= \App\Core\View::render('partials/compact-breadcrumb-heading', [
        'headingTitle' => \App\Core\Lang::t('nav.about'),
    ]) ?>

    <?php foreach ($aboutLayout['order'] as $block): ?>
        <?php require __DIR__ . '/../partials/about/' . $block . '.php'; ?>
    <?php endforeach; ?>
