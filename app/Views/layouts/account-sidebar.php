                <!-- Page Single Sidebar Start -->
                <div class="page-single-sidebar">
                    <!-- My Account Sidebar Item Start -->
                    <div class="my-account-sidebar-item wow fadeInUp">
                        <ul>
                            <li><a href="/compte"><img src="/assets/images/icon-dashboard-primary.svg" alt="">Dashboard</a></li>
                            <li><a href="/compte/commandes"><img src="/assets/images/icon-cart-primary.svg" alt="">Orders</a></li>
                            <li><a href="/compte/telechargements"><img src="/assets/images/icon-downloads-primary.svg" alt="">Downloads</a></li>
                            <li><a href="/compte/adresses"><img src="/assets/images/icon-location-primary.svg" alt="">Addresses</a></li>
                            <li><a href="/compte/details"><img src="/assets/images/icon-user-primary.svg" alt="">Account details</a></li>
                            <li><a href="/compte/liste-envies"><img src="/assets/images/icon-wishlist-primary.svg" alt="">Wishlist</a></li>
                            <li>
                                <form method="post" action="<?= \App\Core\Lang::url('/compte/deconnexion') ?>" class="account-sidebar-logout-form">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                    <button type="submit"><img src="/assets/images/icon-logout-primary.svg" alt=""><?= htmlspecialchars(\App\Core\Lang::t('nav.logout')) ?></button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    <!-- My Account Sidebar Item End -->
                </div>
                <!-- Page Single Sidebar End -->
