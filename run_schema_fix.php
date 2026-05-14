<?php
// run_schema_fix.php
require_once 'config/db.php';

echo "<h2>System-wide Database Schema Fix</h2>";

try {
    // 1. Fixing Orders table (Adding missing columns)
    $stmt = $pdo->query("DESCRIBE orders");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('shipping_city', $columns)) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN shipping_city VARCHAR(100) AFTER shipping_address");
        echo "<p style='color: green;'>✅ Added 'shipping_city' to orders table.</p>";
    }
    if (!in_array('shipping_state', $columns)) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN shipping_state VARCHAR(100) AFTER shipping_city");
        echo "<p style='color: green;'>✅ Added 'shipping_state' to orders table.</p>";
    }
    if (!in_array('payment_id', $columns)) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN payment_id VARCHAR(100) AFTER payment_method");
        echo "<p style='color: green;'>✅ Added 'payment_id' to orders table.</p>";
    }

    // 2. Fixing Users table (Adding profile_pic if missing)
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('profile_pic', $columns)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN profile_pic VARCHAR(255) DEFAULT NULL");
        echo "<p style='color: green;'>✅ Added 'profile_pic' to users table.</p>";
    }

    // 3. Fixing Products table (Updating category ENUM)
    $stmt = $pdo->query("DESCRIBE products");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $pdo->exec("ALTER TABLE products MODIFY COLUMN category ENUM('Shoes', 'Clothes', 'Watches', 'Accessories', 'Electronics') DEFAULT 'Accessories'");
    echo "<p style='color: green;'>✅ Updated 'category' ENUM in products table.</p>";

    echo "<h3>All Schema Fixes Applied Successfully!</h3>";
    echo "<p><a href='checkout.php'>Return to Checkout</a></p>";

} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
