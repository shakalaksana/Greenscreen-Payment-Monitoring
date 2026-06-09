<?php
// One-time fix: Set nominal_bayar = nominal WHERE status = 'Lunas'
// Run: php fix_nominal_bayar.php

define('FCPATH', __DIR__ . '/public/');

// Bootstrap CodeIgniter
chdir(__DIR__);
require 'vendor/autoload.php';

$app = \Config\Services::createRequest(\Config\App::class);
$db = \Config\Database::connect();

$affected = $db->query("UPDATE tagihan SET nominal_bayar = nominal WHERE status = 'Lunas'");
$numRows = $db->affectedRows();
echo "Fixed: Updated {$numRows} rows - SET nominal_bayar = nominal WHERE status = 'Lunas'" . PHP_EOL;

// Verify
$rows = $db->query("SELECT COUNT(*) as cnt, SUM(nominal) as total_nominal, SUM(nominal_bayar) as total_bayar FROM tagihan WHERE status = 'Lunas'")->getRowArray();
echo "Verification: {$rows['cnt']} Lunas rows, total_nominal = {$rows['total_nominal']}, total_bayar = {$rows['total_bayar']}" . PHP_EOL;
