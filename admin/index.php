<?php
// admin/index.php
require_once 'header.php';

// Fetch stats
$product_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$order_count = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'completed'")->fetchColumn() ?: 0;
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

// Low stock alert
$low_stock_products = $pdo->query("SELECT * FROM products WHERE stock < 5 LIMIT 5")->fetchAll();

// Recent orders
$recent_orders = $pdo->query("SELECT o.*, u.full_name as customer_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();

// Chart Data: Revenue for last 7 days
$chart_query = "
    SELECT DATE(created_at) as date, SUM(total_amount) as total 
    FROM orders 
    WHERE status = 'completed' AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date ASC
";
$chart_data = $pdo->query($chart_query)->fetchAll();
$dates = [];
$revenues = [];
foreach ($chart_data as $row) {
    $dates[] = date('M d', strtotime($row['date']));
    $revenues[] = $row['total'];
}
?>

<?php
// Regional Sales Data
$db = Database::getInstance();
$regional_sales = $db->fetchAll("
    SELECT shipping_state as region, SUM(total_amount) as total, COUNT(*) as orders
    FROM orders 
    WHERE status = 'completed' AND shipping_state IS NOT NULL
    GROUP BY shipping_state
    ORDER BY total DESC
    LIMIT 5
");

$max_regional_sales = !empty($regional_sales) ? $regional_sales[0]['total'] : 1;
?>

<div class="admin-header">
    <div>
        <h1 style="margin:0;">Store <span style="color:var(--primary-color);">Overview</span></h1>
        <p style="color:var(--text-muted); margin-top:5px;">Manage your products, orders, and sales performance.</p>
    </div>
    <div class="admin-user-info">
        Welcome back, <strong style="color:var(--text-color);"><?php echo $_SESSION['user_name']; ?></strong>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; margin-bottom: 40px;">
    <div class="admin-card" style="border-right: 4px solid var(--primary-color);">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div>
                <p style="color: var(--text-muted); font-size: 0.8rem; font-weight: 700;  letter-spacing: 1px; margin-bottom: 10px;">Total Products</p>
                <h3 style="font-size: 2rem;"><?php echo $product_count; ?></h3>
            </div>
            <i class="fa-solid fa-box" style="font-size: 1.5rem; color: var(--primary-color); opacity: 0.2;"></i>
        </div>
    </div>
    <div class="admin-card" style="border-right: 4px solid #10b981;">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div>
                <p style="color: var(--text-muted); font-size: 0.8rem; font-weight: 700;  letter-spacing: 1px; margin-bottom: 10px;">Total Orders</p>
                <h3 style="font-size: 2rem;"><?php echo $order_count; ?></h3>
            </div>
            <i class="fa-solid fa-cart-shopping" style="font-size: 1.5rem; color: #10b981; opacity: 0.2;"></i>
        </div>
    </div>
    <div class="admin-card" style="border-right: 4px solid var(--accent-color);">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div>
                <p style="color: var(--text-muted); font-size: 0.8rem; font-weight: 700;  letter-spacing: 1px; margin-bottom: 10px;">Pending Orders</p>
                <h3 style="font-size: 2rem;"><?php echo $pending_orders; ?></h3>
            </div>
            <i class="fa-solid fa-clock-rotate-left" style="font-size: 1.5rem; color: var(--accent-color); opacity: 0.2;"></i>
        </div>
    </div>
    <div class="admin-card" style="border-right: 4px solid #a855f7;">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div>
                <p style="color: var(--text-muted); font-size: 0.8rem; font-weight: 700;  letter-spacing: 1px; margin-bottom: 10px;">Total Revenue</p>
                <h3 style="font-size: 2rem;">$<?php echo format_price($total_revenue); ?></h3>
            </div>
            <i class="fa-solid fa-dollar-sign" style="font-size: 1.5rem; color: #a855f7; opacity: 0.2;"></i>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 40px;">
    <div class="admin-card">
        <h2 style="margin-bottom: 25px; font-size: 1.2rem; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-chart-line" style="color: var(--primary-color);"></i> Sales Performance
        </h2>
        <div style="height: 350px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <div class="admin-card">
        <h2 style="margin-bottom: 25px; font-size: 1rem; color: var(--text-muted);  letter-spacing: 2px;">
            <i class="fa-solid fa-globe" style="color: #6366f1;"></i> Regional Sales
        </h2>
        <div style="display: flex; flex-direction: column; gap: 25px;">
            <?php if ($regional_sales): ?>
                <?php foreach ($regional_sales as $rs): 
                    $percent = ($rs['total'] / $max_regional_sales) * 100;
                ?>
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <span style="font-weight: 800; font-size: 0.9rem;"><?php echo $rs['region']; ?></span>
                            <span style="font-weight: 800; color: var(--primary-color);">$<?php echo format_price($rs['total']); ?></span>
                        </div>
                        <div style="width: 100%; height: 8px; background: var(--bg-color); border-radius: 10px; overflow: hidden; border: 1px solid var(--border-color);">
                            <div style="width: <?php echo $percent; ?>%; height: 100%; background: var(--primary-gradient); border-radius: 10px; transition: 1.5s cubic-bezier(0.4, 0, 0.2, 1);"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; color: var(--text-muted); padding: 40px 0;">
                    <i class="fa-solid fa-map-location-dot" style="font-size: 2rem; opacity: 0.1; margin-bottom: 15px;"></i>
                    <p>No regional data available yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(99, 102, 241, 0.2)');
    gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($dates); ?>,
            datasets: [{
                label: 'Revenue ($)',
                data: <?php echo json_encode($revenues); ?>,
                borderColor: '#6366f1',
                backgroundColor: gradient,
                borderWidth: 4,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#6366f1',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false },
                    ticks: { 
                        callback: value => '$' + value.toLocaleString(),
                        font: { size: 12, weight: '600' },
                        color: 'var(--text-muted)'
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { 
                        font: { size: 12, weight: '600' },
                        color: 'var(--text-muted)'
                    }
                }
            }
        }
    });
});
</script>

