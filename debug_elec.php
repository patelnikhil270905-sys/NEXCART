<?php
require 'config/db.php';
$stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category = 'Electronics'");
$stmt->execute();
echo "Electronics count: " . $stmt->fetchColumn() . "\n";

$stmt = $pdo->prepare("SELECT id, name, image FROM products WHERE category = 'Electronics' LIMIT 10");
$stmt->execute();
foreach($stmt->fetchAll() as $r) {
    echo "ID: {$r['id']} | Name: {$r['name']} | Image: {$r['image']}\n";
}
?>
