<?php
$active = 'customs';
$pageTitle = 'Gömrük Ayarları';
require __DIR__ . '/header.php';

$fields = [
    'usd_rate' => 'USD məzənnəsi (AZN)',
    'vat_percent' => 'ƏDV faizi (%)',
    'small_engine_limit' => 'Kiçik mühərrik limiti (sm³)',
    'duty_new_small' => 'Rüsum: yeni, kiçik mühərrik ($/sm³)',
    'duty_used_small' => 'Rüsum: işlənmiş, kiçik mühərrik ($/sm³)',
    'duty_new_large' => 'Rüsum: yeni, böyük mühərrik ($/sm³)',
    'duty_used_large' => 'Rüsum: işlənmiş, böyük mühərrik ($/sm³)',
    'old_age_years' => 'Köhnə avtomobil yaş həddi (il)',
    'age_coef_petrol' => 'Aksiz əmsalı: benzin (köhnə)',
    'age_coef_diesel' => 'Aksiz əmsalı: dizel (köhnə)',
    'hybrid_exempt_cc' => 'Hibrid güzəşti: max mühərrik (sm³)',
    'hybrid_exempt_age' => 'Hibrid güzəşti: max yaş (il)',
];

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($fields as $key => $label) {
        if (isset($_POST[$key]) && is_numeric($_POST[$key])) {
            save_setting($key, trim($_POST[$key]));
        }
    }
    header('Location: customs.php?saved=1');
    exit;
}
if (isset($_GET['saved'])) $msg = 'Gömrük ayarları yadda saxlanıldı.';
$s = get_settings();
?>
<h1>Gömrük Kalkulyatoru Ayarları</h1>
<?php if ($msg): ?><div class="msg ok"><?= esc($msg) ?></div><?php endif; ?>
<div class="card">
    <p style="margin-bottom:20px; color:#666;">Aksiz pillələri qanunla müəyyən edilir (2000 sm³-dək 0.30 ₼/sm³ və s.). Aşağıdakı dərəcələr dəyişdikdə kalkulyator avtomatik yenilənir.</p>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <div class="form-grid">
            <?php foreach ($fields as $key => $label): ?>
            <div class="form-group">
                <label><?= esc($label) ?></label>
                <input type="number" step="0.01" name="<?= esc($key) ?>" value="<?= esc($s[$key] ?? '') ?>">
            </div>
            <?php endforeach; ?>
        </div>
        <p style="margin-top:20px;"><button class="btn" type="submit">Yadda saxla</button></p>
    </form>
</div>
</div></body></html>
