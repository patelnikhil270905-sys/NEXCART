<?php
require_once 'config/db.php';
$stmt = $pdo->query("SELECT id, category, LENGTH(category) as len FROM products");
$products = $stmt->fetchAll();
foreach ($products as $p) {
    echo "ID: {$p['id']} | Category: '{$p['category']}' | Length: {$p['len']}\n";
}
?>
