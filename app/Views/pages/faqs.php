    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('faq.page_title')) ?></h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.home')) ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars(\App\Core\Lang::t('nav.faq')) ?></li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <?php
    $returnDays = (int) \App\Models\Setting::get('return_policy_days', '14');
    $faqPhoneTel = \App\Models\Setting::get('contact_phone_tel', '+447466548996');
    $faqPhoneDisplay = \App\Models\Setting::get('contact_phone_display', '07466 548996');
    $faqEmail = \App\Models\Setting::get('contact_email', 'thegracecollectionsbydg@gmail.com');
    ?>

    <!-- Page FAQs Start -->
    <div class="page-faqs">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar">
                        <!-- Page Category List Start -->
                        <div class="page-category-list wow fadeInUp">
                            <ul>
                                <li><a href="#faq_1"><?= htmlspecialchars(\App\Core\Lang::t('faq.cat_general')) ?></a></li>
                                <li><a href="#faq_2"><?= htmlspecialchars(\App\Core\Lang::t('faq.cat_products')) ?></a></li>
                                <li><a href="#faq_3"><?= htmlspecialchars(\App\Core\Lang::t('faq.cat_orders')) ?></a></li>
                                <li><a href="#faq_4"><?= htmlspecialchars(\App\Core\Lang::t('faq.cat_returns')) ?></a></li>
                            </ul>
                        </div>
                        <!-- Page Category List End -->

                        <!-- Sidebar CTA Box Start -->
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.25s">
                            <h2 class="sidebar-cta-title"><?= htmlspecialchars(\App\Core\Lang::t('faq.sidebar_help_title')) ?></h2>
                            <ul>
                                <li><a href="tel:<?= htmlspecialchars($faqPhoneTel) ?>"><img src="/assets/images/icon-phone-primary.svg" alt=""><?= htmlspecialchars($faqPhoneDisplay) ?></a></li>
                                <li><a href="mailto:<?= htmlspecialchars($faqEmail) ?>"><img src="/assets/images/icon-mail-primary.svg" alt=""><?= htmlspecialchars($faqEmail) ?></a></li>
                            </ul>
                        </div>
                        <!-- Sidebar CTA Box End -->
                    </div>
                    <!-- Page Single Sidebar End -->
                </div>

                <div class="col-lg-8">
                    <!-- Page FAQs Category Start -->
                    <div class="page-faqs-category">
                        <!-- Page FAQ accordion start -->
                        <div class="page-faq-accordion" id="faq_1">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="wow text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('faq.cat_general')) ?></h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion">
                                <?php foreach ([1, 2, 3, 4, 5] as $i): ?>
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="<?= $i * 0.2 ?>s">
                                    <h2 class="accordion-header" id="heading<?= $i ?>">
                                        <button class="accordion-button<?= $i === 1 ? '' : ' collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $i ?>" aria-expanded="<?= $i === 1 ? 'true' : 'false' ?>" aria-controls="collapse<?= $i ?>">
                                            <?= $i ?>. <?= htmlspecialchars(\App\Core\Lang::t("faq.q$i")) ?>
                                        </button>
                                    </h2>
                                    <div id="collapse<?= $i ?>" class="accordion-collapse collapse<?= $i === 1 ? ' show' : '' ?>" role="region" aria-labelledby="heading<?= $i ?>" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            <p><?= htmlspecialchars(\App\Core\Lang::t("faq.a$i")) ?></p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
                                <?php endforeach; ?>
                            </div>
                            <!-- FAQ Accordion End -->
                        </div>
                        <!-- Page FAQ accordion End -->

                        <!-- Page FAQ accordion start -->
                        <div class="page-faq-accordion" id="faq_2">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="wow text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('faq.cat_products')) ?></h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion1">
                                <?php foreach ([6, 7, 8, 9] as $n => $i): ?>
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp"<?= $n === 0 ? '' : ' data-wow-delay="' . ($n * 0.2) . 's"' ?>>
                                    <h2 class="accordion-header" id="heading<?= $i ?>">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $i ?>" aria-expanded="false" aria-controls="collapse<?= $i ?>">
                                            <?= $n + 1 ?>. <?= htmlspecialchars(\App\Core\Lang::t("faq.q$i")) ?>
                                        </button>
                                    </h2>
                                    <div id="collapse<?= $i ?>" class="accordion-collapse collapse" role="region" aria-labelledby="heading<?= $i ?>" data-bs-parent="#accordion1">
                                        <div class="accordion-body">
                                            <p><?= htmlspecialchars(\App\Core\Lang::t("faq.a$i")) ?></p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
                                <?php endforeach; ?>
                            </div>
                            <!-- FAQ Accordion End -->
                        </div>
                        <!-- Page FAQ accordion End -->

                        <!-- Page FAQ accordion start -->
                        <div class="page-faq-accordion" id="faq_3">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="wow text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('faq.cat_orders')) ?></h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion2">
                                <?php foreach ([10, 11, 12, 13] as $n => $i): ?>
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp"<?= $n === 0 ? '' : ' data-wow-delay="' . ($n * 0.2) . 's"' ?>>
                                    <h2 class="accordion-header" id="heading<?= $i ?>">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $i ?>" aria-expanded="false" aria-controls="collapse<?= $i ?>">
                                            <?= $n + 1 ?>. <?= htmlspecialchars(\App\Core\Lang::t("faq.q$i")) ?>
                                        </button>
                                    </h2>
                                    <div id="collapse<?= $i ?>" class="accordion-collapse collapse" role="region" aria-labelledby="heading<?= $i ?>" data-bs-parent="#accordion2">
                                        <div class="accordion-body">
                                            <p><?= htmlspecialchars(\App\Core\Lang::t("faq.a$i")) ?></p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
                                <?php endforeach; ?>
                            </div>
                            <!-- FAQ Accordion End -->
                        </div>
                        <!-- Page FAQ accordion End -->

                        <!-- Page FAQ accordion start -->
                        <div class="page-faq-accordion" id="faq_4">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="wow text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('faq.cat_returns')) ?></h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion3">
                                <?php foreach ([14, 15, 16, 17] as $n => $i): ?>
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp"<?= $n === 0 ? '' : ' data-wow-delay="' . ($n * 0.2) . 's"' ?>>
                                    <h2 class="accordion-header" id="heading<?= $i ?>">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $i ?>" aria-expanded="false" aria-controls="collapse<?= $i ?>">
                                            <?= $n + 1 ?>. <?= htmlspecialchars(\App\Core\Lang::t("faq.q$i")) ?>
                                        </button>
                                    </h2>
                                    <div id="collapse<?= $i ?>" class="accordion-collapse collapse" role="region" aria-labelledby="heading<?= $i ?>" data-bs-parent="#accordion3">
                                        <div class="accordion-body">
                                            <p><?= $i === 14 ? htmlspecialchars(sprintf(\App\Core\Lang::t('faq.a14'), $returnDays)) : htmlspecialchars(\App\Core\Lang::t("faq.a$i")) ?></p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
                                <?php endforeach; ?>
                            </div>
                            <!-- FAQ Accordion End -->
                        </div>
                        <!-- Page FAQ accordion End -->
                    </div>
                    <!-- Page FAQs List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page FAQs End -->
