<?php
require_once 'config/db.php';
$stmt = $pdo->query("SELECT * FROM products LIMIT 1");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) {
    echo implode(", ", array_keys($row));
} else {
    echo "No products found";
}
?>
