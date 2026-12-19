<?php
require_once 'includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!is_logged_in()) {
    redirect('login.php');
}

$orderId = (int) ($_GET['id'] ?? 0);

$stmt = db()->prepare(
    "SELECT id, customer_name, total_amount, order_status, created_at
     FROM orders
     WHERE id = ? AND user_id = ?"
);

$stmt->execute([
    $orderId,
    (int) $_SESSION['user_id']
]);

$order = $stmt->fetch();

if (!$order) {
    flash('error', 'Order not found.');
    redirect('dashboard.php');
}

$pageTitle = 'Order Successful';

require_once 'includes/header.php';
?>

<section class="page-heading">
    <div class="eyebrow">Thank you for choosing us</div>
    <h1>Order Confirmation</h1>
    <p>Your order has been received by our cafe.</p>
</section>

<section class="content">

    <div class="form-card" style="text-align:center;padding:45px 25px;">

        <div style="
            width:85px;
            height:85px;
            border-radius:50%;
            background:#d8a85d;
            color:#11110f;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:48px;
            font-weight:bold;
            margin:0 auto 25px;
        ">
            &#10003;
        </div>

        <h2>Order Placed Successfully!</h2>

        <p class="muted">
            Thank you, <?= e($order['customer_name']) ?>!
            Your order is confirmed.
        </p>

        <div style="margin:30px 0;">

            <p>Order Number</p>

            <h2>#<?= (int) $order['id'] ?></h2>

            <h2 style="margin-top:25px;">
                <?= money($order['total_amount']) ?>
            </h2>

            <p>
                Order Status:
                <strong><?= e($order['order_status']) ?></strong>
            </p>

            <p>
                Order Date:
                <?= e($order['created_at']) ?>
            </p>

        </div>

        <div style="margin-top:30px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">

            <a href="menu.php" class="btn">Continue Shopping</a>

            <a href="dashboard.php" class="btn">My Dashboard</a>

        </div>

    </div>

</section>

<?php require_once 'includes/footer.php'; ?>