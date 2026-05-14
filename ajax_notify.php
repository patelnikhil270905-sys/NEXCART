<?php
// ajax_notify.php
require_once 'config/init.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please login to use this feature.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];

    try {
        // Check if already registered
        $stmt = $pdo->prepare("SELECT id FROM product_notifications WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
        
        if ($stmt->fetch()) {
            echo json_encode(['status' => 'info', 'message' => 'You are already registered for this product notification.']);
            exit;
        }

        // Register for notification
        $stmt = $pdo->prepare("INSERT INTO product_notifications (user_id, product_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $product_id]);

        echo json_encode(['status' => 'success', 'message' => 'We will notify you once this item is back in stock!']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Something went wrong. Please try again.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
