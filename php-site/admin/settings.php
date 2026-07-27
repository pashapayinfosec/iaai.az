<?php
$active = 'settings';
$pageTitle = 'Sayt Ayarları';
require __DIR__ . '/header.php';

$fields = [
    'auction_fee' => 'Auksion haqqı ($)',
    'ocean_fee' => 'Poti-Bakı haqqı ($)',
    'hero_title' => 'Baş başlıq (Hero)',
    'hero_subtitle' => 'Alt başlıq (Hero)',
    'phone' => 'Telefon',
    'email' => 'Email',
    'address' => 'Ünvan',
];

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($fields as $key => $label) {
        if (isset($_POST[$key])) {
            save_setting($key, trim($_POST[$key]));
        }
    }
    $msg = 'Ayarlar yadda saxlanıldı.';
    header('Location: settings.php?saved=1');
    exit;
}
if (isset($_GET['saved'])) $msg = 'Ayarlar yadda saxlanıldı.';
$s = get_settings();
?>
<h1>Sayt Ayarları</h1>
<?php if ($msg): ?><div class="msg ok"><?= esc($msg) ?></div><?php endif; ?>
<div class="card">
    <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <div class="form-grid">
            <?php foreach ($fields as $key => $label): ?>
            <div class="form-group">
                <label><?= esc($label) ?></label>
                <input type="text" name="<?= esc($key) ?>" value="<?= esc($s[$key] ?? '') ?>">
            </div>
            <?php endforeach; ?>
        </div>
        <p style="margin-top:20px;"><button class="btn" type="submit">Yadda saxla</button></p>
    </form>
</div>
</div></body></html>
