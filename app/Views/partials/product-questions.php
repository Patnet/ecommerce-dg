<?php
use App\Core\Csrf;
use App\Core\Lang;

$questionText = static fn (string $key): string => htmlspecialchars(Lang::t('question.' . $key));
?>
<section id="questions-produit" class="container dg-product-questions" aria-labelledby="product-questions-heading">
    <h2 id="product-questions-heading"><?= $questionText('title') ?></h2>
    <?php foreach ($questions as $question): ?>
        <details>
            <summary><?= htmlspecialchars($question['question']) ?></summary>
            <p><?= nl2br(htmlspecialchars($question['answer'])) ?></p>
        </details>
    <?php endforeach; ?>
    <form method="post" action="<?= Lang::url('/produit/' . rawurlencode($product['slug']) . '/questions') ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
        <label for="product-question"><?= $questionText('label') ?></label>
        <textarea class="form-control" id="product-question" name="question" minlength="5" maxlength="1000" rows="3" placeholder="<?= $questionText('placeholder') ?>" aria-describedby="product-question-help" required></textarea>
        <p id="product-question-help"><?= $questionText('help') ?></p>
        <button type="submit" class="btn-default"><span><?= $questionText('ask') ?></span></button>
    </form>
</section>
