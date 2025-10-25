<?php require_once __DIR__ . "/../../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../../config/Session.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/SalesController.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/ProductController.php"; ?>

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
                                    <h3 class="text-center title-2">Sell Product</h3>
                                </div>
                                <hr>

                                <form action="" method="POST">

                                    <input type="hidden" name="action" id="action" value="sales_charge">

                                    <div class="mb-3">
                                        <label for="product_id" class="control-label mb-1">
                                            Select Product <span class="text-danger">*</span>
                                        </label>
                                        <select name="product_id" id="product_id" class="form-control">
                                            <option value="">-- Select Product --</option>

                                        </select>

                                        <!-- Product Error Message -->

                                    </div>

                                    <div class="mb-3">
                                        <label for="sold_price" class="control-label mb-1">
                                            Selling Price <span class="text-danger">*</span>
                                        </label>
                                        <input id="sold_price" name="sold_price" type="text" class="form-control" placeholder="Enter the selling price">

                                        <!-- Selling Price Error Message -->

                                    </div>

                                    <div class="mb-3">
                                        <label for="quantity" class="control-label mb-1">
                                            Quantity <span class="text-danger">*</span>
                                        </label>
                                        <input id="quantity" name="quantity" type="number" class="form-control" placeholder="Enter quantity">

                                        <!-- Quantity Error Message -->
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-lg btn-success">
                                            Charge Sale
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