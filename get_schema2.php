<?php
require_once 'config/db.php';
$stmt = $pdo->query("DESCRIBE product_images");
$cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
file_put_contents('schema_product_images.json', json_encode($cols, JSON_PRETTY_PRINT));
