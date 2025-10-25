<?php require_once __DIR__ . "/../../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../../config/Session.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/ProductCategoryController.php"; ?>

<?php include_once __DIR__ . "/../../../partials/store_owner/header.php"; ?>

<?php
// code
?>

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
                                    <h3 class="text-center title-2">Update Product Category</h3>
                                </div>
                                <hr>

                                <form action="" method="POST">

                                    <input type="hidden" name="action" id="action" value="update_product_category">
                                    <input type="hidden" name="id" id="id" value="">

                                    <div class="mb-3">
                                        <label for="name" class="control-label mb-1">
                                            Category Name <span class="text-danger">*</span>
                                        </label>
                                        <input id="name" name="name" type="text" class="form-control" placeholder="Enter the category name" value="">

                                        <!-- Category Name Error -->

                                    </div>

                                    <div class="mb-3">
                                        <label for="name" class="control-label mb-1">
                                            Status<span class="text-danger">*</span>
                                        </label>

                                        <select name="status" id="status" class="form-control">
                                            <option value="Active">Active</option>
                                            <option value="Inactive">Inactive</option>
                                        </select>

                                        <!-- Status Error -->
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-lg btn-success">
                                            Update Category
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