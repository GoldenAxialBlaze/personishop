<?php require_once __DIR__ . "/../../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../../config/Session.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/ProductCategoryController.php"; ?>

<?php include_once __DIR__ . "/../../../partials/store_owner/header.php"; ?>

<?php
$id = !empty($_GET['id']) ? $_GET['id'] : null;
$controller = new ProductCategoryController();
$productCategory = $controller->edit($id);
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
                                    <h3 class="text-center title-2">Update Product Category</h3>
                                </div>
                                <hr>

                                <form action="<?= BASE_URL . '/controllers/store_owner/ProductCategoryController.php'; ?>" method="POST">

                                    <input type="hidden" name="action" id="action" value="update_product_category">
                                    <input type="hidden" name="id" id="id" value="<?= !empty($productCategory['id']) ? $productCategory['id'] : null ?>">

                                    <div class="mb-3">
                                        <label for="name" class="control-label mb-1">
                                            Category Name <span class="text-danger">*</span>
                                        </label>
                                        <input id="name" name="name" type="text" class="form-control" placeholder="Enter the category name" value="<?= !empty($productCategory['name']) ? $productCategory['name'] : null ?>">

                                        <?php if ($nameError = Session::getFlash('nameError')): ?>
                                            <p class="text-danger"><?= $nameError ?> </p>
                                        <?php endif; ?>
                                    </div>

                                    <div class="mb-3">
                                        <label for="name" class="control-label mb-1">
                                            Status<span class="text-danger">*</span>
                                        </label>

                                        <select name="status" id="status" class="form-control">
                                            <option value="Active" <?= !empty($productCategory['status']) && $productCategory['status'] === 'Active' ? 'selected' : null ?>>Active</option>
                                            <option value="Inactive" <?= !empty($productCategory['status']) && $productCategory['status'] === 'Inactive' ? 'selected' : null ?>>Inactive</option>
                                        </select>

                                        <?php if ($statusError = Session::getFlash('statusError')): ?>
                                            <p class="text-danger"><?= $statusError ?> </p>
                                        <?php endif; ?>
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