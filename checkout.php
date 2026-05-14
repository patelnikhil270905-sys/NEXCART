<?php
// checkout.php
require_once 'config/init.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Redirect if cart is empty (unless returning from successful order)
if (empty($_SESSION['cart']) && !isset($_GET['success'])) {
    header('Location: products.php');
    exit;
}

$message = $_SESSION['order_success'] ?? '';
unset($_SESSION['order_success']);
$total = 0;

// Fetch product details for the cart
$products = [];
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();

    foreach ($products as $product) {
        if (isset($_SESSION['cart'][$product['id']])) {
            $total += $product['price'] * $_SESSION['cart'][$product['id']];
        }
    }
}

$discount = $_SESSION['applied_coupon']['discount'] ?? 0;
$payable_total = $total - $discount;

// Handle Place Order logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $message = "Security validation failed. Please try again.";
    } else {
        $address_id = $_POST['address_id'] ?? 0;
        $payment_method = $_POST['payment_method'] ?? '';
        
        $stmt_addr = $pdo->prepare("SELECT * FROM user_addresses WHERE id = ? AND user_id = ?");
        $stmt_addr->execute([$address_id, $_SESSION['user_id']]);
        $addr = $stmt_addr->fetch();
        
        if (!$addr) {
            $message = "Please select a valid delivery address.";
        } elseif (empty($payment_method)) {
            $message = "Please select a payment method.";
        } else {
            $shipping_address = $addr['full_name'] . ", " . $addr['address_line1'] . ($addr['address_line2'] ? ", " . $addr['address_line2'] : "") . ", " . $addr['city'] . ", " . $addr['state'] . " - " . $addr['pincode'] . ". Phone: " . $addr['phone'];
            $shipping_city = $addr['city'];
            $shipping_state = $addr['state'];

            try {
                $pdo->beginTransaction();

                // Double check stock for each item
                foreach ($products as $product) {
                    $qty = $_SESSION['cart'][$product['id']];
                    if ($product['stock'] < $qty) {
                        throw new Exception("Product '" . $product['name'] . "' is out of stock.");
                    }
                }

                $stmt = $pdo->prepare("INSERT INTO `orders` (`user_id`, `total_amount`, `discount`, `status`, `shipping_address`, `shipping_city`, `shipping_state`, `payment_method`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$_SESSION['user_id'], $payable_total, $discount, 'pending', $shipping_address, $shipping_city, $shipping_state, $payment_method]);
                $order_id = $pdo->lastInsertId();

                $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt_stock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

                foreach ($products as $product) {
                    $qty = $_SESSION['cart'][$product['id']];
                    $stmt_item->execute([$order_id, $product['id'], $qty, $product['price']]);
                    $stmt_stock->execute([$qty, $product['id']]);
                }

                $pdo->commit();
                unset($_SESSION['cart']);
                unset($_SESSION['applied_coupon']);
                
                if ($payment_method === 'Razorpay' || $payment_method === 'Net Banking' || $payment_method === 'UPI') {
                    header("Location: payment.php?order_id=" . $order_id);
                    exit;
                }

                $_SESSION['order_success'] = "Order placed successfully! Order ID: #" . $order_id;
                
                // Send Invoice Email
                require_once 'app/helpers/order_mail_helper.php';
                OrderMailHelper::sendOrderInvoice($pdo, $order_id);

                header("Location: checkout.php?success=1");
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $message = "Error: " . $e->getMessage();
            }
        }
    }
}

// Fetch saved addresses for the current user
$stmt = $pdo->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC");
$stmt->execute([$_SESSION['user_id']]);
$saved_addresses = $stmt->fetchAll();

// Check for success message from redirect
if (isset($_GET['success']) && isset($_SESSION['order_success'])) {
    $message = $_SESSION['order_success'];
    unset($_SESSION['order_success']);
}

include 'includes/header.php';
?>

