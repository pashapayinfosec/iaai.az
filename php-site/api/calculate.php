<?php
require_once __DIR__ . '/../includes/functions.php';

$auction = $_REQUEST['auction'] ?? '';
$location = trim($_REQUEST['location'] ?? '');

if (!in_array($auction, ['copart', 'iaai'], true) || $location === '') {
    json_response(['error' => 'auction və location parametrləri tələb olunur'], 400);
}

$st = db()->prepare('SELECT price FROM locations WHERE auction = ? AND name = ?');
$st->execute([$auction, $location]);
$row = $st->fetch();
if (!$row) {
    json_response(['error' => 'Məkan tapılmadı'], 404);
}

$auctionFee = (int)setting('auction_fee', 200);
$inland = (int)$row['price'];
$ocean = (int)setting('ocean_fee', 294);

json_response([
    'auction' => $auction,
    'location' => $location,
    'auction_fee' => $auctionFee,
    'inland_fee' => $inland,
    'ocean_fee' => $ocean,
    'total' => $auctionFee + $inland + $ocean,
    'currency' => 'USD',
]);
