<?php require_once '../views/layout/header.php'; ?>

<div class="container py-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="bg-success-subtle text-success p-5 rounded-circle d-inline-block mb-4">
                <i class="fas fa-check-circle fa-4x"></i>
            </div>
            <h2 class="fw-bold mb-3">Order Placed Successfully!</h2>
            <p class="text-muted mb-5 lead">Thank you for your purchase. Your order <strong>#<?= $order['id'] ?></strong> has been received and is being processed.</p>
            
            <div class="card border-0 shadow-sm rounded-4 text-start p-4 mb-5">
                <h6 class="fw-bold mb-3 border-bottom pb-2">Order Details</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Payment ID:</span>
                    <span class="fw-bold"><?= $order['payment_id'] ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Amount:</span>
                    <span class="fw-bold text-primary"><?= format_price($order['total_amount']) ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Estimated Delivery:</span>
                    <span class="fw-bold"><?= date('M d, Y', strtotime('+5 days')) ?></span>
                </div>
            </div>

            <div class="d-flex gap-3 justify-content-center">
                <a href="/order/myOrders" class="btn btn-outline-primary rounded-pill px-4 py-2">View Your Orders</a>
                <a href="/products" class="btn btn-primary rounded-pill px-4 py-2">Continue Shopping</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../views/layout/footer.php'; ?>