<div class="container" style="padding: 60px 0;">
    <div class="page-header">
        <div>
            <h1 class="page-title">Complete Your <span class="gradient-text">Order</span></h1>
            <p style="color: var(--text-muted); margin-top: 10px; font-size: 1.1rem;">Finish your purchase by providing the details below.</p>
        </div>
    </div>

    <div class="checkout-layout">
        <!-- Left: Checkout Steps -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            <!-- Step 1: Account -->
            <div style="background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: var(--border-radius-lg); backdrop-filter: blur(10px); overflow: hidden;">
                <div style="background: rgba(99, 102, 241, 0.1); padding: 20px 30px; border-bottom: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <span style="background: var(--primary-gradient); color: white; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; font-weight: 800; border-radius: 50%;">1</span>
                        <span style="font-weight: 800;  letter-spacing: 1px; font-size: 0.85rem;">Account Details</span>
                    </div>
                    <i class="fa-solid fa-circle-check" style="color: #388e3c; font-size: 1.2rem;"></i>
                </div>
                <div style="padding: 30px; display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <div style="font-size: 1.1rem; font-weight: 700; color: var(--text-color);"><?php echo $_SESSION['user_name']; ?></div>
                        <div style="font-size: 0.9rem; color: var(--text-muted);">Logged in via Secure Authentication</div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Delivery Address -->
            <div style="background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: var(--border-radius-lg); backdrop-filter: blur(10px); overflow: hidden;">
                <div style="background: rgba(99, 102, 241, 0.1); padding: 20px 30px; border-bottom: 1px solid var(--glass-border); display: flex; align-items: center; gap: 15px;">
                    <span style="background: var(--primary-gradient); color: white; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; font-weight: 800; border-radius: 50%;">2</span>
                    <span style="font-weight: 800;  letter-spacing: 1px; font-size: 0.85rem;">Shipping Address</span>
                </div>
                <div style="padding: 30px;">
                    <form action="checkout.php" method="POST" id="checkoutForm">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <input type="hidden" name="place_order" value="1">
                        
                        <?php if (empty($saved_addresses)): ?>
                            <div style="text-align: center; padding: 40px; background: rgba(245, 158, 11, 0.05); border: 1px dashed var(--accent-color); border-radius: var(--border-radius-md); margin-bottom: 20px;">
                                <p style="margin-bottom: 20px; color: var(--text-muted);">No delivery destinations found in your profile.</p>
                                <a href="profile.php?tab=addresses" class="btn btn-outline" style="width: auto;">Add New Address</a>
                            </div>
                        <?php else: ?>
                            <div style="display: grid; gap: 20px;">
                                <?php foreach ($saved_addresses as $addr): ?>
                                    <label class="addr-card-modern">
                                        <input type="radio" name="address_id" value="<?php echo $addr['id']; ?>" <?php echo $addr['is_default'] ? 'checked' : ''; ?>>
                                        <div class="addr-content">
                                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                                                <div style="font-weight: 800; font-size: 1.1rem;"><?php echo $addr['full_name']; ?></div>
                                                <span style="background: var(--primary-color); color: white; padding: 2px 10px; font-size: 0.7rem; font-weight: 800; border-radius: 50px; "><?php echo $addr['is_default'] ? 'DEFAULT' : 'HOME'; ?></span>
                                            </div>
                                            <div style="color: var(--text-muted); font-size: 1rem; line-height: 1.6;">
                                                <?php echo $addr['address_line1']; ?>, <?php echo $addr['city']; ?>, <?php echo $addr['state']; ?><br>
                                                Pincode: <b><?php echo $addr['pincode']; ?></b> | Tel: <b><?php echo $addr['phone']; ?></b>
                                            </div>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div style="margin-top: 50px;">
                            <h3 style="font-size: 0.75rem; font-weight: 800;  letter-spacing: 2px; color: var(--text-muted); margin-bottom: 25px;">Payment Method</h3>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px;">
                                <label class="payment-card-modern">
                                    <input type="radio" name="payment_method" value="Cash on Delivery" checked>
                                    <div class="payment-content">
                                        <i class="fa-solid fa-hand-holding-dollar"></i>
                                        <span>Cash on Delivery</span>
                                    </div>
                                </label>
                                <label class="payment-card-modern">
                                    <input type="radio" name="payment_method" value="Razorpay">
                                    <div class="payment-content">
                                        <i class="fa-solid fa-credit-card"></i>
                                        <span>Card Payment</span>
                                    </div>
                                </label>
                                <label class="payment-card-modern">
                                    <input type="radio" name="payment_method" value="Net Banking">
                                    <div class="payment-content">
                                        <i class="fa-solid fa-building-columns"></i>
                                        <span>Net Banking</span>
                                    </div>
                                </label>
                                <label class="payment-card-modern">
                                    <input type="radio" name="payment_method" value="UPI">
                                    <div class="payment-content">
                                        <i class="fa-solid fa-mobile-screen-button"></i>
                                        <span>UPI Payment</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div style="margin-top: 60px; padding-top: 30px; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                            <div style="font-size: 0.85rem; color: var(--text-muted); max-width: 300px;">By confirming, you agree to our Terms and Conditions.</div>
                            <button type="submit" name="place_order" id="placeOrderBtn" class="btn btn-primary" style="padding: 20px 60px; font-size: 1rem;">PLACE ORDER</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right: Investment Details -->
        <div style="position: sticky; top: 120px; display: flex; flex-direction: column; gap: 30px;">
            <div style="background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: var(--border-radius-lg); padding: 40px; backdrop-filter: blur(10px); box-shadow: var(--shadow-lg);">
                <h2 style="font-size: 0.8rem; font-weight: 800;  letter-spacing: 2px; color: var(--text-muted); margin-bottom: 35px;">Order Summary</h2>
                
                <div style="display: flex; flex-direction: column; gap: 25px; margin-bottom: 35px; max-height: 250px; overflow-y: auto; padding-right: 15px;">
                    <?php foreach ($products as $p): ?>
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div style="flex: 1;">
                                <div style="font-weight: 700; color: var(--text-color); margin-bottom: 3px;"><?php echo $p['name']; ?></div>
                                <div style="font-size: 0.85rem; color: var(--text-muted);">Quantity: <b><?php echo $_SESSION['cart'][$p['id']]; ?></b></div>
                            </div>
                            <div style="font-weight: 800; color: var(--text-color);">$<?php echo format_price($p['price'] * $_SESSION['cart'][$p['id']]); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <hr style="border: 0; border-top: 1px solid var(--border-color); margin-bottom: 30px;">

                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: flex; justify-content: space-between; font-size: 1.05rem;">
                        <span style="color: var(--text-muted); font-weight: 600;">Subtotal</span>
                        <span style="font-weight: 700; color: var(--text-color);">$<?php echo format_price($total * 1.4); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 1.05rem; color: #10b981;">
                        <span style="font-weight: 700;">Club Discount (-40%)</span>
                        <span style="font-weight: 800;">-$<?php echo format_price($total * 0.4); ?></span>
                    </div>
                    <?php if ($discount > 0): ?>
                    <div style="display: flex; justify-content: space-between; font-size: 1.05rem; color: var(--primary-color);">
                        <span style="font-weight: 700;">Coupon Discount</span>
                        <span style="font-weight: 800;">-$<?php echo format_price($discount); ?></span>
                    </div>
                    <?php endif; ?>
                    <div style="display: flex; justify-content: space-between; font-size: 1.05rem;">
                        <span style="color: var(--text-muted); font-weight: 600;">Shipping</span>
                        <span style="color: #10b981; font-weight: 800;">FREE</span>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-top: 35px;">
                    <span style="font-size: 1.1rem; font-weight: 800;">Payable</span>
                    <span style="font-size: 2.2rem; font-weight: 800; color: var(--text-color);">$<?php echo format_price($payable_total); ?></span>
                </div>
            </div>
            
            <div style="background: var(--bg-color); border: 1px solid var(--border-color); border-radius: var(--border-radius-lg); padding: 30px; text-align: center; border: 1px dashed var(--primary-color);">
                <i class="fa-solid fa-shield-halved" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 20px;"></i>
                <h3 style="font-size: 1rem; margin-bottom: 10px;">Secure Transaction</h3>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0; line-height: 1.6;">Your investment is protected by bank-level encryption and secure payment gateways.</p>
            </div>
        </div>
    </div>
