<?php require_once __DIR__ . "/../../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../../config/Session.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/SettingsController.php"; ?>

<?php include_once __DIR__ . "/../../../partials/store_owner/header.php"; ?>

<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">

            <div class="row m-t-25">

                <!-- Flash Messages -->

                <div class="row m-t-25">
                    <div class="col-md-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title">
                                    <h3 class="text-center title-2">Change Password</h3>
                                </div>
                                <hr>

                                <form action="<?= BASE_URL . '/controllers/store_owner/SettingsController.php'; ?>" method="POST">

                                    <input type="hidden" name="action" id="action" value="change_password">

                                    <div class="mb-3">
                                        <label for="old_password" class="control-label mb-1">
                                            Old Password <span class="text-danger">*</span>
                                        </label>
                                        <input id="old_password" name="old_password" type="text" class="form-control" placeholder="Enter the old password">

                                        <!-- Old Password Error -->

                                    </div>

                                    <div class="mb-3">
                                        <label for="new_password" class="control-label mb-1">
                                            New Password <span class="text-danger">*</span>
                                        </label>
                                        <input id="new_password" name="new_password" type="text" class="form-control" placeholder="Enter the new password">

                                        <!-- New Password Error -->

                                    </div>

                                    <div class="mb-3">
                                        <label for="confirm_password" class="control-label mb-1">
                                            Confirm New Password <span class="text-danger">*</span>
                                        </label>
                                        <input id="confirm_password" name="confirm_password" type="text" class="form-control" placeholder="Re-enter the new password">

                                        <!-- Confirm New Password Error -->
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-lg btn-success">
                                            Update Password
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- END MAIN CONTENT-->

<?php include_once __DIR__ . "/../../../partials/store_owner/footer.php"; ?>