<?php require_once '../views/layout/header.php'; ?>

<div class="container py-4">
    <div class="mb-4">
        <h2 class="fw-bold">All Orders</h2>
        <p class="text-muted">Monitor and manage customer orders</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Order Status</th>
                            <th>Date</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $order): ?>
                            <tr>
                                <td class="ps-4">#<?= $order['id'] ?></td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($order['user_name']) ?></div>
                                </td>
                                <td><?= format_price($order['total_amount']) ?></td>
                                <td>
                                    <span class="badge rounded-pill bg-<?= $order['payment_status'] == 'paid' ? 'success' : 'warning' ?>-subtle text-<?= $order['payment_status'] == 'paid' ? 'success' : 'warning' ?> px-3">
                                        <?= strtoupper($order['payment_status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill bg-<?= $order['order_status'] == 'delivered' ? 'success' : ($order['order_status'] == 'cancelled' ? 'danger' : 'primary') ?>-subtle text-<?= $order['order_status'] == 'delivered' ? 'success' : ($order['order_status'] == 'cancelled' ? 'danger' : 'primary') ?> px-3">
                                        <?= ucfirst($order['order_status']) ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                <td class="text-end pe-4">
                                    <a href="/admin/order/<?= $order['id'] ?>" class="btn btn-light btn-sm"><i class="fas fa-eye me-1"></i> Details</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../views/layout/footer.php'; ?>
