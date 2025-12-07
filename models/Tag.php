<?php 
class Tag {
    public static function all() {
        return Database::getInstance()
            ->query("SELECT * FROM tags ORDER BY name")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        return Database::getInstance()
            ->query("SELECT * FROM tags WHERE id = ?", [$id])
            ->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($name) {
        // Проверяем, существует ли тег
        $existing = Database::getInstance()
            ->query("SELECT id FROM tags WHERE name = ?", [$name])
            ->fetch(PDO::FETCH_ASSOC);
        
        if (!$existing) {
            Database::getInstance()->query("INSERT INTO tags (name) VALUES (?)", [$name]);
            return (int)Database::getInstance()->getPdo()->lastInsertId();
        }
        return (int)$existing['id'];
    }

    public static function update($id, $name) {
        Database::getInstance()->query("UPDATE tags SET name = ? WHERE id = ?", [$name, $id]);
    }

    public static function delete($id) {
        Database::getInstance()->query("DELETE FROM tags WHERE id = ?", [$id]);
    }
}
?>
