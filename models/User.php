<?php 
class User {
    public static function findByEmail($email) {
        $result = Database::getInstance()
            ->query("SELECT * FROM users WHERE email = ?", [$email])
            ->fetch(PDO::FETCH_ASSOC);
        return $result ? $result : false;
    }

    public static function findById($id) {
        $result = Database::getInstance()
            ->query("SELECT * FROM users WHERE id = ?", [$id])
            ->fetch(PDO::FETCH_ASSOC);
        return $result ? $result : false;
    }

    public static function create($email, $password, $username) {
        // Проверяем, существует ли пользователь
        if (self::findByEmail($email)) {
            return false;
        }
        Database::getInstance()->query(
            "INSERT INTO users (email, password, username, role) VALUES (?, ?, ?, 'author')",
            [$email, $password, $username]
        );
        return true;
    }

    public static function isModerator($user_id) {
        $user = self::findById($user_id);
        return $user && $user['role'] === 'moderator';
    }

    public static function updateRole($user_id, $role) {
        if (!in_array($role, ['guest', 'author', 'moderator'])) {
            return false;
        }
        Database::getInstance()->query(
            "UPDATE users SET role = ? WHERE id = ?",
            [$role, $user_id]
        );
        return true;
    }

    public static function updateRoleByEmail($email, $role) {
        if (!in_array($role, ['guest', 'author', 'moderator'])) {
            return false;
        }
        Database::getInstance()->query(
            "UPDATE users SET role = ? WHERE email = ?",
            [$role, $email]
        );
        return true;
    }

    public static function createRememberToken($user_id) {
        // Создаем таблицу если её нет
        self::ensureRememberTokensTable();
        
        $token = bin2hex(random_bytes(32)); // 64 символа
        $expires_at = date('Y-m-d H:i:s', strtotime('+30 days'));
        
        Database::getInstance()->query(
            "INSERT INTO remember_tokens (user_id, token, expires_at) VALUES (?, ?, ?)",
            [$user_id, $token, $expires_at]
        );
        
        return $token;
    }

    private static function ensureRememberTokensTable() {
        try {
            Database::getInstance()->query("SELECT 1 FROM remember_tokens LIMIT 1");
        } catch (PDOException $e) {
            // Таблица не существует, создаем её
            Database::getInstance()->query("
                CREATE TABLE IF NOT EXISTS remember_tokens (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL,
                    token VARCHAR(64) UNIQUE NOT NULL,
                    expires_at TIMESTAMP NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                    INDEX idx_token (token),
                    INDEX idx_user_id (user_id),
                    INDEX idx_expires_at (expires_at)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        }
    }

    public static function findUserByRememberToken($token) {
        // Проверяем существование таблицы
        try {
            $result = Database::getInstance()
                ->query("SELECT u.* FROM users u
                         JOIN remember_tokens rt ON rt.user_id = u.id
                         WHERE rt.token = ? AND rt.expires_at > NOW()", 
                        [$token])
                ->fetch(PDO::FETCH_ASSOC);
            
            return $result ? $result : false;
        } catch (PDOException $e) {
            // Таблица не существует
            return false;
        }
    }

    public static function deleteRememberToken($token) {
        try {
            Database::getInstance()->query(
                "DELETE FROM remember_tokens WHERE token = ?",
                [$token]
            );
        } catch (PDOException $e) {
            // Таблица не существует, игнорируем
        }
    }

    public static function deleteAllRememberTokens($user_id) {
        try {
            Database::getInstance()->query(
                "DELETE FROM remember_tokens WHERE user_id = ?",
                [$user_id]
            );
        } catch (PDOException $e) {
            // Таблица не существует, игнорируем
        }
    }

    public static function cleanupExpiredTokens() {
        // Проверяем существование таблицы перед использованием
        try {
            Database::getInstance()->query(
                "DELETE FROM remember_tokens WHERE expires_at < NOW()"
            );
        } catch (PDOException $e) {
            // Таблица не существует, игнорируем ошибку
            // Таблица будет создана при следующей миграции
        }
    }
}
?>