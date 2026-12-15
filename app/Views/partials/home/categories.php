<?php

use App\Core\Lang;
use App\Models\EditorialContent;
?>
    <?php if ($homeCategories !== []): ?>
        <section class="home-store-section container" aria-labelledby="home-categories">
            <div class="home-store-section-heading">
                <h2 id="home-categories"><?= htmlspecialchars(Lang::t('nav.shop_by_category')) ?></h2>
                <a class="btn-default btn-accent" href="<?= Lang::url('/boutique') ?>"><?= htmlspecialchars(Lang::t('nav.view_all_products')) ?></a>
            </div>
            <ul class="home-store-grid home-category-grid">
                <?php foreach ($homeCategories as $category): ?>
                    <li class="home-store-card">
                        <a href="<?= htmlspecialchars(Lang::url('/boutique') . '?' . http_build_query(['categorie' => $category['slug']])) ?>">
                            <?php if ($category['cover'] !== null): ?>
                                <img src="<?= htmlspecialchars($category['cover']) ?>" alt="" loading="lazy" decoding="async">
                            <?php endif; ?>
                            <div class="home-category-caption">
                                <h3><?= htmlspecialchars(Lang::t('category.' . $category['slug'], $category['name'])) ?></h3>
                                <span><?= htmlspecialchars(sprintf(\App\Models\EditorialContent::text((int) $category['product_count'] === 1 ? 'home.category_item' : 'home.category_items'), (int) $category['product_count'])) ?></span>
                            </div>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

