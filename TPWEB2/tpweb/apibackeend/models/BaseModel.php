<?php
class BaseModel {
    protected $conn;
    protected $table_name; 

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * @param string $value The string to sanitize.
     * @return string The sanitized string.
     */
    protected function sanitize($value) {
        return htmlspecialchars(strip_tags($value));
    }

    /**
     * @return PDOStatement
     */
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC"; 
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * @param int $id The ID of the record.
     * @return array|false An associative array of the record, or false if not found.
     */
    public function readOneById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * @param int $id The ID of the record to delete.
     * @return bool True on success, false on failure.
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->sanitize($id));
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>