<?php

use App\Core\View;
use App\Models\EditorialContent;
?>
    <?php if ($discountedProducts !== []): ?>
        <section class="home-store-section container home-discount-section" aria-labelledby="home-discount-title">
            <div class="section-title section-title-center"><h2 id="home-discount-title"><?= htmlspecialchars(\App\Models\EditorialContent::text('home.discount_title')) ?></h2></div>
            <?= View::render('partials/home-product-list', ['items' => $discountedProducts, 'promotionCards' => true]) ?>
        </section>
    <?php endif; ?>

