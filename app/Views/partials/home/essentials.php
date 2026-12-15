<?php

use App\Core\View;
use App\Models\EditorialContent;
?>
    <?php if ($homeEssentials !== []): ?>
        <section class="home-store-section container home-essentials" aria-labelledby="home-essentials-title">
            <div class="section-title section-title-center">
                <h2 id="home-essentials-title"><?= htmlspecialchars(\App\Models\EditorialContent::text('home.essentials_title')) ?></h2>
                <p><?= htmlspecialchars(\App\Models\EditorialContent::text('home.essentials_copy')) ?></p>
            </div>
            <?= View::render('partials/home-product-list', ['items' => $homeEssentials]) ?>
        </section>
    <?php endif; ?>

