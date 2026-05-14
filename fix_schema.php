<?php
require_once 'config/db.php';

echo "<h2>Fixing Database Schema...</h2>";

try {
    // 1. Check columns in products table
    $stmt = $pdo->query("DESCRIBE products");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Current columns: " . implode(", ", $columns) . "<br>";

    // Fix 'title' -> 'name'
    if (in_array('title', $columns) && !in_array('name', $columns)) {
        $pdo->exec("ALTER TABLE products CHANGE title name VARCHAR(255)");
        echo "✅ Renamed 'title' to 'name'<br>";
    }

    // Add 'category' if missing (and maybe drop category_id)
    if (!in_array('category', $columns)) {
        $pdo->exec("ALTER TABLE products ADD category ENUM('Shoes', 'Clothes', 'Watches', 'Accessories', 'Electronics') DEFAULT 'Accessories'");
        echo "✅ Added 'category' column<br>";
        
        // Transfer data if category_id exists (simplistic mapping)
        if (in_array('category_id', $columns)) {
            // Mapping sample: 1->Electronics, 2->Clothes, etc.
            $pdo->exec("UPDATE products SET category = 'Electronics' WHERE category_id = 1");
            $pdo->exec("UPDATE products SET category = 'Clothes' WHERE category_id = 2");
            echo "✅ Migrated some category data<br>";
        }
    } else {
        // Ensure ENUM is correct (Electronics might be missing)
        $pdo->exec("ALTER TABLE products MODIFY COLUMN category ENUM('Shoes', 'Clothes', 'Watches', 'Accessories', 'Electronics') DEFAULT 'Accessories'");
        echo "✅ Updated 'category' ENUM options<br>";
    }

    // Add 'gender' if missing
    if (!in_array('gender', $columns)) {
        $pdo->exec("ALTER TABLE products ADD gender ENUM('Male', 'Female', 'Unisex') DEFAULT 'Unisex'");
        echo "✅ Added 'gender' column<br>";
    }

    // Add 'stock' if missing
    if (!in_array('stock', $columns)) {
        $pdo->exec("ALTER TABLE products ADD stock INT DEFAULT 0");
        echo "✅ Added 'stock' column<br>";
    }

    // Add 'description' if missing
    if (!in_array('description', $columns)) {
        $pdo->exec("ALTER TABLE products ADD description TEXT");
        echo "✅ Added 'description' column<br>";
    }

    echo "<h3>Schema Fixed!</h3>";
    
    // 2. Check if products are empty or invalid
    $count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($count == 0 || $count < 5) {
        echo "<p>Your product list is empty or very small. Would you like to seed 125 premium products?</p>";
        echo "<a href='seed_products_v2.php' style='padding: 10px 20px; background: #2874f0; color: white; text-decoration: none; border-radius: 4px;'>🚀 Seed 125 Products</a>";
    } else {
        echo "<p>Total Products: $count</p>";
        echo "<a href='admin/products.php'>Go to Admin Panel</a>";
    }

} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
