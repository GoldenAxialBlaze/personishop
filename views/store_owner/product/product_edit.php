<?php require_once __DIR__ . "/../../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../../config/Session.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/ProductCategoryController.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/ProductController.php"; ?>

<?php include_once __DIR__ . "/../../../partials/store_owner/header.php"; ?>

<?php
// Code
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
                                    <h3 class="text-center title-2">Update Product</h3>
                                </div>
                                <hr>

                                <form action="" method="POST">

                                    <input type="hidden" name="action" id="action" value="update_product">
                                    <input type="hidden" name="id" id="id" value="">

                                    <!-- Product Name -->
                                    <div class="mb-3">
                                        <label for="name" class="control-label mb-1">
                                            Product Name <span class="text-danger">*</span>
                                        </label>
                                        <input id="name" name="name" type="text" class="form-control" placeholder="Enter the product name" value="">

                                        <!-- Product Name Error Message -->

                                    </div>

                                    <!-- Product Category -->
                                    <div class="mb-3">
                                        <label for="product_category_id" class="control-label mb-1">
                                            Product Category<span class="text-danger">*</span>
                                        </label>

                                        <select name="product_category_id" id="product_category_id" class="form-control">
                                            <option value="">---Select Product Category---</option>
                                        </select>

                                        <!-- Product Category Error Message -->

                                    </div>

                                    <!-- Product SKU -->
                                    <div class="mb-3">
                                        <label for="sku" class="control-label mb-1">
                                            SKU <span class="text-danger">*</span>
                                        </label>
                                        <input id="sku" name="sku" type="text" class="form-control" placeholder="Enter the SKU" value="">

                                        <!-- SKU Error Message -->

                                    </div>

                                    <!-- Product Description -->
                                    <div class="mb-3">
                                        <label for="description" class="control-label mb-1">
                                            Description
                                        </label>
                                        <textarea name="description" id="description" class="form-control" placeholder="Enter the description"></textarea>

                                        <!-- Description Error Message -->

                                    </div>

                                    <!-- Brand -->
                                    <div class="mb-3">
                                        <label for="brand" class="control-label mb-1">
                                            Brand
                                        </label>
                                        <input id="brand" name="brand" type="text" class="form-control" placeholder="Enter the brand" value="">

                                        <!-- Brand Error Message -->

                                    </div>

                                    <!-- Purchase Price -->
                                    <div class="mb-3">
                                        <label for="purchase_price" class="control-label mb-1">
                                            Purchase Price <span class="text-danger">*</span>
                                        </label>
                                        <input id="purchase_price" name="purchase_price" type="number" step="0.01" class="form-control" placeholder="Enter the purchase price" value="">

                                        <!-- Purchase Price Error Message -->

                                    </div>

                                    <!-- Stock Quantity -->
                                    <div class="mb-3">
                                        <label for="stock_quantity" class="control-label mb-1">
                                            Stock Quantity <span class="text-danger">*</span>
                                        </label>
                                        <input id="stock_quantity" name="stock_quantity" type="number" class="form-control" placeholder="Enter the stock quantity" value="">

                                        <!-- Stock Quantity Error Message -->

                                    </div>

                                    <!-- Unit -->
                                    <div class="mb-3">
                                        <label for="unit" class="control-label mb-1">
                                            Unit <span class="text-danger">*</span>
                                        </label>
                                        <input id="unit" name="unit" type="text" class="form-control" placeholder="Enter the unit (e.g., pcs, kg, liter)" value="">

                                        <!-- Unit Error Message -->

                                    </div>

                                    <!-- Status -->
                                    <div class="mb-3">
                                        <label for="name" class="control-label mb-1">
                                            Status<span class="text-danger">*</span>
                                        </label>

                                        <select name="status" id="status" class="form-control">
                                            <option value="Active">Active</option>
                                            <option value="Inactive">Inactive</option>
                                        </select>

                                        <!-- Status Error Message -->

                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-lg btn-success">
                                            Update Product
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