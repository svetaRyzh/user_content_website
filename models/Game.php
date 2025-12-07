<?php 
class Game {
    public static function all() {
        return Database::getInstance()
            ->query("SELECT * FROM games ORDER BY title")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        return Database::getInstance()
            ->query("SELECT * FROM games WHERE id = ?", [$id])
            ->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($title, $description = '') {
        Database::getInstance()->query(
            "INSERT INTO games (title, description) VALUES (?, ?)",
            [$title, $description]
        );
        return (int)Database::getInstance()->getPdo()->lastInsertId();
    }

    public static function update($id, $title, $description = '') {
        Database::getInstance()->query(
            "UPDATE games SET title = ?, description = ? WHERE id = ?",
            [$title, $description, $id]
        );
    }

    public static function delete($id) {
        Database::getInstance()->query("DELETE FROM games WHERE id = ?", [$id]);
    }
}
?>