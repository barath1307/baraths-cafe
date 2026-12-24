<?php
ob_start();
require_once 'includes/functions.php';

if (!is_logged_in()) {
    flash('error', 'Please sign in to access your dashboard.');
    redirect('login.php');
}

$pdo = db();
$userId = (int)$_SESSION['user_id'];
$userName = $_SESSION['user_name'] ?? 'Guest';

// Live Stats
$orderStmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$orderStmt->execute([$userId]);
$totalOrders = (int)$orderStmt->fetchColumn();

$resStmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE user_id = ?");
$resStmt->execute([$userId]);
$totalReservations = (int)$resStmt->fetchColumn();

$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $c) {
        $cartCount += (int)($c['quantity'] ?? 1);
    }
}

// Recent Orders
$recentOrdersStmt = $pdo->prepare("
    SELECT id, total_amount, payment_method, order_status, created_at
    FROM orders
    WHERE user_id = ?
    ORDER BY id DESC
    LIMIT 5
");
$recentOrdersStmt->execute([$userId]);
$recentOrders = $recentOrdersStmt->fetchAll();

// Recent Reservations (exact Aiven columns: booking_date, booking_time, guests, status)
$recentResStmt = $pdo->prepare("
    SELECT id, booking_date, booking_time, guests, status
    FROM reservations
    WHERE user_id = ?
    ORDER BY id DESC
    LIMIT 5
");
$recentResStmt->execute([$userId]);
$recentReservations = $recentResStmt->fetchAll();

$pageTitle = 'Customer Dashboard';
require 'includes/header.php';
?>

<style>
.dash-wrap {
    max-width: 1180px;
    margin: 40px auto 70px;
    padding: 0 24px;
}
.dash-hero {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 32px;
}
.dash-eyebrow {
    font-size: 11px;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #e0b266;
    font-weight: 700;
    margin-bottom: 8px;
}
.dash-hero h1 {
    font-size: clamp(28px, 4vw, 40px);
    color: #ffffff;
    margin: 0 0 8px;
    font-family: Georgia, 'Times New Roman', serif;
}
.dash-hero p {
    color: #a1a1aa;
    margin: 0;
    font-size: 15px;
}
.dash-hero-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}
.btn-gold-solid {
    background: #e0b266;
    color: #111111;
    border: none;
    padding: 11px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: transform 0.2s, opacity 0.2s;
}
.btn-gold-solid:hover {
    opacity: 0.92;
    transform: translateY(-1px);
}
.btn-gold-outline {
    background: transparent;
    color: #e0b266;
    border: 1px solid rgba(224, 178, 102, 0.45);
    padding: 11px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    transition: background 0.2s, border-color 0.2s;
}
.btn-gold-outline:hover {
    background: rgba(224, 178, 102, 0.1);
    border-color: #e0b266;
}

/* KPI Grid */
.kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 18px;
    margin-bottom: 32px;
}
.kpi-card {
    background: #171614;
    border: 1px solid #2b2824;
    border-radius: 14px;
    padding: 20px 22px;
    transition: border-color 0.2s, transform 0.2s;
}
.kpi-card:hover {
    border-color: rgba(224, 178, 102, 0.45);
    transform: translateY(-2px);
}
.kpi-label {
    color: #a1a1aa;
    font-size: 13px;
    margin-bottom: 8px;
}
.kpi-value {
    color: #ffffff;
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 6px;
}
.kpi-sub {
    color: #e0b266;
    font-size: 12px;
}

/* Tables Grid */
.dash-split {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
}
.dash-panel {
    background: #171614;
    border: 1px solid #2b2824;
    border-radius: 14px;
    padding: 22px;
}
.dash-panel-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}
.dash-panel-head h2 {
    margin: 0;
    font-size: 18px;
    color: #ffffff;
}
.dash-panel-head a {
    color: #e0b266;
    font-size: 13px;
    text-decoration: none;
}
.dash-table-wrap {
    overflow-x: auto;
}
.dash-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
}
.dash-table th {
    text-align: left;
    color: #8f8a82;
    font-weight: 600;
    padding: 10px 8px;
    border-bottom: 1px solid #2b2824;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.dash-table td {
    padding: 12px 8px;
    color: #e4e4e7;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}
.dash-table tr:last-child td {
    border-bottom: none;
}
.status-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    background: rgba(224, 178, 102, 0.14);
    color: #e0b266;
}
.status-pill.confirmed, .status-pill.completed, .status-pill.delivered {
    background: rgba(34, 197, 94, 0.15);
    color: #4ade80;
}
.status-pill.cancelled {
    background: rgba(239, 68, 68, 0.15);
    color: #f87171;
}
.empty-state {
    color: #8f8a82;
    font-size: 14px;
    padding: 20px 0;
    text-align: center;
}

