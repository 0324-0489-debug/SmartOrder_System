<?php
class Order {
    private $conn;
    private $table_name = "orders";

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE: Mag-save ng order
    public function create($customer_id, $user_id, $product_name, $price) {
        $query = "INSERT INTO " . $this->table_name . " (customer_id, user_id, product_name, price) 
                  VALUES (:customer_id, :user_id, :product_name, :price)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':customer_id', $customer_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':product_name', $product_name);
        $stmt->bindParam(':price', $price);
        
        return $stmt->execute();
    }

    // READ with JOIN: Eto ang requirement sa Database Relationship!
    public function readAllWithDetails() {
        $query = "SELECT 
            o.id as order_id, 
            o.product_name, 
            o.price, 
            c.customer_name, 
            u.fullname as staff_name
          FROM " . $this->table_name . " o
          JOIN customers c ON o.customer_id = c.id
          JOIN users u ON o.user_id = u.id";
                            
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>