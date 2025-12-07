<?php

namespace Tests;

use PHPUnit\Framework\TestCase as PHPUnitTestCase;
use PDO;

/**
 * Базовый класс для всех тестов
 * Настраивает тестовую базу данных и предоставляет вспомогательные методы
 */
abstract class TestCase extends PHPUnitTestCase
{
    protected static $pdo;
    protected static $testDbName = 'mods_db_test';

    /**
     * Настройка перед всеми тестами
     */
    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        
        // Устанавливаем переменную окружения для тестовой БД
        putenv('DB_NAME=' . self::$testDbName);
        
        // Подключаем конфигурацию
        require_once __DIR__ . '/../config.php';
        
        // Создаем подключение к MySQL без выбора БД
        // Используем значения из config.php, если они определены, иначе переменные окружения или значения по умолчанию
        $host = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: 'localhost');
        $user = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: 'root');
        $pass = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASS') ?: '');
        
        self::$pdo = new PDO("mysql:host={$host};charset=utf8mb4", $user, $pass);
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Создаем тестовую БД
        self::$pdo->exec("DROP DATABASE IF EXISTS " . self::$testDbName);
        self::$pdo->exec("CREATE DATABASE " . self::$testDbName . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        self::$pdo->exec("USE " . self::$testDbName);
        
        // Устанавливаем кодировку для соединения
        self::$pdo->exec("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
        self::$pdo->exec("SET CHARACTER SET utf8mb4");
        self::$pdo->exec("SET character_set_connection = utf8mb4");
        self::$pdo->exec("SET character_set_results = utf8mb4");
        self::$pdo->exec("SET collation_connection = utf8mb4_unicode_ci");
        
        // Загружаем схему БД построчно
        $lines = file(__DIR__ . '/../sql/database.sql', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $currentStatement = '';
        
        foreach ($lines as $line) {
            // Убираем комментарии
            $line = preg_replace('/--.*$/', '', $line);
            $line = trim($line);
            
            // Пропускаем пустые строки и комментарии
            if (empty($line)) {
                continue;
            }
            
            // Пропускаем команды, которые не нужны для тестовой БД
            if (preg_match('/^(CREATE DATABASE|USE |ALTER DATABASE|SET NAMES|SET CHARACTER SET|SET character_set|SET collation_connection|DELETE FROM|INSERT INTO (games|tags|users))/i', $line)) {
                continue;
            }
            
            // Пропускаем ALTER TABLE CONVERT (не нужны для новой БД)
            if (preg_match('/ALTER TABLE.*CONVERT/i', $line)) {
                continue;
            }
            
            $currentStatement .= $line . ' ';
            
            // Если строка заканчивается на точку с запятой, выполняем команду
            if (substr(rtrim($line), -1) === ';') {
                $stmt = trim($currentStatement);
                $currentStatement = '';
                
                if (!empty($stmt) && strlen($stmt) > 1) {
                    try {
                        self::$pdo->exec($stmt);
                    } catch (\PDOException $e) {
                        // Игнорируем ошибки дублирования данных и существующих объектов
                        if (strpos($e->getMessage(), 'Duplicate entry') === false && 
                            strpos($e->getMessage(), 'already exists') === false &&
                            strpos($e->getMessage(), 'Duplicate key') === false) {
                            // Для отладки можно раскомментировать:
                            // error_log("SQL Error: " . $e->getMessage() . "\nStatement: " . substr($stmt, 0, 200));
                        }
                    }
                }
            }
        }
        
        // Выполняем оставшуюся команду, если есть
        if (!empty(trim($currentStatement))) {
            try {
                self::$pdo->exec(trim($currentStatement));
            } catch (\PDOException $e) {
                // Игнорируем ошибки
            }
        }
        
        // Загружаем классы
        require_once __DIR__ . '/../models/Database.php';
        require_once __DIR__ . '/../models/User.php';
        require_once __DIR__ . '/../models/Mod.php';
        require_once __DIR__ . '/../models/Game.php';
        require_once __DIR__ . '/../models/Tag.php';
        
        // Загружаем контроллеры
        require_once __DIR__ . '/../controllers/AuthController.php';
        require_once __DIR__ . '/../controllers/ModController.php';
        require_once __DIR__ . '/../controllers/AdminController.php';
    }

    /**
     * Очистка после всех тестов
     */
    public static function tearDownAfterClass(): void
    {
        if (self::$pdo) {
            self::$pdo->exec("DROP DATABASE IF EXISTS " . self::$testDbName);
        }
        parent::tearDownAfterClass();
    }

    /**
     * Настройка перед каждым тестом
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // Очищаем сессию
        $_SESSION = [];
        $_POST = [];
        $_GET = [];
        $_FILES = [];
        $_COOKIE = [];
        
        // Устанавливаем переменную окружения для тестовой БД
        putenv('DB_NAME=' . self::$testDbName);
        
        // Сбрасываем singleton Database для каждого теста
        if (class_exists('Database')) {
            $reflection = new \ReflectionClass('Database');
            $instance = $reflection->getProperty('instance');
            $instance->setAccessible(true);
            $instance->setValue(null, null);
        }
        
        // Очищаем таблицы перед каждым тестом
        $this->truncateTables();
    }

    /**
     * Очистка всех таблиц
     */
    protected function truncateTables(): void
    {
        self::$pdo->exec("USE " . self::$testDbName);
        $tables = [
            'ratings',
            'comments',
            'screenshots',
            'mod_tags',
            'mods',
            'remember_tokens',
            'tags',
            'games',
            'users'
        ];
        
        self::$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
        foreach ($tables as $table) {
            self::$pdo->exec("TRUNCATE TABLE {$table}");
        }
        self::$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    }

    /**
     * Создает тестового пользователя
     */
    protected function createTestUser($email = 'test@example.com', $password = 'password123', $username = 'TestUser', $role = 'author')
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        // Используем прямое подключение к тестовой БД
        self::$pdo->exec("USE " . self::$testDbName);
        $stmt = self::$pdo->prepare(
            "INSERT INTO users (email, password, username, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$email, $hashedPassword, $username, $role]);
        return (int)self::$pdo->lastInsertId();
    }

    /**
     * Создает тестовую игру
     */
    protected function createTestGame($title = 'Test Game', $description = 'Test Description')
    {
        self::$pdo->exec("USE " . self::$testDbName);
        $stmt = self::$pdo->prepare(
            "INSERT INTO games (title, description) VALUES (?, ?)"
        );
        $stmt->execute([$title, $description]);
        return (int)self::$pdo->lastInsertId();
    }

    /**
     * Создает тестовый тег
     */
    protected function createTestTag($name = 'Test Tag')
    {
        self::$pdo->exec("USE " . self::$testDbName);
        $stmt = self::$pdo->prepare(
            "INSERT INTO tags (name) VALUES (?)"
        );
        $stmt->execute([$name]);
        return (int)self::$pdo->lastInsertId();
    }

    /**
     * Создает тестовый мод
     */
    protected function createTestMod($userId, $gameId, $status = 'approved', $title = 'Test Mod')
    {
        self::$pdo->exec("USE " . self::$testDbName);
        $stmt = self::$pdo->prepare(
            "INSERT INTO mods (title, description, game_id, version, file, user_id, status) VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$title, 'Test Description', $gameId, '1.0', 'test.zip', $userId, $status]);
        return (int)self::$pdo->lastInsertId();
    }

    /**
     * Симулирует авторизацию пользователя
     */
    protected function loginUser($userId, $role = 'author')
    {
        $user = \User::findById($userId);
        $_SESSION['user'] = $user;
    }
}

