<?php

use App\Core\Lang;
use App\Models\Category;
use App\Models\EditorialContent;

?>
<div class="about-category-feature">
    <div class="container">
        <div class="category-highlighted-item-list">
            <?php foreach ($aboutLayout['categories'] as $slot => $slug): ?>
                <?php
                $category = Category::findBySlug($slug);
                if ($category === null) continue;
                $url = Lang::url('/boutique') . '?' . http_build_query(['categorie' => $slug]);
                ?>
                <div class="category-highlighted-item wow fadeInUp">
                    <div class="category-highlighted-item-image">
                        <figure><img src="<?= $aboutImage($slot) ?>" alt=""></figure>
                    </div>
                    <div class="category-highlighted-item-body">
                        <div class="section-title">
                            <span class="section-sub-title"><?= htmlspecialchars(EditorialContent::text('about.category_cta')) ?></span>
                            <h2><a href="<?= htmlspecialchars($url) ?>"><?= htmlspecialchars(Lang::t('category.' . $slug, $category['name'])) ?></a></h2>
                        </div>
                        <div class="category-highlighted-item-btn">
                            <a href="<?= htmlspecialchars($url) ?>" class="btn-default"><?= htmlspecialchars(EditorialContent::text('home.shop_now')) ?></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
