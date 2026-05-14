<?php
// admin/update_order.php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    // If status is completed, award loyalty points (1 point per $1)
    if ($status === 'completed') {
        $stmt_ord = $pdo->prepare("SELECT user_id, total_amount, status FROM orders WHERE id = ?");
        $stmt_ord->execute([$order_id]);
        $order_data = $stmt_ord->fetch();
        
        // Only award if it wasn't already completed
        if ($order_data && $order_data['status'] !== 'completed') {
            $points = floor($order_data['total_amount']);
            $stmt_u = $pdo->prepare("UPDATE users SET loyalty_points = loyalty_points + ? WHERE id = ?");
            $stmt_u->execute([$points, $order_data['user_id']]);
        }
    }

    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);

    header("Location: order_details.php?id=" . $order_id);
    exit;
}
