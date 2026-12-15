<?php
$clockLabels = $clockLabels ?? [];
?>
<div class="<?= htmlspecialchars($clockClass ?? 'countdown home-campaign-countdown') ?>"
     data-campaign-deadline="<?= htmlspecialchars($clockEnd->format(DATE_ATOM)) ?>" aria-hidden="true">
    <?php foreach (['days', 'hours', 'minutes', 'seconds'] as $unit): ?>
        <div class="counter-box">
            <span data-countdown-unit="<?= $unit ?>">00</span>
            <p><?= htmlspecialchars($clockLabels[$unit] ?? \App\Models\EditorialContent::text('home.countdown_' . $unit)) ?></p>
        </div>
    <?php endforeach; ?>
</div>
