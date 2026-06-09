<?php

namespace MisaImport\Core;

class Auth
{
    public static function check(): bool
    {
        return !empty($_SESSION['auth_user']);
    }

    public static function requireLogin(): void
    {
        if (self::check()) {
            return;
        }

        $return = urlencode($_SERVER['REQUEST_URI'] ?? (Application::basePath() . '/index.php'));
        header('Location: ' . Application::url('login', ['return' => $return]));
        exit;
    }

    public static function attempt(string $username, string $password): bool
    {
        require_once dirname(__DIR__, 2) . '/config/auth.php';

        if (!hash_equals(AUTH_USERNAME, $username) || !hash_equals(AUTH_PASSWORD, $password)) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['auth_user'] = $username;

        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['auth_user']);
        session_regenerate_id(true);
    }
}