</div>

<?php if (strpos($message, 'successfully') !== false): ?>
    <div id="successModal" style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(12px); display: flex; align-items: center; justify-content: center; z-index: 10000; animation: fadeIn 0.5s ease;">
        <div style="background: white; padding: 60px; border-radius: 30px; text-align: center; max-width: 550px; width: 90%; box-shadow: 0 40px 80px rgba(0,0,0,0.4); animation: slideInModern 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);">
            <div style="width: 120px; height: 120px; background: var(--primary-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 40px; color: white; font-size: 4rem; box-shadow: 0 20px 40px rgba(99, 102, 241, 0.3);">
                <i class="fa-solid fa-check"></i>
            </div>
            <h2 style="margin-bottom: 20px; font-weight: 800; color: var(--text-color); font-size: 2.2rem; letter-spacing: -1px;">Order Successful!</h2>
            <p style="color: var(--text-muted); margin-bottom: 45px; line-height: 1.8; font-size: 1.1rem;"><?php echo $message; ?>. Your items are being prepared for delivery.</p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <a href="my_orders.php" class="btn btn-primary" style="padding: 18px; justify-content: center;">VIEW MY ORDERS</a>
                <a href="index.php" class="btn btn-outline" style="padding: 18px; justify-content: center;">CLOSE</a>
            </div>
        </div>
    </div>
