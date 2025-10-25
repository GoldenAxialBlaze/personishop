<?php require_once __DIR__ . "/./config/base.php"; ?>
<?php include_once __DIR__ . '/./partials/web/header.php'; ?>
<?php require_once __DIR__ . "/./config/Session.php"; ?>

<main class="main">
    <!-- Hero Section -->
    <?php include_once __DIR__ . '/./views/web/hero_section.php'; ?>
    <!-- /Hero Section -->

    <!-- About Section -->
    <?php include_once __DIR__ . '/./views/web/about_section.php'; ?>
    <!-- /About Section -->

    <!-- Features Section -->
    <?php include_once __DIR__ . '/./views/web/features_section.php'; ?>
    <!-- /Features Section -->

    <!-- Call To Action Section -->
    <?php include_once __DIR__ . '/./views/web/call_to_action.php'; ?>
    <!-- /Call To Action Section -->

    <!-- Services Section -->
    <?php include_once __DIR__ . '/./views/web/services_section.php'; ?>
    <!-- /Services Section -->

    <!-- Faq Section -->
    <?php include_once __DIR__ . '/./views/web/faq_section.php'; ?>
    <!-- /Faq Section -->

    <!-- Contact Section -->
    <?php include_once __DIR__ . '/./views/web/contact_section.php'; ?>
    <!-- /Contact Section -->
</main>

<?php include_once __DIR__ . '/./partials/web/footer.php'; ?>