<?php
class AuthController {
    public function index() {
        header('Location: /mods');
        exit;
    }

    public function loginForm() {
        if (!empty($_SESSION['user'])) {
            header('Location: /');
            exit;
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $remember_me = isset($_POST['remember_me']);

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Заполните все поля';
            header('Location: /login');
            exit;
        }

        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['error'] = 'Неверный логин или пароль';
            header('Location: /login');
            exit;
        }

        $_SESSION['user'] = $user;
        $_SESSION['success'] = 'Добро пожаловать, ' . $user['username'] . '!';

        if ($remember_me) {
            $token = User::createRememberToken($user['id']);
            setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
        }

        header('Location: /mods');
        exit;
    }

    public function registerForm() {
        if (!empty($_SESSION['user'])) {
            header('Location: /');
            exit;
        }
        require __DIR__ . '/../views/auth/register.php';
    }

    public function register() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $username = $_POST['username'] ?? '';

        if (empty($email) || empty($password) || empty($username)) {
            $_SESSION['error'] = 'Заполните все поля';
            header('Location: /register');
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = 'Пароль должен содержать минимум 6 символов';
            header('Location: /register');
            exit;
        }

        if (!User::create($email, password_hash($password, PASSWORD_DEFAULT), $username)) {
            $_SESSION['error'] = 'Пользователь с таким email уже существует';
            header('Location: /register');
            exit;
        }

        $_SESSION['success'] = 'Регистрация успешна! Войдите в систему.';
        header('Location: /login');
        exit;
    }

    public function logout() {
        // Проверяем, запущена ли сессия
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $userId = !empty($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
        
        if (isset($_COOKIE['remember_token'])) {
            User::deleteRememberToken($_COOKIE['remember_token']);
            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
        }

        if ($userId) {
            User::deleteAllRememberTokens($userId);
        }

        // Очищаем данные сессии
        $_SESSION = [];
        
        // Уничтожаем сессию только если она активна
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        
        header('Location: /');
        exit;
    }
}