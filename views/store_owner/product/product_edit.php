<?php require_once __DIR__ . "/../../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../../config/Session.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/ProductCategoryController.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/ProductController.php"; ?>

<?php include_once __DIR__ . "/../../../partials/store_owner/header.php"; ?>

<?php
$id = !empty($_GET['id']) ? $_GET['id'] : null;
$controller = new ProductController();
$product = $controller->edit($id);

$controller = new ProductCategoryController();
$productCategories = $controller->index();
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
                                    <h3 class="text-center title-2">Update Product</h3>
                                </div>
                                <hr>

                                <form action="<?= BASE_URL . '/controllers/store_owner/ProductController.php'; ?>" method="POST">

                                    <input type="hidden" name="action" id="action" value="update_product">
                                    <input type="hidden" name="id" id="id" value="<?= !empty($product['id']) ? $product['id'] : null ?>">

                                    <!-- Product Name -->
                                    <div class="mb-3">
                                        <label for="name" class="control-label mb-1">
                                            Product Name <span class="text-danger">*</span>
                                        </label>
                                        <input id="name" name="name" type="text" class="form-control" placeholder="Enter the product name" value="<?= !empty($product['name']) ? $product['name'] : null ?>">

                                        <?php if ($nameError = Session::getFlash('nameError')): ?>
                                            <p class="text-danger"><?= $nameError ?> </p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Product Category -->
                                    <div class="mb-3">
                                        <label for="product_category_id" class="control-label mb-1">
                                            Product Category<span class="text-danger">*</span>
                                        </label>

                                        <select name="product_category_id" id="product_category_id" class="form-control">
                                            <option value="">---Select Product Category---</option>
                                            <?php if (!empty($productCategories)): ?>
                                                <?php foreach ($productCategories as $productCategory): ?>
                                                    <option value="<?= !empty($productCategory['id']) ?  $productCategory['id'] : null ?>" <?= !empty($product['product_category_id']) && $product['product_category_id'] == $productCategory['id'] ? 'selected' : null ?>>
                                                        <?= !empty($productCategory['name']) ? $productCategory['name'] : '----' ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>

                                        <?php if ($productCategoryIdError = Session::getFlash('product$productCategoryIdError')): ?>
                                            <p class="text-danger"><?= $productCategoryIdError ?> </p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Product SKU -->
                                    <div class="mb-3">
                                        <label for="sku" class="control-label mb-1">
                                            SKU <span class="text-danger">*</span>
                                        </label>
                                        <input id="sku" name="sku" type="text" class="form-control" placeholder="Enter the SKU" value="<?= !empty($product['sku']) ? $product['sku'] : null ?>">

                                        <?php if ($skuError = Session::getFlash('skuError')): ?>
                                            <p class="text-danger"><?= $skuError ?> </p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Product Description -->
                                    <div class="mb-3">
                                        <label for="description" class="control-label mb-1">
                                            Description
                                        </label>
                                        <textarea name="description" id="description" class="form-control" placeholder="Enter the description"><?= !empty($product['description']) ? $product['description'] : null ?></textarea>

                                        <?php if ($descriptionError = Session::getFlash('descriptionError')): ?>
                                            <p class="text-danger"><?= $descriptionError ?> </p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Brand -->
                                    <div class="mb-3">
                                        <label for="brand" class="control-label mb-1">
                                            Brand
                                        </label>
                                        <input id="brand" name="brand" type="text" class="form-control" placeholder="Enter the brand" value="<?= !empty($product['brand']) ? $product['brand'] : null ?>">

                                        <?php if ($brandError = Session::getFlash('brandError')): ?>
                                            <p class="text-danger"><?= $brandError ?> </p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Purchase Price -->
                                    <div class="mb-3">
                                        <label for="purchase_price" class="control-label mb-1">
                                            Purchase Price <span class="text-danger">*</span>
                                        </label>
                                        <input id="purchase_price" name="purchase_price" type="number" step="0.01" class="form-control" placeholder="Enter the purchase price" value="<?= !empty($product['purchase_price']) ? $product['purchase_price'] : null ?>">

                                        <?php if ($purchasePriceError = Session::getFlash('purchasePriceError')): ?>
                                            <p class="text-danger"><?= $purchasePriceError ?> </p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Stock Quantity -->
                                    <div class="mb-3">
                                        <label for="stock_quantity" class="control-label mb-1">
                                            Stock Quantity <span class="text-danger">*</span>
                                        </label>
                                        <input id="stock_quantity" name="stock_quantity" type="number" class="form-control" placeholder="Enter the stock quantity" value="<?= !empty($product['stock_quantity']) ? $product['stock_quantity'] : null ?>">

                                        <?php if ($stockQuantityError = Session::getFlash('stockQuantityError')): ?>
                                            <p class="text-danger"><?= $stockQuantityError ?> </p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Unit -->
                                    <div class="mb-3">
                                        <label for="unit" class="control-label mb-1">
                                            Unit <span class="text-danger">*</span>
                                        </label>
                                        <input id="unit" name="unit" type="text" class="form-control" placeholder="Enter the unit (e.g., pcs, kg, liter)" value="<?= !empty($product['unit']) ? $product['unit'] : null ?>">

                                        <?php if ($unitError = Session::getFlash('unitError')): ?>
                                            <p class="text-danger"><?= $unitError ?> </p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Status -->
                                    <div class="mb-3">
                                        <label for="name" class="control-label mb-1">
                                            Status<span class="text-danger">*</span>
                                        </label>

                                        <select name="status" id="status" class="form-control">
                                            <option value="Active" <?= !empty($product['status']) && $product['status'] == 'Active' ? 'selected' : '' ?>>Active</option>
                                            <option value="Inactive" <?= !empty($product['status']) && $product['status'] == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                                        </select>

                                        <?php if ($statusError = Session::getFlash('statusError')): ?>
                                            <p class="text-danger"><?= $statusError ?> </p>
                                        <?php endif; ?>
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