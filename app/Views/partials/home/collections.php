<?php

use App\Core\Lang;
use App\Models\EditorialContent;
?>
    <?php if ($homeCollections !== []): ?>
        <section class="home-store-section home-collections-section" aria-labelledby="home-collections-title">
            <div class="container">
                <h2 id="home-collections-title"><?= htmlspecialchars(\App\Models\EditorialContent::text('home.collections_title')) ?></h2>
                <div class="home-collections">
                    <?php foreach ($homeCollections as $category): ?>
                        <a class="home-collection" href="<?= htmlspecialchars(Lang::url('/boutique') . '?' . http_build_query(['categorie' => $category['slug']])) ?>">
                            <img src="<?= htmlspecialchars($category['cover']) ?>" alt="" loading="lazy" decoding="async">
                            <div class="home-collection-copy">
                                <h3><?= htmlspecialchars(Lang::t('category.' . $category['slug'], $category['name'])) ?></h3>
                                <span class="btn-default btn-accent"><?= htmlspecialchars(\App\Models\EditorialContent::text('home.explore_collection')) ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
