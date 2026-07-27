<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Admin') ?> - IAAI.az</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f5f7; color: #333; }
        .topbar { background: #1a1a1a; color: white; display: flex; align-items: center; justify-content: space-between; padding: 0 25px; height: 60px; }
        .topbar .brand { font-weight: 800; font-size: 1.3em; color: #e30613; text-decoration: none; }
        .topbar .brand span { color: white; }
        .topbar nav a { color: #ccc; text-decoration: none; margin-left: 20px; padding: 8px 0; font-weight: 600; }
        .topbar nav a:hover, .topbar nav a.active { color: white; border-bottom: 3px solid #e30613; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        h1 { color: #e30613; margin-bottom: 20px; }
        .card { background: white; border-radius: 10px; padding: 25px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; }
        input, select { padding: 10px; border: 2px solid #ddd; border-radius: 6px; font-size: 1em; }
        .btn { display: inline-block; padding: 10px 18px; background: #e30613; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 0.95em; }
        .btn:hover { background: #c00510; }
        .btn-dark { background: #1a1a1a; }
        .btn-sm { padding: 6px 12px; font-size: 0.85em; }
        .msg { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; }
        .msg.ok { background: #e6f6ec; color: #1b7a3d; }
        .msg.err { background: #fdecea; color: #e30613; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 18px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; }
        .form-group input, .form-group select { width: 100%; }
        .tabs { margin-bottom: 20px; }
        .tabs a { display: inline-block; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; color: #333; background: white; margin-right: 10px; border: 2px solid #ddd; }
        .tabs a.active { background: #e30613; color: white; border-color: #e30613; }
    </style>
</head>
<body>
    <div class="topbar">
        <a class="brand" href="index.php">IAAI<span>.az</span> Admin</a>
        <nav>
            <a href="locations.php" class="<?= $active === 'locations' ? 'active' : '' ?>">Lokasiyalar</a>
            <a href="settings.php" class="<?= $active === 'settings' ? 'active' : '' ?>">Sayt Ayarları</a>
            <a href="customs.php" class="<?= $active === 'customs' ? 'active' : '' ?>">Gömrük Ayarları</a>
            <a href="password.php" class="<?= $active === 'password' ? 'active' : '' ?>">Şifrə</a>
            <a href="../index.php" target="_blank">Sayta bax</a>
            <a href="logout.php">Çıxış</a>
        </nav>
    </div>
    <div class="container">
