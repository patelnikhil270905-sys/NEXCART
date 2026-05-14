<?php
require_once 'config/db.php';
try {
    $stmt = $pdo->query("DESCRIBE orders");
    $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "COLUMNS IN ORDERS TABLE:\n";
    foreach ($cols as $col) {
        echo "- " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
