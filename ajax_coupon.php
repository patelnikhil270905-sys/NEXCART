<?php
// ajax_coupon.php
require_once 'config/init.php';

$code = trim($_POST['code'] ?? '');
$total = (float)($_POST['total'] ?? 0);

if (empty($code)) {
    echo json_encode(['status' => 'error', 'message' => 'Please enter a coupon code.']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND expires_at > NOW()");
$stmt->execute([$code]);
$coupon = $stmt->fetch();

if (!$coupon) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid or expired coupon code.']);
    exit;
}

if ($total < $coupon['min_order_amount']) {
    echo json_encode(['status' => 'error', 'message' => 'Minimum order amount for this coupon is $' . $coupon['min_order_amount']]);
    exit;
}

$discount = 0;
if ($coupon['discount_type'] == 'percentage') {
    $discount = ($total * $coupon['discount_value']) / 100;
} else {
    $discount = $coupon['discount_value'];
}

$_SESSION['applied_coupon'] = [
    'code' => $code,
    'discount' => $discount,
    'id' => $coupon['id']
];

echo json_encode([
    'status' => 'success',
    'message' => 'Coupon applied successfully!',
    'discount' => $discount,
    'new_total' => $total - $discount
]);
?>
