<div class="modal fade language-modal shop-login-modal" id="shopLogin" tabindex="-1" aria-labelledby="shopLoginTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <img class="shop-login-logo" src="/assets/images/logo-dg.png?v=2" width="154" height="63"
                         alt="The Grace Collections by D&amp;G">
                    <h2 class="modal-title" id="shopLoginTitle" data-login-title="<?= htmlspecialchars(\App\Core\Lang::t('shop.login_title')) ?>" data-register-title="<?= htmlspecialchars(\App\Core\Lang::t('shop.login_register')) ?>"><?= htmlspecialchars(\App\Core\Lang::t('shop.login_title')) ?></h2>
                    <button class="language-close" type="button" data-bs-dismiss="modal" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('shop.login_close')) ?>">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="modal-body shop-auth-body">
                    <form class="shop-login-form" data-auth-panel="login" method="post" action="<?= \App\Core\Lang::url('/compte/connexion') ?>"
                          data-error="<?= htmlspecialchars(\App\Core\Lang::t('shop.login_error')) ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                        <p class="mb-3"><?= htmlspecialchars(\App\Core\Lang::t('shop.login_intro')) ?></p>
                        <div class="alert alert-danger" role="alert" hidden></div>
                        <div class="mb-3">
                            <label class="form-label" for="shopLoginEmail"><?= htmlspecialchars(\App\Core\Lang::t('account.email_address')) ?></label>
                            <span class="dg-email-field"><i class="fa-solid fa-envelope" aria-hidden="true"></i><input placeholder="<?= htmlspecialchars(\App\Core\Lang::t('auth.email_placeholder')) ?>" class="form-control" type="email" name="email" id="shopLoginEmail" autocomplete="username" required></span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="shopLoginPassword"><?= htmlspecialchars(\App\Core\Lang::t('shop.login_password')) ?></label>
                            <span class="customer-auth-password"><input placeholder="••••••••" class="form-control" type="password" name="password" id="shopLoginPassword" autocomplete="current-password" required><button type="button" class="customer-auth-password-toggle" hidden aria-controls="shopLoginPassword" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.show_password')) ?>" data-hide-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.hide_password')) ?>"><i class="fa-solid fa-eye" aria-hidden="true"></i></button></span>
                        </div>
                        <button class="btn-default w-100" type="submit"><?= htmlspecialchars(\App\Core\Lang::t('shop.login_title')) ?></button>
                        <hr class="shop-auth-divider">
                        <button class="shop-auth-switch" type="button" data-auth-switch="register"><?= htmlspecialchars(\App\Core\Lang::t('shop.login_register')) ?></button>
                    </form>
                    <form class="shop-login-form" data-auth-panel="register" method="post" action="<?= \App\Core\Lang::url('/compte/inscription') ?>"
                          data-error="<?= htmlspecialchars(\App\Core\Lang::t('shop.register_error')) ?>" hidden>
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                        <div class="alert alert-danger" role="alert" hidden></div>
                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label" for="shopRegisterFirst"><?= htmlspecialchars(\App\Core\Lang::t('account.first_name_label')) ?></label>
                                <input placeholder="<?= htmlspecialchars(\App\Core\Lang::t('auth.first_placeholder')) ?>" class="form-control" id="shopRegisterFirst" name="first_name" autocomplete="given-name" maxlength="100" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="shopRegisterLast"><?= htmlspecialchars(\App\Core\Lang::t('account.last_name_label')) ?></label>
                                <input placeholder="<?= htmlspecialchars(\App\Core\Lang::t('auth.last_placeholder')) ?>" class="form-control" id="shopRegisterLast" name="last_name" autocomplete="family-name" maxlength="100" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="shopRegisterEmail"><?= htmlspecialchars(\App\Core\Lang::t('account.email_address')) ?></label>
                            <span class="dg-email-field"><i class="fa-solid fa-envelope" aria-hidden="true"></i><input placeholder="<?= htmlspecialchars(\App\Core\Lang::t('auth.email_placeholder')) ?>" class="form-control" type="email" id="shopRegisterEmail" name="email" autocomplete="username" maxlength="190" required></span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="shopRegisterPassword"><?= htmlspecialchars(\App\Core\Lang::t('shop.login_password')) ?></label>
                            <span class="customer-auth-password"><input placeholder="••••••••" class="form-control" type="password" id="shopRegisterPassword" name="password" autocomplete="new-password" required><button type="button" class="customer-auth-password-toggle" hidden aria-controls="shopRegisterPassword" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.show_password')) ?>" data-hide-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.hide_password')) ?>"><i class="fa-solid fa-eye" aria-hidden="true"></i></button></span>
                        </div>
                        <p class="small"><a class="text-decoration-underline" href="<?= \App\Core\Lang::url('/confidentialite') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.privacy')) ?></a></p>
                        <button class="btn-default w-100" type="submit"><?= htmlspecialchars(\App\Core\Lang::t('shop.login_register')) ?></button>
                        <hr class="shop-auth-divider">
                        <button class="shop-auth-switch" type="button" data-auth-switch="login"><?= htmlspecialchars(\App\Core\Lang::t('shop.login_title')) ?></button>
                    </form>
                </div>

            </div>
        </div>
    </div>
<script src="/assets/js/shop-auth.js?v=cta-pending" defer></script>
