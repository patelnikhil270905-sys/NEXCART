<?php
require_once 'config/db.php';
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
$pdo->exec("TRUNCATE TABLE products");
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
echo "Products table truncated safely.";
?>
