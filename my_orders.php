<?php
// my_orders.php
require_once 'config/init.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch all orders for this user
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container" style="padding: 60px 0;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px;">
        <div>
            <h1 style="font-size: 2.5rem; letter-spacing: -1px; margin: 0;">My <span class="gradient-text">Orders</span></h1>
            <p style="color: var(--text-muted); margin-top: 10px; font-size: 1.1rem;">Your recent order history.</p>
        </div>
        <a href="products.php" class="btn btn-outline" style="width: auto; padding: 12px 30px;">GO BACK TO SHOP</a>
    </div>

    <?php if (empty($orders)): ?>
        <div style="text-align: center; background: var(--glass-bg); padding: 100px 40px; border-radius: var(--border-radius-lg); border: 1px solid var(--glass-border); backdrop-filter: blur(10px);">
            <i class="fa-solid fa-box-open" style="font-size: 4rem; color: var(--border-color); margin-bottom: 30px;"></i>
            <h2 style="font-size: 1.5rem; margin-bottom: 15px;">You have no orders</h2>
            <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 35px; max-width: 400px; margin-left: auto; margin-right: auto;">Start shopping to see your orders here.</p>
            <a href="products.php" class="btn btn-primary" style="width: auto; padding: 15px 40px;">START SHOPPING</a>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <?php foreach ($orders as $order): ?>
                <div style="background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: var(--border-radius-lg); padding: 35px; display: grid; grid-template-columns: 80px 1.5fr 1fr 1fr 1fr; gap: 30px; align-items: center; transition: var(--transition); backdrop-filter: blur(10px);" class="order-item-card-modern">
                    <div style="width: 80px; height: 80px; background: rgba(99, 102, 241, 0.05); border-radius: 15px; display: flex; align-items: center; justify-content: center; border: 1px solid var(--border-color);">
                        <i class="fa-solid fa-basket-shopping" style="font-size: 2rem; color: var(--primary-color); opacity: 0.3;"></i>
                    </div>

                    <div>
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                            <span style="font-size: 1.2rem; font-weight: 800; color: var(--text-color);">ORDER #<?php echo $order['id']; ?></span>
                        </div>
                        <div style="color: var(--text-muted); font-size: 0.9rem; font-weight: 600;">Ordered on <?php echo date('d F, Y', strtotime($order['created_at'])); ?></div>
                        <a href="generate_invoice.php?order_id=<?php echo $order['id']; ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 8px; margin-top: 15px; color: var(--primary-color); text-decoration: none; font-size: 0.8rem; font-weight: 800;  letter-spacing: 1px;">
                            <i class="fa-solid fa-file-pdf"></i> Download Invoice
                        </a>
                    </div>

                    <div style="text-align: center;">
                        <div style="font-size: 1.4rem; font-weight: 800; color: var(--text-color);">$<?php echo format_price($order['total_amount']); ?></div>
                        <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 5px;  letter-spacing: 1px; font-weight: 700;"><?php echo $order['payment_method']; ?></div>
                        <div style="margin-top: 10px;">
                            <span style="font-size: 0.7rem; font-weight: 800; padding: 4px 12px; border-radius: 50px;  letter-spacing: 1px; <?php echo $order['payment_status'] == 'Paid' ? 'background: rgba(56, 142, 60, 0.1); color: #2e7d32;' : 'background: rgba(245, 158, 11, 0.1); color: #ef6c00;'; ?>">
                                <?php echo $order['payment_status']; ?>
                            </span>
                        </div>
                    </div>

                    <div>
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            <div style="width: 12px; height: 12px; border-radius: 50%; background: <?php echo $order['status'] == 'completed' ? '#388e3c' : ($order['status'] == 'cancelled' ? '#ff4343' : 'var(--accent-color)'); ?>; box-shadow: 0 0 10px <?php echo $order['status'] == 'completed' ? 'rgba(56, 142, 60, 0.3)' : ($order['status'] == 'cancelled' ? 'rgba(255, 67, 67, 0.3)' : 'rgba(245, 158, 11, 0.3)'); ?>;"></div>
                            <span style="font-weight: 800; font-size: 1rem; color: var(--text-color); text-transform: capitalize;"><?php echo $order['status']; ?></span>
                        </div>
                        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0; line-height: 1.5;">
                            <?php echo $order['status'] == 'completed' ? 'Delivered successfully.' : ($order['status'] == 'cancelled' ? 'Order cancelled.' : 'On its way.'); ?>
                        </p>
                    </div>

                    <div style="text-align: right;">
                        <?php if ($order['status'] === 'pending'): ?>
                            <button onclick="handleOrderAction(<?php echo $order['id']; ?>, 'cancel')" class="btn btn-outline" style="border-color: #ff4444; color: #ff4444; font-size: 0.8rem; padding: 10px 20px;">CANCEL ORDER</button>
                        <?php else: ?>
                            <button onclick="handleOrderAction(<?php echo $order['id']; ?>, 'reorder')" class="btn btn-primary" style="font-size: 0.8rem; padding: 10px 20px;">ORDER AGAIN</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.order-item-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-color);
}
</style>

<script>
function handleOrderAction(orderId, action) {
    if (action === 'cancel' && !confirm('Are you sure you want to void this request?')) return;

    const formData = new FormData();
    formData.append('order_id', orderId);
    formData.append('action', action);

    fetch('ajax_order_action.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        showToast(data.message, data.status === 'success' ? 'success' : 'error');
        if (data.status === 'success') setTimeout(() => location.reload(), 1000);
    });
}
</script>

<?php include 'includes/footer.php'; ?>
