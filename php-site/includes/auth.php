<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function is_logged_in(): bool {
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void {
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) {
        http_response_code(403);
        die('CSRF xətası. Səhifəni yeniləyin.');
    }
}

// Brute-force qoruması: 5 uğursuz cəhd = 15 dəqiqə blok
function login_identifier(string $email): string {
    return ($_SERVER['REMOTE_ADDR'] ?? 'cli') . ':' . strtolower($email);
}

function is_locked_out(string $email): bool {
    $st = db()->prepare('SELECT COUNT(*) c FROM login_attempts WHERE identifier = ? AND attempted_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)');
    $st->execute([login_identifier($email)]);
    return (int)$st->fetch()['c'] >= 5;
}

function record_failed_login(string $email): void {
    $st = db()->prepare('INSERT INTO login_attempts (identifier, attempted_at) VALUES (?, NOW())');
    $st->execute([login_identifier($email)]);
}

function clear_login_attempts(string $email): void {
    $st = db()->prepare('DELETE FROM login_attempts WHERE identifier = ?');
    $st->execute([login_identifier($email)]);
}
