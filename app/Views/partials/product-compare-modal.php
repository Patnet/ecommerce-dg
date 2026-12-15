<div class="modal fade language-modal product-compare-modal" id="productCompare" tabindex="-1" aria-labelledby="productCompareTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form method="get" action="<?= \App\Core\Lang::url('/comparer') ?>" class="modal-content product-compare-form">
            <div class="modal-header">
                <div class="product-compare-heading">
                    <h2 class="modal-title" id="productCompareTitle"><?= htmlspecialchars(\App\Core\Lang::t($compareModalTitle)) ?></h2>
                    <p data-compare-anchor-name><?= htmlspecialchars($compareAnchor['name']) ?></p>
                </div>
                <button class="language-close" type="button" data-bs-dismiss="modal" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('shop.login_close')) ?>">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
            <div class="modal-body product-compare-body">
                <input type="hidden" name="article" data-compare-anchor value="<?= htmlspecialchars($compareAnchor['slug']) ?>">
                <label class="form-label fw-semibold" for="compare-search"><?= htmlspecialchars(\App\Core\Lang::t('compare.choose')) ?></label>
                <input class="form-control mb-3" type="search" id="compare-search" autocomplete="off"
                       placeholder="<?= htmlspecialchars(\App\Core\Lang::t('compare.search')) ?>">
                <div class="product-compare-choices">
                    <?php foreach ($comparisonChoices as $choice): ?>
                        <label class="product-compare-choice">
                            <input name="avec" type="radio" value="<?= htmlspecialchars($choice['slug']) ?>" required>
                            <img src="<?= htmlspecialchars($choice['image'] ?? '/assets/images/product-image-1.jpg') ?>" alt="" width="48" height="48" loading="lazy">
                            <span>
                                <span class="compare-choice-name"><?= htmlspecialchars($choice['name']) ?></span>
                                <small>£<?= number_format(($choice['sale_price_cents'] ?? $choice['price_cents']) / 100, 2) ?></small>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <p class="product-compare-empty mb-0" role="status" hidden><?= htmlspecialchars(\App\Core\Lang::t('compare.no_match')) ?></p>
            </div>
            <div class="product-compare-footer">
                <button type="submit" class="btn-default w-100"><?= htmlspecialchars(\App\Core\Lang::t('product.compare_tooltip')) ?></button>
            </div>
        </form>
    </div>
</div>
<script src="/assets/js/product-compare.js?v=replace" defer></script>
