<?php
require 'config/db.php';
$stmt = $pdo->query("SELECT id, name, image FROM products LIMIT 5");
foreach($stmt->fetchAll() as $r) {
    echo "ID: {$r['id']} | Name: {$r['name']} | Image: {$r['image']}\n";
}
?>
