<?php require_once __DIR__ . "/../../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../../config/Session.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/ProductCategoryController.php"; ?>

<?php include_once __DIR__ . "/../../../partials/store_owner/header.php"; ?>

<?php
$controller = new ProductCategoryController();
$productCategories = $controller->index();
?>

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
                    <div class="col-md-12">
                        <h3 class="title-5 m-b-35">All Product Categories</h3>
                        <div class="table-data__tool">
                            <div class="table-data__tool-left">
                                <!-- no content -->
                            </div>

                            <div class="table-data__tool-right">
                                <a href="<?= BASE_URL . '/views/store_owner/product_category/product_category_create.php' ?>">
                                    <button class="au-btn au-btn-icon au-btn--green au-btn--small">
                                        <i class="zmdi zmdi-plus"></i>Add Category</button>
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-data2">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($productCategories)): ?>
                                        <?php foreach ($productCategories as $productCategory): ?>
                                            <tr class="tr-shadow">
                                                <td>
                                                    <?= !empty($productCategory['name']) ? $productCategory['name'] : '----';   ?>
                                                </td>

                                                <td>
                                                    <?php if ($productCategory['status'] == 'Active'): ?>
                                                        <span class="bg-success text-white py-1 px-2 rounded">Active</span>
                                                    <?php else: ?>
                                                        <span class="bg-danger text-white py-1 px-2 rounded">Inactive</span>
                                                    <?php endif; ?>

                                                </td>

                                                <td>
                                                    <?= !empty($productCategory['created_at']) ? date_format(new DateTime($productCategory['created_at']), 'dS F, Y h:iA') : '----' ?>
                                                </td>

                                                <td>
                                                    <?= !empty($productCategory['updated_at']) ? date_format(new DateTime($productCategory['updated_at']), 'dS F, Y h:iA') : '----' ?>
                                                </td>

                                                <td>
                                                    <div class="table-data-feature">
                                                        <!-- Edit -->
                                                        <a href="<?= BASE_URL . '/views/store_owner/product_category/product_category_edit.php?id=' . $productCategory['id'] ?>">
                                                            <button class="item" data-bs-toggle="tooltip"
                                                                data-bs-placement="top" title="Edit">
                                                                <i class="zmdi zmdi-edit"></i>
                                                            </button>
                                                        </a>

                                                        <!-- Delete -->
                                                        <form action="<?= BASE_URL . '/controllers/store_owner/ProductCategoryController.php' ?>" method="POST">
                                                            <input type="hidden" name="action" id="action" value="delete_product_category">
                                                            <input type="hidden" name="id" id="id" value="<?= $productCategory['id'] ?>">
                                                            <button type="submit" class="item" data-bs-toggle="tooltip"
                                                                data-bs-placement="top" title="Delete" onclick="return confirm('Are you sure, you want to delete this category?')">
                                                                <i class="zmdi zmdi-delete"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr class="spacer"></tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</div>


<?php include_once __DIR__ . "/../../../partials/store_owner/footer.php"; ?>