<?php
$conn = mysqli_connect("127.0.0.1", "root", "", "ecommerce_db");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully\n";
$sql = "TRUNCATE TABLE products";
if (mysqli_query($conn, $sql)) {
    echo "Table products truncated successfully\n";
} else {
    echo "Error truncating table: " . mysqli_error($conn) . "\n";
}
mysqli_close($conn);
?>
