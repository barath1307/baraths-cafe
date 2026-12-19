<?php
require_once 'includes/functions.php';
require_admin();

$range = $_GET['range'] ?? '7';
if (!in_array($range, ['7', '30', 'all'], true)) $range = '7';
$rangeLabel = $range === '7' ? 'Last 7 Days' : ($range === '30' ? 'Last 30 Days' : 'All Time');

$pdo = db();

// KPIs
$totalRes    = (int)$pdo->query('SELECT COUNT(*) FROM reservations')->fetchColumn();
$confirmedRes= (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status='confirmed'")->fetchColumn();
$pendingRes  = (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status='pending'")->fetchColumn();
$cancelledRes= (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status='cancelled'")->fetchColumn();
$totalGuests = (int)$pdo->query('SELECT COALESCE(SUM(guests),0) FROM reservations')->fetchColumn();
$avgGuests   = $totalRes > 0 ? round($totalGuests / $totalRes, 1) : 0;
$confirmRate = $totalRes > 0 ? round(($confirmedRes / $totalRes) * 100) : 0;
$customers   = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$activeMenu  = (int)$pdo->query('SELECT COUNT(*) FROM menu_items WHERE is_available=1')->fetchColumn();
$avgPrice    = (float)$pdo->query('SELECT COALESCE(AVG(price),0) FROM menu_items WHERE is_available=1')->fetchColumn();

// Trend data (last N days)
$days = $range === '30' ? 30 : 7;
$trendLabels = [];
$trendBookings = [];
$trendGuests = [];
$mapBookings = [];
$mapGuests = [];

$rowsTrend = $pdo->query("SELECT booking_date, COUNT(*) AS cnt, COALESCE(SUM(guests),0) AS g FROM reservations GROUP BY booking_date ORDER BY booking_date ASC")->fetchAll();
foreach ($rowsTrend as $rt) {
    $mapBookings[$rt['booking_date']] = (int)$rt['cnt'];
    $mapGuests[$rt['booking_date']] = (int)$rt['g'];
}

if ($range === 'all' && !empty($rowsTrend)) {
    foreach ($rowsTrend as $rt) {
        $trendLabels[] = date('d M', strtotime($rt['booking_date']));
        $trendBookings[] = (int)$rt['cnt'];
        $trendGuests[] = (int)$rt['g'];
    }
} else {
    for ($i = $days - 1; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i days"));
        $trendLabels[] = date('d M', strtotime($d));
        $trendBookings[] = $mapBookings[$d] ?? 0;
        $trendGuests[] = $mapGuests[$d] ?? 0;
    }
}

// Menu category breakdown
$catRows = $pdo->query("SELECT category, COUNT(*) AS cnt FROM menu_items WHERE is_available=1 GROUP BY category ORDER BY cnt DESC")->fetchAll();
$catLabels = array_column($catRows, 'category');
$catCounts = array_map('intval', array_column($catRows, 'cnt'));

// Top Customers Leaderboard
$topCustomers = $pdo->query("
    SELECT u.name, u.email, COUNT(r.id) AS bookings, COALESCE(SUM(r.guests),0) AS total_guests
    FROM users u
    LEFT JOIN reservations r ON r.user_id = u.id
    GROUP BY u.id, u.name, u.email
    ORDER BY total_guests DESC, bookings DESC
    LIMIT 6
")->fetchAll();

// Recent Reservations
$recent = $pdo->query("
    SELECT r.*, u.name, u.phone
    FROM reservations r
    JOIN users u ON u.id = r.user_id
    ORDER BY r.created_at DESC
    LIMIT 8
")->fetchAll();

// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="baraths-cafe-analytics-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Customer', 'Phone', 'Booking Date', 'Booking Time', 'Guests', 'Status', 'Notes']);
    $allRows = $pdo->query("SELECT u.name, u.phone, r.booking_date, r.booking_time, r.guests, r.status, r.notes FROM reservations r JOIN users u ON u.id=r.user_id ORDER BY r.booking_date DESC")->fetchAll();
    foreach ($allRows as $ar) {
        fputcsv($out, [$ar['name'], $ar['phone'], $ar['booking_date'], $ar['booking_time'], $ar['guests'], $ar['status'], $ar['notes']]);
    }
    fclose($out);
    exit;
}

$pageTitle = 'Business Analytics';
require '_nav.php';
?>

<div class="adm-topbar">
    <div>
        <h1>Business Analytics</h1>
        <p>Real-time reservations, guest demand &amp; cafe performance — Welcome, <?= e($_SESSION['admin_name']) ?></p>
    </div>
    <div class="adm-actions">
        <form method="get" style="margin:0;">
            <select name="range" class="adm-select" onchange="this.form.submit()">
                <option value="7" <?= $range==='7'?'selected':'' ?>>Last 7 Days</option>
                <option value="30" <?= $range==='30'?'selected':'' ?>>Last 30 Days</option>
                <option value="all" <?= $range==='all'?'selected':'' ?>>All Time</option>
            </select>
        </form>
        <a href="dashboard.php?range=<?= e($range) ?>&export=csv" class="adm-btn-outline">⬇ Export CSV</a>
        <button type="button" class="adm-btn-outline" onclick="window.print()">🖨 Print</button>
    </div>
</div>

<div class="adm-sync-bar">
    <div><span class="adm-dot"></span>Synced with MySQL &middot; <?= date('h:i:s A') ?></div>
    <button type="button" class="adm-btn-gold" onclick="location.reload()">↻ Refresh</button>
</div>

<!-- 4 KPI CARDS -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-head">
            <span class="kpi-title">Total Reservations</span>
            <span class="kpi-icon">📅</span>
        </div>
        <div class="kpi-val"><?= $totalRes ?></div>
        <span class="kpi-pill">Confirmed: <?= $confirmRate ?>%</span>
    </div>

    <div class="kpi-card">
        <div class="kpi-head">
            <span class="kpi-title">Expected Guests</span>
            <span class="kpi-icon">👥</span>
        </div>
        <div class="kpi-val"><?= $totalGuests ?></div>
        <div class="kpi-sub">Avg. Guests / Booking: <strong style="color:#fff"><?= $avgGuests ?></strong></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-head">
            <span class="kpi-title">Pending Requests</span>
            <span class="kpi-icon">⏳</span>
        </div>
        <div class="kpi-val"><?= $pendingRes ?></div>
        <span class="kpi-pill <?= $pendingRes > 0 ? 'warn' : '' ?>"><?= $pendingRes > 0 ? 'Needs Review' : 'All Caught Up' ?></span>
    </div>

    <div class="kpi-card">
        <div class="kpi-head">
            <span class="kpi-title">Registered Customers</span>
            <span class="kpi-icon">★</span>
        </div>
        <div class="kpi-val"><?= $customers ?></div>
        <div class="kpi-sub">Active Menu: <strong style="color:#fff"><?= $activeMenu ?></strong> &middot; Avg <?= money($avgPrice) ?></div>
    </div>
</div>

<!-- CHARTS ROW 1 -->
<div class="charts-grid-2">
    <div class="panel-card">
        <div class="panel-head">
            <h2>Reservations &amp; Guest Volume Trend</h2>
            <span><?= e($rangeLabel) ?></span>
        </div>
        <div class="chart-box">
            <canvas id="trendChart"></canvas>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-head">
            <h2>Booking Status Breakdown</h2>
            <span>Total: <?= $totalRes ?></span>
        </div>
        <div class="chart-box">
            <canvas id="statusChart"></canvas>
        </div>
    </div>
</div>

<!-- CHARTS & TABLES ROW 2 -->
<div class="charts-grid-even">
    <div class="panel-card">
        <div class="panel-head">
            <h2>Active Menu by Category</h2>
            <span><?= $activeMenu ?> Items</span>
        </div>
        <div class="chart-box-sm">
            <canvas id="catChart"></canvas>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-head">
            <h2>Top Customers Leaderboard</h2>
            <span>By Guests</span>
        </div>
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Bookings</th>
                        <th>Total Guests</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($topCustomers as $tc): ?>
                    <tr>
                        <td>
                            <strong style="color:#fff"><?= e($tc['name']) ?></strong><br>
                            <small style="color:var(--muted)"><?= e($tc['email']) ?></small>
                        </td>
                        <td><?= (int)$tc['bookings'] ?></td>
                        <td><strong style="color:var(--gold)"><?= (int)$tc['total_guests'] ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- RECENT RESERVATIONS -->
<div class="panel-card">
    <div class="panel-head">
        <h2>Recent Reservations</h2>
        <a href="reservations.php" style="color:var(--gold);font-size:12.5px;font-weight:600;">Manage all →</a>
    </div>
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Guests</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($recent as $r): ?>
                <tr>
                    <td><strong style="color:#fff"><?= e($r['name']) ?></strong></td>
                    <td><?= e($r['phone']) ?></td>
                    <td><?= e($r['booking_date']) ?></td>
                    <td><?= e(date('h:i A', strtotime($r['booking_time']))) ?></td>
                    <td><?= (int)$r['guests'] ?></td>
                    <td><span class="st-badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$recent): ?>
                <tr><td colspan="6" style="color:var(--muted);text-align:center;">No reservations yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const gold = '#d8a85d', green = '#38b279', amber = '#e59a3c', red = '#e06c60', muted = '#9e9689', gridCol = 'rgba(255,255,255,0.06)';

new Chart(document.getElementById('trendChart'), {
    data: {
        labels: <?= json_encode($trendLabels) ?>,
        datasets: [
            {
                type: 'line',
                label: 'Guests',
                data: <?= json_encode($trendGuests) ?>,
                borderColor: gold,
                backgroundColor: 'rgba(216,168,93,0.16)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: gold,
                yAxisID: 'y'
            },
            {
                type: 'bar',
                label: 'Reservations',
                data: <?= json_encode($trendBookings) ?>,
                backgroundColor: 'rgba(56,178,121,0.55)',
                borderColor: green,
                borderWidth: 1,
                borderRadius: 5,
                maxBarThickness: 28,
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { labels: { color: '#e6dfd3' } } },
        scales: {
            x: { ticks: { color: muted }, grid: { display: false } },
            y: { position: 'left', beginAtZero: true, ticks: { color: muted, precision: 0 }, grid: { color: gridCol } },
            y1: { position: 'right', beginAtZero: true, ticks: { color: muted, precision: 0 }, grid: { display: false } }
        }
    }
});

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Confirmed', 'Pending', 'Cancelled'],
        datasets: [{
            data: [<?= $confirmedRes ?>, <?= $pendingRes ?>, <?= $cancelledRes ?>],
            backgroundColor: [green, amber, red],
            borderColor: '#191814',
            borderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '66%',
        plugins: { legend: { position: 'bottom', labels: { color: '#e6dfd3', padding: 14 } } }
    }
});

new Chart(document.getElementById('catChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($catLabels) ?>,
        datasets: [{
            label: 'Items',
            data: <?= json_encode($catCounts) ?>,
            backgroundColor: gold,
            borderRadius: 6,
            maxBarThickness: 26
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, ticks: { color: muted, precision: 0 }, grid: { color: gridCol } },
            y: { ticks: { color: '#e6dfd3' }, grid: { display: false } }
        }
    }
});
</script>

<?php require '_footer.php'; ?>
