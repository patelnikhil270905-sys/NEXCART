<?php
require_once 'config/db.php';
$stmt = $pdo->query("SELECT id, name, category, gender FROM products");
$products = $stmt->fetchAll();
foreach ($products as $p) {
    echo "ID: {$p['id']} | Name: {$p['name']} | Category: '{$p['category']}' | Gender: '{$p['gender']}'\n";
}
?>
