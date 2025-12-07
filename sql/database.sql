-- Установка кодировки для сессии MySQL (критически важно!)
SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci';
SET CHARACTER SET utf8mb4;
SET character_set_connection = utf8mb4;
SET character_set_results = utf8mb4;
SET collation_connection = utf8mb4_unicode_ci;

-- Создание базы данных с правильной кодировкой
CREATE DATABASE IF NOT EXISTS mods_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mods_db;

-- Повторная установка кодировки после USE
SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci';
SET CHARACTER SET utf8mb4;
SET character_set_connection = utf8mb4;
SET character_set_results = utf8mb4;
SET collation_connection = utf8mb4_unicode_ci;

-- Конвертация базы данных в utf8mb4 (если уже существует)
ALTER DATABASE mods_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Таблица пользователей
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    username VARCHAR(100) NOT NULL,
    role ENUM('guest', 'author', 'moderator') DEFAULT 'author',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Конвертация таблицы users в utf8mb4 (если уже существует)
ALTER TABLE users CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Таблица игр
CREATE TABLE IF NOT EXISTS games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_title (title)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Конвертация таблицы games в utf8mb4 (если уже существует)
ALTER TABLE games CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Таблица тегов
CREATE TABLE IF NOT EXISTS tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Конвертация таблицы tags в utf8mb4 (если уже существует)
ALTER TABLE tags CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Таблица публикаций (модов)
CREATE TABLE IF NOT EXISTS mods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    game_id INT NOT NULL,
    version VARCHAR(50) NOT NULL,
    file VARCHAR(255) NOT NULL,
    user_id INT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_game_id (game_id),
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Конвертация таблицы mods в utf8mb4 (если уже существует)
ALTER TABLE mods CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Таблица связи модов и тегов
CREATE TABLE IF NOT EXISTS mod_tags (
    mod_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (mod_id, tag_id),
    FOREIGN KEY (mod_id) REFERENCES mods(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Конвертация таблицы mod_tags в utf8mb4 (если уже существует)
ALTER TABLE mod_tags CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Таблица скриншотов
CREATE TABLE IF NOT EXISTS screenshots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mod_id INT NOT NULL,
    file VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (mod_id) REFERENCES mods(id) ON DELETE CASCADE,
    INDEX idx_mod_id (mod_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Конвертация таблицы screenshots в utf8mb4 (если уже существует)
ALTER TABLE screenshots CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Таблица комментариев
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mod_id INT NOT NULL,
    user_id INT NOT NULL,
    text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (mod_id) REFERENCES mods(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_mod_id (mod_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Конвертация таблицы comments в utf8mb4 (если уже существует)
ALTER TABLE comments CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Таблица рейтингов
CREATE TABLE IF NOT EXISTS ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mod_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_mod (user_id, mod_id),
    FOREIGN KEY (mod_id) REFERENCES mods(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_mod_id (mod_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Конвертация таблицы ratings в utf8mb4 (если уже существует)
ALTER TABLE ratings CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Удаление старых данных перед вставкой (если существуют)
DELETE FROM games WHERE title IN ('Minecraft', 'The Elder Scrolls V: Skyrim', 'Grand Theft Auto V', 'Fallout 4');

-- Вставка тестовых данных (с правильной кодировкой UTF-8)
INSERT INTO games (title, description) VALUES
('Minecraft', 'Популярная игра про строительство и выживание'),
('The Elder Scrolls V: Skyrim', 'Ролевая игра в фэнтезийном мире'),
('Grand Theft Auto V', 'Открытый мир с криминальным сюжетом'),
('Fallout 4', 'Постапокалиптическая ролевая игра')
ON DUPLICATE KEY UPDATE description = VALUES(description);

-- Удаление старых тегов перед вставкой (если существуют)
DELETE FROM tags WHERE name IN ('Графика', 'Геймплей', 'Персонажи', 'Оружие', 'Транспорт', 'Интерфейс', 'Звук', 'Сюжет');

-- Вставка тегов (правильная кодировка UTF-8)
INSERT IGNORE INTO tags (name) VALUES
('Графика'),
('Геймплей'),
('Персонажи'),
('Оружие'),
('Транспорт'),
('Интерфейс'),
('Звук'),
('Сюжет');

-- Таблица токенов "Запомнить меня"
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Конвертация таблицы remember_tokens в utf8mb4 (если уже существует)
ALTER TABLE remember_tokens CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Удаление старого администратора перед вставкой (если существует)
DELETE FROM users WHERE email = 'admin@example.com';

-- Создание тестового модератора (пароль: admin123)
INSERT INTO users (email, password, username, role) VALUES
('admin@example.com', '$2y$10$IswA0OBxhLI6OERbvlELXuRAcf34OGvGuu2rsP5Xa765yC2u6zAP.', 'Администратор', 'moderator')
ON DUPLICATE KEY UPDATE username = 'Администратор';