/* Quick Links Grid */
.quick-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 18px;
}
.quick-card {
    background: #171614;
    border: 1px solid #2b2824;
    border-radius: 14px;
    padding: 22px;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: border-color 0.2s, transform 0.2s;
}
.quick-card:hover {
    border-color: #e0b266;
    transform: translateY(-2px);
}
.quick-card h3 {
    color: #ffffff;
    margin: 0 0 6px;
    font-size: 18px;
}
.quick-card p {
    color: #a1a1aa;
    margin: 0 0 16px;
    font-size: 13.5px;
    line-height: 1.5;
}
.quick-card span {
    color: #e0b266;
    font-size: 13px;
    font-weight: 600;
}
</style>

<div class="dash-wrap">
    <!-- Hero Header -->
    <div class="dash-hero">
        <div>
            <div class="dash-eyebrow">Customer Portal</div>
            <h1>Welcome, <?= e($userName) ?></h1>
            <p>Manage your orders, table reservations, and account details in one place.</p>
        </div>
        <div class="dash-hero-actions">
            <a href="menu.php" class="btn-gold-solid">Browse Menu</a>
            <a href="reserve.php" class="btn-gold-outline">Book a Table</a>
        </div>
    </div>

    <!-- KPI Stats -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-label">Total Orders</div>
            <div class="kpi-value"><?= $totalOrders ?></div>
            <div class="kpi-sub">All time food orders</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Table Reservations</div>
            <div class="kpi-value"><?= $totalReservations ?></div>
            <div class="kpi-sub">Booking requests</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Items in Cart</div>
            <div class="kpi-value"><?= $cartCount ?></div>
            <div class="kpi-sub"><a href="cart.php" style="color:#e0b266;text-decoration:none;">View cart →</a></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Account Status</div>
            <div class="kpi-value" style="font-size:22px;color:#4ade80;">Active</div>
            <div class="kpi-sub">Verified customer</div>
        </div>
    </div>

    <!-- Recent Orders & Reservations -->
    <div class="dash-split">
        <div class="dash-panel">
            <div class="dash-panel-head">
                <h2>Recent Orders</h2>
                <a href="menu.php">Order more →</a>
            </div>
            <?php if (empty($recentOrders)): ?>
                <div class="empty-state">No orders placed yet. Explore our menu to place your first order!</div>
            <?php else: ?>
                <div class="dash-table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $order):
                                $st = strtolower($order['order_status'] ?? 'pending');
                            ?>
                            <tr>
                                <td><strong>#<?= (int)$order['id'] ?></strong></td>
                                <td style="color:#e0b266;font-weight:600;">₹<?= number_format((float)$order['total_amount'], 0) ?></td>
                                <td><?= e($order['payment_method']) ?></td>
                                <td><span class="status-pill <?= e($st) ?>"><?= e($order['order_status'] ?? 'Pending') ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="dash-panel">
            <div class="dash-panel-head">
                <h2>Recent Reservations</h2>
                <a href="my-reservations.php">View all →</a>
            </div>
            <?php if (empty($recentReservations)): ?>
                <div class="empty-state">No table reservations yet. Book a table for your next visit!</div>
            <?php else: ?>
                <div class="dash-table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Guests</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentReservations as $res):
                                $rst = strtolower($res['status'] ?? 'pending');
                            ?>
                            <tr>
                                <td><?= e($res['booking_date']) ?></td>
                                <td><?= e($res['booking_time']) ?></td>
                                <td><?= (int)$res['guests'] ?></td>
                                <td><span class="status-pill <?= e($rst) ?>"><?= e($res['status'] ?? 'Pending') ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Quick Action Cards -->
    <div class="quick-grid">
        <a href="account.php" class="quick-card">
            <div>
                <h3>My Profile</h3>
                <p>View and update your personal details and contact information.</p>
            </div>
            <span>Manage Profile →</span>
        </a>
        <a href="my-reservations.php" class="quick-card">
            <div>
                <h3>My Reservations</h3>
                <p>Check your upcoming table bookings and reservation status.</p>
            </div>
            <span>View Bookings →</span>
        </a>
        <a href="menu.php" class="quick-card">
            <div>
                <h3>Explore Menu</h3>
                <p>Discover handcrafted coffee, quick bites, snacks, and desserts.</p>
            </div>
            <span>Browse Menu →</span>
        </a>
        <a href="account-settings.php" class="quick-card">
            <div>
                <h3>Account Settings</h3>
                <p>Update your password and manage security preferences.</p>
            </div>
            <span>Open Settings →</span>
        </a>
    </div>
</div>

<?php require 'includes/footer.php'; ?>