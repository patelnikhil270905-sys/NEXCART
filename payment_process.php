<?php
// payment_process.php
require_once 'config/init.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pay_now'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        header("Location: checkout.php");
        exit;
    }

    $order_id = $_POST['order_id'];

    // In production, verify the signature here
    // For now, we simulate a successful payment
    $stmt = $pdo->prepare("UPDATE orders SET payment_status = 'Paid', status = 'completed' WHERE id = ? AND user_id = ?");
    if ($stmt->execute([$order_id, $_SESSION['user_id']])) {
        $_SESSION['order_success'] = "Payment successful! Your order #$order_id has been confirmed.";
        
        // Send Invoice Email
        require_once 'app/helpers/order_mail_helper.php';
        OrderMailHelper::sendOrderInvoice($pdo, $order_id);

        header("Location: checkout.php?success=1");
    } else {
        header("Location: checkout.php?error=payment_failed");
    }
    exit;
}
header("Location: index.php");
exit;
?>
