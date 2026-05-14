<?php
// diag_mail.php
require_once 'config/db.php';
require_once 'app/helpers/order_mail_helper.php';

// Find the last order ID
$stmt = $pdo->query("SELECT id FROM orders ORDER BY id DESC LIMIT 1");
$order = $stmt->fetch();

if (!$order) {
    die("No orders found to test with.");
}

$order_id = $order['id'];
echo "Testing mail for Order #$order_id\n";

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Run the mail sender
$success = OrderMailHelper::sendOrderInvoice($pdo, $order_id);

if ($success) {
    echo "Mail sending reported SUCCESS.\n";
} else {
    echo "Mail sending reported FAILURE.\n";
}

// Check the log file
$log_file = 'logs/mail_debug.log';
if (file_exists($log_file)) {
    echo "\nContent of $log_file:\n";
    echo file_get_contents($log_file);
} else {
    echo "\n$log_file does not exist.\n";
}
?>
