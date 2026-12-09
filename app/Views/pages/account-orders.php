    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Orders</h1>
                        <nav class="wow fadeInUp" >
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item"><a href="/compte">My account</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Orders</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Account Order Start -->
    <div class="page-account-order">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
<?php require __DIR__ . '/../layouts/account-sidebar.php'; ?>
                </div>

                <div class="col-lg-8">
                    <!-- Account Order Detail Box Start -->
                    <div class="account-order-detail-box">
                        <!-- Account Order Table Box Start -->
                        <div class="account-order-table-box wow fadeInUp" data-wow-delay="0.2s">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="account-order-table-no">#236</td>
                                        <td>Jan 15, 2026</td>
                                        <td>On hold</td>
                                        <td>1 items</td>
                                        <td>$20.99</td>
                                        <td><a href="/compte/commandes/236" class="btn-default btn-accent">View</a></td>
                                    </tr>
                                    <tr>
                                        <td class="account-order-table-no">#237</td>
                                        <td>Feb 22, 2026</td>
                                        <td>On hold</td>
                                        <td>2 items</td>
                                        <td>$51.98</td>
                                        <td><a href="/compte/commandes/237" class="btn-default btn-accent">View</a></td>
                                    </tr>
                                    <tr>
                                        <td class="account-order-table-no">#238</td>
                                        <td>March 17, 2026</td>
                                        <td>On hold</td>
                                        <td>4 items</td>
                                        <td>$64.56</td>
                                        <td><a href="/compte/commandes/238" class="btn-default btn-accent">View</a></td>
                                    </tr>
                                    <tr>
                                        <td class="account-order-table-no">#239</td>
                                        <td>April 13, 2026</td>
                                        <td>On hold</td>
                                        <td>1 items</td>
                                        <td>$18.99</td>
                                        <td><a href="/compte/commandes/239" class="btn-default btn-accent">View</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- Account Order Table Box End -->

                        <!-- Account Order Button Start -->
                        <div class="account-order-button wow fadeInUp" data-wow-delay="0.4s">
                            <a href="/boutique" class="btn-default">Back to Shop</a>
                        </div>
                        <!-- Account Order Button End -->
                    </div>
                    <!-- Account Order Detail Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Account Order End -->
