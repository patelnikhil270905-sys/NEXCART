<?php
require_once 'config/db.php';
$recent_orders = $pdo->query("SELECT o.id, o.created_at, u.full_name as customer_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();
echo "ADMIN DASHBOARD VIEW:\n";
foreach ($recent_orders as $o) {
    echo "Order #{$o['id']} | Date: {$o['created_at']} | Customer: {$o['customer_name']}\n";
}
?>
