<?php
// ajax_cart.php
require_once 'config/init.php';

$action = $_POST['action'] ?? '';
$product_id = $_POST['product_id'] ?? 0;
$qty = (int)($_POST['quantity'] ?? 1);

if ($action == 'add' && $product_id > 0) {
    // Fetch current stock
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $stock = $stmt->fetchColumn();

    if ($stock <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'This item is currently out of stock.']);
        exit;
    }

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $requested_qty = $qty;
    $current_qty = isset($_SESSION['cart'][$product_id]) ? $_SESSION['cart'][$product_id] : 0;
    
    if (($current_qty + $requested_qty) > $stock) {
        echo json_encode(['status' => 'error', 'message' => 'Cannot add more. Only ' . $stock . ' units available.']);
        exit;
    }

    $_SESSION['cart'][$product_id] = $current_qty + $requested_qty;

    // Persist to DB if logged in
    if (isset($_SESSION['user_id'])) {
        update_db_cart($pdo, $_SESSION['user_id'], $product_id, $_SESSION['cart'][$product_id]);
    }

    $cart_count = array_sum($_SESSION['cart']);
    echo json_encode([
        'status' => 'success',
        'cart_count' => $cart_count,
        'message' => 'Product added to cart!'
    ]);
    exit;
}

if ($action == 'update' && $product_id > 0) {
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $stock = $stmt->fetchColumn();

    if ($qty > $stock) {
        echo json_encode(['status' => 'error', 'message' => "Only $stock units in stock."]);
        exit;
    }

    if ($qty <= 0) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        $_SESSION['cart'][$product_id] = $qty;
    }

    // Persist to DB if logged in
    if (isset($_SESSION['user_id'])) {
        update_db_cart($pdo, $_SESSION['user_id'], $product_id, $qty);
    }

    $cart_count = array_sum($_SESSION['cart']);
    echo json_encode([
        'status' => 'success',
        'cart_count' => $cart_count,
        'message' => 'Cart updated!'
    ]);
    exit;
}

if ($action == 'remove' && $product_id > 0) {
    unset($_SESSION['cart'][$product_id]);

    // Persist to DB if logged in
    if (isset($_SESSION['user_id'])) {
        update_db_cart($pdo, $_SESSION['user_id'], $product_id, 0);
    }

    $cart_count = array_sum($_SESSION['cart']);
    echo json_encode([
        'status' => 'success',
        'cart_count' => $cart_count,
        'message' => 'Item removed!'
    ]);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
?>
