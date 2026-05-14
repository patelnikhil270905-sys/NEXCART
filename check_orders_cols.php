<?php
// check_orders_cols.php
require_once 'config/db.php';
try {
    $stmt = $pdo->query("DESCRIBE orders");
    $cols = $stmt->fetchAll();
    echo "Columns in 'orders' table:\n";
    foreach ($cols as $col) {
        echo "- " . $col['Field'] . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
