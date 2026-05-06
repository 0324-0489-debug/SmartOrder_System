<?php
class User {
    private $conn;
    private $table_name = "users";

    // Constructor: Dito natin ipapasa ang database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Login Method
    public function login($username, $password) {
        // SQL query para hanapin ang user
        $query = "SELECT id, username, password FROM " . $this->table_name . " WHERE username = :username LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // I-verify kung tugma ang password sa hashed password sa database
            if(password_verify($password, $row['password'])) {
                return $row; // Success! Ibalik ang user data
            }
        }
        return false; // Mali ang username o password
    }
}
?>