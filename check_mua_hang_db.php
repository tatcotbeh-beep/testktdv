<?php
require 'misa-import/config/app.php';
$pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== TABLES ===\n";
$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_NUM);
foreach ($tables as $t) echo $t[0] . "\n";

echo "\n=== import_batch columns ===\n";
$cols = $pdo->query("DESCRIBE import_batch")->fetchAll(PDO::FETCH_ASSOC);
foreach ($cols as $c) echo $c['Field'] . ' | ' . $c['Type'] . "\n";

echo "\n=== hoa_don_mua_hang exists? ===\n";
try {
    $cols2 = $pdo->query("DESCRIBE hoa_don_mua_hang")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols2 as $c) echo $c['Field'] . ' | ' . $c['Type'] . "\n";
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "\n=== danh_muc_nha_cung_cap exists? ===\n";
try {
    $cols3 = $pdo->query("DESCRIBE danh_muc_nha_cung_cap")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols3 as $c) echo $c['Field'] . ' | ' . $c['Type'] . "\n";
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "\n=== chung_tu_mua_hang exists? ===\n";
try {
    $cols4 = $pdo->query("DESCRIBE chung_tu_mua_hang")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols4 as $c) echo $c['Field'] . ' | ' . $c['Type'] . "\n";
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "\n=== schema_migrations ===\n";
try {
    $migs = $pdo->query("SELECT * FROM schema_migrations")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($migs as $m) echo $m['migration'] . "\n";
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}