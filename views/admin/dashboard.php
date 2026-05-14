<?php require_once '../views/layout/header.php'; ?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Admin Dashboard</h2>
            <p class="text-muted">Welcome back! Here's what's happening today.</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Total Revenue</p>
                        <h3 class="fw-bold mb-0"><?= format_price($stats['revenue']) ?></h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                        <i class="fas fa-indian-rupee-sign fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-success text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Total Orders</p>
                        <h3 class="fw-bold mb-0"><?= $stats['total_orders'] ?></h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-info text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Total Products</p>
                        <h3 class="fw-bold mb-0"><?= $stats['total_products'] ?></h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                        <i class="fas fa-box fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-warning text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Active Users</p>
                        <h3 class="fw-bold mb-0"><?= $stats['total_users'] ?></h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Orders -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Recent Orders</h5>
                    <a href="/admin/orders" class="btn btn-light btn-sm rounded-pill px-3">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recentOrders as $order): ?>
                                    <tr>
                                        <td class="ps-4">#<?= $order['id'] ?></td>
                                        <td><?= htmlspecialchars($order['user_name']) ?></td>
                                        <td><?= format_price($order['total_amount']) ?></td>
                                        <td>
                                            <span class="badge rounded-pill bg-<?= $order['order_status'] == 'pending' ? 'warning' : 'success' ?>-subtle text-<?= $order['order_status'] == 'pending' ? 'warning' : 'success' ?> px-3">
                                                <?= ucfirst($order['order_status']) ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small"><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                        <td class="text-end pe-4">
                                            <a href="/admin/order/<?= $order['id'] ?>" class="btn btn-light btn-sm"><i class="fas fa-eye"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Quick Actions</h5>
                    <div class="d-grid gap-2">
                        <a href="/admin/addProduct" class="btn btn-primary text-start p-3 rounded-3 shadow-sm mb-2">
                            <i class="fas fa-plus-circle me-2"></i> Add New Product
                        </a>
                        <a href="/admin/products" class="btn btn-outline-primary text-start p-3 rounded-3 mb-2">
                            <i class="fas fa-box-open me-2"></i> Manage Inventory
                        </a>
                        <a href="/admin/categories" class="btn btn-outline-primary text-start p-3 rounded-3 mb-2">
                            <i class="fas fa-tags me-2"></i> Manage Categories
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../views/layout/footer.php'; ?>
