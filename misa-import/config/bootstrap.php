<?php

$vendorAutoload = dirname(__DIR__) . '/lib/vendor/autoload.php';
if (is_file($vendorAutoload)) {
    require_once $vendorAutoload;
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'MisaImport\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = dirname(__DIR__) . '/src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

if (!function_exists('url')) {
    function url(string $route, array $params = []): string
    {
        return \MisaImport\Core\Application::url($route, $params);
    }
}
