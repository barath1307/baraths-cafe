<?php
require_once 'includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Login compulsory
if (!is_logged_in()) {
    flash('error', 'Please sign in before checkout.');
    redirect('login.php');
}

// Cart empty check
if (empty($_SESSION['cart'])) {
    flash('error', 'Your cart is empty.');
    redirect('cart.php');
}

$pageTitle = 'Checkout';

require_once 'includes/header.php';
?>

<section class="page-heading">
    <div class="eyebrow">Almost yours</div>
    <h1>Checkout</h1>
    <p>Complete your details to place your order.</p>
</section>

<section class="content">

    <div class="form-card">

        <h2>Order Summary</h2>

        <?php
        $total = 0;

        foreach ($_SESSION['cart'] as $item):
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>

            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--line);">
                <span>
                    <?= e($item['name']) ?>
                    × <?= (int) $item['quantity'] ?>
                </span>

                <strong><?= money($subtotal) ?></strong>
            </div>

        <?php endforeach; ?>

        <h2 style="text-align:right;margin-top:25px;">
            Total: <?= money($total) ?>
        </h2>

    </div>
<div class="form-card" style="margin-top:30px;">

    <h2>Customer Details</h2>

    <form method="POST" action="place-order.php">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="customer_name" required>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" required>
        </div>

        <div class="form-group">
            <label>Delivery Address</label>
            <textarea name="address" rows="4" required></textarea>
        </div>

        <div class="form-group">
            <label>Payment Method</label>

            <select name="payment_method" required>
    <option value="Cash on Delivery">Cash on Delivery</option>
</select>
        </div>

        <button type="submit" class="btn">
            Place Order
        </button>

    </form>

</div>

</section>

<?php require_once 'includes/footer.php'; ?>