<?php
$pageTitle = 'My Account';
require_once 'includes/header.php';

if (empty($_SESSION['user_id'])) {
    flash('error', 'Please sign in to access your account.');
    redirect('login.php');
}

$userId = (int) $_SESSION['user_id'];

$profileError = '';
$passwordError = '';

$stmt = db()->prepare(
    'SELECT name, email, phone, password FROM users WHERE id = ?'
);
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_unset();
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $action = $_POST['action'] ?? '';

    /* PROFILE UPDATE */

    if ($action === 'update_profile') {

        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $phone = trim($_POST['phone'] ?? '');

        if (
            $name === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $phone === ''
        ) {
            $profileError = 'Please enter valid account details.';
        } else {
            try {
                $stmt = db()->prepare(
                    'UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?'
                );

                $stmt->execute([$name, $email, $phone, $userId]);

                $_SESSION['user_name'] = $name;

                flash('success', 'Your profile has been updated.');
                redirect('account.php');

            } catch (PDOException $e) {
                $profileError = $e->getCode() === '23000'
                    ? 'This email is already registered.'
                    : 'Could not update your profile. Please try again.';
            }
        }

        $user['name'] = $name;
        $user['email'] = $email;
        $user['phone'] = $phone;
    }

    /* PASSWORD CHANGE */

    if ($action === 'change_password') {

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (!password_verify($currentPassword, $user['password'])) {

            $passwordError = 'Your current password is incorrect.';

        } elseif (strlen($newPassword) < 8) {

            $passwordError = 'New password must contain at least 8 characters.';

        } elseif ($newPassword !== $confirmPassword) {

            $passwordError = 'New password and confirmation do not match.';

        } elseif ($newPassword === $currentPassword) {

            $passwordError = 'New password must be different from your current password.';

        } else {

            $hashedPassword = password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            );

            $stmt = db()->prepare(
                'UPDATE users SET password = ? WHERE id = ?'
            );

            $stmt->execute([$hashedPassword, $userId]);

            flash('success', 'Your password has been changed successfully.');
            redirect('account.php');
        }
    }
}
?>

<section class="page-heading">
    <div class="eyebrow">Your account</div>
    <h1>My Profile</h1>
</section>

<section class="content">

    <!-- PROFILE DETAILS -->

    <form class="form-card" method="post">

        <h2>Account Details</h2>

        <?php if ($profileError): ?>
            <div class="alert error">
                <?= e($profileError) ?>
            </div>
        <?php endif; ?>

        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="update_profile">

        <div class="field">
            <label>Full Name</label>
            <input
                type="text"
                name="name"
                value="<?= e($user['name']) ?>"
                required
            >
        </div>

        <div class="field">
            <label>Email Address</label>
            <input
                type="email"
                name="email"
                value="<?= e($user['email']) ?>"
                required
            >
        </div>

        <div class="field">
            <label>Phone Number</label>
            <input
                type="tel"
                name="phone"
                value="<?= e($user['phone']) ?>"
                required
            >
        </div>

        <button type="submit" class="btn btn-full">
            Save Changes
        </button>

    </form>


    <!-- CHANGE PASSWORD -->

    <form class="form-card" method="post" id="password-section" style="margin-top:30px;">

        <h2>Change Password</h2>

        <?php if ($passwordError): ?>
            <div class="alert error">
                <?= e($passwordError) ?>
            </div>
        <?php endif; ?>

        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="change_password">

        <div class="field">
            <label>Current Password</label>
            <input
                type="password"
                name="current_password"
                required
            >
        </div>

        <div class="field">
            <label>New Password</label>
            <input
                type="password"
                name="new_password"
                minlength="8"
                required
            >
        </div>

        <div class="field">
            <label>Confirm New Password</label>
            <input
                type="password"
                name="confirm_password"
                minlength="8"
                required
            >
        </div>

        <button type="submit" class="btn btn-full">
            Change Password
        </button>

        <p class="muted" style="margin-top:20px;">
            <a href="index.php" style="color:var(--gold)">
                Back to Home
            </a>
        </p>

    </form>

</section>

<?php require_once 'includes/footer.php'; ?>