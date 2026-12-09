    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Account Details</h1>
                        <nav class="wow fadeInUp" >
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item"><a href="/compte">My account</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Account Details</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Account Details Start -->
    <div class="page-account-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
<?php require __DIR__ . '/../layouts/account-sidebar.php'; ?>
                </div>

                <div class="col-lg-8">
                    <!-- Account Details Content Box Start -->
                    <div class="account-details-content-box">
                        <form class="checkout-bill-address-form" id="addressForm" action="#" method="POST">
                            <!-- Account Details Content Item Start -->
                            <div class="account-details-content-item wow fadeInUp">
                                <!-- Checkout Bill Address Title Start -->
                                <div class="checkout-bill-address-title">
                                    <h2>Account details</h2>
                                </div>
                                <!-- Checkout Bill Address Title End -->

                                <!-- Checkout Bill Address Form Start -->
                                <div class="checkout-bill-address-form">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>First Name *</label>
                                            <input type="text" name="fname" class="form-control" id="fname" placeholder="Enter first name" required="">
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Last Name *</label>
                                            <input type="text" name="lname" class="form-control" id="lname" placeholder="Enter last name" required="">
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-lg-12">
                                            <label>Display name *</label>
                                            <input type="text" name="dname" class="form-control" id="dname" placeholder="Enter Name" required="">
                                            <div class="help-block with-errors"></div>
                                            <div class="checkout-form-checkbox different-address-note">
                                                <p>This will be how your name will be displayed in the account section and in reviews</p>
                                            </div>
                                        </div>

                                        <div class="form-group col-lg-12">
                                            <label>Email address *</label>
                                            <input type="email" name="email" class="form-control" id="email" placeholder="Enter e-mail" required="">
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Checkout Bill Address Form End -->
                            </div>
                            <!-- Account Details Content Item End -->

                            <!-- Account Details Content Item Start -->
                            <div class="account-details-content-item wow fadeInUp" data-wow-delay="0.2s">
                                <!-- Checkout Bill Address Title Start -->
                                <div class="checkout-bill-address-title">
                                    <h2>Password change</h2>
                                </div>
                                <!-- Checkout Bill Address Title End -->

                                <!-- Checkout Bill Address Form Start -->
                                <div class="checkout-bill-address-form">
                                    <div class="row">
                                        <div class="form-group col-lg-12">
                                            <label>Current password (leave blank to leave unchanged)</label>
                                            <input type="password" name="cpassword" class="form-control" id="cpassword" placeholder="Enter current password" required="">
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-lg-12">
                                            <label>New password (leave blank to leave unchanged)</label>
                                            <input type="password" name="npassword" class="form-control" id="npassword" placeholder="Enter new password" required="">
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-lg-12">
                                            <label>Confirm new password</label>
                                            <input type="password" name="cnpassword" class="form-control" id="cnpassword" placeholder="Enter Confirm new password" required="">
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Checkout Bill Address Form End -->
                            </div>
                            <!-- Account Details Content Item End -->

                            <!-- Account Detail Form Button Start -->
                            <div class="checkout-login-btn">
                                <button type="submit" class="btn-default">Save Address</button>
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
