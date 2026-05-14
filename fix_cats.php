<?php
require 'config/db.php';
$pdo->exec("UPDATE products SET category = 'Electronics' WHERE category = '' OR category IS NULL");
echo "Fixed empty categories.";
?>
