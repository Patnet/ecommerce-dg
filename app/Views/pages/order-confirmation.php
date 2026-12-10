    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Commande reçue</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Commande reçue</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Order Receiveds Start -->
    <div class="page-order-received">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-lg-5">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar">
                        <!-- Order Received Sidebar Start -->
                        <div class="order-received-sidebar">
                            <!-- Order Received Sidebar Item Start -->
                            <div class="order-received-sidebar-item order-received-box wow fadeInUp">
                                <h2 class="order-sidebar-item-title">Commande reçue</h2>
                                <ul>
                                    <li>Numéro de commande<span><b>#<?= (int) $order['id'] ?></b></span></li>
                                    <li>Date de commande<span><?= htmlspecialchars(date('d/m/Y', strtotime($order['created_at']))) ?></span></li>
                                    <li>Mode de paiement:<span>Carte bancaire (Stripe)</span></li>
                                    <li>Total:<span>£<?= number_format($order['total_cents'] / 100, 2) ?></span></li>
                                </ul>
                            </div>
                            <!-- Order Received Sidebar Item End -->
                        </div>
                        <!-- Order Received Sidebar End -->
                    </div>
                    <!-- Page Single Sidebar End -->
                </div>

                <div class="col-xl-8 col-lg-7">
                    <!-- Order Received Content Box Start -->
                    <div class="order-received-content-box">
                        <!-- Order Received Title Box Start -->
                        <div class="order-received-title-box wow fadeInUp">
                            <h2>COMMANDE #<?= (int) $order['id'] ?></h2>
                            <p>Merci. Votre commande a bien été reçue.</p>
                        </div>
                        <!-- Order Received Title Box End -->

                        <!-- Order Received Content List Start -->
                        <div class="order-received-content-list wow fadeInUp" data-wow-delay="0.2s">
                            <ul>
                                <li class="order-received-content-list-title">Produit <span>Total</span></li>
                                <?php foreach ($items as $item): ?>
                                <li><?= htmlspecialchars($item['product_name']) ?> &times; <?= (int) $item['quantity'] ?><span>£<?= number_format($item['unit_price_cents'] * $item['quantity'] / 100, 2) ?></span></li>
                                <?php endforeach; ?>
                                <li>Total: <span>£<?= number_format($order['total_cents'] / 100, 2) ?></span></li>
                                <li>Statut: <span><?= htmlspecialchars($order['status']) ?></span></li>
                            </ul>
                        </div>
                        <!-- Order Received Content List End -->
                    </div>
                    <!-- Order Received Content Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Order Receiveds End -->
