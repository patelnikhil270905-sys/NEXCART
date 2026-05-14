<?php
// app/helpers/cart_helper.php

function sync_cart($pdo, $user_id) {
    try {
        // Automatically create the missing 'cart' table if it doesn't exist
        $pdo->exec("CREATE TABLE IF NOT EXISTS cart (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT DEFAULT 1,
            UNIQUE KEY unique_cart (user_id, product_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        )");

        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            // Load from DB to Session if session is empty
            $stmt = $pdo->prepare("SELECT product_id, quantity FROM cart WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $db_cart = $stmt->fetchAll();
            
            foreach ($db_cart as $item) {
                $_SESSION['cart'][$item['product_id']] = $item['quantity'];
            }
            return;
        }

        // Merge Session to DB
        foreach ($_SESSION['cart'] as $prod_id => $qty) {
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?) 
                                   ON DUPLICATE KEY UPDATE quantity = ?");
            $stmt->execute([$user_id, $prod_id, $qty, $qty]);
        }
    } catch (\PDOException $e) {
        // Suppress fatal 500 errors if syncing cart fails for any reason
        error_log("Cart Sync Error: " . $e->getMessage());
    }
}

function update_db_cart($pdo, $user_id, $product_id, $quantity) {
    if ($quantity <= 0) {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?) 
                               ON DUPLICATE KEY UPDATE quantity = ?");
        $stmt->execute([$user_id, $product_id, $quantity, $quantity]);
    }
}
?>
