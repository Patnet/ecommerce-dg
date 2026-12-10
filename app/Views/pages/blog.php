<?php
/**
 * @var array $posts
 * @var int $currentPage
 * @var int $totalPages
 */
?>
    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('nav.blog')) ?></h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.home')) ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars(\App\Core\Lang::t('nav.blog')) ?></li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Blog Start -->
    <div class="page-blog">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <?php if ($posts === []): ?>
                    <p class="wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('blog.empty')) ?></p>
                    <?php else: ?>
                    <!-- Post Item List Start -->
                    <div class="post-item-list">
                        <?php foreach ($posts as $index => $post): ?>
                        <?php $postUrl = \App\Core\Lang::url('/blog/article/' . $post['slug']); ?>
                        <!-- Post Item Start -->
                        <div class="post-item wow fadeInUp" data-wow-delay="<?= $index * 0.2 ?>s">
                            <div class="post-item-image">
                                <a href="<?= $postUrl ?>" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="<?= htmlspecialchars($post['featured_image'] ?? '/assets/images/post-1.jpg') ?>" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="post-item-body">
                                <div class="post-item-content">
                                    <h2><a href="<?= $postUrl ?>"><?= htmlspecialchars($post['title']) ?></a></h2>
                                    <p><?= htmlspecialchars($post['excerpt']) ?></p>
                                </div>
                                <div class="post-item-btn">
                                    <a href="<?= $postUrl ?>" class="readmore-btn"><?= htmlspecialchars(\App\Core\Lang::t('blog.read_more')) ?></a>
                                </div>
                            </div>
                        </div>
                        <!-- Post Item End -->
                        <?php endforeach; ?>
                    </div>
                    <!-- Post Item List End -->
                    <?php endif; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                <div class="col-lg-12">
                    <!-- Page Pagination Start -->
                    <div class="page-pagination wow fadeInUp" data-wow-delay="0.4s">
                        <ul class="pagination">
                            <?php if ($currentPage > 1): ?>
                            <li><a href="?page=<?= $currentPage - 1 ?>"><i class="fa-solid fa-angle-left"></i></a></li>
                            <?php endif; ?>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="<?= $i === $currentPage ? 'active' : '' ?>"><a href="?page=<?= $i ?>"><?= $i ?></a></li>
                            <?php endfor; ?>
                            <?php if ($currentPage < $totalPages): ?>
                            <li><a href="?page=<?= $currentPage + 1 ?>"><i class="fa-solid fa-angle-right"></i></a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <!-- Page Pagination End -->
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Page Blog End -->
