    <header class="compact-page-heading">
        <div class="container">
            <h1><?= htmlspecialchars(\App\Core\Lang::t('account.details_title')) ?></h1>
            <p><?= htmlspecialchars(\App\Core\Lang::t('account.details_intro')) ?></p>
        </div>
    </header>

    <!-- Page Account Details Start -->
    <div class="page-account-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
<?php require __DIR__ . '/../layouts/account-sidebar.php'; ?>
                </div>

                <div class="col-lg-8 account-content">
                    <!-- Account Details Content Box Start -->
                    <div class="account-details-content-box">
                        <section class="account-avatar-panel" id="profile-avatar" aria-labelledby="profile-avatar-title">
                            <h2 id="profile-avatar-title"><?= htmlspecialchars(\App\Core\Lang::t('account.avatar_title')) ?></h2>
                            <form method="post" enctype="multipart/form-data" action="<?= \App\Core\Lang::url('/compte/details/avatar') ?>" class="account-avatar-form">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                <?= \App\Core\View::render('partials/customer-avatar', [
                                    'avatarToken' => $avatarToken ?? null,
                                    'avatarName' => $accountUser['display_name'] ?: trim($accountUser['first_name'] . ' ' . $accountUser['last_name']),
                                ]) ?>
                                <div class="account-avatar-field">
                                    <label for="avatar-file"><?= htmlspecialchars(\App\Core\Lang::t('account.avatar_choose')) ?></label>
                                    <div class="account-avatar-controls">
                                        <input class="form-control" type="file" id="avatar-file" name="avatar" accept="image/jpeg,image/png,image/webp" aria-describedby="avatar-help" required>
                                        <button type="submit" class="btn-default"><?= htmlspecialchars(\App\Core\Lang::t('account.avatar_save')) ?></button>
                                    </div>
                                    <p id="avatar-help"><?= htmlspecialchars(\App\Core\Lang::t('account.avatar_help')) ?></p>
                                </div>
                            </form>
                        </section>
                        <form class="checkout-bill-address-form" id="addressForm" action="<?= \App\Core\Lang::url('/compte/details') ?>" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                            <!-- Account Details Content Item Start -->
                            <div class="account-details-content-item">
                                <!-- Checkout Bill Address Title Start -->
                                <div class="checkout-bill-address-title">
                                    <h2><?= htmlspecialchars(\App\Core\Lang::t('account.details_title')) ?></h2>
                                </div>
                                <!-- Checkout Bill Address Title End -->

                                <!-- Checkout Bill Address Form Start -->
                                <div class="checkout-bill-address-form">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="fname"><?= htmlspecialchars(\App\Core\Lang::t('account.first_name_label')) ?> *</label>
                                            <input placeholder="<?= htmlspecialchars(\App\Core\Lang::t('auth.first_placeholder')) ?>" type="text" name="fname" class="form-control" id="fname" autocomplete="given-name" maxlength="100" value="<?= htmlspecialchars($accountUser['first_name']) ?>" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="lname"><?= htmlspecialchars(\App\Core\Lang::t('account.last_name_label')) ?> *</label>
                                            <input placeholder="<?= htmlspecialchars(\App\Core\Lang::t('auth.last_placeholder')) ?>" type="text" name="lname" class="form-control" id="lname" autocomplete="family-name" maxlength="100" value="<?= htmlspecialchars($accountUser['last_name']) ?>" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-lg-12">
                                            <label for="dname"><?= htmlspecialchars(\App\Core\Lang::t('account.display_name')) ?> *</label>
                                            <input placeholder="<?= htmlspecialchars(\App\Core\Lang::t('account.display_name')) ?>" type="text" name="dname" class="form-control" id="dname" autocomplete="nickname" maxlength="100" value="<?= htmlspecialchars(($accountUser['display_name'] ?: trim($accountUser['first_name'] . ' ' . $accountUser['last_name']))) ?>" required>
                                            <div class="help-block with-errors"></div>
                                            <div class="checkout-form-checkbox different-address-note">
                                                <p><?= htmlspecialchars(\App\Core\Lang::t('account.display_name_help')) ?></p>
                                            </div>
                                        </div>

                                        <div class="form-group col-lg-12">
                                            <label for="email"><?= htmlspecialchars(\App\Core\Lang::t('account.email_address')) ?> *</label>
                                            <span class="dg-email-field"><i class="fa-solid fa-envelope" aria-hidden="true"></i><input placeholder="<?= htmlspecialchars(\App\Core\Lang::t('auth.email_placeholder')) ?>" type="email" name="email" class="form-control" id="email" autocomplete="email" maxlength="190" value="<?= htmlspecialchars($accountUser['email']) ?>" required></span>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Checkout Bill Address Form End -->
                            </div>
                            <!-- Account Details Content Item End -->

                            <!-- Account Details Content Item Start -->
                            <div class="account-details-content-item">
                                <!-- Checkout Bill Address Title Start -->
                                <div class="checkout-bill-address-title">
                                    <h2><?= htmlspecialchars(\App\Core\Lang::t('account.password_change')) ?></h2>
                                </div>
                                <!-- Checkout Bill Address Title End -->

                                <!-- Checkout Bill Address Form Start -->
                                <div class="checkout-bill-address-form">
                                    <div class="row">
                                        <div class="form-group col-lg-12">
                                            <label for="cpassword"><?= htmlspecialchars(\App\Core\Lang::t('account.current_password')) ?> · <?= htmlspecialchars(\App\Core\Lang::t('account.password_optional_help')) ?></label>
                                            <span class="customer-auth-password"><input placeholder="••••••••" type="password" name="cpassword" class="form-control" id="cpassword" autocomplete="current-password"><button type="button" class="customer-auth-password-toggle" hidden aria-controls="cpassword" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.show_password')) ?>" data-hide-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.hide_password')) ?>"><i class="fa-solid fa-eye" aria-hidden="true"></i></button></span>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-lg-12">
                                            <label for="npassword"><?= htmlspecialchars(\App\Core\Lang::t('account.new_password')) ?> · <?= htmlspecialchars(\App\Core\Lang::t('account.password_optional_help')) ?></label>
                                            <span class="customer-auth-password"><input placeholder="••••••••" type="password" name="npassword" class="form-control" id="npassword" autocomplete="new-password"><button type="button" class="customer-auth-password-toggle" hidden aria-controls="npassword" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.show_password')) ?>" data-hide-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.hide_password')) ?>"><i class="fa-solid fa-eye" aria-hidden="true"></i></button></span>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-lg-12">
                                            <label for="cnpassword"><?= htmlspecialchars(\App\Core\Lang::t('account.confirm_password')) ?></label>
                                            <span class="customer-auth-password"><input placeholder="••••••••" type="password" name="cnpassword" class="form-control" id="cnpassword" autocomplete="new-password"><button type="button" class="customer-auth-password-toggle" hidden aria-controls="cnpassword" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.show_password')) ?>" data-hide-label="<?= htmlspecialchars(\App\Core\Lang::t('auth.hide_password')) ?>"><i class="fa-solid fa-eye" aria-hidden="true"></i></button></span>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Checkout Bill Address Form End -->
                            </div>
                            <!-- Account Details Content Item End -->

                            <!-- Account Detail Form Button Start -->
                            <div class="checkout-login-btn">
                                <button type="submit" class="btn-default"><?= htmlspecialchars(\App\Core\Lang::t('account.save_changes')) ?></button>
                            </div>
                            <!-- Account Detail Form Button End -->
                        </form>
                    </div>
                    <!-- Account Details Content Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Account Details End -->
