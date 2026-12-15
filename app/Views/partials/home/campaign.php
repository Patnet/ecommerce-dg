<?php

use App\Core\Lang;
use App\Core\View;
use App\Models\EditorialContent;
use App\Models\ProductImage;

?>
<?php if ($homeCampaign !== null): ?>
    <?php
    $firstCampaignProduct = $campaignProducts[0] ?? null;
    $offerImage = $campaignImage ?? ($firstCampaignProduct === null
        ? null
        : (ProductImage::forProduct((int) $firstCampaignProduct['id'])[0]['url'] ?? null));
    ?>
    <section class="home-store-section home-campaign-section" id="limited-offers" aria-labelledby="home-limited-title">
        <div class="container">
            <div class="section-title section-title-center">
                <span class="section-sub-title"><?= htmlspecialchars(EditorialContent::text('home.limited_offers')) ?></span>
                <h2 id="home-limited-title"><?= htmlspecialchars($campaignTitle) ?></h2>
            </div>
            <div class="home-campaign-layout<?= $campaignProducts === [] ? ' home-campaign-layout-single' : '' ?>">
                <div class="home-campaign-feature">
                    <?php if ($offerImage !== null): ?>
                        <img src="<?= htmlspecialchars($offerImage) ?>" alt="" loading="lazy" decoding="async">
                    <?php endif; ?>
                    <div class="home-campaign-feature-body">
                        <?php if ($heroDescription !== ''): ?><p><?= htmlspecialchars($heroDescription) ?></p><?php endif; ?>
                        <?php if ($endsAt !== null): ?>
                            <p><?= htmlspecialchars(sprintf(EditorialContent::text('home.offer_ends'), Lang::formatDate($endsAt->setTimezone(new DateTimeZone('Europe/London'))->format('Y-m-d H:i:s')))) ?></p>
                            <?= View::render('partials/campaign-countdown', ['clockEnd' => $endsAt]) ?>
                        <?php endif; ?>
                        <a class="btn-default btn-accent" href="<?= Lang::url('/boutique') ?>"><?= htmlspecialchars(EditorialContent::text('home.shop_now')) ?></a>
                    </div>
                </div>
                <?php if ($campaignProducts !== []): ?>
                    <?= View::render('partials/home-product-list', ['items' => $campaignProducts, 'promotionCards' => true]) ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
