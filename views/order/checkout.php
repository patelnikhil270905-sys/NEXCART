<?php require_once '../views/layout/header.php'; ?>

<div class="container py-5">
    <h2 class="fw-bold mb-5 text-center">Checkout</h2>

    <div class="row g-5">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-5 mb-4">
                <h4 class="fw-bold mb-4">Shipping Information</h4>
                <form id="checkoutForm">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" class="form-control" value="<?= $_SESSION['user_name'] ?>" readonly>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Shipping Address</label>
                            <textarea id="address" class="form-control" rows="3" placeholder="Enter your full address, city, state and pincode" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phone Number</label>
                            <input type="text" class="form-control" placeholder="+91 XXXXX XXXXX" required>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-5">
                <h4 class="fw-bold mb-4">Payment Method</h4>
                <div class="p-3 border rounded-3 bg-light d-flex align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" checked>
                        <label class="form-check-label fw-bold ms-2">
                            Secure Online Payment (Razorpay)
                        </label>
                    </div>
                    <img src="https://help.razorpay.com/files/razorpay-logo.png" class="ms-auto" style="height: 20px;">
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4">Order Summary</h5>
                <div class="mb-4 overflow-auto" style="max-height: 300px;">
                    <?php foreach($cartItems as $item): ?>
                        <div class="d-flex align-items-center mb-3">
                            <img src="/uploads/<?= $item['image'] ? $item['image'] : 'placeholder.jpg' ?>" class="rounded-3 me-3" style="width: 50px; height: 50px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-0 small"><?= htmlspecialchars($item['title']) ?></h6>
                                <small class="text-muted">Qty: <?= $item['quantity'] ?></small>
                            </div>
                            <span class="fw-bold small"><?= format_price($item['subtotal']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <hr class="my-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span><?= format_price($total) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <h5 class="fw-bold">Total (incl. tax)</h5>
                    <h5 class="fw-bold text-primary"><?= format_price($totalWithTax) ?></h5>
                </div>

                <button id="rzp-button" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm py-3 fw-bold">
                    Pay Now <?= format_price($totalWithTax) ?>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Razorpay Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('rzp-button').onclick = function(e){
    e.preventDefault();
    
    let address = document.getElementById('address').value;
    if(!address) {
        alert("Please enter shipping address");
        return;
    }

    var options = {
        "key": "rzp_test_YOUR_KEY_HERE", // Enter the Key ID generated from the Dashboard
        "amount": "<?= $totalWithTax * 100 ?>", // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
        "currency": "INR",
        "name": "E-Shop Plus", //your business name
        "description": "Premium E-Commerce Order",
        "image": "https://example.com/your_logo",
        "handler": function (response){
            // Pass the payment ID to the backend
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = '/order/process';
            
            let paymentId = document.createElement('input');
            paymentId.type = 'hidden';
            paymentId.name = 'razorpay_payment_id';
            paymentId.value = response.razorpay_payment_id;
            
            let addressInput = document.createElement('input');
            addressInput.type = 'hidden';
            addressInput.name = 'address';
            addressInput.value = address;

            let amountInput = document.createElement('input');
            amountInput.type = 'hidden';
            amountInput.name = 'total_amount';
            amountInput.value = "<?= $totalWithTax ?>";

            form.appendChild(paymentId);
            form.appendChild(addressInput);
            form.appendChild(amountInput);
            document.body.appendChild(form);
            form.submit();
        },
        "prefill": {
            "name": "<?= $_SESSION['user_name'] ?>",
            "email": "user@example.com",
            "contact": "9999999999"
        },
        "theme": {
            "color": "#2563eb"
        }
    };
    var rzp1 = new Razorpay(options);
    rzp1.open();
}
</script>

<?php require_once '../views/layout/footer.php'; ?>
