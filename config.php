<?php
// Конфигурация базы данных
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'mods_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

// Настройки приложения
define('SITE_NAME', 'Сервис пользовательского контента');
define('UPLOAD_DIR', __DIR__ . '/uploads');
define('MAX_FILE_SIZE', 100 * 1024 * 1024); // 100MB
define('ALLOWED_EXTENSIONS', ['zip', 'rar', '7z']); // Разрешенные расширения архивов

// Роли пользователей
define('ROLE_GUEST', 'guest');
define('ROLE_AUTHOR', 'author');
define('ROLE_MODERATOR', 'moderator');

