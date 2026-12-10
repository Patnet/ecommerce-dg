    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('error404.title')) ?></h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.home')) ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page">404</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Error Page Start -->
   <div class="error-page">
       <div class="container">
           <div class="row">
               <div class="col-lg-12">
                    <!-- Error Page Box Start -->
                    <div class="error-page-box">
                        <!-- Error Page Image Start -->
                        <div class="error-page-image wow fadeInUp">
                            <img src="/assets/images/404-error-image.png" alt="">
                        </div>
                        <!-- Error Page Image End -->
                        
                        <!-- Error Page Content Start -->
                        <div class="error-page-content">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('error404.heading')) ?></h2>
                                <p class="wow fadeInUp" data-wow-delay="0.2s"><?= htmlspecialchars(\App\Core\Lang::t('error404.text')) ?></p>
                            </div>
                            <div class="error-page-content-body">
                                <a class="btn-default wow fadeInUp" data-wow-delay="0.4s" href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('error404.back_home')) ?></a>
                            </div>
                        </div>
                        <!-- Error Page Content End -->
                    </div>
                    <!-- Error Page Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Error Page End -->
