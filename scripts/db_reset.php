<?php
// scripts/db_reset.php
require_once __DIR__ . '/../config/init.php';

header('Content-Type: text/plain');

echo "--- DATABASE RESET STARTED ---\n";

try {
    // Standard Production approach for internal seeding tools:
    // Temporarily disable foreign key checks to allow TRUNCATE (which resets AI counters)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

    echo "Cleaning 'product_notifications'...\n";
    $pdo->exec("TRUNCATE TABLE product_notifications");

    echo "Cleaning 'order_items'...\n";
    $pdo->exec("TRUNCATE TABLE order_items");

    echo "Cleaning 'wishlist'...\n";
    $pdo->exec("TRUNCATE TABLE wishlist");

    echo "Cleaning 'products'...\n";
    $pdo->exec("TRUNCATE TABLE products");

    // Re-enable checks immediately
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    echo "✅ Database cleaned successfully. IDs reset to 1.\n";

} catch (PDOException $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    exit(1);
}

echo "--- DATABASE RESET FINISHED ---";
?>
