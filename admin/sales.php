<?php
// admin/sales.php
require_once 'header.php';
require_once '../includes/db_connect.php';

// Total Revenue
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'completed'")->fetchColumn() ?: 0;

// Monthly Sales
$monthly_sales = $pdo->query("SELECT DATE_FORMAT(created_at, '%M %Y') as month, SUM(total_amount) as total FROM orders WHERE status = 'completed' GROUP BY month ORDER BY created_at DESC")->fetchAll();

// Top Products
$top_products = $pdo->query("SELECT p.name, SUM(oi.quantity) as total_sold FROM order_items oi JOIN products p ON oi.product_id = p.id GROUP BY p.id ORDER BY total_sold DESC LIMIT 5")->fetchAll();
?>

<div class="admin-header">
    <h1>Sales Analytics</h1>
    <div class="admin-user-info">
        Lifetime Revenue: <strong>$<?php echo format_price($total_revenue); ?></strong>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
    <div class="admin-card">
        <h2 style="margin-bottom: 20px;">Monthly Revenue</h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($monthly_sales as $sale): ?>
                <tr>
                    <td><?php echo $sale['month']; ?></td>
                    <td style="font-weight: 600; color: #2ecc71;">$<?php echo format_price($sale['total']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <h2 style="margin-bottom: 20px;">Best Selling Products</h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Units Sold</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($top_products as $prod): ?>
                <tr>
                    <td><?php echo $prod['name']; ?></td>
                    <td><?php echo $prod['total_sold']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

    </div> <!-- Closing admin-main div from header.php -->
</body>
</html>
