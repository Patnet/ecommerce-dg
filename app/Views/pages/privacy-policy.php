    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Privacy Policy</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Privacy Policy Start -->
    <div class="page-privacy-policy">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar">
                        <!-- Page Category List Start -->
                        <div class="page-category-list privacy-policy-sidebar-list wow fadeInUp">
                            <ul>
                                <li><a href="#privacy_1">1. Personal information we collect</a></li>
                                <li><a href="#privacy_2">2. Personal information sources</a></li>
                                <li><a href="#privacy_3">3. How we use your information</a></li>
                                <li><a href="#privacy_4">4. How we disclose information</a></li>
                                <li><a href="#privacy_5">5. Relationship with Shopify</a></li>
                                <li><a href="#privacy_6">6. Third-party websites</a></li>
                                <li><a href="#privacy_7">7. Children's data</a></li>
                                <li><a href="#privacy_8">8. Security and retention</a></li>
                                <li><a href="#privacy_9">9. Your rights and choices</a></li>
                                <li><a href="#privacy_10">10. Complaints</a></li>
                                <li><a href="#privacy_11">11. International transfers</a></li>
                                <li><a href="#privacy_12">12. Changes to this policy</a></li>
                                <li><a href="#privacy_13">13. Contact us</a></li>
                            </ul>
                        </div>
                        <!-- Page Category List End -->

                        <!-- Sidebar CTA Box Start -->
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.2s">
                            <h2 class="sidebar-cta-title">Need some help or want to chat</h2>
                            <ul>
                                <?php $legalEmail = \App\Models\Setting::get('contact_email', 'thegracecollectionsbydg@gmail.com'); ?>
                                <li><a href="tel:<?= htmlspecialchars(\App\Models\Setting::get('contact_phone_tel', '+447466548996')) ?>"><img src="/assets/images/icon-phone-primary.svg" alt=""><?= htmlspecialchars(\App\Models\Setting::get('contact_phone_display', '07466 548996')) ?></a></li>
                                <li><a href="mailto:<?= htmlspecialchars($legalEmail) ?>"><img src="/assets/images/icon-mail-primary.svg" alt=""><?= htmlspecialchars($legalEmail) ?></a></li>
                            </ul>
                        </div>
                        <!-- Sidebar CTA Box End -->
                    </div>
                    <!-- Page Single Sidebar Start -->
                </div>

                <div class="col-lg-8">
                    <!-- Privacy Policy Entry Start -->
                    <div class="privacy-policy-entry">
                        <!-- Privacy Policy Entry Header Start -->
                        <div class="privacy-policy-entry-header wow fadeInUp">
                            <h3>Last updated: 8th December, 2026</h3>
                            <p>The Grace Collections by D&amp;G operates this store and website, including all related information, content, features, tools, products and services, in order to provide you, the customer, with a curated shopping experience (the "Services"). The Grace Collections by D&amp;G is powered by Shopify, which enables us to provide the Services to you. This Privacy Policy describes how we collect, use, and disclose your personal information when you visit, use, or make a purchase or other transaction using the Services or otherwise communicate with us.</p>
                            <p>Please read this Privacy Policy carefully. By using and accessing any of the Services, you acknowledge that you have read this Privacy Policy and understand the collection, use, and disclosure of your information as described in it.</p>
                        </div>
                        <!-- Privacy Policy Entry Header End -->

                        <div class="privacy-policy-entry-item" id="privacy_1">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">1. Personal information we collect</h2>
                                <p class="wow fadeInUp">We may collect or process the following categories of personal information, depending on how you interact with the Services, where you live, and as permitted or required by applicable law:</p>
                            </div>

                            <div class="privacy-policy-entry-item-content ">
                                <div class="privacy-policy-entry-item-content-box wow fadeInUp">
                                    <h3>Contact details</h3>
                                    <p>Your name, address, billing address, shipping address, phone number, and email address.</p>
                                </div>
                                <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                    <h3>Financial information</h3>
                                    <p>Payment card information, financial account information, transaction details, form of payment, and payment confirmation. We do not store your full payment details ourselves &mdash; all transactions are processed securely through Shopify's trusted payment gateways.</p>
                                </div>
                                <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.4s">
                                    <h3>Account, transaction, communications, device and usage information</h3>
                                    <ul>
                                        <li>Account information, including your username, password, and preferences</li>
                                        <li>Transaction information, including items you view, cart, wishlist, purchase, return or cancel</li>
                                        <li>Communications you send us, for example a customer support inquiry</li>
                                        <li>Device information, including your device, browser, network connection and IP address</li>
                                        <li>Usage information about how and when you interact with the Services</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="privacy_2">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">2. Personal information sources</h2>
                                <p class="wow fadeInUp">We may collect personal information:</p>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>Directly from you, when you create an account, use the Services, or communicate with us</li>
                                    <li>Automatically through the Services, including through cookies and similar technologies</li>
                                    <li>From our service providers, when they collect or process information on our behalf</li>
                                    <li>From our partners or other third parties</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="privacy_3">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">3. How we use your information</h2>
                                <p class="wow fadeInUp">Depending on how you interact with us, we may use your personal information to:</p>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>Provide, tailor and improve the Services &mdash; process payments, fulfil orders, manage your account, arrange shipping, facilitate returns and exchanges, and recommend products</li>
                                    <li>Send marketing, advertising and promotional communications by email, text message or post, and show you relevant advertising</li>
                                    <li>Authenticate your account, provide a secure payment experience, and detect or prevent fraudulent or malicious activity</li>
                                    <li>Provide you with customer support and maintain our business relationship with you</li>
                                    <li>Comply with applicable law or respond to valid legal process</li>
                                    <li>Send you text messages, if you have opted in to receive them</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="privacy_4">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">4. How we disclose information</h2>
                                <p class="wow fadeInUp">In certain circumstances, we may disclose your personal information to third parties for legitimate purposes, including:</p>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>With Shopify, vendors and other third parties who perform services on our behalf, such as payment processing, data analytics, customer support, cloud storage, and fulfilment and shipping</li>
                                    <li>With business and marketing partners to provide marketing services and advertise to you</li>
                                    <li>When you direct or consent to our disclosure to a third party</li>
                                    <li>With our affiliates or otherwise within our corporate group</li>
                                    <li>In connection with a business transaction, to comply with legal obligations, or to protect or defend the Services and our rights</li>
                                </ul>
                                <p>Depending on where you reside, you may have a right to direct us not to share your information to show you targeted advertisements based on your activity across different merchants and websites.</p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="privacy_5">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">5. Relationship with Shopify</h2>
                                <p class="wow fadeInUp">The Services are hosted by Shopify, which collects and processes personal information about your access to and use of the Services in order to provide and improve them for you. Information you submit to the Services will be transmitted to and shared with Shopify, as well as third parties that may be located in other countries than where you reside. To learn more about how Shopify uses your personal information, you can visit Shopify's own Consumer Privacy Policy.</p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="privacy_6">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">6. Third-party websites</h2>
                                <p class="wow fadeInUp">The Services may provide links to websites or other online platforms operated by third parties. If you follow such links, you should review their own privacy and security policies. We do not guarantee and are not responsible for the privacy or security of third-party sites, and our inclusion of a link does not imply any endorsement of its content.</p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="privacy_7">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">7. Children's data</h2>
                                <p class="wow fadeInUp">The Services are not intended to be used by children, and we do not knowingly collect personal information about children under the age of majority in your jurisdiction. If you are the parent or guardian of a child who has provided us with their personal information, you may contact us to request that it be deleted.</p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="privacy_8">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">8. Security and retention</h2>
                                <p class="wow fadeInUp">No security measures are perfect or impenetrable, and we cannot guarantee "perfect security"; any information you send to us may not be secure while in transit, so we recommend you do not use unsecure channels to communicate sensitive information. How long we retain your personal information depends on factors such as whether we need it to maintain your account, provide the Services, comply with legal obligations, or resolve disputes.</p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="privacy_9">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">9. Your rights and choices</h2>
                                <p class="wow fadeInUp">Depending on where you live, you may have some or all of the following rights, although they are not absolute and may apply only in certain circumstances:</p>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li><b>Right to access / know</b> &mdash; request access to personal information we hold about you</li>
                                    <li><b>Right to delete</b> &mdash; request that we delete personal information we maintain about you</li>
                                    <li><b>Right to correct</b> &mdash; request that we correct inaccurate personal information</li>
                                    <li><b>Right of portability</b> &mdash; receive a copy of your personal information, in certain circumstances</li>
                                    <li><b>Managing communication preferences</b> &mdash; unsubscribe from promotional emails at any time</li>
                                </ul>
                                <p>If you reside in the UK or European Economic Area, you may also have the right to object to or restrict our processing of your personal information, and the right to withdraw consent where we rely on it. You may exercise any of these rights by contacting us using the details below.</p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="privacy_10">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">10. Complaints</h2>
                                <p class="wow fadeInUp">If you have complaints about how we process your personal information, please contact us using the details below. Depending on where you live, you may have the right to appeal our decision, or to lodge your complaint with your local data protection authority.</p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="privacy_11">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">11. International transfers</h2>
                                <p class="wow fadeInUp">We may transfer, store and process your personal information outside the country you live in. If we transfer your personal information out of the European Economic Area or the United Kingdom, we rely on recognised transfer mechanisms such as the European Commission's Standard Contractual Clauses, or equivalent contracts issued by the relevant UK authority, unless the destination country has been determined to provide an adequate level of protection.</p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="privacy_12">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">12. Changes to this policy</h2>
                                <p class="wow fadeInUp">We may update this Privacy Policy from time to time, including to reflect changes to our practices or for other operational, legal, or regulatory reasons. We will post the revised Privacy Policy on this website and update the "Last updated" date.</p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="privacy_13">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">13. Contact us</h2>
                                <p class="wow fadeInUp">Should you have any questions about our privacy practices or this Privacy Policy, or wish to exercise any of the rights available to you, please contact us:</p>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul class="contact-list-box">
                                    <li><b>Phone:</b> <a href="tel:<?= htmlspecialchars(\App\Models\Setting::get('contact_phone_tel', '+447466548996')) ?>"> <?= htmlspecialchars(\App\Models\Setting::get('contact_phone_display', '07466 548996')) ?></a></li>
                                    <li><b>E-mail:</b> <a href="mailto:<?= htmlspecialchars($legalEmail) ?>"><?= htmlspecialchars($legalEmail) ?></a></li>
                                    <li><b>Address:</b> <?= htmlspecialchars(\App\Models\Setting::get('contact_address', '7 Dove Road, SG1 3YJ, United Kingdom')) ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Privacy Policy Entry End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Privacy Policy End -->
