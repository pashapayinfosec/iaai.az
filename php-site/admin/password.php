<?php
$active = 'password';
$pageTitle = 'Şifrə Dəyişdir';
require __DIR__ . '/header.php';

$msg = ''; $msgType = 'ok';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $current = $_POST['current'] ?? '';
    $new = $_POST['new'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    $st = db()->prepare('SELECT * FROM admins WHERE id = ?');
    $st->execute([$_SESSION['admin_id']]);
    $admin = $st->fetch();

    if (!$admin || !password_verify($current, $admin['password_hash'])) {
        $msg = 'Hazırkı şifrə yanlışdır.'; $msgType = 'err';
    } elseif (strlen($new) < 8) {
        $msg = 'Yeni şifrə ən azı 8 simvol olmalıdır.'; $msgType = 'err';
    } elseif ($new !== $confirm) {
        $msg = 'Yeni şifrələr uyğun gəlmir.'; $msgType = 'err';
    } else {
        $st = db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
        $st->execute([password_hash($new, PASSWORD_BCRYPT), $admin['id']]);
        $msg = 'Şifrə uğurla dəyişdirildi.';
    }
}
?>
<h1>Şifrə Dəyişdir</h1>
<?php if ($msg): ?><div class="msg <?= $msgType ?>"><?= esc($msg) ?></div><?php endif; ?>
<div class="card" style="max-width:450px;">
    <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <div class="form-group" style="margin-bottom:18px;">
            <label>Hazırkı şifrə</label>
            <input type="password" name="current" required>
        </div>
        <div class="form-group" style="margin-bottom:18px;">
            <label>Yeni şifrə (min 8 simvol)</label>
            <input type="password" name="new" required minlength="8">
        </div>
        <div class="form-group" style="margin-bottom:18px;">
            <label>Yeni şifrə (təkrar)</label>
            <input type="password" name="confirm" required minlength="8">
        </div>
        <button class="btn" type="submit">Dəyişdir</button>
    </form>
</div>
</div></body></html>
