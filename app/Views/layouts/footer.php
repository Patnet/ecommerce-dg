    <!-- Footer Benefits Start -->
    <div class="footer-benefits light-section">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <!-- Footer Benefit Item List Start -->
                    <div class="footer-benefit-item-list">
                        <!-- Footer Benefit Item Start -->
                        <div class="footer-benefit-item wow fadeInUp">
                            <div class="icon-box">
                                <img src="/assets/images/icon-footer-benefit-1.svg" alt="">
                            </div>
                            <div class="footer-benefit-item-content">
                                <h2><a href="<?= \App\Core\Lang::url('/commande') ?>"><?= htmlspecialchars(\App\Models\EditorialContent::text('footer.benefit_1')) ?></a></h2>
                            </div>
                        </div>
                        <!-- Footer Benefit Item End -->

                        <!-- Footer Benefit Item Start -->
                        <div class="footer-benefit-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="/assets/images/icon-footer-benefit-2.svg" alt="">
                            </div>
                            <div class="footer-benefit-item-content">
                                <h2><a href="<?= \App\Core\Lang::url('/boutique') ?>"><?= htmlspecialchars(\App\Models\EditorialContent::text('footer.benefit_2')) ?></a></h2>
                            </div>
                        </div>
                        <!-- Footer Benefit Item End -->

                        <!-- Footer Benefit Item Start -->
                        <div class="footer-benefit-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="/assets/images/icon-footer-benefit-3.svg" alt="">
                            </div>
                            <div class="footer-benefit-item-content">
                                <h2><a href="<?= \App\Core\Lang::url('/retours') ?>"><?= htmlspecialchars(sprintf(\App\Models\EditorialContent::text('footer.benefit_3'), (int) \App\Models\Setting::get('return_policy_days', '14'))) ?></a></h2>
                            </div>
                        </div>
                        <!-- Footer Benefit Item End -->

                        <!-- Footer Benefit Item Start -->
                        <div class="footer-benefit-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="icon-box">
                                <img src="/assets/images/icon-footer-benefit-4.svg" alt="">
                            </div>
                            <div class="footer-benefit-item-content">
                                <h2><a href="<?= \App\Core\Lang::url('/livraison') ?>"><?= htmlspecialchars(\App\Models\EditorialContent::text('footer.benefit_4')) ?></a></h2>
                            </div>
                        </div>
                        <!-- Footer Benefit Item End -->
                    </div>
                    <!-- Footer Benefit Item List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Footer Benefits End -->

    <!-- Main Footer Start -->
    <footer class="main-footer dark-section">
        <div class="container">
            <div class="row">
                <div class="col-xl-3">
                    <!-- Footer Header Start -->
		            <div class="about-footer">
                        <!-- About Footer Content Start -->
                        <div class="about-footer-content">
                            <p><?= htmlspecialchars(\App\Models\EditorialContent::text('footer.about_text')) ?></p>
                        </div>
                        <!-- About Footer Content End -->

                        <!-- Footer Newsletter Form Start -->
                        <div class="footer-newsletter-form">
                            <form id="newslettersForm" class="js-ajax-newsletter" action="<?= \App\Core\Lang::url('/newsletter/abonner') ?>" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                <div class="form-group">
                                    <span class="dg-email-field"><i class="fa-solid fa-envelope" aria-hidden="true"></i><input type="email" name="email" class="form-control" id="mail" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('account.email_address')) ?>" placeholder="<?= htmlspecialchars(\App\Models\EditorialContent::text('footer.newsletter_placeholder')) ?>" required></span>
                                    <button type="submit" class="btn-default btn-highlighted btn-accent"><?= htmlspecialchars(\App\Models\EditorialContent::text('footer.newsletter_submit')) ?></button>
                                </div>
                            </form>
                        </div>
                        <!-- Footer Newsletter Form End -->

                        <?php $socialLinks = \App\Models\SocialLinks::footer(); ?>
                        <?php if ($socialLinks !== []): ?>
                            <div class="footer-social-links">
                                <ul>
                                    <?php foreach ($socialLinks as [$name, $icon, $url]): ?>
                                        <li><a href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener" aria-label="<?= htmlspecialchars($name) ?>"><i class="fa-brands <?= htmlspecialchars($icon) ?>" aria-hidden="true"></i></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                    <!-- Footer Header End -->
                </div>

                <div class="col-xl-9">
                    <!-- Footer Links Box Start -->
                    <div class="footer-links-box">
                        <?php foreach ([
                            'pages' => \App\Core\Lang::t('nav.pages'),
                            'support' => \App\Models\EditorialContent::text('footer.customer_support'),
                            'legal' => \App\Models\EditorialContent::text('footer.legal'),
                            'categories' => \App\Core\Lang::t('nav.shop_by_category'),
                        ] as $group => $footerGroupTitle): ?>
                            <?php $links = \App\Models\StoreNavigation::links($group); ?>
                            <?php if ($links === [] && $group !== 'legal') continue; ?>
                            <div class="footer-links">
                                <h2><?= htmlspecialchars($footerGroupTitle) ?></h2>
                                <ul>
                                    <?php foreach ($links as $link): ?>
                                        <li><a href="<?= htmlspecialchars(\App\Models\StoreNavigation::href($link['url'])) ?>"><?= htmlspecialchars($link['label']) ?></a></li>
                                    <?php endforeach; ?>
                                    <?php if ($group === 'legal'): ?>
                                        <li><button type="button" class="dg-footer-cookie" data-cookie-preferences hidden><?= htmlspecialchars(\App\Core\Lang::t('cookies.preferences')) ?></button></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- Footer Links Box End -->
                </div>


            </div>
        </div>

        <!-- Footer Copyright Start -->
        <div class="footer-copyright">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Footer Copyright Text Start -->
                        <div class="footer-copyright-text">
                            <p><?= htmlspecialchars(sprintf(\App\Models\EditorialContent::text('footer.copyright'), (int) date('Y'))) ?></p>
                        </div>
                        <!-- Footer Copyright Text End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Copyright End -->
    </footer>
    <!-- Main Footer End -->

    <!-- Jquery Library File -->
    <script src="/assets/js/jquery.min.js"></script>
    <!-- Bootstrap js file -->
    <script src="/assets/js/bootstrap.min.js"></script>
    <!-- SlickNav js file -->
    <script src="/assets/js/jquery.slicknav.js"></script>
    <!-- Swiper js file -->
    <script src="/assets/js/swiper-bundle.min.js"></script>
    <!-- SmoothScroll -->
    <script src="/assets/js/lenis.min.js"></script>
    <!-- Parallax js -->
    <script src="/assets/js/parallaxie.js"></script>
    <script src="/assets/js/gsap.min.js"></script>
    <!-- Text Effect js file -->
    <script src="/assets/js/SplitText.min.js"></script>
    <script src="/assets/js/ScrollTrigger.min.js"></script>
    <!-- Wow js file -->
    <script src="/assets/js/wow.min.js"></script>
    <!-- Main Custom js file -->
    <script src="/assets/js/function.js?v=account-menu-dismiss"></script>
    <script src="/assets/js/campaign-countdown.js" defer></script>
    <!-- Cart, wishlist, review and newsletter forms submit over AJAX so no CTA reloads the page -->
    <script src="/assets/js/ajax-actions.js?v=whatsapp-share"></script>

    <!-- Bilingual native form validation messages -->
    <script>
    (function(){
        var requiredMessage = <?= json_encode(\App\Core\Lang::t('form.required_message')) ?>;
        document.addEventListener('invalid', function(e){
            var field = e.target;
            if (field.validity && field.validity.valueMissing) {
                field.setCustomValidity(requiredMessage);
            }
        }, true);
        document.addEventListener('input', function(e){
            if (e.target.setCustomValidity) {
                e.target.setCustomValidity('');
            }
        }, true);
    })();
    </script>

    <?php $flash = \App\Core\Flash::consume(); ?>
    <?php if ($flash !== null): ?>
    <p data-site-toast role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>"><?= htmlspecialchars($flash['message']) ?></p>
    <?php endif; ?>

<?php require __DIR__ . '/../partials/cookie-preferences.php'; ?>
<?php require __DIR__ . '/../partials/consent-analytics.php'; ?>
