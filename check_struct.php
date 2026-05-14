<?php
require 'config/db.php';
$stmt = $pdo->query("DESCRIBE products");
foreach($stmt->fetchAll() as $r) {
    print_r($r);
}
?>
