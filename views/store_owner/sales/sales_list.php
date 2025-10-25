<?php require_once __DIR__ . "/../../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../../config/Session.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/SalesController.php"; ?>

<?php include_once __DIR__ . "/../../../partials/store_owner/header.php"; ?>

<?php
$controller = new SalesController();
$sales = $controller->index();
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
                        <h3 class="title-5 m-b-35">All Sales</h3>
                        <div class="table-data__tool">
                            <div class="table-data__tool-left">
                                <!-- no content -->
                            </div>

                            <div class="table-data__tool-right">
                                <a href="<?= BASE_URL . '/views/store_owner/sales/sales_charge.php' ?>">
                                    <button class="au-btn au-btn-icon au-btn--green au-btn--small">
                                        <i class="zmdi zmdi-plus"></i>Add Sales</button>
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-data2">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Sold Price</th>
                                        <th>Quantity</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($sales)): ?>
                                        <?php foreach ($sales as $sale): ?>
                                            <tr class="tr-shadow">
                                                <td>
                                                    <?= !empty($sale['product_name']) ? $sale['product_name'] : '----';   ?>
                                                </td>

                                                <td>
                                                    <?= !empty($sale['sold_price']) ? "₹" . number_format($sale['sold_price'], 2) : '----';   ?>
                                                </td>

                                                <td>
                                                    <?= !empty($sale['quantity']) ? $sale['quantity'] : '----';   ?>
                                                </td>

                                                <td>
                                                    <?= !empty($sale['created_at']) ? date_format(new DateTime($sale['created_at']), 'dS F, Y h:iA') : '----' ?>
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