<?php require_once __DIR__ . "/../../config/base.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>PersoniShop</title>
  <meta name="description" content="PersoniShop" />
  <meta name="keywords" content="PersoniShop, One Place, One Solution" />

  <!-- Favicons -->
  <link href="<?= BASE_URL . '/public/assets/web/img/favicon.png' ?>" rel="icon" />
  <link href="<?= BASE_URL . '/public/assets/web/img/apple-touch-icon.png' ?>" rel="apple-touch-icon" />

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
    rel="stylesheet" />

  <!-- Vendor CSS Files -->
  <link href="<?= BASE_URL . '/public/assets/web/vendor/bootstrap/css/bootstrap.min.css' ?>" rel="stylesheet" />
  <link href="<?= BASE_URL . '/public/assets/web/vendor/bootstrap-icons/bootstrap-icons.css' ?>" rel="stylesheet" />
  <link href="<?= BASE_URL . '/public/assets/web/vendor/aos/aos.css' ?>" rel="stylesheet" />

  <!-- Main CSS File -->
  <link href="<?= BASE_URL . '/public/assets/web/css/main.css' ?>" rel="stylesheet" />

</head>

<body class="index-page">
  <header id="header" class="header fixed-top">
    <div class="nav-wrap">
      <div class="container d-flex justify-content-between align-items-center position-relative">
        <a href="index.php" class="logo d-flex align-items-center">
          <h1 class="sitename">Personi<span class="highlight">Shop.</span></h1>
        </a>

        <!-- Navbar Start -->
        <?php include_once __DIR__ . "/./navbar.php"; ?>
        <!-- Navbar Ends -->

        <div></div>
      </div>
    </div>
  </header>