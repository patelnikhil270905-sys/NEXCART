<?php
require 'config/db.php';
try {
    $pdo->exec("ALTER TABLE products MODIFY COLUMN category ENUM('Shoes', 'Clothes', 'Watches', 'Accessories', 'Electronics') DEFAULT 'Accessories'");
    echo "✅ Success: Electronics added to category ENUM.\n";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
