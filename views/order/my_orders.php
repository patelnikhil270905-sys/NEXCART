<?php require_once '../views/layout/header.php'; ?>

<div class="container py-5">
    <div class="mb-5">
        <h2 class="fw-bold">My Orders</h2>
        <p class="text-muted">Track your recent orders and order history</p>
    </div>

    <?php if(!empty($orders)): ?>
        <div class="row g-4">
            <?php foreach($orders as $order): ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-light border-0 p-4">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Order Placed</small>
                                    <span class="fw-bold"><?= date('M d, Y', strtotime($order['created_at'])) ?></span>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Total</small>
                                    <span class="fw-bold"><?= format_price($order['total_amount']) ?></span>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Status</small>
                                    <span class="badge rounded-pill bg-<?= $order['order_status'] == 'delivered' ? 'success' : 'primary' ?>-subtle text-<?= $order['order_status'] == 'delivered' ? 'success' : 'primary' ?>"><?= ucfirst($order['order_status']) ?></span>
                                </div>
                                <div class="col-md-5 text-md-end">
                                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Order #<?= $order['id'] ?></small>
                                    <a href="/order/details/<?= $order['id'] ?>" class="text-primary text-decoration-none small fw-bold">View Order Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-box fa-2x text-muted opacity-25 me-3"></i>
                                <div>
                                    <p class="mb-0 text-muted">Shipped to: <span class="text-dark fw-bold"><?= htmlspecialchars($order['shipping_address']) ?></span></p>
                                    <small class="text-muted">Payment Method: Razorpay Online</small>
                                </div>
                                <div class="ms-auto">
                                    <a href="/order/invoice/<?= $order['id'] ?>" class="btn btn-outline-dark btn-sm rounded-pill px-3">Download Invoice</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <div class="bg-light p-5 rounded-4 d-inline-block mb-4">
                <i class="fas fa-box-open fa-4x text-muted opacity-25"></i>
            </div>
            <h4>No orders yet</h4>
            <p class="text-muted">You haven't placed any orders yet. Start shopping!</p>
            <a href="/products" class="btn btn-primary rounded-pill px-5 py-2 mt-3">Browse Products</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../views/layout/footer.php'; ?>
