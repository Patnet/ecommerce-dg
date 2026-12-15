<?php

use App\Core\Lang;

/** @var string $headingTitle */
/** @var array<string, string> $headingParents */
?>
<header class="compact-page-heading">
    <div class="container">
        <h1><?= htmlspecialchars($headingTitle) ?></h1>
        <nav aria-label="<?= htmlspecialchars(Lang::t('nav.breadcrumb')) ?>">
            <ol class="breadcrumb store-breadcrumb">
                <li class="breadcrumb-item"><a href="<?= Lang::url('/') ?>"><?= htmlspecialchars(Lang::t('nav.home')) ?></a></li>
                <?php foreach ($headingParents ?? [] as $path => $label): ?>
                    <li class="breadcrumb-item"><a href="<?= htmlspecialchars(Lang::url($path)) ?>"><?= htmlspecialchars($label) ?></a></li>
                <?php endforeach; ?>
                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($headingTitle) ?></li>
            </ol>
        </nav>
        <?php if (!empty($headingMeta)): ?>
            <p class="mt-2"><?= htmlspecialchars($headingMeta) ?></p>
        <?php endif; ?>
    </div>
</header>
