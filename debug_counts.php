<?php
require 'config/db.php';
$stmt = $pdo->query("SELECT category, COUNT(*) as count FROM products GROUP BY category");
foreach($stmt->fetchAll() as $r) {
    echo "Category: {$r['category']} | Count: {$r['count']}\n";
}
?>
