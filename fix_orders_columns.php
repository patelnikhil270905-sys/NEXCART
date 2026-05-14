<?php
// fix_orders_columns.php
require_once 'config/db.php';

try {
    echo "Checking 'orders' table columns...\n";
    $stmt = $pdo->query("DESCRIBE orders");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('shipping_city', $columns)) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN shipping_city VARCHAR(100) AFTER shipping_address");
        echo "✅ Added 'shipping_city' column.\n";
    }

    if (!in_array('shipping_state', $columns)) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN shipping_state VARCHAR(100) AFTER shipping_city");
        echo "✅ Added 'shipping_state' column.\n";
    }

    if (!in_array('payment_id', $columns)) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN payment_id VARCHAR(100) AFTER payment_method");
        echo "✅ Added 'payment_id' column.\n";
    }

    echo "Orders table schema is up to date.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
