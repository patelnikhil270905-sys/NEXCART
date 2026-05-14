<?php
// submit_review.php
require_once 'config/init.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Please login to submit a review.']);
        exit;
    }

    // CSRF Check
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode(['status' => 'error', 'message' => 'Security validation failed.']);
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $product_id = (int)$_POST['product_id'];
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($rating < 1 || $rating > 5 || empty($comment)) {
        echo json_encode(['status' => 'error', 'message' => 'Please provide a valid rating and comment.']);
        exit;
    }

    // Check if already reviewed
    $stmt_check = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ?");
    $stmt_check->execute([$user_id, $product_id]);
    if ($stmt_check->fetch()) {
        echo json_encode(['status' => 'error', 'message' => 'You have already reviewed this product.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, product_id, rating, comment) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$user_id, $product_id, $rating, $comment])) {
        echo json_encode(['status' => 'success', 'message' => 'Review submitted successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error submitting review.']);
    }
}
?>
