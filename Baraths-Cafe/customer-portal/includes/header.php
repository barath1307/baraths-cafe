<?php
ob_start();
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? APP_NAME;

$baseUrl = '.';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,700&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css?v=4">

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

    <script src="<?= $baseUrl ?>/assets/js/app.js?v=4" defer></script>
</head>

<body>

<header class="site-header navbar navbar-expand-lg">

    <a class="brand navbar-brand" href="<?= $baseUrl ?>/index.php">
        <span class="brand-mark">B</span>
        <span>
            BARATH'S
            <small>CAFE & KITCHEN</small>
        </span>
    </a>

    <!-- Mobile Toggle -->
    <button
        class="nav-toggle navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#mainNavbar"
        aria-controls="mainNavbar"
        aria-expanded="false"
        aria-label="Toggle navigation"
    >
        ☰
    </button>

    <!-- Navigation -->
    <nav class="nav-links collapse navbar-collapse" id="mainNavbar">

        <a href="<?= $baseUrl ?>/index.php">Home</a>

        <a href="<?= $baseUrl ?>/menu.php">Menu</a>

        <a href="<?= $baseUrl ?>/reserve.php">Reservations</a>

        <?php if (is_logged_in()): ?>

            <a href="<?= $baseUrl ?>/my-reservations.php">My bookings</a>
            <a href="<?= $baseUrl ?>/dashboard.php">Dashboard</a>
            <a href="<?= $baseUrl ?>/cart.php">
    My Cart (<?= array_sum(array_column($_SESSION['cart'] ?? [], 'quantity')) ?>)
</a>

            <a href="<?= $baseUrl ?>/logout.php">Logout</a>

        <?php else: ?>

            <a href="<?= $baseUrl ?>/login.php">Sign in</a>

            <a class="nav-cta" href="<?= $baseUrl ?>/register.php">
                Create account
            </a>

        <?php endif; ?>

    </nav>

</header>

<main class="main-wrap">

    <?php show_flash(); ?>