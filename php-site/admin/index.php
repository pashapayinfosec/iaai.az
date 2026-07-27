<?php
$active = 'dashboard';
$pageTitle = 'İdarə Paneli';
require __DIR__ . '/header.php';

$counts = [];
foreach (['copart', 'iaai'] as $a) {
    $st = db()->prepare('SELECT COUNT(*) c FROM locations WHERE auction = ?');
    $st->execute([$a]);
    $counts[$a] = (int)$st->fetch()['c'];
}
?>
<h1>İdarə Paneli</h1>
<div class="card">
    <p style="font-size:1.1em; margin-bottom:15px;">Xoş gəldiniz, <strong><?= esc($_SESSION['admin_email']) ?></strong></p>
    <table>
        <tr><th>Copart lokasiyaları</th><td><?= $counts['copart'] ?></td></tr>
        <tr><th>IAAI lokasiyaları</th><td><?= $counts['iaai'] ?></td></tr>
        <tr><th>Auksion haqqı</th><td>$<?= esc(setting('auction_fee', 200)) ?></td></tr>
        <tr><th>Poti-Bakı haqqı</th><td>$<?= esc(setting('ocean_fee', 294)) ?></td></tr>
    </table>
    <p style="margin-top:20px;">
        <a class="btn" href="locations.php">Qiymətləri idarə et</a>
        <a class="btn btn-dark" href="settings.php">Sayt ayarları</a>
        <a class="btn btn-dark" href="customs.php">Gömrük ayarları</a>
    </p>
</div>
</div></body></html>
