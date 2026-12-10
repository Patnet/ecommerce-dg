    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Login & Sign Up</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Login & Sign Up</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

  <!-- Pgae Login Section Start -->
    <div class="page-login">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <!-- Login Content Box Start -->
                    <div class="login-content-box">
                        <!-- Login Content Form Item Start -->
                        <div class="login-content-form-item">
                            <form id="LoginForm" action="/compte/connexion" method="POST" data-toggle="validator">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo ?? '/compte') ?>">
                                <!-- Login Form Content Start -->
                                <div class="login-form-content">
                                    <!-- Section Title Start -->
                                    <div class="section-title">
                                        <h2 class="text-anime-style-3" data-cursor="-opaque">Login your account</h2>
                                        <p class="wow fadeInUp">Access your account to explore our latest collections, track your orders shopping experience. Enter your detail below to continue your journey with us.</p>
                                    </div>
                                    <!-- Section Title End -->

                                    <?php if (!empty($loginError)): ?>
                                    <div class="alert alert-danger"><?= htmlspecialchars($loginError) ?></div>
                                    <?php endif; ?>

                                    <!-- Checkout Login Form Start -->
                                    <div class="checkout-login-form wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="form-group">
                                            <label>Email address *</label>
                                            <input type="email" name="email" class="form-control" id="name" placeholder="Enter your e-mail" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group">
                                            <label>Password *</label>
                                            <input type="password" name="password" class="form-control" id="loginpassword" placeholder="Enter password" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
    
                                        <!-- Checkout Login Form Footer Start -->
                                        <div class="checkout-login-form-footer">
                                            <div class="checkout-login-btn">
                                                <button type="submit" class="btn-default btn-accent">Login</button>
                                            </div>
                                            <div class="checkout-form-checkbox">
                                                <input type="checkbox" id="remember" name="#">
                                                <label for="remember">Remember Me</label>
                                            </div>
                                        </div>
                                        <!-- Checkout Login Form Footer End -->
    
                                        <!-- Login Content Form Button Start -->
                                        <div class="login-content-form-btn">
                                            <a href="/compte/mot-de-passe-oublie">Forgot your password?</a>
                                        </div>
                                        <!-- Login Content Form Button End -->
                                    </div>
                                    <!-- Checkout Login Form End -->
                                </div>
                                <!-- Login Form Content End -->
                            </form>
                        </div>
                        <!-- Login Content Form Item End -->
                        
                        <!-- Login Content Form Item Start -->
                        <div class="login-content-form-item">
                            <form id="SignupForm" action="/compte/inscription" method="POST" data-toggle="validator">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo ?? '/compte') ?>">
                                <!-- Login Form Content Start -->
                                <div class="login-form-content">
                                    <!-- Section Title Start -->
                                    <div class="section-title">
                                        <h2 class="text-anime-style-3" data-cursor="-opaque">Sign up your account</h2>
                                        <p class="wow fadeInUp">Sign up to explore our exclusive watch collections, track your orders  experience. Create your account in just a few steps and stay updated.</p>
                                    </div>
                                    <!-- Section Title End -->

                                    <?php if (!empty($registerError)): ?>
                                    <div class="alert alert-danger"><?= htmlspecialchars($registerError) ?></div>
                                    <?php endif; ?>

                                    <!-- Checkout Login Form Start -->
                                    <div class="checkout-login-form wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="form-group">
                                            <label>First Name *</label>
                                            <input type="text" name="first_name" class="form-control" id="fname" placeholder="Enter first name" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group">
                                            <label>Last Name *</label>
                                            <input type="text" name="last_name" class="form-control" id="lname" placeholder="Enter last name" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group">
                                            <label>Email address *</label>
                                            <input type="email" name="email" class="form-control" id="email" placeholder="Enter your e-mail" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group">
                                            <label>Password *</label>
                                            <input type="password" name="password" class="form-control" id="signuppassword" placeholder="Enter password" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
    
                                        <!-- Login Form Info Start -->
                                        <div class="login-form-info">
                                            <p>Your personal data will be used to support your experience throughout this access to your account & for other purposes described in our <a href="/confidentialite">privacy policy.</a></p>
                                        </div>
                                        <!-- Login Form Info End -->
    
                                        <!-- Checkout Login Button Start -->
                                        <div class="checkout-login-btn signup-form-btn">
                                            <button type="submit" class="btn-default btn-accent">Register</button>
                                        </div>
                                        <!-- Checkout Login Button End -->
                                    </div>
                                    <!-- Checkout Login Form End -->
                                </div>
                                <!-- Login Form Content End -->
                            </form>
                        </div>
                        <!-- Login Content Form Item End -->
                    </div>
                    <!-- Login Content Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Pgae Login Section End -->

