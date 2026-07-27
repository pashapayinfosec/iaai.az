<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (is_locked_out($email)) {
        $error = 'Çox sayda uğursuz cəhd. 15 dəqiqə sonra yenidən yoxlayın.';
    } else {
        $st = db()->prepare('SELECT * FROM admins WHERE email = ?');
        $st->execute([$email]);
        $admin = $st->fetch();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            clear_login_attempts($email);
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            header('Location: index.php');
            exit;
        }
        record_failed_login($email);
        $error = 'Email və ya şifrə yanlışdır.';
    }
}
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Giriş - IAAI.az</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #e30613 0%, #c00510 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); width: 100%; max-width: 400px; }
        .login-box h1 { color: #e30613; text-align: center; margin-bottom: 10px; }
        .login-box p.sub { text-align: center; color: #666; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 1em; }
        button { width: 100%; padding: 14px; background: #e30613; color: white; border: none; border-radius: 8px; font-size: 1.1em; font-weight: 600; cursor: pointer; }
        button:hover { background: #c00510; }
        .error { background: #fdecea; color: #e30613; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>IAAI.az</h1>
        <p class="sub">Admin Panelə Giriş</p>
        <?php if ($error): ?><div class="error"><?= esc($error) ?></div><?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required autofocus>
            </div>
            <div class="form-group">
                <label>Şifrə</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Daxil ol</button>
        </form>
    </div>
</body>
</html>
