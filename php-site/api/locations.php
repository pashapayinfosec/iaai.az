<?php
require_once __DIR__ . '/../includes/functions.php';

$auction = $_GET['auction'] ?? '';
if (!in_array($auction, ['copart', 'iaai'], true)) {
    json_response(['error' => 'auction parametri copart və ya iaai olmalıdır'], 400);
}

$st = db()->prepare('SELECT name, price FROM locations WHERE auction = ? ORDER BY name');
$st->execute([$auction]);
json_response(['auction' => $auction, 'locations' => $st->fetchAll()]);
