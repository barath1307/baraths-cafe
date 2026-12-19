<?php
require_once 'includes/functions.php';

if (!is_logged_in()) {
    flash('error', 'Please sign in to access your dashboard.');
    redirect('login.php');
}

$pageTitle = 'My Dashboard';

$userId = (int) $_SESSION['user_id'];

$stmt = db()->prepare('SELECT name FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

require_once 'includes/header.php';
?>

<section class="section" style="padding: 70px 0;">

    <div class="container">

        <div class="mb-5">
            <span class="eyebrow">CUSTOMER PORTAL</span>

            <h1 style="font-family: 'Playfair Display', serif; font-size: 48px;">
                Welcome, <?= e($user['name'] ?? 'Guest') ?>
            </h1>

            <p style="color: var(--muted);">
                Manage your account, reservations and orders in one place.
            </p>
        </div>

        <div class="row g-4">

            <!-- My Profile -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 h-100"
                     style="background:var(--panel); border:1px solid var(--line); border-radius:12px;">

                    <h3>My Profile</h3>

                    <p style="color:var(--muted);">
                        View and update your personal information.
                    </p>

                    <a href="account.php" class="btn w-100">
                        Manage Profile
                    </a>

                </div>
            </div>

            <!-- Reservations -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 h-100"
                     style="background:var(--panel); border:1px solid var(--line); border-radius:12px;">

                    <h3>My Reservations</h3>

                    <p style="color:var(--muted);">
                        View your table booking requests.
                    </p>

                    <a href="my-reservations.php" class="btn w-100">
                        View Bookings
                    </a>

                </div>
            </div>

            <!-- Browse Menu -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 h-100"
                     style="background:var(--panel); border:1px solid var(--line); border-radius:12px;">

                    <h3>Explore Menu</h3>

                    <p style="color:var(--muted);">
                        Discover our food and beverages.
                    </p>

                    <a href="menu.php" class="btn w-100">
                        Browse Menu
                    </a>

                </div>
            </div>

            <!-- My Orders -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 h-100"
                     style="background:var(--panel); border:1px solid var(--line); border-radius:12px;">

                    <h3>My Orders</h3>

                    <p style="color:var(--muted);">
                        Your order management section.
                    </p>

                    <span style="color:var(--gold);">
                        Coming Soon
                    </span>

                </div>
            </div>

            <!-- Order History -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 h-100"
                     style="background:var(--panel); border:1px solid var(--line); border-radius:12px;">

                    <h3>Order History</h3>

                    <p style="color:var(--muted);">
                        View your previous orders.
                    </p>

                    <span style="color:var(--gold);">
                        Coming Soon
                    </span>

                </div>
            </div>

            <!-- Account Settings -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 h-100"
                     style="background:var(--panel); border:1px solid var(--line); border-radius:12px;">

                    <h3>Account Settings</h3>

                    <p style="color:var(--muted);">
                        Manage your password and account details.
                    </p>

                    <a href="account-settings.php" class="btn w-100">
    Account Settings
</a>

                </div>
            </div>

        </div>

    </div>

</section>

<?php require_once 'includes/footer.php'; ?>