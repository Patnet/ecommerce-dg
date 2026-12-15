<?php

use App\Core\Lang;
?>
<main class="store-not-found">
    <header class="compact-page-heading">
        <div class="container">
            <h1><?= htmlspecialchars(Lang::t('error404.title')) ?></h1>
            <nav aria-label="<?= htmlspecialchars(Lang::t('nav.breadcrumb')) ?>">
                <ol class="breadcrumb store-breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= Lang::url('/') ?>"><?= htmlspecialchars(Lang::t('nav.home')) ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page">404</li>
                </ol>
            </nav>
        </div>
    </header>
    <div class="container store-not-found-content">
        <p><?= htmlspecialchars(Lang::t('error404.text')) ?></p>
        <a class="btn-default btn-accent" href="<?= Lang::url('/') ?>"><?= htmlspecialchars(Lang::t('error404.back_home')) ?></a>
    </div>
</main>
