<?php require_once '../views/layout/header.php'; ?>

<div class="container py-4">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <a href="/admin/orders" class="text-decoration-none small mb-2 d-inline-block"><i class="fas fa-arrow-left me-1"></i> Back to Orders</a>
            <h2 class="fw-bold">Order #<?= $order['id'] ?></h2>
        </div>
        <div>
            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">Placed on <?= date('M d, Y', strtotime($order['created_at'])) ?></span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Order Items -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-bold mb-0">Order Items</h5>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th class="text-end pe-4">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($items as $item): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="/uploads/<?= $item['image'] ?>" class="rounded-3 me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                            <span class="fw-bold"><?= htmlspecialchars($item['product_name']) ?></span>
                                        </div>
                                    </td>
                                    <td><?= format_price($item['price']) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td class="text-end pe-4 fw-bold"><?= format_price($item['price'] * $item['quantity']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="3" class="text-end ps-4 py-3"><strong>Order Total:</strong></td>
                                <td class="text-end pe-4 py-3"><h5 class="text-primary fw-bold mb-0"><?= format_price($order['total_amount']) ?></h5></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Shipping Details -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Shipping & Customer Information</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small d-block">Customer Name</label>
                            <span class="fw-bold"><?= htmlspecialchars($order['user_name']) ?></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small d-block">Email Address</label>
                            <span class="fw-bold"><?= htmlspecialchars($order['user_email']) ?></span>
                        </div>
                        <div class="col-md-12">
                            <label class="text-muted small d-block">Shipping Address</label>
                            <p class="mb-0 fw-bold"><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Order Actions -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Status</h5>
                    <form action="/admin/updateOrderStatus" method="POST">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <div class="mb-4">
                            <select name="status" class="form-select mb-3">
                                <option value="pending" <?= $order['order_status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="processing" <?= $order['order_status'] == 'processing' ? 'selected' : '' ?>>Processing</option>
                                <option value="shipped" <?= $order['order_status'] == 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                <option value="delivered" <?= $order['order_status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                <option value="cancelled" <?= $order['order_status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill">Update Status</button>
                        </div>
                    </form>
                    
                    <hr>
                    
                    <div class="mb-3 mt-4">
                        <label class="text-muted small d-block">Payment Status</label>
                        <span class="badge bg-success-subtle text-success px-3"><?= strtoupper($order['payment_status']) ?></span>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted small d-block">Razorpay Payment ID</label>
                        <code class="small text-break"><?= $order['payment_id'] ?></code>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Print Invoice</h5>
                    <a href="/order/invoice/<?= $order['id'] ?>" class="btn btn-outline-dark w-100 rounded-pill">
                        <i class="fas fa-file-pdf me-2"></i> Download PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../views/layout/footer.php'; ?>
