<?php
// Основной роутер MVC приложения

// Устанавливаем кодировку
header('Content-Type: text/html; charset=UTF-8');

// Запускаем сессию
session_start();

// Проверяем remember me токен, если пользователь не авторизован
// Это нужно делать после автозагрузки классов
if (empty($_SESSION['user']) && isset($_COOKIE['remember_token'])) {
    // Проверяем, что класс User загружен
    if (class_exists('User')) {
        $user = User::findUserByRememberToken($_COOKIE['remember_token']);
        if ($user) {
            $_SESSION['user'] = $user;
            // Обновляем токен для продления срока действия
            User::deleteRememberToken($_COOKIE['remember_token']);
            $new_token = User::createRememberToken($user['id']);
            setcookie('remember_token', $new_token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
        } else {
            // Токен недействителен, удаляем cookie
            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
        }
    }
}

// Очистка истекших токенов (раз в день)
if (class_exists('User') && (!isset($_SESSION['last_token_cleanup']) || $_SESSION['last_token_cleanup'] < time() - 86400)) {
    User::cleanupExpiredTokens();
    $_SESSION['last_token_cleanup'] = time();
}

// Подключаем конфигурацию
require_once __DIR__ . '/config.php';

// Определяем базовые константы
define('ROOT_PATH', dirname(__FILE__));
define('APP_PATH', ROOT_PATH);
define('UPLOAD_PATH', ROOT_PATH . '/uploads');

// Автозагрузка классов
spl_autoload_register(function ($class_name) {
    // Преобразуем пространство имен в путь к файлу
    $class_name = str_replace('\\', '/', $class_name);
    
    // Пробуем найти файл в разных директориях
    $paths = [
        APP_PATH . '/controllers/' . $class_name . '.php',
        APP_PATH . '/models/' . $class_name . '.php',
        APP_PATH . '/lib/' . $class_name . '.php',
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Конфигурация уже подключена выше

// Получаем текущий путь
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];

// Убираем параметры запроса
if (($pos = strpos($request_uri, '?')) !== false) {
    $request_uri = substr($request_uri, 0, $pos);
}

// Определяем маршрут
// Если запрос идет через index.php (роутинг), берем REQUEST_URI как есть
if (basename($script_name) === 'index.php' || $script_name === '/index.php') {
    // Запрос идет через роутер
    $route = $request_uri;
    // Убираем начальный слэш
    $route = ltrim($route, '/');
    // Убираем index.php если есть
    $route = str_replace('index.php', '', $route);
    $route = trim($route, '/');
} else {
    // Прямой запрос к файлу (не через роутер)
    $route = str_replace(dirname($script_name), '', $request_uri);
    $route = trim($route, '/');
}

// Если route пустой, это главная страница
if (empty($route)) {
    $route = 'home';
}

// Разбиваем маршрут на части
$route_parts = explode('/', $route);
$controller_name = !empty($route_parts[0]) ? $route_parts[0] : 'home';
$action_name = !empty($route_parts[1]) ? $route_parts[1] : 'index';
$id = !empty($route_parts[2]) ? $route_parts[2] : null;

// Обрабатываем специальные случаи
if ($controller_name === 'index.php' || $controller_name === '') {
    $controller_name = 'home';
}

// Специальные маршруты (полные пути)
$full_route_map = [
    'login' => ['AuthController', $_SERVER['REQUEST_METHOD'] === 'POST' ? 'login' : 'loginForm'],
    'register' => ['AuthController', $_SERVER['REQUEST_METHOD'] === 'POST' ? 'register' : 'registerForm'],
    'logout' => ['AuthController', 'logout'],
    'mods' => ['ModController', 'list'],
    'mods/create' => ['ModController', $_SERVER['REQUEST_METHOD'] === 'POST' ? 'create' : 'createForm'],
    'mods/edit' => ['ModController', $_SERVER['REQUEST_METHOD'] === 'POST' ? 'edit' : 'editForm'],
    'mods/delete' => ['ModController', 'delete'],
    'mods/view' => ['ModController', 'view'],
    'mods/download' => ['ModController', 'download'],
    'mods/comment' => ['ModController', 'comment'],
    'mods/rate' => ['ModController', 'rate'],
    'admin' => ['AdminController', 'dashboard'],
    'admin/moderation' => ['AdminController', 'moderation'],
    'admin/moderation/view' => ['AdminController', 'moderationView'],
    'admin/approve' => ['AdminController', 'approve'],
    'admin/reject' => ['AdminController', 'reject'],
    'admin/tags' => ['AdminController', 'tags'],
    'admin/tags/create' => ['AdminController', 'tagsCreate'],
    'admin/tags/delete' => ['AdminController', 'tagsDelete'],
    'admin/games' => ['AdminController', 'games'],
    'admin/games/create' => ['AdminController', 'gamesCreate'],
    'admin/games/delete' => ['AdminController', 'gamesDelete'],
    'admin/users' => ['AdminController', 'users'],
    'admin/users/update-role' => ['AdminController', 'usersUpdateRole'],
];

// Проверяем полный маршрут (например, mods/create)
if (isset($full_route_map[$route])) {
    $controller_class = $full_route_map[$route][0];
    $action_name = $full_route_map[$route][1];
} elseif (isset($full_route_map[$controller_name])) {
    // Проверяем короткий маршрут (например, mods)
    $controller_class = $full_route_map[$controller_name][0];
    $action_name = $full_route_map[$controller_name][1];
} else {
    // Формируем имя контроллера
    $controller_class = ucfirst($controller_name) . 'Controller';
    
    // Для mods по умолчанию показываем список
    if ($controller_name === 'mods' && empty($action_name)) {
        $controller_class = 'ModController';
        $action_name = 'list';
    }
    
    // Для admin по умолчанию показываем dashboard
    if ($controller_name === 'admin' && empty($action_name)) {
        $controller_class = 'AdminController';
        $action_name = 'dashboard';
    }
}

// Проверяем существование контроллера
$controller_path = APP_PATH . '/controllers/' . $controller_class . '.php';
if (!file_exists($controller_path)) {
    // Пробуем найти мод по ID
    if (is_numeric($controller_name)) {
        $controller_class = 'ModController';
        $action_name = 'view';
        $id = $controller_name;
    } else {
        http_response_code(404);
        require_once APP_PATH . '/views/errors/404.php';
        exit;
    }
}

// Если action_name пустой, устанавливаем значение по умолчанию
if (empty($action_name) || $action_name === 'index') {
    // Для mods по умолчанию list
    if ($controller_class === 'ModController' && !isset($full_route_map[$route])) {
        $action_name = 'list';
    }
    // Для admin по умолчанию dashboard
    if ($controller_class === 'AdminController' && !isset($full_route_map[$route])) {
        $action_name = 'dashboard';
    }
}

// Проверяем remember me токен, если пользователь не авторизован
// Делаем это после загрузки всех классов
if (empty($_SESSION['user']) && isset($_COOKIE['remember_token'])) {
    $user = User::findUserByRememberToken($_COOKIE['remember_token']);
    if ($user) {
        $_SESSION['user'] = $user;
        // Обновляем токен для продления срока действия
        User::deleteRememberToken($_COOKIE['remember_token']);
        $new_token = User::createRememberToken($user['id']);
        setcookie('remember_token', $new_token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
    } else {
        // Токен недействителен, удаляем cookie
        setcookie('remember_token', '', time() - 3600, '/', '', false, true);
    }
}

// Очистка истекших токенов (раз в день)
// Выполняется только если класс User загружен и таблица существует
if (class_exists('User') && (!isset($_SESSION['last_token_cleanup']) || $_SESSION['last_token_cleanup'] < time() - 86400)) {
    try {
        User::cleanupExpiredTokens();
        $_SESSION['last_token_cleanup'] = time();
    } catch (Exception $e) {
        // Игнорируем ошибки при очистке
    }
}

// Создаем экземпляр контроллера
$controller = new $controller_class();

// Проверяем существование метода
if (!method_exists($controller, $action_name)) {
    $action_name = 'index';
}

// Вызываем действие контроллера
try {
    if ($id) {
        $controller->$action_name($id);
    } else {
        $controller->$action_name();
    }
} catch (Exception $e) {
    http_response_code(500);
    echo "Ошибка: " . $e->getMessage();
    exit;
}