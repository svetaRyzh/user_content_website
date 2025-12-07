<?php
// ==== models/Database.php ====
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        require_once __DIR__ . '/../config.php';
        
        // Проверяем наличие драйвера MySQL
        if (!in_array('mysql', PDO::getAvailableDrivers())) {
            die('Ошибка: PDO драйвер для MySQL не установлен. Пожалуйста, включите расширение pdo_mysql в php.ini');
        }
        
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'"
            ];
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            // Дополнительно устанавливаем кодировку для соединения
            $this->pdo->exec("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
            $this->pdo->exec("SET CHARACTER SET utf8mb4");
            $this->pdo->exec("SET character_set_connection = utf8mb4");
            $this->pdo->exec("SET character_set_results = utf8mb4");
            $this->pdo->exec("SET collation_connection = utf8mb4_unicode_ci");
        } catch (PDOException $e) {
            die('Ошибка подключения к базе данных: ' . $e->getMessage() . 
                '<br>Проверьте настройки в config.php и убедитесь, что база данных создана.');
        }
    }

    public static function getInstance() {
        if (self::$instance === null) self::$instance = new Database();
        return self::$instance;
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function getPdo() {
        return $this->pdo;
    }
}