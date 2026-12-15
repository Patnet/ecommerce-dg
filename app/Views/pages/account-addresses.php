<?php

use App\Core\Csrf;
use App\Core\Lang;
use App\Models\Address;

$fieldAutocomplete = [
    'full_name' => 'name',
    'line1' => 'address-line1',
    'line2' => 'address-line2',
    'city' => 'address-level2',
    'postcode' => 'postal-code',
    'phone' => 'tel',
];
?>
<header class="compact-page-heading">
    <div class="container">
        <h1><?= htmlspecialchars(Lang::t('account.addresses_title')) ?></h1>
        <p><?= htmlspecialchars(Lang::t('account.addresses_intro')) ?></p>
    </div>
</header>

<main class="page-my-account-address">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <?php require __DIR__ . '/../layouts/account-sidebar.php'; ?>
            </div>
            <div class="col-lg-8 account-content">
                <div class="account-address-item-list">
                    <?php foreach (Address::KINDS as $kind): ?>
                        <?php $address = $addresses[$kind] ?? null; ?>
                        <section class="account-address-item account-address-card" id="address-<?= $kind ?>">
                            <div class="account-address-item-title">
                                <h2><?= htmlspecialchars(Lang::t('account.' . $kind . '_address')) ?></h2>
                            </div>
                            <div class="account-address-summary">
                                <?php if ($address === null): ?>
                                    <p><?= htmlspecialchars(Lang::t('account.address_empty')) ?></p>
                                <?php else: ?>
                                    <address>
                                        <?= htmlspecialchars($address['full_name']) ?><br>
                                        <?= htmlspecialchars($address['line1']) ?><br>
                                        <?php if ($address['line2'] !== null): ?>
                                            <?= htmlspecialchars($address['line2']) ?><br>
                                        <?php endif; ?>
                                        <?= htmlspecialchars($address['city'] . ' ' . $address['postcode']) ?><br>
                                        <?= htmlspecialchars(Lang::t('account.address_country')) ?>
                                        <?php if ($address['phone'] !== null): ?>
                                            <br><?= htmlspecialchars($address['phone']) ?>
                                        <?php endif; ?>
                                    </address>
                                <?php endif; ?>
                            </div>
                            <details>
                                <summary><?= htmlspecialchars(Lang::t('account.edit_' . $kind . '_address')) ?></summary>
                                <form method="post" class="checkout-bill-address-form account-address-edit" action="<?= Lang::url('/compte/adresses') ?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
                                    <input type="hidden" name="kind" value="<?= $kind ?>">
                                    <?php foreach (Address::FIELD_LIMITS as $field => $limit): ?>
                                        <div>
                                            <label for="<?= $kind . '-' . $field ?>"><?= htmlspecialchars(Lang::t('account.address_' . $field)) ?></label>
                                            <input id="<?= $kind . '-' . $field ?>" class="form-control" name="<?= $field ?>"
                                                   type="<?= $field === 'phone' ? 'tel' : 'text' ?>"
                                                   autocomplete="<?= $kind . ' ' . $fieldAutocomplete[$field] ?>"
                                                   placeholder="<?= htmlspecialchars(\App\Core\Lang::t('account.address_' . $field)) ?>" maxlength="<?= $limit ?>" value="<?= htmlspecialchars($address[$field] ?? ($field === 'full_name' ? trim($accountUser['first_name'] . ' ' . $accountUser['last_name']) : '')) ?>"
                                                   <?= in_array($field, Address::REQUIRED, true) ? 'required' : '' ?>>
                                        </div>
                                    <?php endforeach; ?>
                                    <p><?= htmlspecialchars(Lang::t('account.address_country')) ?></p>
                                    <button type="submit" class="btn-default btn-accent"><?= htmlspecialchars(Lang::t('account.save_changes')) ?></button>
                                </form>
                            </details>
                        </section>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</main>
