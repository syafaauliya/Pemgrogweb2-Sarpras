<?php

require_once __DIR__ . '/../Models/User.php';

class AuthController
{
    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {

            header('Location: index.html?error=empty');
            exit;
        }

        $user = User::findByUsername($username);

        if (
            $user &&
            password_verify(
                $password,
                $user['password']
            )
        ) {

            /*
             * Simpan data user ke session
             * sesuai dengan yang digunakan topbar
             */

            $_SESSION['user_id'] =
                (int) $user['id'];

            $_SESSION['username'] =
                $user['username'];

            $_SESSION['nama'] =
                $user['nama'];

            $_SESSION['role'] =
                $user['role'];

            /*
             * Penanda bahwa user sudah login
             */

            $_SESSION['logged_in'] = true;

            /*
             * Masuk ke dashboard
             */

            header(
                'Location: index.php?page=dashboard'
            );

            exit;
        }

        header(
            'Location: index.html?error=invalid'
        );

        exit;
    }


    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header(
            'Location: index.html'
        );

        exit;
    }
}