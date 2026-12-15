<?php

use App\Core\Lang;
use App\Models\EditorialContent;
?>
    <section class="home-store-section home-help" aria-labelledby="home-help-title">
        <div class="container home-help-layout">
            <div>
                <h2 id="home-help-title"><?= htmlspecialchars(\App\Models\EditorialContent::text('home.help_title')) ?></h2>
                <p><?= htmlspecialchars(\App\Models\EditorialContent::text('home.help_copy')) ?></p>
                <a class="btn-default btn-accent" href="<?= Lang::url('/faq') ?>"><?= htmlspecialchars(\App\Models\EditorialContent::text('home.help_cta')) ?></a>
            </div>
            <div class="home-help-list">
                <?php foreach ([10, 12, 14] as $question): ?>
                    <details>
                        <summary><?= htmlspecialchars(\App\Models\EditorialContent::text('faq.q' . $question)) ?></summary>
                        <p><?= htmlspecialchars($question === 14
                            ? sprintf(EditorialContent::text('faq.a14'), (int) \App\Models\Setting::get('return_policy_days', '14'))
                            : \App\Models\EditorialContent::text('faq.a' . $question)) ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
