<?php require_once __DIR__ . "/../../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../../config/Session.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/ProductController.php"; ?>

<?php include_once __DIR__ . "/../../../partials/store_owner/header.php"; ?>

<?php
$controller = new ProductController();
$products = $controller->index();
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
                        <h3 class="title-5 m-b-35">All Products</h3>
                        <div class="table-data__tool">
                            <div class="table-data__tool-left">
                                <!-- no content -->
                            </div>

                            <div class="table-data__tool-right">
                                <a href="<?= BASE_URL . '/views/store_owner/product/product_create.php' ?>">
                                    <button class="au-btn au-btn-icon au-btn--green au-btn--small">
                                        <i class="zmdi zmdi-plus"></i>Add Product</button>
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-data2">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Product Category</th>
                                        <th>SKU</th>
                                        <th>Description</th>
                                        <th>Brand</th>
                                        <th>Purchase Price</th>
                                        <th>Stock Quantity</th>
                                        <th>Unit</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($products)): ?>
                                        <?php foreach ($products as $product): ?>
                                            <tr class="tr-shadow">
                                                <td>
                                                    <?= !empty($product['name']) ? $product['name'] : '----';   ?>
                                                </td>

                                                <td>
                                                    <?= !empty($product['category_name']) ? $product['category_name'] : '----';   ?>
                                                </td>

                                                <td>
                                                    <?= !empty($product['sku']) ? $product['sku'] : '----';   ?>
                                                </td>

                                                <td>
                                                    <?= !empty($product['description']) ? $product['description'] : '----';   ?>
                                                </td>

                                                <td>
                                                    <?= !empty($product['brand']) ? $product['brand'] : '----';   ?>
                                                </td>

                                                <td>
                                                    <?= !empty($product['purchase_price']) ? "₹" . number_format($product['purchase_price'], 2) : '----';   ?>
                                                </td>

                                                <td>
                                                    <?= !empty($product['stock_quantity']) ? $product['stock_quantity'] : '----';   ?>
                                                </td>

                                                <td>
                                                    <?= !empty($product['unit']) ? $product['unit'] : '----';   ?>
                                                </td>

                                                <td>
                                                    <?php if ($product['status'] == 'Active'): ?>
                                                        <span class="bg-success text-white py-1 px-2 rounded">Active</span>
                                                    <?php else: ?>
                                                        <span class="bg-danger text-white py-1 px-2 rounded">Inactive</span>
                                                    <?php endif; ?>

                                                </td>

                                                <td>
                                                    <?= !empty($product['created_at']) ? date_format(new DateTime($product['created_at']), 'dS F, Y h:iA') : '----' ?>
                                                </td>

                                                <td>
                                                    <?= !empty($product['updated_at']) ? date_format(new DateTime($product['updated_at']), 'dS F, Y h:iA') : '----' ?>
                                                </td>

                                                <td>
                                                    <div class="table-data-feature">
                                                        <!-- Edit -->
                                                        <a href="<?= BASE_URL . '/views/store_owner/product/product_edit.php?id=' . $product['id'] ?>">
                                                            <button class="item" data-bs-toggle="tooltip"
                                                                data-bs-placement="top" title="Edit">
                                                                <i class="zmdi zmdi-edit"></i>
                                                            </button>
                                                        </a>

                                                        <!-- Delete -->
                                                        <form action="<?= BASE_URL . '/controllers/store_owner/ProductController.php' ?>" method="POST">
                                                            <input type="hidden" name="action" id="action" value="delete_product">
                                                            <input type="hidden" name="id" id="id" value="<?= $product['id'] ?>">
                                                            <button type="submit" class="item" data-bs-toggle="tooltip"
                                                                data-bs-placement="top" title="Delete" onclick="return confirm('Are you sure, you want to delete this product?')">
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