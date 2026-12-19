<?php
require_once 'includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if (in_array($status, ['pending', 'confirmed', 'cancelled'], true)) {
        db()->prepare('UPDATE reservations SET status=? WHERE id=?')->execute([$status, $id]);
        flash('success', 'Reservation status updated.');
    }
    redirect('reservations.php');
}

$pageTitle = 'Reservations';
$rows = db()->query('SELECT r.*, u.name, u.email, u.phone FROM reservations r JOIN users u ON u.id = r.user_id ORDER BY r.created_at DESC')->fetchAll();
require '_nav.php';
?>

<div class="adm-topbar">
    <div>
        <h1>Reservations</h1>
        <p>Review, confirm, or cancel customer table booking requests</p>
    </div>
    <div class="adm-actions">
        <a href="dashboard.php?export=csv" class="adm-btn-outline">⬇ Export CSV</a>
    </div>
</div>

<div class="panel-card">
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Contact</th>
                    <th>Date &amp; Time</th>
                    <th>Guests</th>
                    <th>Notes</th>
                    <th>Status / Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><strong style="color:#fff"><?= e($r['name']) ?></strong></td>
                    <td><?= e($r['phone']) ?><br><small style="color:var(--muted)"><?= e($r['email']) ?></small></td>
                    <td><?= e($r['booking_date']) ?><br><small style="color:var(--muted)"><?= e(date('h:i A', strtotime($r['booking_time']))) ?></small></td>
                    <td><strong style="color:var(--gold)"><?= (int)$r['guests'] ?></strong></td>
                    <td><?= e($r['notes'] ?: '—') ?></td>
                    <td>
                        <form method="post" class="inline-form">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                            <select name="status">
                                <?php foreach (['pending', 'confirmed', 'cancelled'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $r['status']===$st?'selected':'' ?>><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="adm-btn-gold" style="padding:6px 12px;">Save</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php if (!$rows): ?>
            <p style="color:var(--muted);text-align:center;padding:24px 0;">No reservations yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php require '_footer.php'; ?>
