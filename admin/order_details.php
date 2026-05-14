<?php
// admin/order_details.php
require_once 'header.php';
require_once '../includes/db_connect.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

// Fetch Order
$stmt = $pdo->prepare("SELECT o.*, u.full_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    echo "Order not found.";
    exit;
}

// Fetch Items
$stmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->execute([$id]);
$items = $stmt->fetchAll();
?>

<div class="admin-header">
    <div>
        <h1 style="margin:0;">Acquisition <span style="color:var(--primary-color);">#<?php echo $order['id']; ?></span></h1>
        <p style="color:var(--text-muted); margin-top:5px;">Detailed breakdown of the customer's request.</p>
    </div>
    <div style="display: flex; gap: 15px;">
        <a href="../generate_invoice.php?order_id=<?php echo $order['id']; ?>" target="_blank" class="btn-admin" style="background: #f1f5f9; color: var(--text-color); border: 1px solid var(--border-color);">
            <i class="fa-solid fa-file-invoice"></i> VIEW INVOICE
        </a>
        <a href="orders.php" class="btn-admin btn-admin-edit" style="text-decoration: none;">
            <i class="fa-solid fa-arrow-left"></i> BACK TO REGISTRY
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
    <div>
        <div class="admin-card" style="margin-bottom: 30px;">
            <h2 style="margin-bottom: 30px; font-size: 1.2rem; letter-spacing: 1px;">CURATED ITEMS</h2>
            <div class="admin-table-container" style="background: transparent; border: none; padding: 0;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Item Details</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th style="text-align: right;">Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <div style="width: 50px; height: 50px; background: #f8fafc; border-radius: 10px; padding: 5px; border: 1px solid var(--border-color); display: flex; align-items: center; justify-content: center;">
                                        <img src="../assets/images/products/<?php echo $item['image']; ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;" onerror="this.src='../assets/images/placeholder.jpg'">
                                    </div>
                                    <div style="font-weight: 700;"><?php echo $item['name']; ?></div>
                                </div>
                            </td>
                            <td style="font-weight: 600;">$<?php echo format_price($item['price']); ?></td>
                            <td style="font-weight: 800; color: var(--primary-color);">x<?php echo $item['quantity']; ?></td>
                            <td style="text-align: right; font-weight: 800;">$<?php echo format_price($item['price'] * $item['quantity']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 40px; border-top: 1px solid var(--border-color); padding-top: 30px; display: flex; justify-content: flex-end;">
                <div style="width: 300px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-weight: 600;">
                        <span style="color: var(--text-muted);">Acquisition Value</span>
                        <span>$<?php echo format_price($order['total_amount'] + $order['discount']); ?></span>
                    </div>
                    <?php if ($order['discount'] > 0): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 20px; font-weight: 700; color: #10b981;">
                        <span>Member Discount</span>
                        <span>-$<?php echo format_price($order['discount']); ?></span>
                    </div>
                    <?php endif; ?>
                    <div style="display: flex; justify-content: space-between; font-size: 1.5rem; font-weight: 850; border-top: 1px solid var(--border-color); padding-top: 15px;">
                        <span>TOTAL</span>
                        <span style="color: var(--primary-color);">$<?php echo format_price($order['total_amount']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="admin-card" style="margin-bottom: 30px;">
            <h2 style="margin-bottom: 25px; font-size: 1rem; color: var(--text-muted);  letter-spacing: 2px;">CUSTOMER PROFILE</h2>
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--primary-gradient); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; color: white;">
                    <?php echo strtoupper(substr($order['full_name'], 0, 1)); ?>
                </div>
                <div>
                    <div style="font-size: 1.2rem; font-weight: 800;"><?php echo $order['full_name']; ?></div>
                    <div style="color: var(--text-muted); font-size: 0.85rem; font-weight: 500;"><?php echo $order['email']; ?></div>
                </div>
            </div>

            <div style="padding: 20px; background: var(--glass-bg); border-radius: 20px; border: 1px solid var(--glass-border); margin-bottom: 30px;">
                <h3 style="font-size: 0.7rem; font-weight: 850; color: var(--text-muted);  letter-spacing: 1.5px; margin-bottom: 15px;">DELIVERY DESTINATION</h3>
                <p style="font-weight: 600; line-height: 1.6; font-size: 0.95rem;">
                    <?php echo nl2br($order['shipping_address'] ?: 'N/A'); ?>
                </p>
                <?php if ($order['shipping_city'] || $order['shipping_state']): ?>
                    <div style="margin-top: 10px; display: flex; gap: 10px;">
                        <span style="background: #f1f5f9; padding: 5px 10px; border-radius: 8px; font-size: 0.75rem; font-weight: 700; color: var(--primary-color);">
                            <i class="fa-solid fa-location-dot"></i> <?php echo $order['shipping_city']; ?>
                        </span>
                        <span style="background: #f1f5f9; padding: 5px 10px; border-radius: 8px; font-size: 0.75rem; font-weight: 700; color: #a855f7;">
                            <i class="fa-solid fa-map"></i> <?php echo $order['shipping_state']; ?>
                        </span>
                    </div>
                <?php endif; ?>
            </div>

            <h3 style="font-size: 0.7rem; font-weight: 850; color: var(--text-muted);  letter-spacing: 1.5px; margin-bottom: 15px;">STATUS REGISTRY</h3>
            <form method="POST" action="update_order.php">
                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                <div style="margin-bottom: 25px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <span style="font-size: 0.85rem; font-weight: 600;">Payment: <b><?php echo strtoupper($order['payment_method']); ?></b></span>
                        <span class="badge" style="background: rgba(52, 211, 153, 0.1); color: #34d399;"><?php echo strtoupper($order['payment_status']); ?></span>
                    </div>
                    <select name="status" style="width: 100%; padding: 15px; background: #f8fafc; border: 1px solid var(--border-color); border-radius: 12px; color: var(--text-color); font-weight: 700; outline: none; transition: 0.3s; cursor: pointer;">
                        <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>PENDING</option>
                        <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>COMPLETED</option>
                        <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>CANCELLED</option>
                    </select>
                </div>
                <button type="submit" class="btn-admin btn-admin-add" style="width: 100%; justify-content: center; padding: 18px;">
                    <i class="fa-solid fa-cloud-arrow-up"></i> UPDATE STATUS
                </button>
            </form>
        </div>
    </div>
</div>

    </div> <!-- Closing admin-main div from header.php -->
</body>
</html>
