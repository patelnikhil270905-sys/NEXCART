<?php
// admin/orders.php
require_once 'header.php';

// Bulk actions
if (isset($_POST['bulk_action']) && isset($_POST['order_ids'])) {
    $action = $_POST['bulk_action'];
    $ids = $_POST['order_ids'];
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    
    $status = $action == 'complete' ? 'completed' : 'cancelled';
    
    if ($status === 'completed') {
        foreach ($ids as $id) {
            $stmt_ord = $pdo->prepare("SELECT user_id, total_amount, status FROM orders WHERE id = ?");
            $stmt_ord->execute([$id]);
            $order_data = $stmt_ord->fetch();
            
            if ($order_data && $order_data['status'] !== 'completed') {
                $points = floor($order_data['total_amount']);
                $pdo->prepare("UPDATE users SET loyalty_points = loyalty_points + ? WHERE id = ?")
                    ->execute([$points, $order_data['user_id']]);
            }
        }
    }

    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id IN ($placeholders)");
    $stmt->execute(array_merge([$status], $ids));
}

$status_filter = $_GET['status'] ?? '';
$query = "SELECT o.*, u.full_name as customer_name FROM orders o JOIN users u ON o.user_id = u.id";
if ($status_filter) {
    $query .= " WHERE o.status = '$status_filter'";
}
$query .= " ORDER BY o.created_at DESC";

$orders = $pdo->query($query)->fetchAll();
?>

<div class="admin-header">
    <div>
        <h1 style="margin:0;">Order <span style="color:var(--primary-color);">Management</span></h1>
        <p style="color:var(--text-muted); margin-top:5px;">Track and manage customer orders.</p>
    </div>
    <div style="display: flex; gap: 15px;">
        <form action="orders.php" method="GET" id="filterForm">
            <select name="status" onchange="this.form.submit()" style="padding: 12px 25px; border: 1px solid var(--border-color); border-radius: 12px; font-weight: 700; color: var(--text-color); background: #ffffff; cursor: pointer; font-size: 0.85rem; outline: none; box-shadow: var(--shadow-sm);">
                <option value="">All Orders</option>
                <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            </select>
        </form>
    </div>
</div>

<form action="orders.php" method="POST">
    <div class="admin-card">
        <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; gap: 12px;">
                <button type="submit" name="bulk_action" value="complete" class="btn-admin" style="background: #d1fae5; color: #047857; border: 1px solid #10b981;"><i class="fa-solid fa-check-double"></i> Mark Completed</button>
                <button type="submit" name="bulk_action" value="cancel" class="btn-admin" style="background: #fee2e2; color: #b91c1c; border: 1px solid #ef4444;"><i class="fa-solid fa-ban"></i> Void Selected</button>
            </div>
            <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 700;"><?php echo count($orders); ?> orders found</span>
        </div>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;"><input type="checkbox" onclick="toggleAll(this)" style="accent-color: var(--primary-color);"></th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><input type="checkbox" name="order_ids[]" value="<?php echo $order['id']; ?>" class="order-check" style="accent-color: var(--primary-color);"></td>
                        <td style="font-weight: 800; color: var(--primary-color);">#<?php echo $order['id']; ?></td>
                        <td style="font-weight: 700;"><?php echo $order['customer_name']; ?></td>
                        <td style="font-weight: 800;">$<?php echo format_price($order['total_amount']); ?></td>
                        <td style="font-size: 0.8rem; font-weight: 700; color: var(--text-muted);  letter-spacing: 0.5px;"><?php echo $order['payment_method']; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $order['status']; ?>">
                                <?php echo $order['status']; ?>
                            </span>
                        </td>
                        <td style="color: var(--text-muted); font-weight: 600;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        <td style="text-align: right;">
                            <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn-admin btn-admin-edit"><i class="fa-solid fa-file-invoice"></i> Details</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</form>

<script>
function toggleAll(source) {
    const checkboxes = document.getElementsByClassName('order-check');
    for (let i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = source.checked;
    }
}
</script>

    </div> <!-- Closing admin-main div from header.php -->
</body>
</html>
