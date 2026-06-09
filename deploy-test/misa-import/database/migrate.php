<?php

/**
 * Chạy migration: php database/migrate.php
 */
define('SKIP_MIGRATIONS', true);

require_once dirname(__DIR__) . '/config/bootstrap.php';

use MisaImport\Core\Database;
use MisaImport\Database\Migrator;

$pdo = Database::connection();
$migrator = new Migrator($pdo);
$applied = $migrator->run();

if (empty($applied)) {
    echo "Không có migration mới.\n";
} else {
    echo "Đã chạy " . count($applied) . " migration:\n";
    foreach ($applied as $name) {
        echo "  - {$name}\n";
    }
}
