<?php
// config/database.php
class Database {
    // CORRECT PORT IS 3307 (not 3007)
    private $host = "localhost:3307";  // ← Changed to 3307
    private $db_name = "quiz_system";
    private $username = "root";
    private $password = "";  // XAMPP default is empty
    
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password,
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                )
            );
        } catch(PDOException $exception) {
            error_log("Database error: " . $exception->getMessage());
            return null;
        }
        return $this->conn;
    }
}
?>