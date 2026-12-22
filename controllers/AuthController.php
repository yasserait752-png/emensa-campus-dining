<?php

require_once dirname(__DIR__) . '/models/benutzer.php';

class AuthController
{
    public function showLogin(): string
    {
        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);
        return view('login', ['error' => $error]);
    }

    public function login(): never
    {
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        $user = $email && is_string($password) && strlen($password) <= 1024
            ? db_benutzer_login_transaction($email, $password) : null;
        if ($user === null) {
            logger()->warning('Login failed');
            $_SESSION['login_error'] = 'E-Mail oder Passwort ist ungültig.';
            redirect('/anmeldung');
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        unset($_SESSION['csrf']);
        logger()->info('Login successful', ['user_id' => $user['id']]);
        redirect('/');
    }

    public function logout(): never
    {
        logger()->info('Logout', ['user_id' => $_SESSION['user_id'] ?? null]);
        $_SESSION = [];
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        session_destroy();
        redirect('/');
    }
}
