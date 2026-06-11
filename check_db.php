<?php
require 'misa-import/config/app.php';
try {
    $pdo = new PDO('mysql:host='.DB_HOST.';charset=utf8mb4', DB_USER, DB_PASS);
    echo "mysql=ok\n";
    $stmt = $pdo->query('SHOW DATABASES LIKE ' . $pdo->quote(DB_NAME));
    echo 'db=' . ($stmt->fetchColumn() ? 'present' : 'missing') . "\n";
} catch (Throwable $e) {
    echo "mysql=error: " . $e->getMessage() . "\n";
    exit(1);
}