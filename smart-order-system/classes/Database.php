<?php
class Database {
    private $host = "localhost";
    private $db_name = "smart_order_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            // Gagamit tayo ng PDO (PHP Data Objects)
            // Mas secure ito sa SQL Injection (hindi basta-basta mahahack)
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            
            // Sasabihan natin ang PHP na mag-error pag may mali sa SQL
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>