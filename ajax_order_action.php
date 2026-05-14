<?php
// ajax_order_action.php
require_once 'config/init.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$order_id = $_POST['order_id'] ?? 0;

if (!$order_id) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Order ID']);
    exit;
}

// Verify order belongs to user
$stmt = $pdo->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    echo json_encode(['status' => 'error', 'message' => 'Order not found']);
    exit;
}

if ($action === 'cancel') {
    if ($order['status'] !== 'pending') {
        echo json_encode(['status' => 'error', 'message' => 'Only pending orders can be cancelled']);
        exit;
    }

    try {
        $pdo->beginTransaction();
        
        // Update order status
        $stmt_upd = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
        $stmt_upd->execute([$order_id]);

        // Restock items
        $stmt_items = $pdo->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
        $stmt_items->execute([$order_id]);
        $items = $stmt_items->fetchAll();

        $stmt_stock = $pdo->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
        foreach ($items as $item) {
            $stmt_stock->execute([$item['quantity'], $item['product_id']]);
        }

        $pdo->commit();
        echo json_encode(['status' => 'success', 'message' => 'Order cancelled successfully']);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => 'Failed to cancel order: ' . $e->getMessage()]);
    }
} elseif ($action === 'reorder') {
    // Re-add items to cart
    $stmt_items = $pdo->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
    $stmt_items->execute([$order_id]);
    $items = $stmt_items->fetchAll();

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    foreach ($items as $item) {
        if (isset($_SESSION['cart'][$item['product_id']])) {
            $_SESSION['cart'][$item['product_id']] += $item['quantity'];
        } else {
            $_SESSION['cart'][$item['product_id']] = $item['quantity'];
        }
    }

    echo json_encode(['status' => 'success', 'message' => 'Items added to cart', 'redirect' => 'cart.php']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
}
