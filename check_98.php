<?php
require 'config/db.php';
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = 98");
$stmt->execute();
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if ($product) {
    echo "Found Product 98:\n";
    print_r($product);
} else {
    echo "Product 98 NOT FOUND.\n";
}
?>
