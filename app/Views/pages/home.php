<?php

use App\Core\Auth;
use App\Core\Lang;
use App\Core\View;
use App\Models\EditorialContent;
use App\Models\ProductImage;
use App\Models\Wishlist;

$language = Lang::current();
$campaignTitle = $homeCampaign['title_' . $language] ?? null;
$heroDescription = $homeCampaign === null
    ? EditorialContent::text('home.hero_description')
    : trim((string) $homeCampaign['description_' . $language]);
$campaignButton = trim((string) ($homeCampaign['button_' . $language] ?? ''));
$heroButton = $homeCampaign === null
    ? EditorialContent::text('home.shop_now')
    : ($campaignButton === '' ? \App\Models\EditorialContent::text('home.view_offers') : $campaignButton);
$campaignImage = $homeCampaign['image_url'] ?? null;
if ($campaignImage !== null && !preg_match('~\A/assets/images/(?:[A-Za-z0-9_-]+/)*[A-Za-z0-9_.-]+\.(?:avif|webp|jpe?g|png)\z~i', $campaignImage)) {
    $campaignImage = null;
}
$endsAt = isset($homeCampaign['ends_at']) ? new DateTimeImmutable($homeCampaign['ends_at'], new DateTimeZone('UTC')) : null;
?>
<main>
    <!-- Hero Section Start -->
    <div class="hero dark-section<?= $homeCampaign === null ? ' home-hero-editorial' : ($campaignImage === null ? ' parallaxie' : ' home-hero-campaign') ?>">
        <?php if ($homeCampaign === null): ?>
            <img class="home-editorial-image" src="<?= htmlspecialchars(\App\Models\Setting::get('home_banner_image', '/assets/images/home-banner-dg.webp')) ?>" alt="" fetchpriority="high">
        <?php elseif ($campaignImage !== null): ?>
            <img class="home-campaign-image" src="<?= htmlspecialchars($campaignImage) ?>" alt="" fetchpriority="high">
        <?php endif; ?>
        <div class="container">
            <div class="row">
                <div class="col-xl-7 col-md-9">
                    <!-- Hero Content Start -->
                    <div class="hero-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <span class="section-sub-title wow fadeInUp"><?= htmlspecialchars(EditorialContent::text('home.hero_subtitle')) ?></span>
                            <h1 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars($campaignTitle ?? EditorialContent::text('home.hero_tagline_1')) ?></h1>
                            <?php if ($heroDescription !== ''): ?>
                                <p class="wow fadeInUp" data-wow-delay="0.2s"><?= htmlspecialchars($heroDescription) ?></p>
                            <?php endif; ?>
                        </div>
                        <!-- Section Title End -->

                        <!-- Hero Content Button Start -->
                        <div class="hero-content-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="<?= $homeCampaign === null ? Lang::url('/boutique') : '#limited-offers' ?>" class="btn-default btn-highlighted"><?= htmlspecialchars($heroButton) ?></a>
                        </div>
                        <!-- Hero Content Button End -->
                    </div>
                    <!-- Hero Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Section End -->

    <?php foreach ($homeBlockOrder as $block): ?>
        <?php require __DIR__ . '/../partials/home/' . $block . '.php'; ?>
    <?php endforeach; ?>
</main>
<?php if ($featuredProducts !== [] && $shopGuest): ?>
    <?php require __DIR__ . '/../partials/shop-auth-modal.php'; ?>
<?php endif; ?>
<?php require __DIR__ . '/../partials/newsletter-dialog.php'; ?>
