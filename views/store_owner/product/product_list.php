<?php require_once __DIR__ . "/../../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../../config/Session.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/ProductController.php"; ?>

<?php include_once __DIR__ . "/../../../partials/store_owner/header.php"; ?>

<?php
// Code
?>

<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">

            <div class="row m-t-25">

                <!-- Flash Messages -->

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
                                    <tr class="tr-shadow">
                                        <td>Name</td>
                                        <td>Product Category</td>
                                        <td>SKU</td>
                                        <td>Description</td>
                                        <td>Brand</td>
                                        <td>Purchase Price</td>
                                        <td>Stock Quantity</td>
                                        <td>Unit</td>
                                        <td>Status</td>
                                        <td>Created At</td>
                                        <td>Updated At</td>
                                        <td>Action</td>
                                    </tr>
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