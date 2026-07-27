<?php
$active = 'locations';
$pageTitle = 'Lokasiyalar';
require __DIR__ . '/header.php';

$msg = ''; $msgType = 'ok';
$auction = in_array($_GET['auction'] ?? 'copart', ['copart', 'iaai'], true) ? ($_GET['auction'] ?? 'copart') : 'copart';
$q = trim($_GET['q'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'add') {
            $st = db()->prepare('INSERT INTO locations (auction, name, price) VALUES (?, ?, ?)');
            $st->execute([$_POST['auction'], trim($_POST['name']), (int)$_POST['price']]);
            $msg = 'Lokasiya əlavə edildi.';
        } elseif ($action === 'update') {
            $st = db()->prepare('UPDATE locations SET name = ?, price = ? WHERE id = ?');
            $st->execute([trim($_POST['name']), (int)$_POST['price'], (int)$_POST['id']]);
            $msg = 'Lokasiya yeniləndi.';
        } elseif ($action === 'delete') {
            $st = db()->prepare('DELETE FROM locations WHERE id = ?');
            $st->execute([(int)$_POST['id']]);
            $msg = 'Lokasiya silindi.';
        }
    } catch (PDOException $e) {
        $msg = 'Xəta: bu adda lokasiya artıq mövcuddur və ya məlumat yanlışdır.';
        $msgType = 'err';
    }
    $auction = in_array($_POST['auction'] ?? $auction, ['copart', 'iaai'], true) ? ($_POST['auction'] ?? $auction) : $auction;
}

$sql = 'SELECT * FROM locations WHERE auction = ?';
$params = [$auction];
if ($q !== '') {
    $sql .= ' AND name LIKE ?';
    $params[] = '%' . $q . '%';
}
$sql .= ' ORDER BY name';
$st = db()->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();
?>
<h1>Lokasiya Qiymətləri</h1>
<?php if ($msg): ?><div class="msg <?= $msgType ?>"><?= esc($msg) ?></div><?php endif; ?>

<div class="tabs">
    <a href="?auction=copart" class="<?= $auction === 'copart' ? 'active' : '' ?>">Copart</a>
    <a href="?auction=iaai" class="<?= $auction === 'iaai' ? 'active' : '' ?>">IAAI</a>
</div>

<div class="card">
    <h3 style="margin-bottom:15px;">Yeni lokasiya əlavə et (<?= strtoupper($auction) ?>)</h3>
    <form method="post" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="auction" value="<?= esc($auction) ?>">
        <div class="form-group" style="flex:2; min-width:220px;">
            <label>Lokasiya adı</label>
            <input type="text" name="name" required placeholder="Məs: TX-DALLAS">
        </div>
        <div class="form-group" style="flex:1; min-width:130px;">
            <label>Qiymət ($)</label>
            <input type="number" name="price" required min="0">
        </div>
        <button class="btn" type="submit">Əlavə et</button>
    </form>
</div>

<div class="card">
    <form method="get" style="margin-bottom:18px; display:flex; gap:10px;">
        <input type="hidden" name="auction" value="<?= esc($auction) ?>">
        <input type="text" name="q" value="<?= esc($q) ?>" placeholder="Lokasiya axtar..." style="flex:1;">
        <button class="btn" type="submit">Axtar</button>
        <?php if ($q !== ''): ?><a class="btn btn-dark" href="?auction=<?= esc($auction) ?>">Təmizlə</a><?php endif; ?>
    </form>
    <p style="margin-bottom:12px; color:#666;"><?= count($rows) ?> lokasiya tapıldı</p>
    <table>
        <tr><th>Lokasiya</th><th style="width:160px;">Qiymət ($)</th><th style="width:200px;">Əməliyyat</th></tr>
        <?php foreach ($rows as $r): ?>
        <tr>
            <form method="post">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="auction" value="<?= esc($auction) ?>">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <td><input type="text" name="name" value="<?= esc($r['name']) ?>" style="width:100%;"></td>
                <td><input type="number" name="price" value="<?= (int)$r['price'] ?>" min="0" style="width:120px;"></td>
                <td>
                    <button class="btn btn-sm" type="submit">Yadda saxla</button>
            </form>
                    <form method="post" style="display:inline;" onsubmit="return confirm('Silinsin?');">
                        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="auction" value="<?= esc($auction) ?>">
                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <button class="btn btn-sm btn-dark" type="submit">Sil</button>
                    </form>
                </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</div></body></html>
