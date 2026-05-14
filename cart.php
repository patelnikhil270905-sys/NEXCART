<?php
// cart.php
require_once 'config/init.php';

include 'includes/header.php';

$cart_items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();

    foreach ($products as $product) {
        $quantity = $_SESSION['cart'][$product['id']];
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;
        $cart_items[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => $quantity,
            'subtotal' => $subtotal,
            'stock' => $product['stock']
        ];
    }
}
?>

<div class="container" style="padding: 60px 0;">
    <div id="cartContent" style="display: flex; flex-direction: column; gap: 40px; min-height: 500px;">
        <div class="page-header">
            <div>
                <h1 class="page-title">Shopping <span class="gradient-text">Cart</span></h1>
                <p id="cartItemsCount" style="color: var(--text-muted); margin-top: 10px; font-size: 1.1rem;"><?php echo count($cart_items); ?> items in your cart.</p>
            </div>
            <a href="products.php" class="hover-link" style="color: var(--primary-color); text-decoration: none; font-weight: 800; font-size: 0.9rem; letter-spacing: 1px;">CONTINUE SHOPPING <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <?php if (empty($cart_items)): ?>
            <div id="emptyCart" style="text-align: center; background: var(--glass-bg); padding: 100px 40px; border-radius: var(--border-radius-lg); border: 1px solid var(--glass-border); backdrop-filter: blur(10px); animation: fadeIn 0.5s ease;">
                <i class="fa-solid fa-bag-shopping" style="font-size: 4.5rem; color: var(--border-color); margin-bottom: 30px; opacity: 0.5;"></i>
                <h2 style="font-size: 1.8rem; margin-bottom: 15px; font-weight: 800;">Your bag is currently empty</h2>
                <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 40px; max-width: 450px; margin-left: auto; margin-right: auto; line-height: 1.6;">It looks like you haven't added anything to your cart yet. Explore our latest collections and find something exceptional.</p>
                <a href="products.php" class="btn btn-primary" style="width: auto; padding: 15px 45px; border-radius: 50px; box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);">EXPLORE COLLECTIONS</a>
            </div>
        <?php else: ?>
            <div id="cartGrid" class="cart-layout">
                
                <!-- Left: Cart Items -->
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    <div style="background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: var(--border-radius-lg); overflow: hidden; backdrop-filter: blur(10px); box-shadow: var(--shadow-md);">
                        <?php foreach ($cart_items as $index => $item): ?>
                            <div class="cart-item-row" id="item-<?php echo $item['id']; ?>" style="padding: 30px; <?php echo $index < count($cart_items)-1 ? 'border-bottom: 1px solid var(--border-color);' : ''; ?> display: flex; gap: 30px; align-items: center; transition: all 0.4s ease;">
                                <div style="width: 140px; height: 140px; background: var(--container-bg); border-radius: 20px; border: 1px solid var(--border-color); padding: 15px; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; box-shadow: var(--shadow-sm);">
                                    <img src="<?php echo get_product_image($item['image']); ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                </div>
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                                        <div>
                                            <a href="product_details.php?id=<?php echo $item['id']; ?>" class="hover-text" style="text-decoration: none; color: var(--text-color);"><h3 style="font-size: 1.4rem; margin-bottom: 8px; font-weight: 800;"><?php echo $item['name']; ?></h3></a>
                                            <div style="display: flex; align-items: center; gap: 15px;">
                                                <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 800;  letter-spacing: 1.5px; background: var(--bg-color); padding: 4px 10px; border-radius: 4px;">Exclusive</span>
                                                <span style="height: 4px; width: 4px; background: var(--border-color); border-radius: 50%;"></span>
                                                <span style="font-size: 0.8rem; color: #10b981; font-weight: 700; display: flex; align-items: center; gap: 6px;"><i class="fa-solid fa-circle-check"></i> In Stock</span>
                                            </div>
                                        </div>
                                        <div style="text-align: right;">
                                            <div class="item-subtotal-display" style="font-size: 1.6rem; font-weight: 800; color: var(--text-color); margin-bottom: 4px;">$<?php echo format_price($item['subtotal']); ?></div>
                                            <div style="font-size: 0.9rem; color: var(--text-muted); font-weight: 600;">$<?php echo format_price($item['price']); ?> / unit</div>
                                        </div>
                                    </div>
                                    
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <div style="display: flex; align-items: center; background: var(--bg-color); border: 1px solid var(--border-color); border-radius: 50px; padding: 6px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
                                            <button type="button" class="qty-btn-modern" onclick="updateQty(<?php echo $item['id']; ?>, -1)" style="width: 32px; height: 32px; border-radius: 50%; border: none; background: var(--container-bg); cursor: pointer; color: var(--text-color); font-weight: 800; box-shadow: var(--shadow-sm); display: flex; align-items: center; justify-content: center; transition: 0.2s;">–</button>
                                            <input type="number" id="qty-input-<?php echo $item['id']; ?>" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" readonly style="width: 55px; text-align: center; border: none; background: transparent; font-weight: 800; font-size: 1.1rem; color: var(--text-color); outline: none;">
                                            <button type="button" class="qty-btn-modern" onclick="updateQty(<?php echo $item['id']; ?>, 1)" style="width: 32px; height: 32px; border-radius: 50%; border: none; background: var(--container-bg); cursor: pointer; color: var(--text-color); font-weight: 800; box-shadow: var(--shadow-sm); display: flex; align-items: center; justify-content: center; transition: 0.2s;">+</button>
                                        </div>
                                        <button onclick="removeItem(<?php echo $item['id']; ?>)" style="background: transparent; border: none; color: #ef4444; font-weight: 800; font-size: 0.8rem;  letter-spacing: 1.5px; display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 10px 15px; border-radius: 10px; transition: 0.3s;" onmouseover="this.style.background='rgba(239,68,68,0.05)'" onmouseout="this.style.background='transparent'">
                                            <i class="fa-regular fa-trash-can" style="font-size: 1rem;"></i> REMOVE
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Trust Bar -->
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 10px;">
                        <div style="background: var(--container-bg); padding: 20px; border-radius: 15px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 15px;">
                            <i class="fa-solid fa-shield-check" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                            <div>
                                <div style="font-weight: 800; font-size: 0.85rem;">SECURE PAYMENTS</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">SSL Encrypted</div>
                            </div>
                        </div>
                        <div style="background: var(--container-bg); padding: 20px; border-radius: 15px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 15px;">
                            <i class="fa-solid fa-truck-fast" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                            <div>
                                <div style="font-weight: 800; font-size: 0.85rem;">FREE DELIVERY</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">Orders above $50</div>
                            </div>
                        </div>
                        <div style="background: var(--container-bg); padding: 20px; border-radius: 15px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 15px;">
                            <i class="fa-solid fa-rotate-left" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                            <div>
                                <div style="font-weight: 800; font-size: 0.85rem;">EASY RETURNS</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">30-Day Policy</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Order Summary -->
                <div style="position: sticky; top: 120px; display: flex; flex-direction: column; gap: 20px;">
                    <div style="background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: var(--border-radius-lg); padding: 40px; backdrop-filter: blur(10px); box-shadow: var(--shadow-lg);">
                        <h2 style="font-size: 0.8rem; font-weight: 850;  letter-spacing: 2px; color: var(--text-muted); margin-bottom: 35px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">Order Summary</h2>
                        
                        <div style="display: flex; flex-direction: column; gap: 24px;">
                            <div style="display: flex; justify-content: space-between; font-size: 1.05rem;">
                                <span style="color: var(--text-muted); font-weight: 600;">Subtotal</span>
                                <span id="summary-subtotal" style="font-weight: 700; color: var(--text-color);">$<?php echo format_price($total * 1.4); ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 1.05rem; color: #10b981;">
                                <span style="font-weight: 700;">Club Discount (-40%)</span>
                                <span id="summary-discount" style="font-weight: 800;">-$<?php echo format_price($total * 0.4); ?></span>
                            </div>

                            <?php 
                            $coupon_discount = $_SESSION['applied_coupon']['discount'] ?? 0;
                            ?>
                            <div id="summary-coupon-row" style="display: <?php echo $coupon_discount > 0 ? 'flex' : 'none'; ?>; justify-content: space-between; font-size: 1.05rem; color: var(--primary-color);">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span style="font-weight: 700;">Coupon Discount</span>
                                    <a href="cart.php?action=remove_coupon" style="color: #ef4444; font-size: 0.9rem; transition: 0.3s;"><i class="fa-solid fa-circle-xmark"></i></a>
                                </div>
                                <span id="summary-coupon" style="font-weight: 800;">-$<?php echo format_price($coupon_discount); ?></span>
                            </div>

                            <div style="display: flex; justify-content: space-between; font-size: 1.05rem;">
                                <span style="color: var(--text-muted); font-weight: 600;">Estimated Shipping</span>
                                <span style="color: #10b981; font-weight: 800; letter-spacing: 1px;">FREE</span>
                            </div>

                            <div style="background: rgba(99, 102, 241, 0.05); padding: 25px; border-radius: 15px; border: 1px dashed var(--primary-color); margin: 10px 0;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                                    <span style="font-size: 1rem; font-weight: 800; color: var(--text-color);">Total Amount</span>
                                    <span id="summary-tax" style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700;">Inclusive of all taxes</span>
                                </div>
                                <div id="summary-grand-total" style="font-size: 2.5rem; font-weight: 850; color: var(--text-color); letter-spacing: -1.5px;">$<?php echo format_price($total - $coupon_discount); ?></div>
                            </div>

                            <a href="checkout.php" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 22px; border-radius: 18px; font-size: 1.1rem; letter-spacing: 1px; box-shadow: 0 15px 35px rgba(99, 102, 241, 0.3); font-weight: 800;">CHECKOUT SECURELY <i class="fa-solid fa-lock" style="margin-left: 10px; font-size: 0.9rem;"></i></a>
                        </div>
                    </div>

                    <!-- Coupon Entry -->
                    <div style="background: var(--container-bg); border: 1px solid var(--border-color); border-radius: var(--border-radius-lg); padding: 30px; box-shadow: var(--shadow-sm);">
                        <label style="display: block; font-size: 0.75rem; font-weight: 850;  letter-spacing: 2px; color: var(--text-color); margin-bottom: 20px;">Promotional Code</label>
                        <div style="display: flex; gap: 12px;">
                            <input type="text" id="couponCode" placeholder="Enter code" style="flex: 1; padding: 15px 20px; border: 1px solid var(--border-color); border-radius: 12px; outline: none; background: var(--bg-color); font-size: 0.95rem; font-weight: 700;  transition: 0.3s; color: var(--text-color);" onfocus="this.style.borderColor='var(--primary-color)'" onblur="this.style.borderColor='var(--border-color)'">
                            <button onclick="applyCoupon()" class="btn btn-outline" style="width: auto; padding: 0 30px; border-radius: 12px; font-size: 0.85rem; font-weight: 800; border-width: 2px;">APPLY</button>
                        </div>
                    </div>
                </div>

            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.qty-btn-modern:hover {
    background: var(--primary-color) !important;
    color: white !important;
    transform: scale(1.1);
}
.cart-item-row:hover {
    background: rgba(255, 255, 255, 0.4);
}
.hover-link:hover {
    letter-spacing: 2px !important;
    opacity: 0.8;
}
.hover-text:hover {
    color: var(--primary-color) !important;
}
@keyframes fadeOutSlide {
    to { opacity: 0; transform: translateX(-50px); }
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
function updateSummary(data) {
    if (data.cart_count === 0) {
        location.reload();
        return;
    }
    // Note: To perfectly update summary without reload, we usually need the new total from the server.
    // For now, reflecting count and showing toast is good, but let's refresh to keep math perfect.
    location.reload(); 
}

function updateQty(productId, delta) {
    const input = document.getElementById('qty-input-' + productId);
    let newQty = parseInt(input.value) + delta;
    const max = parseInt(input.getAttribute('max'));
    
    if (newQty < 1) return;
    if (newQty > max) {
        showToast("Maximum quantity reached.", "error");
        return;
    }

    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('product_id', productId);
    formData.append('quantity', newQty);

    fetch('ajax_cart.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            input.value = newQty;
            const badge = document.getElementById('cartBadge');
            const mobileBadge = document.getElementById('mobileCartBadge');
            if (badge) badge.innerText = data.cart_count;
            if (mobileBadge) mobileBadge.innerText = data.cart_count;
            
            // For summary math, we refresh to be safe with coupon logic etc.
            location.reload(); 
        } else {
            showToast(data.message, 'error');
        }
    });
}

function removeItem(productId) {
    const row = document.getElementById('item-' + productId);
    row.style.animation = 'fadeOutSlide 0.4s forwards';
    
    const formData = new FormData();
    formData.append('action', 'remove');
    formData.append('product_id', productId);

    setTimeout(() => {
        fetch('ajax_cart.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                location.reload();
            }
        });
    }, 400);
}

function applyCoupon() {
    const code = document.getElementById('couponCode').value;
    if (!code) return;

    const formData = new FormData();
    formData.append('code', code);
    // get actual total from summary if possible, or just reload
    fetch('ajax_coupon.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        showToast(data.message, data.status === 'success' ? 'success' : 'error');
        if (data.status === 'success') setTimeout(() => location.reload(), 800);
    });
}
</script>

<?php include 'includes/footer.php'; ?>
