<?php require_once __DIR__ . "/../../config/base.php"; ?>
<?php require_once __DIR__ . "/../../config/Session.php"; ?>

<?php
if (empty($_SESSION['user'])) {
    Session::setFlash('fail', "Please log in first");
    header("Location: " . BASE_URL . "/login.php");
    die();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="PersoniShop">
    <meta name="author" content="PersoniShop Team">
    <meta name="keywords" content="Single Store, Single Solution">

    <!-- Title Page-->
    <title>PersoniShop</title>

    <!-- Fontfaces CSS-->
    <link href="<?= BASE_URL . '/public/assets/store_owner/css/font-face.css' ?>" rel="stylesheet" media="all">
    <link href="<?= BASE_URL . '/public/assets/store_owner/vendor/fontawesome-7.0.1/css/all.min.css' ?>" rel="stylesheet" media="all">
    <link href="<?= BASE_URL . '/public/assets/store_owner/vendor/mdi-font/css/material-design-iconic-font.min.css' ?>" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="<?= BASE_URL . '/public/assets/store_owner/vendor/bootstrap-5.3.8.min.css' ?> " rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="<?= BASE_URL . '/public/assets/store_owner/css/aos.css' ?>" rel="stylesheet" media="all">
    <link href="<?= BASE_URL . '/public/assets/store_owner/vendor/css-hamburgers/hamburgers.min.css' ?>" rel="stylesheet" media="all">
    <link href="<?= BASE_URL . '/public/assets/store_owner/css/swiper-bundle-11.2.10.min.css' ?>" rel="stylesheet" media="all">
    <link href="<?= BASE_URL . '/public/assets/store_owner/vendor/perfect-scrollbar/perfect-scrollbar-1.5.6.css' ?>" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="<?= BASE_URL . '/public/assets/store_owner/css/theme.css' ?>" rel="stylesheet" media="all">

</head>

<body>
    <div class="page-wrapper">
        <!-- HEADER MOBILE-->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-mobile__bar">
                <div class="container-fluid">
                    <div class="header-mobile-inner">
                        <a href="<?= BASE_URL . '/views/store_owner/dashboard/index.php' ?>" class="logo">
                            <h1>PersoniShop</h1>
                        </a>
                        <button class="hamburger hamburger--slider" type="button">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <!--  MOBILE NAVBAR -->
            <?php include_once __DIR__ . "/mobile_navbar.php"; ?>
        </header>
        <!-- END HEADER MOBILE-->

        <!-- MENU SIDEBAR-->
        <?php include_once __DIR__ . "/menu_sidebar.php"; ?>
        <!-- END MENU SIDEBAR-->

        <!-- PAGE CONTAINER-->
        <div class="page-container">
            <!-- HEADER DESKTOP-->
            <header class="header-desktop">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="header-wrap">
                            <div></div>
                            <div class="header-button">

                                <!-- NOTIFICATION -->
                                <?php include_once __DIR__ . "/notification.php"; ?>

                                <!-- PROFILE DROPDOWN -->
                                <?php include_once __DIR__ . "/profile_dropdown.php"; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- HEADER DESKTOP-->