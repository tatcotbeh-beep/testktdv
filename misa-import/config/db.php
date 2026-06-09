<?php

/**
 * Legacy bootstrap — dùng cho script CLI cũ. Ứng dụng web dùng index.php + Application.
 */
require_once __DIR__ . '/bootstrap.php';

use MisaImport\Core\Auth;
use MisaImport\Core\Database;

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pdo = Database::connection();

if (!defined('SKIP_MIGRATIONS')) {
    (new MisaImport\Database\Migrator($pdo))->run();
}

if (!defined('AUTH_SKIP')) {
    Auth::requireLogin();
}
