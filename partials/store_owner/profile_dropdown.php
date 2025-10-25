                    <?php require_once __DIR__ . "/../../config/base.php"; ?>

                    <?php
                    $user = $_SESSION['user'];
                    ?>

                    <div class="account-wrap">
                        <div class="account-item clearfix js-item-menu">
                            <div class="content">
                                <a class="js-acc-btn" href="#">
                                    <?= !empty($user['name']) ?  htmlspecialchars($user['name']) : 'Store Owner'; ?>
                                </a>
                            </div>
                            <div class="account-dropdown js-dropdown">
                                <div class="info clearfix">
                                    <div class="content">
                                        <h5 class="name">
                                            <a href="#">
                                                <?= !empty($user['name']) ?  htmlspecialchars($user['name']) : 'Store Owner'; ?>
                                            </a>
                                        </h5>
                                        <span class="email">
                                            <?= !empty($user['email']) ?  htmlspecialchars($user['email']) : 'No email provided'; ?>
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

                                    <form action="<?= BASE_URL . '/controllers/web/AuthController.php' ?>" method="POST" onsubmit="event.preventDefault(); this.submit();">
                                        <input type="hidden" name="action" value="logout">
                                        <a href="#"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                            <i class="zmdi zmdi-power"></i> Logout
                                        </a>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>