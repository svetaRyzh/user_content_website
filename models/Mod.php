<?php 
class Mod {
    public static function create($title, $description, $game_id, $version, $file, $user_id, $tags = []) {
        $db = Database::getInstance();
        $db->query(
            "INSERT INTO mods (title, description, game_id, version, file, user_id, status, created_at)
             VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())",
            [$title, $description, $game_id, $version, $file, $user_id]
        );
        $mod_id = (int)$db->getPdo()->lastInsertId();
        
        // Добавляем теги
        if (!empty($tags)) {
            foreach ($tags as $tag_id) {
                $db->query(
                    "INSERT INTO mod_tags (mod_id, tag_id) VALUES (?, ?)",
                    [$mod_id, $tag_id]
                );
            }
        }
        
        return $mod_id;
    }

    public static function find($id) {
        $mod = Database::getInstance()
            ->query("SELECT m.*, g.title AS game_name, u.username AS author_name
                     FROM mods m
                     JOIN games g ON g.id = m.game_id
                     JOIN users u ON u.id = m.user_id
                     WHERE m.id = ?", [$id])
            ->fetch(PDO::FETCH_ASSOC);
        
        if ($mod) {
            // Получаем средний рейтинг
            $rating = self::getAverageRating($id);
            $mod['rating'] = $rating;
            // Получаем теги
            $mod['tags'] = self::getTags($id);
        }
        
        return $mod;
    }

    public static function getAllFiltered($filters) {
        $sql = "SELECT m.*, g.title AS game_name 
                FROM mods m 
                JOIN games g ON g.id = m.game_id 
                WHERE m.status='approved'";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND m.title LIKE ?";
            $params[] = "%" . $filters['search'] . "%";
        }

        if (!empty($filters['game_id'])) {
            $sql .= " AND m.game_id = ?";
            $params[] = $filters['game_id'];
        }

        if (!empty($filters['tag_id'])) {
            $sql .= " AND m.id IN (SELECT mod_id FROM mod_tags WHERE tag_id = ?)";
            $params[] = $filters['tag_id'];
        }

        // Сортировка
        $order_by = 'm.created_at DESC';
        if (!empty($filters['sort'])) {
            if ($filters['sort'] === 'rating') {
                $order_by = 'rating DESC';
            } elseif ($filters['sort'] === 'date') {
                $order_by = 'm.created_at DESC';
            }
        }
        $sql .= " ORDER BY " . $order_by;

        $mods = Database::getInstance()->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
        
        // Добавляем рейтинги и короткие описания
        foreach ($mods as &$mod) {
            $mod['rating'] = self::getAverageRating($mod['id']);
            $mod['short_description'] = mb_substr($mod['description'], 0, 150) . '...';
        }
        
        return $mods;
    }

    public static function getAverageRating($mod_id) {
        $result = Database::getInstance()
            ->query("SELECT AVG(rating) as avg_rating FROM ratings WHERE mod_id = ?", [$mod_id])
            ->fetch(PDO::FETCH_ASSOC);
        return $result && $result['avg_rating'] ? round((float)$result['avg_rating'], 1) : 0;
    }

    public static function getUserRating($mod_id, $user_id) {
        $result = Database::getInstance()
            ->query("SELECT rating FROM ratings WHERE mod_id = ? AND user_id = ?", [$mod_id, $user_id])
            ->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['rating'] : null;
    }

    public static function setRating($mod_id, $user_id, $rating) {
        $db = Database::getInstance();
        // Проверяем, есть ли уже рейтинг
        $existing = $db->query(
            "SELECT id FROM ratings WHERE mod_id = ? AND user_id = ?",
            [$mod_id, $user_id]
        )->fetch(PDO::FETCH_ASSOC);
        
        if ($existing) {
            $db->query(
                "UPDATE ratings SET rating = ? WHERE mod_id = ? AND user_id = ?",
                [$rating, $mod_id, $user_id]
            );
        } else {
            $db->query(
                "INSERT INTO ratings (mod_id, user_id, rating) VALUES (?, ?, ?)",
                [$mod_id, $user_id, $rating]
            );
        }
    }

    public static function getTags($mod_id) {
        return Database::getInstance()
            ->query("SELECT t.id, t.name FROM tags t
                     JOIN mod_tags mt ON mt.tag_id = t.id
                     WHERE mt.mod_id = ?", [$mod_id])
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function addScreenshot($mod_id, $fileName) {
        Database::getInstance()->query(
            "INSERT INTO screenshots (mod_id, file) VALUES (?, ?)",
            [$mod_id, $fileName]
        );
    }

    public static function getScreenshots($id) {
        return Database::getInstance()->query(
            "SELECT file FROM screenshots WHERE mod_id = ?", [$id]
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function addComment($mod_id, $user_id, $text) {
        Database::getInstance()->query(
            "INSERT INTO comments (mod_id, user_id, text, created_at) VALUES (?, ?, ?, NOW())",
            [$mod_id, $user_id, $text]
        );
    }

    public static function getComments($mod_id) {
        return Database::getInstance()->query(
            "SELECT c.*, u.username FROM comments c
             JOIN users u ON u.id = c.user_id
             WHERE mod_id = ? ORDER BY created_at DESC, c.id DESC",
            [$mod_id]
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getPending() {
        return Database::getInstance()->query(
            "SELECT m.*, g.title AS game_name, u.username AS author_name
             FROM mods m
             JOIN games g ON g.id = m.game_id
             JOIN users u ON u.id = m.user_id
             WHERE m.status='pending' ORDER BY m.created_at DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function setStatus($id, $status) {
        Database::getInstance()->query(
            "UPDATE mods SET status=? WHERE id=?",
            [$status, $id]
        );
    }

    public static function update($id, $title, $description, $game_id, $version, $tags = []) {
        $db = Database::getInstance();
        $db->query(
            "UPDATE mods SET title=?, description=?, game_id=?, version=?, updated_at=NOW() WHERE id=?",
            [$title, $description, $game_id, $version, $id]
        );
        
        // Обновляем теги
        $db->query("DELETE FROM mod_tags WHERE mod_id = ?", [$id]);
        if (!empty($tags)) {
            foreach ($tags as $tag_id) {
                $db->query(
                    "INSERT INTO mod_tags (mod_id, tag_id) VALUES (?, ?)",
                    [$id, $tag_id]
                );
            }
        }
    }

    public static function delete($id, $user_id) {
        $mod = self::find($id);
        if ($mod && $mod['user_id'] == $user_id) {
            Database::getInstance()->query("DELETE FROM mods WHERE id = ?", [$id]);
            return true;
        }
        return false;
    }

    public static function getByUser($user_id) {
        return Database::getInstance()
            ->query("SELECT m.*, g.title AS game_name FROM mods m
                     JOIN games g ON g.id = m.game_id
                     WHERE m.user_id = ? ORDER BY m.created_at DESC, m.id DESC", [$user_id])
            ->fetchAll(PDO::FETCH_ASSOC);
    }
} 
?>