                    <?php require_once __DIR__ . "/../../config/base.php"; ?>

                    <?php
                    // Get Session User
                    ?>

                    <div class="account-wrap">
                        <div class="account-item clearfix js-item-menu">
                            <div class="content">
                                <a class="js-acc-btn" href="#">
                                    User Name
                                </a>
                            </div>
                            <div class="account-dropdown js-dropdown">
                                <div class="info clearfix">
                                    <div class="content">
                                        <h5 class="name">
                                            <a href="#">
                                                User Name
                                            </a>
                                        </h5>
                                        <span class="email">
                                            User Email
                                        </span>
                                    </div>
                                </div>
                                <div class="account-dropdown__body">
                                    <div class="account-dropdown__item">
                                        <a href="<?= BASE_URL . '/views/store_owner/settings/change_password.php' ?>">
                                            <i class="zmdi zmdi-settings"></i>Change Password</a>
                                    </div>
                                </div>
                                <div class="account-dropdown__footer">
                                    <form action="" method="POST">
                                        <input type="hidden" name="action" value="logout">
                                        <a href="#">
                                            <i class="zmdi zmdi-power"></i> Logout
                                        </a>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>