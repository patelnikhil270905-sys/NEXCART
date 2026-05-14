<?php
// models/Product.php

class Product {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getFeaturedProducts() {
        $query = "SELECT * FROM products LIMIT 8";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllProducts() {
        $query = "SELECT * FROM products ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductById($id) {
        $query = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createProduct($data) {
        $query = "INSERT INTO products (name, description, price, stock, category, gender, image) 
                  VALUES (:name, :description, :price, :stock, :category, :gender, :image)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($data);
    }

    public function updateProduct($id, $data) {
        $query = "UPDATE products SET name = :name, description = :description, 
                  price = :price, stock = :stock, category = :category, gender = :gender, image = :image 
                  WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->db->prepare($query);
        return $stmt->execute($data);
    }

    public function deleteProduct($id) {
        $query = "DELETE FROM products WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>
