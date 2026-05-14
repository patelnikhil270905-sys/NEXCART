<?php
require_once 'config/db.php';
$res = $pdo->query('SHOW TABLE STATUS WHERE Name = "orders"')->fetch();
echo "Orders AI: " . $res['Auto_increment'] . "\n";
$res = $pdo->query('SHOW TABLE STATUS WHERE Name = "order_items"')->fetch();
echo "Items AI: " . $res['Auto_increment'] . "\n";
?>
