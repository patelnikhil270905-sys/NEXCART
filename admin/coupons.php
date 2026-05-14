<?php
// admin/coupons.php
require_once 'header.php';
require_once '../includes/db_connect.php';

// Deletion logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM coupons WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: coupons.php');
    exit;
}

// Add Coupon logic
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_coupon'])) {
    $code = strtoupper(trim($_POST['code']));
    $type = $_POST['discount_type'];
    $value = $_POST['discount_value'];
    $min_amount = $_POST['min_order_amount'];
    $expires_at = $_POST['expires_at'];

    try {
        $stmt = $pdo->prepare("INSERT INTO coupons (code, discount_type, discount_value, min_order_amount, expires_at) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$code, $type, $value, $min_amount, $expires_at]);
        $message = "Coupon added successfully!";
    } catch (Exception $e) {
        $message = "Error: Code already exists or invalid data.";
    }
}

$coupons = $pdo->query("SELECT * FROM coupons ORDER BY expires_at DESC")->fetchAll();
?>

<div class="admin-header">
    <h1>Manage Coupons</h1>
    <button onclick="document.getElementById('addCouponForm').style.display = 'block'" class="btn-admin btn-admin-add"><i class="fa-solid fa-plus"></i> Create New Coupon</button>
</div>

<?php if ($message): ?>
    <div style="padding: 15px; background: #e6f7ff; border: 1px solid #91d5ff; border-radius: 5px; margin-bottom: 20px; font-weight: 500;"><?php echo $message; ?></div>
<?php endif; ?>

<!-- Add Coupon Form (Modal-like) -->
<div id="addCouponForm" class="admin-card" style="display: none; margin-bottom: 30px; border: 1px solid var(--primary-color);">
    <h2 style="margin-bottom: 20px;">Add New Discount Coupon</h2>
    <form action="coupons.php" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div>
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Coupon Code</label>
            <input type="text" name="code" required placeholder="SAVE20" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; ">
        </div>
        <div>
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Discount Type</label>
            <select name="discount_type" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                <option value="percentage">Percentage (%)</option>
                <option value="fixed">Fixed Amount ($)</option>
            </select>
        </div>
        <div>
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Discount Value</label>
            <input type="number" step="0.01" name="discount_value" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div>
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Min Order Amount ($)</label>
            <input type="number" step="0.01" name="min_order_amount" value="0" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div>
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Expiry Date</label>
            <input type="datetime-local" name="expires_at" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div style="grid-column: 1/-1; display: flex; gap: 10px;">
            <button type="submit" name="add_coupon" class="btn-admin btn-admin-add" style="width: auto;">SAVE COUPON</button>
            <button type="button" onclick="document.getElementById('addCouponForm').style.display = 'none'" class="btn-admin" style="background: #eee; color: #333; border: none;">CANCEL</button>
        </div>
    </form>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Type</th>
                <th>Value</th>
                <th>Min Order</th>
                <th>Expires</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($coupons as $coupon): 
                $is_expired = strtotime($coupon['expires_at']) < time();
            ?>
            <tr>
                <td style="font-weight: 700; color: var(--primary-color);"><?php echo $coupon['code']; ?></td>
                <td><?php echo ucfirst($coupon['discount_type']); ?></td>
                <td><?php echo $coupon['discount_type'] == 'percentage' ? $coupon['discount_value'] . '%' : '$' . format_price($coupon['discount_value']); ?></td>
                <td>$<?php echo format_price($coupon['min_order_amount']); ?></td>
                <td><?php echo date('M d, Y H:i', strtotime($coupon['expires_at'])); ?></td>
                <td>
                    <span class="badge" style="background: <?php echo $is_expired ? '#ffefef; color: #ff4343;' : '#f0fff4; color: #388e3c;'; ?>">
                        <?php echo $is_expired ? 'Expired' : 'Active'; ?>
                    </span>
                </td>
                <td>
                    <a href="coupons.php?delete=<?php echo $coupon['id']; ?>" class="btn-admin btn-admin-del" onclick="return confirm('Delete this coupon?')"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$coupons): ?>
                <tr><td colspan="7" style="text-align: center;">No coupons found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

    </div>
</body>
</html>
