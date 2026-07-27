<?php
/*
 Gömrük kalkulyatoru API (Azərbaycan qaydaları ilə)
 Parametrlər (GET və ya POST):
   price     - avtomobilin gömrük dəyəri (USD)
   engine    - mühərrik həcmi (sm³)
   year      - istehsal ili
   fuel      - benzin | dizel | hibrid | elektrik
   condition - yeni | islenmis
 Cavab: gömrük rüsumu, aksiz, ƏDV və cəm (AZN və USD)
*/
require_once __DIR__ . '/../includes/functions.php';

$price = (float)($_REQUEST['price'] ?? 0);
$engine = (int)($_REQUEST['engine'] ?? 0);
$year = (int)($_REQUEST['year'] ?? 0);
$fuel = strtolower($_REQUEST['fuel'] ?? 'benzin');
$condition = strtolower($_REQUEST['condition'] ?? 'islenmis');

if ($price <= 0 || $year < 1950 || $year > (int)date('Y') + 1) {
    json_response(['error' => 'price və year düzgün göndərilməlidir'], 400);
}
if ($fuel !== 'elektrik' && $engine <= 0) {
    json_response(['error' => 'engine (mühərrik həcmi sm³) tələb olunur'], 400);
}
if (!in_array($fuel, ['benzin', 'dizel', 'hibrid', 'elektrik'], true)) {
    json_response(['error' => 'fuel: benzin, dizel, hibrid və ya elektrik'], 400);
}
if (!in_array($condition, ['yeni', 'islenmis'], true)) {
    json_response(['error' => 'condition: yeni və ya islenmis'], 400);
}

$usdRate = (float)setting('usd_rate', 1.7);
$vatPercent = (float)setting('vat_percent', 18);
$oldAgeYears = (int)setting('old_age_years', 7);
$age = (int)date('Y') - $year;
$valueAzn = $price * $usdRate;

$dutyAzn = 0.0; $exciseAzn = 0.0; $vatAzn = 0.0;
$notes = [];

if ($fuel === 'elektrik') {
    $notes[] = 'Elektrik mühərrikli avtomobillər gömrük rüsumu, aksiz və ƏDV-dən azaddır.';
} else {
    // Gömrük rüsumu: mühərrikin hər 1 sm³-i üçün USD
    $smallLimit = (int)setting('small_engine_limit', 1500);
    if ($engine <= $smallLimit) {
        $rate = $condition === 'yeni' ? (float)setting('duty_new_small', 0.40) : (float)setting('duty_used_small', 0.70);
    } else {
        $rate = $condition === 'yeni' ? (float)setting('duty_new_large', 0.70) : (float)setting('duty_used_large', 1.20);
    }
    $dutyAzn = $engine * $rate * $usdRate;

    // Hibrid güzəşti: 2500 sm³-dək və 3 yaşadək - rüsum və ƏDV-dən azad
    $hybridExempt = false;
    if ($fuel === 'hibrid' && $engine <= (int)setting('hybrid_exempt_cc', 2500) && $age <= (int)setting('hybrid_exempt_age', 3)) {
        $hybridExempt = true;
        $dutyAzn = 0.0;
        $notes[] = 'Hibrid güzəşti: 2500 sm³-dək və 3 yaşadək hibrid avtomobillər gömrük rüsumu və ƏDV-dən azaddır.';
    }

    // Aksiz (AZN, pilləli)
    if ($engine <= 2000) {
        $exciseAzn = $engine * 0.30;
    } elseif ($engine <= 3000) {
        $exciseAzn = 600 + ($engine - 2000) * 5;
    } elseif ($engine <= 4000) {
        $exciseAzn = 5600 + ($engine - 3000) * 13;
    } elseif ($engine <= 5000) {
        $exciseAzn = 18600 + ($engine - 4000) * 35;
    } else {
        $exciseAzn = 53600 + ($engine - 5000) * 70;
    }

    // 7 ildən köhnə avtomobillər üçün əmsal
    if ($age > $oldAgeYears) {
        $coef = $fuel === 'dizel' ? (float)setting('age_coef_diesel', 2.0) : (float)setting('age_coef_petrol', 1.5);
        $exciseAzn *= $coef;
        $notes[] = $oldAgeYears . ' ildən köhnə avtomobil üçün aksizə ' . $coef . ' əmsalı tətbiq edildi.';
    }

    // ƏDV
    if (!$hybridExempt) {
        $vatAzn = ($valueAzn + $dutyAzn + $exciseAzn) * $vatPercent / 100;
    }
}

$totalAzn = $dutyAzn + $exciseAzn + $vatAzn;

json_response([
    'input' => ['price_usd' => $price, 'engine_cc' => $engine, 'year' => $year, 'fuel' => $fuel, 'condition' => $condition, 'age' => $age],
    'usd_rate' => $usdRate,
    'customs_value_azn' => round($valueAzn, 2),
    'duty_azn' => round($dutyAzn, 2),
    'excise_azn' => round($exciseAzn, 2),
    'vat_azn' => round($vatAzn, 2),
    'total_azn' => round($totalAzn, 2),
    'total_usd' => round($totalAzn / $usdRate, 2),
    'notes' => $notes,
    'disclaimer' => 'Hesablama təxminidir. Dəqiq məbləğ üçün rəsmi kalkulyatordan istifadə edin: https://e.customs.gov.az/for-individuals/calculator',
]);
