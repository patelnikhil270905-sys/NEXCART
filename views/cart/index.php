<?php require_once '../views/layout/header.php'; ?>

<div class="container py-5">
    <h2 class="fw-bold mb-5">Shopping Cart</h2>

    <div class="row g-5">
        <div class="col-lg-8">
            <?php if(!empty($cartItems)): ?>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th class="text-end pe-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($cartItems as $item): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center py-2">
                                                <img src="/uploads/<?= $item['image'] ? $item['image'] : 'placeholder.jpg' ?>" class="rounded-3 me-3" style="width: 70px; height: 70px; object-fit: cover;">
                                                <div>
                                                    <h6 class="fw-bold mb-0"><?= htmlspecialchars($item['title']) ?></h6>
                                                    <small class="text-muted"><?= htmlspecialchars($item['category_name']) ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= format_price($item['price']) ?></td>
                                        <td>
                                            <form action="/cart/update/<?= $item['id'] ?>" method="POST" class="d-inline-flex align-items-center">
                                                <input type="number" name="qty" class="form-control form-control-sm text-center" value="<?= $item['quantity'] ?>" style="width: 60px;" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td class="fw-bold text-primary"><?= format_price($item['subtotal']) ?></td>
                                        <td class="text-end pe-4">
                                            <a href="/cart/remove/<?= $item['id'] ?>" class="text-danger"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="/products" class="text-decoration-none"><i class="fas fa-arrow-left me-2"></i> Continue Shopping</a>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <div class="bg-light p-5 rounded-4 d-inline-block mb-4">
                        <i class="fas fa-shopping-cart fa-4x text-muted opacity-25"></i>
                    </div>
                    <h4>Your cart is empty</h4>
                    <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
                    <a href="/products" class="btn btn-primary rounded-pill px-5 py-2 mt-3">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4">Order Summary</h5>
                <div class="d-flex justify-content-between mb-3 text-muted">
                    <span>Subtotal</span>
                    <span><?= format_price($total) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3 text-muted">
                    <span>Shipping</span>
                    <span class="text-success">Free</span>
                </div>
                <div class="d-flex justify-content-between mb-3 text-muted">
                    <span>Tax (GST 18%)</span>
                    <span><?= format_price($total * 0.18) ?></span>
                </div>
                <hr class="my-4">
                <div class="d-flex justify-content-between mb-4">
                    <h5 class="fw-bold">Total</h5>
                    <h5 class="fw-bold text-primary"><?= format_price($total * 1.18) ?></h5>
                </div>
                <a href="/order/checkout" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm py-3 fw-bold">
                    Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i>
                </a>
                <div class="mt-4 text-center">
                    <img src="https://help.razorpay.com/files/razorpay-logo.png" style="height: 20px; opacity: 0.5;">
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../views/layout/footer.php'; ?>
