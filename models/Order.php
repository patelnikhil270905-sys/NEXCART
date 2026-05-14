<?php
// models/Order.php

class Order {
    private $db;

    public function __construct() {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    public function getDB() {
        return $this->db;
    }

    public function createOrder($data) {
        $query = "INSERT INTO orders (user_id, total_amount, shipping_address, payment_id, payment_status) 
                  VALUES (:user_id, :total_amount, :shipping_address, :payment_id, :payment_status)";
        $stmt = $this->db->prepare($query);
        $stmt->execute($data);
        return $this->db->lastInsertId();
    }

    public function createOrderItem($data) {
        $query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                  VALUES (:order_id, :product_id, :quantity, :price)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($data);
    }

    public function getAllOrders() {
        $query = "SELECT o.*, u.full_name as user_name FROM orders o 
                  JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrdersByUserId($userId) {
        $query = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrderById($id) {
        $query = "SELECT o.*, u.full_name as user_name, u.email as user_email FROM orders o 
                  JOIN users u ON o.user_id = u.id WHERE o.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getOrderItems($orderId) {
        $query = "SELECT oi.*, p.name as product_name, p.image FROM order_items oi 
                  JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalRevenue() {
        $query = "SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'paid'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res['total'] ?? 0;
    }

    public function getRecentOrders($limit = 5) {
        $query = "SELECT o.*, u.full_name as user_name FROM orders o 
                  JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
