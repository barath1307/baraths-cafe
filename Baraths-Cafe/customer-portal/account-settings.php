<?php
$pageTitle = 'Account Settings';

require_once 'includes/header.php';

if (!is_logged_in()) {
    flash('error', 'Please sign in to access your settings.');
    redirect('login.php');
}

$userId = (int) $_SESSION['user_id'];

$stmt = db()->prepare('SELECT name, email FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();
?>

<section class="section" style="padding:70px 0;">
    <div class="container">

        <span class="eyebrow">CUSTOMER PORTAL</span>

        <h1 style="font-family:'Playfair Display',serif;">
            Account Settings
        </h1>

        <p style="color:var(--muted);">
            Manage your account security and preferences.
        </p>

        <div class="row g-4 mt-4">

            <div class="col-md-6">
                <div class="p-4 h-100"
                     style="background:var(--panel);border:1px solid var(--line);border-radius:12px;">

                    <h3>Account Information</h3>

                    <p style="color:var(--muted);">
                        Name: <?= e($user['name'] ?? '') ?>
                    </p>

                    <p style="color:var(--muted);">
                        Email: <?= e($user['email'] ?? '') ?>
                    </p>

                    <a href="account.php" class="btn">
                        Edit Profile
                    </a>

                </div>
            </div>

            <div class="col-md-6">
                <div class="p-4 h-100"
                     style="background:var(--panel);border:1px solid var(--line);border-radius:12px;">

                    <h3>Password & Security</h3>

                    <p style="color:var(--muted);">
                        Update your password to keep your account secure.
                    </p>

                    <a href="account.php#password-section" class="btn">
    Change Password
</a>

                </div>
            </div>

        </div>

        <div class="mt-4">
            <a href="dashboard.php">← Back to Dashboard</a>
        </div>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>