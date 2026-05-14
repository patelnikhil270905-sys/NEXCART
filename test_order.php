<?php
require_once 'config/db.php';
session_start();
$_SESSION['user_id'] = 4; // Nikhil Patel

$payable_total = 100.00;
$discount = 0;
$shipping_address = "Diagnostic Test Address";
$payment_method = "Cash on Delivery";

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO `orders` (`user_id`, `total_amount`, `discount`, `status`, `shipping_address`, `payment_method`) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $payable_total, $discount, 'pending', $shipping_address, $payment_method]);
    $order_id = $pdo->lastInsertId();
    echo "Order Inserted! ID: $order_id\n";
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error: " . $e->getMessage() . "\n";
}
?>
