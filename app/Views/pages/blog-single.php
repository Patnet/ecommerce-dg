<?php
/**
 * @var array $post
 * @var array $relatedPosts
 */
$tags = $post['tags'] !== null ? array_filter(array_map('trim', explode(',', $post['tags']))) : [];
?>
    <?= \App\Core\View::render('partials/compact-breadcrumb-heading', [
        'headingTitle' => $post['title'],
        'headingParents' => ['/blog' => \App\Core\Lang::t('nav.blog')],
        'headingMeta' => \App\Core\Lang::t('blog.by') . ' ' . $post['author_name']
            . ' · ' . \App\Core\Lang::formatDate($post['published_at']),
    ]) ?>

    <!-- Page Single Post Start -->
    <div class="page-single-post">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Post Featured Image Start -->
                    <div class="post-image">
                        <figure class="image-anime reveal">
                            <img src="<?= htmlspecialchars($post['featured_image'] ?? '/assets/images/post-1.jpg') ?>" alt="">
                        </figure>
                    </div>
                    <!-- Post Featured Image Start -->

                    <!-- Post Single Content Start -->
                    <div class="post-content">
                        <!-- Post Entry Start -->
                        <div class="post-entry">
                            <?= $post['body'] ?>
                        </div>
                        <!-- Post Entry End -->

                        <?php if ($tags !== []): ?>
                        <!-- Post Tag Links Start -->
                        <div class="post-tag-links">
                            <div class="row align-items-center">
                                <div class="col-lg-8">
                                    <!-- Post Tags Start -->
                                    <div class="post-tags wow fadeInUp" data-wow-delay="0.8s">
                                        <span class="tag-links">
                                            <?= htmlspecialchars(\App\Core\Lang::t('blog.tags')) ?>
                                            <?php foreach ($tags as $tag): ?>
                                            <a href="#"><?= htmlspecialchars($tag) ?></a>
                                            <?php endforeach; ?>
                                        </span>
                                    </div>
                                    <!-- Post Tags End -->
                                </div>

                                <div class="col-lg-4">
                                    <!-- Post Social Links Start -->
                                    <div class="post-social-sharing wow fadeInUp" data-wow-delay="0.8s">
                                        <ul>
                                            <li><a href="#"><i class="fa-brands fa-pinterest-p"></i></a></li>
                                            <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                            <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                    <!-- Post Social Links End -->
                                </div>
                            </div>
                        </div>
                        <!-- Post Tag Links End -->
                        <?php endif; ?>
                    </div>
                    <!-- Post Single Content End -->
                </div>

                <?php if ($relatedPosts !== []): ?>
                <div class="col-lg-12">
                    <!-- Related Posts Start -->
                    <div class="post-item-list">
                        <div class="section-title">
                            <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('blog.related')) ?></h2>
                        </div>
                        <?php foreach ($relatedPosts as $index => $related): ?>
                        <?php $relatedUrl = \App\Core\Lang::url('/blog/article/' . $related['slug']); ?>
                        <div class="post-item wow fadeInUp" data-wow-delay="<?= $index * 0.2 ?>s">
                            <div class="post-item-image">
                                <a href="<?= $relatedUrl ?>" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="<?= htmlspecialchars($related['featured_image'] ?? '/assets/images/post-1.jpg') ?>" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="post-item-body">
                                <div class="post-item-content">
                                    <h2><a href="<?= $relatedUrl ?>"><?= htmlspecialchars($related['title']) ?></a></h2>
                                    <p><?= htmlspecialchars($related['excerpt']) ?></p>
                                </div>
                                <div class="post-item-btn">
                                    <a href="<?= $relatedUrl ?>" class="readmore-btn"><?= htmlspecialchars(\App\Core\Lang::t('blog.read_more')) ?></a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- Related Posts End -->
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Page Single Post End -->
