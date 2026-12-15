<?php

use App\Core\Csrf;
use App\Core\Lang;

$register = ($register ?? false) || !empty($registerError);
$destination = $returnTo ?? Lang::url('/compte');
$action = $register ? '/compte/inscription' : '/compte/connexion';
$alternate = $register ? '/compte/connexion' : '/compte/inscription';
$title = Lang::t($register ? 'shop.login_register' : 'shop.login_title');
$error = $register ? ($registerError ?? null) : ($loginError ?? null);
$flash = \App\Core\Flash::consume();
?>
<main class="customer-auth">
    <div class="customer-auth-wrap">
        <a class="customer-auth-brand" href="<?= Lang::url('/') ?>">
            <img src="/assets/images/logo-dg.png?v=2" width="400" height="164" alt="The Grace Collections by D&amp;G">
        </a>
        <section class="customer-auth-card" aria-labelledby="customer-auth-title">
            <h1 id="customer-auth-title"><?= htmlspecialchars($title) ?></h1>
            <?php if ($flash !== null): ?>
                <p data-site-toast class="alert <?= $flash['type'] === 'error' ? 'alert-danger' : 'alert-success' ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>"><?= htmlspecialchars($flash['message']) ?></p>
            <?php endif; ?>
            <?php if ($error): ?>
                <p data-site-toast class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form method="post" action="<?= Lang::url($action) ?>" class="customer-auth-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
                <input type="hidden" name="return_to" value="<?= htmlspecialchars($destination) ?>">
                <?php if ($register): ?>
                    <div class="customer-auth-names">
                        <div>
                            <label for="customer-first-name"><?= htmlspecialchars(Lang::t('account.first_name_label')) ?></label>
                            <input id="customer-first-name" class="form-control" name="first_name" autocomplete="given-name" placeholder="<?= htmlspecialchars(Lang::t('auth.first_placeholder')) ?>" maxlength="100" required>
                        </div>
                        <div>
                            <label for="customer-last-name"><?= htmlspecialchars(Lang::t('account.last_name_label')) ?></label>
                            <input id="customer-last-name" class="form-control" name="last_name" autocomplete="family-name" placeholder="<?= htmlspecialchars(Lang::t('auth.last_placeholder')) ?>" maxlength="100" required>
                        </div>
                    </div>
                <?php endif; ?>
                <div>
                    <label for="customer-email"><?= htmlspecialchars(Lang::t('account.email_address')) ?></label>
                    <span class="dg-email-field"><i class="fa-solid fa-envelope" aria-hidden="true"></i><input id="customer-email" class="form-control" name="email" type="email" autocomplete="username" placeholder="<?= htmlspecialchars(Lang::t('auth.email_placeholder')) ?>" maxlength="190" required></span>
                </div>
                <div>
                    <label for="customer-password"><?= htmlspecialchars(Lang::t('shop.login_password')) ?></label>
                    <div class="customer-auth-password">
                        <input id="customer-password" class="form-control" name="password" type="password" autocomplete="<?= $register ? 'new-password' : 'current-password' ?>" placeholder="••••••••" required>
                        <button type="button" class="customer-auth-password-toggle" data-control-tooltip hidden
                                aria-controls="customer-password" aria-label="<?= htmlspecialchars(Lang::t('auth.show_password')) ?>"
                                data-hide-label="<?= htmlspecialchars(Lang::t('auth.hide_password')) ?>">
                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <?php if ($register): ?>
                    <a class="customer-auth-text-link" href="<?= Lang::url('/confidentialite') ?>"><?= htmlspecialchars(Lang::t('nav.privacy')) ?></a>
                <?php else: ?>
                    <a class="customer-auth-text-link" href="<?= Lang::url('/compte/mot-de-passe-oublie') ?>"><?= htmlspecialchars(Lang::t('auth.forgot_link')) ?></a>
                <?php endif; ?>
                <button type="submit" class="customer-auth-submit"><?= htmlspecialchars($title) ?></button>
            </form>
            <div class="customer-auth-switch">
                <a href="<?= htmlspecialchars(Lang::url($alternate) . '?' . http_build_query(['return_to' => $destination])) ?>"><?= htmlspecialchars(Lang::t($register ? 'shop.login_title' : 'shop.login_register')) ?></a>
            </div>
        </section>
    </div>
</main>
