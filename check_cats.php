<?php
require 'config/db.php';
$stmt = $pdo->query("SELECT id, name, category FROM products WHERE id >= 100");
foreach($stmt->fetchAll() as $r) {
    echo "ID: {$r['id']} | Name: {$r['name']} | Category: '{$r['category']}'\n";
}
?>
