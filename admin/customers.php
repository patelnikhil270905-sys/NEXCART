<?php
// admin/customers.php
require_once 'header.php';
require_once '../includes/db_connect.php';

$stmt = $pdo->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC");
$customers = $stmt->fetchAll();
?>

<div class="admin-header">
    <h1>Manage Customers</h1>
    <div class="admin-user-info">
        Total Customers: <strong><?php echo count($customers); ?></strong>
    </div>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Registered Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $customer): ?>
            <tr>
                <td>#<?php echo $customer['id']; ?></td>
                <td style="font-weight: 500;"><?php echo $customer['full_name']; ?></td>
                <td><?php echo $customer['email']; ?></td>
                <td><?php echo date('M d, Y', strtotime($customer['created_at'])); ?></td>
                <td><span class="badge" style="background: #e8f5e9; color: #2e7d32;">Active</span></td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$customers): ?>
                <tr><td colspan="5" style="text-align: center;">No customers found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

    </div> <!-- Closing admin-main div from header.php -->
</body>
</html>
