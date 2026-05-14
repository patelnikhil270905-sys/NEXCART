<?php
require 'config/db.php';
$stmt = $pdo->query("SELECT id, name, category, HEX(category) as hex_cat FROM products WHERE category = '' OR category IS NULL LIMIT 5");
foreach($stmt->fetchAll() as $r) {
    echo "ID: {$r['id']} | Name: {$r['name']} | Cat: '{$r['category']}' | Hex: {$r['hex_cat']}\n";
}
?>
