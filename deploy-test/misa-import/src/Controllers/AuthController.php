<?php

namespace MisaImport\Controllers;

use MisaImport\Core\Auth;
use MisaImport\Core\Controller;

class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
            return;
        }

        $error = '';
        $return = $_GET['return'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $return = $_POST['return'] ?? '';

            if (Auth::attempt($username, $password)) {
                if ($return !== '' && str_contains($return, '/misa-import/') && !str_contains($return, '..')) {
                    header('Location: ' . $return);
                    exit;
                }
                $this->redirect('dashboard');
                return;
            }

            $error = 'Tên đăng nhập hoặc mật khẩu không đúng.';
        }

        $this->view('auth/login', compact('error', 'return'), 'auth');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('login');
    }
}
