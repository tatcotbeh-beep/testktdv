<?php

namespace MisaImport\Core;

use MisaImport\Database\Migrator;

class Application
{
    private static string $basePath = '';

    public static function run(): void
    {
        self::detectBasePath();
        session_start();

        $pdo = Database::connection();

        if (!defined('SKIP_MIGRATIONS')) {
            (new Migrator($pdo))->run();
        }

        Router::dispatch();
    }

    public static function basePath(): string
    {
        if (self::$basePath === '') {
            self::detectBasePath();
        }

        return self::$basePath;
    }

    public static function url(string $route, array $params = []): string
    {
        $query = array_merge(['route' => $route], $params);

        return self::basePath() . '/index.php?' . http_build_query($query);
    }

    private static function detectBasePath(): void
    {
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $pos = strpos($script, '/misa-import');
        self::$basePath = ($pos !== false)
            ? substr($script, 0, $pos + strlen('/misa-import'))
            : '';
    }
}

function url(string $route, array $params = []): string
{
    return Application::url($route, $params);
}