<?php if ($low_stock_products): ?>
<div class="admin-card" style="margin-bottom: 40px; border: 1px solid rgba(239, 68, 68, 0.4); background: rgba(239, 68, 68, 0.05);">
    <h2 style="color: #f87171; margin-bottom: 25px; font-size: 1.2rem; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-triangle-exclamation"></i> Low Stock Alerts
    </h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
        <?php foreach ($low_stock_products as $lp): ?>
            <div style="padding: 20px; border: 1px solid var(--border-color); border-radius: 15px; display: flex; justify-content: space-between; align-items: center; background: var(--card-bg); box-shadow: var(--shadow-sm);">
                <div>
                    <div style="font-weight: 800; font-size: 1rem; color: var(--text-color);"><?php echo $lp['name']; ?></div>
                    <div style="color: var(--text-muted); font-size: 0.8rem; margin-top: 4px;"><?php echo $lp['category']; ?></div>
                </div>
                <div style="text-align: right;">
                    <span style="display: block; color: #f87171; font-weight: 800; font-size: 1.2rem;"><?php echo $lp['stock']; ?></span>
                    <span style="font-size: 0.7rem; font-weight: 700; color: var(--text-muted); ">left</span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="margin: 0;">Recent Orders</h2>
        <a href="orders.php" style="font-size: 0.85rem; font-weight: 800; color: var(--primary-color); text-decoration: none;  letter-spacing: 1px;">View All</a>
    </div>
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td style="font-weight: 800; color: var(--primary-color);">#<?php echo $order['id']; ?></td>
                        <td style="font-weight: 700;"><?php echo $order['customer_name']; ?></td>
                        <td style="font-weight: 800;">$<?php echo format_price($order['total_amount']); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $order['status']; ?>">
                                <?php echo $order['status']; ?>
                            </span>
                        </td>
                        <td style="color: var(--text-muted); font-weight: 600;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        <td style="text-align: right;">
                            <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn-admin btn-admin-edit"><i class="fa-solid fa-eye"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$recent_orders): ?>
                    <tr><td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">No orders found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

    </div> <!-- Closing admin-main div from header.php -->
</body>
</html>
