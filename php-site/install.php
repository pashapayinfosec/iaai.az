<?php
// Bir dəfəlik quraşdırma: cədvəlləri yaradır, qiymətləri və admin hesabını əlavə edir.
// Quraşdırmadan sonra bu faylı serverdən SİLİN!
require_once __DIR__ . '/config.php';

header('Content-Type: text/html; charset=utf-8');
echo '<html lang="az"><head><meta charset="UTF-8"><title>IAAI.az Quraşdırma</title><style>body{font-family:Arial;max-width:700px;margin:50px auto;padding:20px;}h1{color:#e30613;}.ok{color:green;}.err{color:#e30613;}</style></head><body><h1>IAAI.az Quraşdırma</h1>';

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    die('<p class="err">Verilənlər bazasına qoşulmaq mümkün olmadı: ' . htmlspecialchars($e->getMessage()) . '</p><p>config.php faylında DB parametrlərini yoxlayın.</p></body></html>');
}

// Artıq quraşdırılıbsa dayan
try {
    $count = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if ($count > 0) {
        die('<p class="err">Sayt artıq quraşdırılıb. Təhlükəsizlik üçün install.php faylını silin.</p></body></html>');
    }
} catch (PDOException $e) {
    // cədvəl yoxdur - davam et
}

$sql = file_get_contents(__DIR__ . '/database.sql');
if ($sql === false) {
    die('<p class="err">database.sql faylı tapılmadı.</p></body></html>');
}

$pdo->exec($sql);
echo '<p class="ok">✓ Cədvəllər yaradıldı və qiymətlər yükləndi.</p>';

$st = $pdo->prepare('INSERT INTO admins (email, password_hash) VALUES (?, ?)');
$st->execute([DEFAULT_ADMIN_EMAIL, password_hash(DEFAULT_ADMIN_PASSWORD, PASSWORD_BCRYPT)]);
echo '<p class="ok">✓ Admin hesabı yaradıldı.</p>';
echo '<p><strong>Email:</strong> ' . htmlspecialchars(DEFAULT_ADMIN_EMAIL) . '<br><strong>Şifrə:</strong> ' . htmlspecialchars(DEFAULT_ADMIN_PASSWORD) . '</p>';
echo '<p style="background:#fff3cd;padding:12px;border-radius:8px;">⚠ Girişdən sonra admin paneldən şifrəni mütləq dəyişin və bu install.php faylını serverdən silin!</p>';
echo '<p><a href="admin/login.php">Admin panelə keç →</a> | <a href="index.php">Sayta bax →</a></p>';
echo '</body></html>';
