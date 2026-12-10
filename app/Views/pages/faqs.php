    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Frequently Asked Questions</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">FAQ's</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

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
                                <li><a href="#faq_1">General Questions</a></li>
                                <li><a href="#faq_2">Product & Craftsmanship</a></li>
                                <li><a href="#faq_3">Orders & Shipping</a></li>
                                <li><a href="#faq_4">Returns & Support</a></li>
                            </ul>
                        </div>
                        <!-- Page Category List End -->

                        <!-- Sidebar CTA Box Start -->
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.25s">
                            <h2 class="sidebar-cta-title">Need some help or want to chat</h2>
                            <ul>
                                <?php $faqEmail = \App\Models\Setting::get('contact_email', 'thegracecollectionsbydg@gmail.com'); ?>
                                <li><a href="tel:<?= htmlspecialchars(\App\Models\Setting::get('contact_phone_tel', '+447466548996')) ?>"><img src="/assets/images/icon-phone-primary.svg" alt=""><?= htmlspecialchars(\App\Models\Setting::get('contact_phone_display', '07466 548996')) ?></a></li>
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
                                <h2 class="wow text-anime-style-3" data-cursor="-opaque">General Questions</h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion">
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                                    <h2 class="accordion-header" id="heading1">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                            1. Are all your products handmade?
                                        </button>
                                    </h2>
                                    <div id="collapse1" class="accordion-collapse collapse show" role="region" aria-labelledby="heading1" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                                    <h2 class="accordion-header" id="heading2">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="true" aria-controls="collapse2">
                                            2. Do you offer international shipping?
                                        </button>
                                    </h2>
                                    <div id="collapse2" class="accordion-collapse collapse" role="region" aria-labelledby="heading2" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                                    <h2 class="accordion-header" id="heading3">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                            3. Do you accept custom orders?
                                        </button>
                                    </h2>
                                    <div id="collapse3" class="accordion-collapse collapse" role="region" aria-labelledby="heading3" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s">
                                    <h2 class="accordion-header" id="heading4">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                            4. Can I cancel or modify my order?
                                        </button>
                                    </h2>
                                    <div id="collapse4" class="accordion-collapse collapse" role="region" aria-labelledby="heading4" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="1s">
                                    <h2 class="accordion-header" id="heading5">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                            5. Do you offer wholesale or bulk orders?
                                        </button>
                                    </h2>
                                    <div id="collapse5" class="accordion-collapse collapse" role="region" aria-labelledby="heading5" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
                            </div>
                            <!-- FAQ Accordion End -->
                        </div>
                        <!-- Page FAQ accordion End -->

                        <!-- Page FAQ accordion start -->
                        <div class="page-faq-accordion" id="faq_2">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="wow text-anime-style-3" data-cursor="-opaque">Product & Craftsmanship</h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion1">
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header" id="heading6">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="true" aria-controls="collapse6">
                                            1. What makes your handicrafts unique?
                                        </button>
                                    </h2>
                                    <div id="collapse6" class="accordion-collapse collapse show" role="region" aria-labelledby="heading6" data-bs-parent="#accordion1">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                                    <h2 class="accordion-header" id="heading7">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="true" aria-controls="collapse7">
                                            2. Do handmade products have slight variations?
                                        </button>
                                    </h2>
                                    <div id="collapse7" class="accordion-collapse collapse" role="region" aria-labelledby="heading7" data-bs-parent="#accordion1">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                                    <h2 class="accordion-header" id="heading8">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                                           3. What materials are commonly used?
                                        </button>
                                    </h2>
                                    <div id="collapse8" class="accordion-collapse collapse" role="region" aria-labelledby="heading8" data-bs-parent="#accordion1">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                                    <h2 class="accordion-header" id="heading9">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                                           4. Are your handicrafts suitable for gifting?
                                        </button>
                                    </h2>
                                    <div id="collapse9" class="accordion-collapse collapse" role="region" aria-labelledby="heading9" data-bs-parent="#accordion1">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
                            </div>
                            <!-- FAQ Accordion End -->
                        </div>
                        <!-- Page FAQ accordion End -->

                        <!-- Page FAQ accordion start -->
                        <div class="page-faq-accordion" id="faq_3">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="wow text-anime-style-3" data-cursor="-opaque">Orders & Shipping</h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion2">
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header" id="heading10">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="true" aria-controls="collapse10">
                                            1. How long does shipping take?
                                        </button>
                                    </h2>
                                    <div id="collapse10" class="accordion-collapse collapse show" role="region" aria-labelledby="heading10" data-bs-parent="#accordion2">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                                    <h2 class="accordion-header" id="heading11">
                                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse11" aria-expanded="true" aria-controls="collapse11">
                                            2. Do you offer international shipping?
                                        </button>
                                    </h2>
                                    <div id="collapse11" class="accordion-collapse collapse" role="region" aria-labelledby="heading11" data-bs-parent="#accordion2">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                                    <h2 class="accordion-header" id="heading12">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse12" aria-expanded="false" aria-controls="collapse12">
                                            3. Can I track my order?
                                        </button>
                                    </h2>
                                    <div id="collapse12" class="accordion-collapse collapse" role="region" aria-labelledby="heading12" data-bs-parent="#accordion2">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                                    <h2 class="accordion-header" id="heading13">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse13" aria-expanded="false" aria-controls="collapse13">
                                            4. Is gift packaging available?
                                        </button>
                                    </h2>
                                    <div id="collapse13" class="accordion-collapse collapse" role="region" aria-labelledby="heading13" data-bs-parent="#accordion2">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
                            </div>
                            <!-- FAQ Accordion End -->
                        </div>
                        <!-- Page FAQ accordion End -->

                        <!-- Page FAQ accordion start -->
                        <div class="page-faq-accordion" id="faq_4">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="wow text-anime-style-3" data-cursor="-opaque">Returns & Support</h2>
                            </div>
                            <!-- Section Title End -->
                            
                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion3">
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header" id="heading14">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse14" aria-expanded="false" aria-controls="collapse14">
                                            1. What is your return policy?
                                        </button>
                                    </h2>
                                    <div id="collapse14" class="accordion-collapse collapse show" role="region" aria-labelledby="heading14" data-bs-parent="#accordion3">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                                    <h2 class="accordion-header" id="heading15">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse15" aria-expanded="true" aria-controls="collapse15">
                                            2. What should I do if my order arrives damaged?
                                        </button>
                                    </h2>
                                    <div id="collapse15" class="accordion-collapse collapse" role="region" aria-labelledby="heading15" data-bs-parent="#accordion3">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                                    <h2 class="accordion-header" id="heading16">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse16" aria-expanded="false" aria-controls="collapse16">
                                            3. How can I contact customer support?
                                        </button>
                                    </h2>
                                    <div id="collapse16" class="accordion-collapse collapse" role="region" aria-labelledby="heading16" data-bs-parent="#accordion3">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                                    <h2 class="accordion-header" id="heading17">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse17" aria-expanded="false" aria-controls="collapse17">
                                            4. Are handcrafted items covered by a warranty?
                                        </button>
                                    </h2>
                                    <div id="collapse17" class="accordion-collapse collapse" role="region" aria-labelledby="heading17" data-bs-parent="#accordion3">
                                        <div class="accordion-body">
                                            <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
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

