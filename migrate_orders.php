<?php
require_once 'config/db.php';
try {
    // Add missing columns to orders table
    $pdo->exec("ALTER TABLE orders ADD COLUMN IF NOT EXISTS shipping_city VARCHAR(100) AFTER shipping_address");
    $pdo->exec("ALTER TABLE orders ADD COLUMN IF NOT EXISTS shipping_state VARCHAR(100) AFTER shipping_city");
    $pdo->exec("ALTER TABLE orders ADD COLUMN IF NOT EXISTS discount DECIMAL(10,2) DEFAULT 0.00 AFTER total_amount");
    $pdo->exec("ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_method VARCHAR(50) AFTER status");
    
    echo "Orders table updated successfully with shipping_city and other missing columns.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
