    <header class="compact-page-heading">
        <div class="container">
            <h1><?= htmlspecialchars(\App\Core\Lang::t('account.downloads_title')) ?></h1>
            <p><?= htmlspecialchars(\App\Core\Lang::t('account.downloads_intro')) ?></p>
        </div>
    </header>

    <!-- Page Product Download Start -->
    <div class="page-product-download">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
<?php require __DIR__ . '/../layouts/account-sidebar.php'; ?>
                </div>

                <div class="col-lg-8">
                    <!-- Product Download Box Start -->
                    <div class="product-download-box ">
                        <!-- Account Order Table Box Start -->
                        <div class="account-order-table-box wow fadeInUp" data-wow-delay="0.2s">
                            <table>
                                <thead>
                                    <tr>
                                        <th scope="col"><?= htmlspecialchars(\App\Core\Lang::t('wishlist.product')) ?></th>
                                        <th scope="col"><?= htmlspecialchars(\App\Core\Lang::t('account.downloads_remaining')) ?></th>
                                        <th scope="col"><?= htmlspecialchars(\App\Core\Lang::t('account.expires')) ?></th>
                                        <th scope="col"><?= htmlspecialchars(\App\Core\Lang::t('account.download')) ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><?= htmlspecialchars(sprintf(\App\Core\Lang::t('account.digital_product'), 1)) ?></td>
                                        <td><i class="fa-solid fa-infinity" aria-hidden="true"></i><span class="visually-hidden"><?= htmlspecialchars(\App\Core\Lang::t('account.unlimited_downloads')) ?></span></td>
                                        <td><time datetime="2026-04-14"><?= htmlspecialchars(\App\Core\Lang::formatDate('2026-04-14')) ?></time></td>
                                        <td><a href="#" class="btn-default btn-accent"><?= htmlspecialchars(\App\Core\Lang::t('account.download_file')) ?></a></td>
                                    </tr>
                                    <tr>
                                        <td><?= htmlspecialchars(sprintf(\App\Core\Lang::t('account.digital_product'), 2)) ?></td>
                                        <td><i class="fa-solid fa-infinity" aria-hidden="true"></i><span class="visually-hidden"><?= htmlspecialchars(\App\Core\Lang::t('account.unlimited_downloads')) ?></span></td>
                                        <td><time datetime="2026-06-27"><?= htmlspecialchars(\App\Core\Lang::formatDate('2026-06-27')) ?></time></td>
                                        <td><a href="#" class="btn-default btn-accent"><?= htmlspecialchars(\App\Core\Lang::t('account.download_file')) ?></a></td>
                                    </tr>
                                    <tr>
                                        <td><?= htmlspecialchars(sprintf(\App\Core\Lang::t('account.digital_product'), 3)) ?></td>
                                        <td><i class="fa-solid fa-infinity" aria-hidden="true"></i><span class="visually-hidden"><?= htmlspecialchars(\App\Core\Lang::t('account.unlimited_downloads')) ?></span></td>
                                        <td><time datetime="2026-08-17"><?= htmlspecialchars(\App\Core\Lang::formatDate('2026-08-17')) ?></time></td>
                                        <td><a href="#" class="btn-default btn-accent"><?= htmlspecialchars(\App\Core\Lang::t('account.download_file')) ?></a></td>
                                    </tr>
                                    <tr>
                                        <td><?= htmlspecialchars(sprintf(\App\Core\Lang::t('account.digital_product'), 4)) ?></td>
                                        <td><i class="fa-solid fa-infinity" aria-hidden="true"></i><span class="visually-hidden"><?= htmlspecialchars(\App\Core\Lang::t('account.unlimited_downloads')) ?></span></td>
                                        <td><time datetime="2026-12-11"><?= htmlspecialchars(\App\Core\Lang::formatDate('2026-12-11')) ?></time></td>
                                        <td><a href="#" class="btn-default btn-accent"><?= htmlspecialchars(\App\Core\Lang::t('account.download_file')) ?></a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- Account Order Table Box End -->

                        <!-- Account Order Buttton Start -->
                        <div class="account-order-button wow fadeInUp" data-wow-delay="0.4s">
                            <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default"><?= htmlspecialchars(\App\Core\Lang::t('wishlist.back_to_shop')) ?></a>
                        </div>
                        <!-- Account Order Buttton End -->
                    </div>
                    <!-- Product Download Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Product Download End -->
