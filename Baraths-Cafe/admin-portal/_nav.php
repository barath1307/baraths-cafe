<?php
if (!isset($pageTitle)) $pageTitle = 'Business Analytics';
$currentPage = basename($_SERVER['PHP_SELF']);

// Sidebar badge counts (safe fallback if DB has issues)
$badgeResPending = 0;
$badgeMenuTotal = 0;
try {
    $badgeResPending = (int)db()->query("SELECT COUNT(*) FROM reservations WHERE status='pending'")->fetchColumn();
    $badgeMenuTotal  = (int)db()->query("SELECT COUNT(*) FROM menu_items")->fetchColumn();
} catch (Throwable $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Barath's Cafe Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css?v=2">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body class="admin-body">

<div class="adm-shell">
    <!-- SIDEBAR -->
    <aside class="adm-sidebar">
        <a class="adm-brand" href="dashboard.php">
            <span class="adm-brand-mark">B</span>
            <div class="adm-brand-text">
                <strong>BARATH'S</strong>
                <small>ADMIN & ANALYTICS</small>
            </div>
        </a>

        <div class="adm-nav-label">ANALYTICS & OPS</div>
        <nav class="adm-nav">
            <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                <span class="adm-ico">📈</span>
                <span>Business Analytics</span>
            </a>
            <a href="reservations.php" class="<?= $currentPage === 'reservations.php' ? 'active' : '' ?>">
                <span class="adm-ico">📅</span>
                <span>Reservations</span>
                <span class="adm-badge <?= $badgeResPending > 0 ? 'warn' : '' ?>"><?= $badgeResPending ?></span>
            </a>
            <a href="menu.php" class="<?= $currentPage === 'menu.php' ? 'active' : '' ?>">
                <span class="adm-ico">☕</span>
                <span>Menu & Pricing</span>
                <span class="adm-badge"><?= $badgeMenuTotal ?></span>
            </a>
        </nav>

        <div class="adm-sidebar-footer">
            <a href="../customer-portal/index.php" class="adm-foot-btn">
                <span>🏪</span> Open Customer Site
            </a>
            <a href="logout.php" class="adm-foot-btn danger">
                <span>↪</span> Sign Out
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="adm-main-wrap">
        <?php show_flash(); ?>
