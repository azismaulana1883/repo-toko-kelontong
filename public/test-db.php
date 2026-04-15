<?php
$start = microtime(true);
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=toko_kelontong', 'laravel', 'laravel');
    $time127 = microtime(true) - $start;
} catch (Exception $e) { $time127 = $e->getMessage(); }

$start = microtime(true);
try {
    $pdo = new PDO('mysql:host=mysql;dbname=toko_kelontong', 'laravel', 'laravel');
    $timeMysql = microtime(true) - $start;
} catch (Exception $e) { $timeMysql = $e->getMessage(); }

$start = microtime(true);
try {
    $pdo = new PDO('mysql:host=localhost;dbname=toko_kelontong', 'laravel', 'laravel');
    $timeLocalhost = microtime(true) - $start;
} catch (Exception $e) { $timeLocalhost = $e->getMessage(); }

echo json_encode([
    '127.0.0.1' => $time127,
    'mysql' => $timeMysql,
    'localhost' => $timeLocalhost
]);
