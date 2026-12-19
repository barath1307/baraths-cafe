<?php
if (session_status() === PHP_SESSION_NONE) { session_name('BARATH_ADMIN_SESS'); session_start(); }
require_once __DIR__ . '/db.php';
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . $path); exit; }
function is_logged_in(): bool { return !empty($_SESSION['user_id']); }
function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function require_login(): void { if (!is_logged_in()) { flash('error','Please sign in to continue.'); redirect('login.php'); } }
function require_admin(): void { if (!is_admin()) redirect('login.php'); }
function flash(string $type, string $message): void { $_SESSION['flash'] = compact('type','message'); }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f=$_SESSION['flash']; echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>'; unset($_SESSION['flash']);
    }
}
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Session expired. Please go back and try again.');
    }
}
function money($n): string { return '₹' . number_format((float)$n, 0); }
