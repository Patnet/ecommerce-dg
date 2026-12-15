<?php

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Lang;

$resetPage = $resetPage ?? false;
$title = Lang::t($resetPage ? 'auth.reset_title' : 'auth.forgot_title');
$flash = Flash::consume();
?>
<?= \App\Core\View::render('partials/compact-breadcrumb-heading', [
    'headingTitle' => $title,
    'headingParents' => ['/compte/connexion' => Lang::t('shop.login_title')],
]) ?>

<main class="container checkout-content">
    <section class="checkout-summary customer-reset">
        <?php if ($flash !== null): ?>
            <p data-site-toast class="alert alert-danger" role="alert"><?= htmlspecialchars($flash['message']) ?></p>
        <?php endif; ?>
        <?php if ($requestSent ?? false): ?>
            <p data-site-toast role="status"><?= htmlspecialchars(Lang::t('auth.reset_request_sent')) ?></p>
        <?php elseif (!$resetPage): ?>
            <p><?= htmlspecialchars(Lang::t('auth.reset_request_intro')) ?></p>
            <form method="post" action="<?= Lang::url('/compte/mot-de-passe-oublie') ?>" class="customer-auth-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
                <div>
                    <label for="reset-email"><?= htmlspecialchars(Lang::t('account.email_address')) ?></label>
                    <span class="dg-email-field"><i class="fa-solid fa-envelope" aria-hidden="true"></i><input type="email" id="reset-email" name="email" class="form-control" autocomplete="email"
                           placeholder="<?= htmlspecialchars(Lang::t('auth.email_placeholder')) ?>" maxlength="190" required></span>
                </div>
                <button class="customer-auth-submit" type="submit"><?= htmlspecialchars(Lang::t('auth.reset_request_cta')) ?></button>
            </form>
        <?php elseif ($validReset): ?>
            <p><?= htmlspecialchars(Lang::t('auth.reset_password_hint')) ?></p>
            <form method="post" action="<?= Lang::url('/compte/reinitialiser') ?>" class="customer-auth-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
                <div>
                    <label for="reset-password"><?= htmlspecialchars(Lang::t('account.new_password')) ?></label>
                    <span class="customer-auth-password"><input placeholder="••••••••" type="password" id="reset-password" name="password" class="form-control" autocomplete="new-password" minlength="8" maxlength="72" required><button type="button" class="customer-auth-password-toggle" data-control-tooltip hidden aria-controls="reset-password" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.show_password')) ?>" data-hide-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.hide_password')) ?>"><i class="fa-solid fa-eye" aria-hidden="true"></i></button></span>
                </div>
                <div>
                    <label for="reset-confirmation"><?= htmlspecialchars(Lang::t('account.confirm_password')) ?></label>
                    <span class="customer-auth-password"><input placeholder="••••••••" type="password" id="reset-confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" minlength="8" maxlength="72" required><button type="button" class="customer-auth-password-toggle" data-control-tooltip hidden aria-controls="reset-confirmation" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.show_password')) ?>" data-hide-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.hide_password')) ?>"><i class="fa-solid fa-eye" aria-hidden="true"></i></button></span>
                </div>
                <button class="customer-auth-submit" type="submit"><?= htmlspecialchars(Lang::t('auth.reset_save')) ?></button>
            </form>
        <?php else: ?>
            <p><?= htmlspecialchars(Lang::t('auth.reset_invalid')) ?></p>
            <a class="btn-default btn-accent" href="<?= Lang::url('/compte/mot-de-passe-oublie') ?>"><?= htmlspecialchars(Lang::t('auth.reset_retry')) ?></a>
        <?php endif; ?>
    </section>
</main>
