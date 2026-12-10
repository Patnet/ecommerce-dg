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
                                <h2><a href="<?= \App\Core\Lang::url('/commande') ?>"><?= htmlspecialchars(\App\Core\Lang::t('footer.benefit_1')) ?></a></h2>
                            </div>
                        </div>
                        <!-- Footer Benefit Item End -->

                        <!-- Footer Benefit Item Start -->
                        <div class="footer-benefit-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="/assets/images/icon-footer-benefit-2.svg" alt="">
                            </div>
                            <div class="footer-benefit-item-content">
                                <h2><a href="<?= \App\Core\Lang::url('/boutique') ?>"><?= htmlspecialchars(\App\Core\Lang::t('footer.benefit_2')) ?></a></h2>
                            </div>
                        </div>
                        <!-- Footer Benefit Item End -->

                        <!-- Footer Benefit Item Start -->
                        <div class="footer-benefit-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="/assets/images/icon-footer-benefit-3.svg" alt="">
                            </div>
                            <div class="footer-benefit-item-content">
                                <h2><a href="<?= \App\Core\Lang::url('/retours') ?>"><?= htmlspecialchars(sprintf(\App\Core\Lang::t('footer.benefit_3'), (int) \App\Models\Setting::get('return_policy_days', '7'))) ?></a></h2>
                            </div>
                        </div>
                        <!-- Footer Benefit Item End -->

                        <!-- Footer Benefit Item Start -->
                        <div class="footer-benefit-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="icon-box">
                                <img src="/assets/images/icon-footer-benefit-4.svg" alt="">
                            </div>
                            <div class="footer-benefit-item-content">
                                <h2><a href="<?= \App\Core\Lang::url('/livraison') ?>"><?= htmlspecialchars(\App\Core\Lang::t('footer.benefit_4')) ?></a></h2>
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
                            <p><?= htmlspecialchars(\App\Core\Lang::t('footer.about_text')) ?></p>
                        </div>
                        <!-- About Footer Content End -->

                        <!-- Footer Newsletter Form Start -->
                        <div class="footer-newsletter-form">
                            <form id="newslettersForm" class="js-ajax-newsletter" action="<?= \App\Core\Lang::url('/newsletter/abonner') ?>" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control" id="mail" placeholder="<?= htmlspecialchars(\App\Core\Lang::t('footer.newsletter_placeholder')) ?>" required>
                                    <button type="submit" class="btn-default btn-highlighted btn-accent"><?= htmlspecialchars(\App\Core\Lang::t('footer.newsletter_submit')) ?></button>
                                </div>
                            </form>
                        </div>
                        <!-- Footer Newsletter Form End -->

                        <!-- Footer Socials Links Start -->
                        <div class="footer-social-links">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-pinterest-p"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="https://wa.me/<?= htmlspecialchars(preg_replace('/\D/', '', \App\Models\Setting::get('contact_phone_tel', '+447466548996'))) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i></a></li>
                            </ul>
                        </div>
                        <!-- Footer Socials Links End -->
                    </div>
                    <!-- Footer Header End -->
                </div>

                <div class="col-xl-9">
                    <!-- Footer Links Box Start -->
                    <div class="footer-links-box">
                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h2><?= htmlspecialchars(\App\Core\Lang::t('nav.pages')) ?></h2>
                            <ul>
                                <li><a href="<?= \App\Core\Lang::url('/temoignages') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.testimonials')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/faq') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.faq')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/contact') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.contact_us')) ?></a></li>
                            </ul>
                        </div>
                        <!-- Footer Links End -->

                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h2><?= htmlspecialchars(\App\Core\Lang::t('footer.customer_support')) ?></h2>
                            <ul>
                                <li><a href="<?= \App\Core\Lang::url('/compte/commandes') ?>"><?= htmlspecialchars(\App\Core\Lang::t('footer.track_order')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/compte') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.my_account')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/livraison') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.delivery')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/retours') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.refund')) ?></a></li>
                            </ul>
                        </div>
                        <!-- Footer Links End -->

                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h2><?= htmlspecialchars(\App\Core\Lang::t('footer.legal')) ?></h2>
                            <ul>
                                <li><a href="<?= \App\Core\Lang::url('/confidentialite') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.privacy')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/cgv') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.terms')) ?></a></li>
                            </ul>
                        </div>
                        <!-- Footer Links End -->

                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h2><?= htmlspecialchars(\App\Core\Lang::t('nav.shop_by_category')) ?></h2>
                            <ul>
                                <?php foreach (\App\Models\Category::tree() as $category): ?>
                                <li><a href="<?= \App\Core\Lang::url('/boutique') ?>?categorie=<?= urlencode($category['slug']) ?>"><?= htmlspecialchars(\App\Core\Lang::t('category.' . $category['slug'])) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <!-- Footer Links End -->
                    </div>
                    <!-- Footer Links Box End -->
                </div>

                <?php if (false): // Payment icons hidden for now, pending final decision ?>
                <div class="col-lg-12">
                    <!-- Footer Body Start -->
                    <div class="footer-body">
                        <!-- Footer Payment Options Start -->
                        <div class="footer-payment-options">
                            <ul>
                                <li><a href="#"><img src="/assets/images/icon-payment-option-4.svg" alt="PayPal"></a></li>
                                <li><a href="#"><img src="/assets/images/icon-payment-option-5.svg" alt="Visa"></a></li>
                                <li><a href="#"><img src="/assets/images/icon-payment-option-6.svg" alt="Mastercard"></a></li>
                            </ul>
                        </div>
                        <!-- Footer Payment Options End -->
                    </div>
                    <!-- Footer Body End -->
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer Copyright Start -->
        <div class="footer-copyright">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Footer Copyright Text Start -->
                        <div class="footer-copyright-text">
                            <p><?= htmlspecialchars(sprintf(\App\Core\Lang::t('footer.copyright'), (int) date('Y'))) ?></p>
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
    <!-- Validator js file -->
    <script src="/assets/js/validator.min.js"></script>
    <!-- SlickNav js file -->
    <script src="/assets/js/jquery.slicknav.js"></script>
    <!-- Swiper js file -->
    <script src="/assets/js/swiper-bundle.min.js"></script>
    <!-- Counter js file -->
    <script src="/assets/js/jquery.waypoints.min.js"></script>
    <script src="/assets/js/counter.min.js"></script>
    <!-- Magnific js file -->
    <script src="/assets/js/jquery.magnific-popup.min.js"></script>
    <!-- SmoothScroll -->
    <script src="/assets/js/lenis.min.js"></script>
    <!-- Parallax js -->
    <script src="/assets/js/parallaxie.js"></script>
    <!-- MagicCursor js file -->
    <script src="/assets/js/gsap.min.js"></script>
    <script src="/assets/js/magiccursor.js"></script>
    <!-- Text Effect js file -->
    <script src="/assets/js/SplitText.min.js"></script>
    <script src="/assets/js/ScrollTrigger.min.js"></script>
    <!-- YTPlayer js File -->
    <script src="/assets/js/jquery.mb.YTPlayer.min.js"></script>
    <!-- Wow js file -->
    <script src="/assets/js/wow.min.js"></script>
    <!-- Main Custom js file -->
    <script src="/assets/js/function.js"></script>
    <!-- Cart, wishlist, review and newsletter forms submit over AJAX so no CTA reloads the page -->
    <script src="/assets/js/ajax-actions.js"></script>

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
    <script>window.__flash = <?= json_encode($flash, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;</script>
    <?php endif; ?>