<?php elseif ($message): ?>
    <script>document.addEventListener('DOMContentLoaded', () => showToast("<?php echo addslashes($message); ?>", "error"));</script>
<?php endif; ?>

<style>
.addr-card-modern { display: block; cursor: pointer; position: relative; }
.addr-card-modern input { position: absolute; opacity: 0; }
.addr-content { 
    background: white; border: 2px solid var(--border-color); border-radius: 15px; padding: 25px; transition: 0.3s;
}
.addr-card-modern input:checked + .addr-content {
    border-color: var(--primary-color); background: rgba(99, 102, 241, 0.02); box-shadow: var(--shadow-md);
}

.payment-card-modern { display: block; cursor: pointer; position: relative; }
.payment-card-modern input { position: absolute; opacity: 0; }
.payment-content {
    background: white; border: 2px solid var(--border-color); border-radius: 15px; padding: 25px; transition: 0.3s;
    display: flex; flex-direction: column; align-items: center; gap: 12px; font-weight: 800;  font-size: 0.75rem; letter-spacing: 1px; color: var(--text-muted);
}
.payment-content i { font-size: 2rem; color: var(--border-color); transition: 0.3s; }
.payment-card-modern input:checked + .payment-content {
    border-color: var(--primary-color); background: rgba(99, 102, 241, 0.02); color: var(--primary-color);
}
.payment-card-modern input:checked + .payment-content i { color: var(--primary-color); }

@keyframes slideInModern { 
    from { transform: translateY(60px) scale(0.9); opacity: 0; }
    to { transform: translateY(0) scale(1); opacity: 1; }
}

.checkout-grid { display: grid; grid-template-columns: 1.6fr 1fr; gap: 40px; align-items: start; }
@media (max-width: 1024px) { .checkout-grid { grid-template-columns: 1fr; } }
</style>

<script>
document.getElementById('checkoutForm')?.addEventListener('submit', function() {
    const btn = document.getElementById('placeOrderBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> PROCESSING...';
});
</script>

<?php include 'includes/footer.php'; ?>
