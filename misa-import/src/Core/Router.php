<?php

namespace MisaImport\Core;

class Router
{
    public static function dispatch(): void
    {
        $routes = require dirname(__DIR__, 2) . '/config/routes.php';
        $public = $routes['public'] ?? [];
        unset($routes['public']);

        $route = trim($_GET['route'] ?? 'dashboard', '/');

        if (!isset($routes[$route])) {
            http_response_code(404);
            die('404 — Route không tồn tại: ' . htmlspecialchars($route));
        }

        if (!in_array($route, $public, true)) {
            Auth::requireLogin();
        }

        [$class, $method] = $routes[$route];
        $controller = new $class();

        if (!method_exists($controller, $method)) {
            throw new \RuntimeException("Method {$method} not found on {$class}");
        }

        $controller->$method();
    }
}
