<?php require_once __DIR__ . "/../../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../../config/Session.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/SalesController.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/ProductController.php"; ?>

<?php include_once __DIR__ . "/../../../partials/store_owner/header.php"; ?>

<?php
// Fetch products for the dropdown
$productController = new ProductController();
$products = $productController->index();
?>

<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">

            <div class="row m-t-25">

                <?php if ($failMsg = Session::getFlash('fail')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $failMsg ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($successMsg = Session::getFlash('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $successMsg ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>


                <div class="row m-t-25">
                    <div class="col-md-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title">
                                    <h3 class="text-center title-2">Sell Product</h3>
                                </div>
                                <hr>

                                <form action="<?= BASE_URL . '/controllers/store_owner/SalesController.php'; ?>" method="POST">

                                    <input type="hidden" name="action" id="action" value="sales_charge">

                                    <div class="mb-3">
                                        <label for="product_id" class="control-label mb-1">
                                            Select Product <span class="text-danger">*</span>
                                        </label>
                                        <select name="product_id" id="product_id" class="form-control">
                                            <option value="">-- Select Product --</option>
                                            <?php foreach ($products as $product): ?>
                                                <option value="<?= !empty($product['id']) ? $product['id'] : '' ?>"><?= !empty($product['name']) ? $product['name'] : '' ?></option>
                                            <?php endforeach; ?>
                                        </select>

                                        <?php if ($productIdError = Session::getFlash('productIdError')): ?>
                                            <p class="text-danger"><?= $productIdError ?> </p>
                                        <?php endif; ?>
                                    </div>

                                    <div class="mb-3">
                                        <label for="sold_price" class="control-label mb-1">
                                            Selling Price <span class="text-danger">*</span>
                                        </label>
                                        <input id="sold_price" name="sold_price" type="text" class="form-control" placeholder="Enter the selling price">

                                        <?php if ($sellingPriceError = Session::getFlash('sellingPriceError')): ?>
                                            <p class="text-danger"><?= $sellingPriceError ?> </p>
                                        <?php endif; ?>
                                    </div>

                                    <div class="mb-3">
                                        <label for="quantity" class="control-label mb-1">
                                            Quantity <span class="text-danger">*</span>
                                        </label>
                                        <input id="quantity" name="quantity" type="number" class="form-control" placeholder="Enter quantity">

                                        <?php if ($quantityError = Session::getFlash('quantityError')): ?>
                                            <p class="text-danger"><?= $quantityError ?> </p>
                                        <?php endif; ?>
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