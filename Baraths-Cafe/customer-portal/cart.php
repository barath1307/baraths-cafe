<?php
require_once 'includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $itemId = (int) ($_POST['item_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if (isset($_SESSION['cart'][$itemId])) {

        if ($action === 'increase') {
            $_SESSION['cart'][$itemId]['quantity']++;
        }

        if ($action === 'decrease') {
            $_SESSION['cart'][$itemId]['quantity']--;

            if ($_SESSION['cart'][$itemId]['quantity'] <= 0) {
                unset($_SESSION['cart'][$itemId]);
            }
        }

        if ($action === 'remove') {
            unset($_SESSION['cart'][$itemId]);
        }
    }

    redirect('cart.php');
}

$pageTitle = 'My Cart';
$cart = $_SESSION['cart'] ?? [];

$total = 0;

foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

require_once 'includes/header.php';
?>

<section class="page-heading">
    <div class="eyebrow">Your favourites</div>
    <h1>My Cart</h1>
    <p>Review your selected items before checkout.</p>
</section>

<section class="content">

    <?php if (empty($cart)): ?>

        <div class="empty">
            <h3>Your cart is empty</h3>
            <p>Looks like you haven't added anything yet.</p>
            <a href="menu.php" class="btn">Explore Menu</a>
        </div>

    <?php else: ?>

        <div class="form-card">

            <h2>Cart Items</h2>

            <?php foreach ($cart as $id => $item): ?>

                <div style="display:flex;align-items:center;gap:20px;padding:20px 0;border-bottom:1px solid var(--line);flex-wrap:wrap;">

                    <img
                        src="<?= e($item['image_url'] ?: '') ?>"
                        alt="<?= e($item['name']) ?>"
                        style="width:90px;height:90px;object-fit:cover;border-radius:10px;"
                    >

                    <div style="flex:1;min-width:150px;">
                        <h3><?= e($item['name']) ?></h3>

                        <p class="muted">
                            Price: <?= money($item['price']) ?>
                        </p>

                        <div style="display:flex;align-items:center;gap:12px;">

                            <form method="POST">
                                <input type="hidden" name="item_id" value="<?= (int) $id ?>">
                                <input type="hidden" name="action" value="decrease">
                                <button type="submit" class="btn">−</button>
                            </form>

                            <strong><?= (int) $item['quantity'] ?></strong>

                            <form method="POST">
                                <input type="hidden" name="item_id" value="<?= (int) $id ?>">
                                <input type="hidden" name="action" value="increase">
                                <button type="submit" class="btn">+</button>
                            </form>

                        </div>

                        <form method="POST" style="margin-top:12px;">
                            <input type="hidden" name="item_id" value="<?= (int) $id ?>">
                            <input type="hidden" name="action" value="remove">
                            <button type="submit" class="btn">Remove</button>
                        </form>

                    </div>

                    <strong>
                        <?= money($item['price'] * $item['quantity']) ?>
                    </strong>

                </div>

            <?php endforeach; ?>

            <div style="text-align:right;padding-top:25px;">
                <h2>Total: <?= money($total) ?></h2>
                <a href="menu.php" class="btn">Continue Shopping</a>
                <a href="checkout.php" class="btn">
    Proceed to Checkout
</a>
            </div>

        </div>

    <?php endif; ?>

</section>

<?php require_once 'includes/footer.php'; ?>