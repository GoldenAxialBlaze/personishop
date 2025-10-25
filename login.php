<?php require_once __DIR__ . "/./config/base.php"; ?>
<?php require_once __DIR__ . "/./config/Session.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>PersoniShop - Login</title>
    <meta name="description" content="Login to PersoniShop - Manage your store efficiently." />
    <meta name="keywords" content="PersoniShop, store management, inventory, sales, login" />

    <!-- Favicons -->
    <link href="<?= BASE_URL . '/public/assets/web/img/favicon.png' ?>" rel="icon" />
    <link href="<?= BASE_URL . '/public/assets/web/img/apple-touch-icon.png' ?>" rel="apple-touch-icon" />

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Montserrat:wght@400;600;700&display=swap"
        rel="stylesheet" />

    <!-- Vendor CSS -->
    <link href="<?= BASE_URL . '/public/assets/web/vendor/bootstrap/css/bootstrap.min.css' ?>" rel="stylesheet" />
    <link href="<?= BASE_URL . '/public/assets/web/vendor/bootstrap-icons/bootstrap-icons.css' ?>" rel="stylesheet" />

    <!-- Custom CSS -->
    <link href="<?= BASE_URL . '/public/assets/web/css/custom.css' ?>" rel="stylesheet" />
</head>

<body class="login-page">

    <main class="main">
        <div class="d-flex justify-content-center mt-5">
            <a href="index.php" class="logo d-flex align-items-center">
                <h1 class="sitename">Personi<span class="highlight">Shop.</span></h1>
            </a>
        </div>

        <div class="d-flex justify-content-center">
            <div class="col-lg-4">
                <div class="form-wrapper mt-5">
                    <div class="form-intro text-center mb-4">
                        <h2>Welcome Back</h2>
                        <p>Login to continue managing your store efficiently.</p>
                    </div>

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

                    <form action="<?= BASE_URL . '/controllers/web/AuthController.php'; ?>" method="POST" class="login-form">
                        <!-- Action Type -->
                        <input type="hidden" name="action" value="login">

                        <div class="form-field">
                            <input type="email" name="email" class="form-input" id="userEmail" placeholder=" " required />
                            <label for="userEmail" class="field-label">Email <span class="text-danger">*</span></label>
                        </div>
                        <?php if ($emailError = Session::getFlash('emailError')): ?>
                            <p class="text-danger"><?= $emailError ?> </p>
                        <?php endif; ?>

                        <div class="form-field">
                            <input type="password" name="password" class="form-input" id="userPassword" placeholder=" " required />
                            <label for="userPassword" class="field-label">Password <span class="text-danger">*</span></label>
                        </div>
                        <?php if ($passwordError = Session::getFlash('passwordError')): ?>
                            <p class="text-danger"><?= $passwordError ?> </p>
                        <?php endif; ?>

                        <div class="text-center mt-4">
                            <button type="submit" class="send-button">
                                Login
                                <span class="button-arrow">→</span>
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <small>Don't have an account? <a href="<?= BASE_URL . '/register.php'; ?>" class="link">Register here</a></small>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Vendor JS Files -->
    <script src="<?= BASE_URL . '/public/assets/web/vendor/bootstrap/js/bootstrap.bundle.min.js' ?>"></script>
</body>

</html>