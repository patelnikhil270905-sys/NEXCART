<?php
require 'config/db.php';
try {
    $stmt = $pdo->query("DESCRIBE products");
    echo "Columns in 'products' table:\n";
    foreach ($stmt->fetchAll() as $row) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
    echo "\nLatest 5 products:\n";
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 5");
    $results = $stmt->fetchAll();
    if (empty($results)) {
        echo "No products found.\n";
    } else {
        foreach ($results as $row) {
            print_r($row);
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
