<?php require_once __DIR__ . "/../../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../../config/Session.php"; ?>
<?php require_once __DIR__ . "/../../../controllers/store_owner/SalesController.php"; ?>

<?php include_once __DIR__ . "/../../../partials/store_owner/header.php"; ?>

<?php
// code
?>

<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">

            <div class="row m-t-25">

                <!-- Flash Messages -->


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
                                    <tr class="tr-shadow">
                                        <td>Product Name</td>
                                        <td>Sold Price</td>
                                        <td>Quantity</td>
                                        <td>Created At</td>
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