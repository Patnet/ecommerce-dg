    <!-- Page My Account Start -->
    <div class="page-my-account">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
<?php require __DIR__ . '/../layouts/account-sidebar.php'; ?>
                </div>

                <div class="col-lg-8">
                    <!-- Account Dashboard Detail Box Start -->
                    <div class="account-dashboard-detail-box wow fadeInUp" data-wow-delay="0.2s">
                        <p class="account-dashboard-detail-title">Hello <b><?= htmlspecialchars($userName ?? 'Sophia Bennett') ?></b> ( not <?= htmlspecialchars($userName ?? 'Sophia Bennett') ?>? <a href="/compte/deconnexion">Log out</a>)</p>
                        <p>From your account dashboard you can view your <a href="/compte/commandes">recent orders</a>, manage your <a href="/compte/adresses">shipping and billing addresses</a>, and <a href="/compte/details">edit your password and account details.</a></p>
                    </div>
                    <!-- Account Dashboard Detail Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page My Account End -->
