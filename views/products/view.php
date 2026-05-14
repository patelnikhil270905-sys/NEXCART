<?php require_once '../views/layout/header.php'; ?>

<div class="container container-premium">
    <div class="product-stage">
        
        <!-- Left: Image Gallery -->
        <div class="gallery-column">
            <div class="main-image-viewport">
                <div class="exclusive-tag">PREMIUM SELECTION</div>
                <div class="image-zoom-container">
                    <img id="mainProductImage" src="/uploads/<?= $product['image'] ? $product['image'] : 'placeholder.jpg' ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="zoom-target">
                </div>
            </div>
            
            <div class="thumbnail-strip">
                <div class="thumb-box active" onclick="changeMainImage('/uploads/<?= $product['image'] ? $product['image'] : 'placeholder.jpg' ?>', this)">
                    <img src="/uploads/<?= $product['image'] ? $product['image'] : 'placeholder.jpg' ?>">
                </div>
            </div>
        </div>

        <!-- Right: Info Details -->
        <div class="info-column animate-side-reveal">
            <nav class="breadcrumb-premium">
                <a href="/">HOME</a>
                <i class="fa-solid fa-chevron-right"></i>
                <a href="/products">COLLECTIONS</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span><?= htmlspecialchars($product['category'] ?? 'General') ?></span>
            </nav>
            
            <h1 class="product-title-large"><?= htmlspecialchars($product['name']) ?></h1>
            
            <div class="rating-bar-premium">
                <div class="rating-badge-elite">
                    4.5 <i class="fa-solid fa-star"></i>
                </div>
                <span class="review-count">120 Genuine Reviews</span>
                <span class="divider-lite"></span>
                <div class="quality-verify"><i class="fa-solid fa-check-double"></i> Verified Authentic</div>
            </div>

            <div class="price-box-premium">
                <div class="price-info">
                    <span class="main-price"><?= format_price($product['price']) ?></span>
                </div>
                <?php if($product['stock'] > 0): ?>
                    <div class="offer-pill" style="background: #10b981;">IN STOCK</div>
                <?php else: ?>
                    <div class="offer-pill" style="background: #ef4444;">SOLD OUT</div>
                <?php endif; ?>
            </div>

            <div class="utility-grid-premium">
                <div class="utility-item">
                    <i class="fa-solid fa-truck-fast"></i>
                    <div>
                        <strong>Global Priority Shipping</strong>
                        <span>Fast delivery in 2-5 business days</span>
                    </div>
                </div>
                <div class="utility-item">
                    <i class="fa-solid fa-shield-halved"></i>
                    <div>
                        <strong>24-Month Secure Warranty</strong>
                        <span>Peace of mind on every purchase</span>
                    </div>
                </div>
            </div>

            <div class="purchase-controls-premium">
                <label class="control-label">QUANTITY SELECTION</label>
                <div class="flex-controls">
                    <div class="qty-modern-selector">
                        <button type="button" class="ctrl-btn" id="minus-btn">–</button>
                        <input type="number" id="qty-input" value="1" min="1" max="<?= $product['stock'] ?>" readonly>
                        <button type="button" class="ctrl-btn" id="plus-btn">+</button>
                    </div>
                </div>
            </div>

            <div class="action-buttons-group">
                <?php if ($product['stock'] > 0): ?>
                    <button onclick="addToCartWithQty(<?= $product['id'] ?>)" class="btn btn-primary btn-cta">
                        <i class="fa-solid fa-basket-shopping"></i> ADD TO SHOPPING BAG
                    </button>
                <?php else: ?>
                    <button class="btn btn-sold-out" disabled style="grid-column: 1/-1;">
                        ITEM CURRENTLY EXHAUSTED <i class="fa-solid fa-hourglass-half"></i>
                    </button>
                <?php endif; ?>
            </div>

            <div class="description-section-premium">
                <h3 class="desc-heading">Product Narrative</h3>
                <div class="desc-text"><?= nl2br(htmlspecialchars($product['description'])) ?></div>
            </div>
        </div>
    </div>
</div>

<style>
/* Product Details Premium Refinements */
.container-premium { padding: 80px 40px; }
.product-stage { display: grid; grid-template-columns: 1fr 1.1fr; gap: 80px; align-items: start; }
.gallery-column { position: sticky; top: 120px; }
.main-image-viewport {
    background: var(--container-bg); border-radius: 40px; border: 1px solid var(--border-color);
    height: 600px; display: flex; align-items: center; justify-content: center;
    padding: 60px; position: relative; box-shadow: var(--shadow-xl); overflow: hidden;
}
.exclusive-tag {
    position: absolute; top: 40px; left: 40px; background: var(--text-color); color: white;
    padding: 6px 18px; font-size: 0.75rem; font-weight: 850; border-radius: 50px; z-index: 10;
    letter-spacing: 1.5px;
}
.image-zoom-container { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; }
.zoom-target { max-width: 100%; max-height: 100%; object-fit: contain; transition: 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
.zoom-target:hover { transform: scale(1.1); }
.thumbnail-strip { display: flex; gap: 20px; margin-top: 30px; overflow-x: auto; padding-bottom: 10px; }
.thumb-box {
    flex-shrink: 0; width: 90px; height: 90px; background: var(--container-bg); border: 2px solid transparent;
    border-radius: 18px; padding: 8px; cursor: pointer; transition: 0.3s; box-shadow: var(--shadow-sm);
}
.thumb-box.active { border-color: var(--primary-color); box-shadow: 0 10px 20px rgba(99, 102, 241, 0.15); }
.thumb-box img { width: 100%; height: 100%; object-fit: contain; }
.breadcrumb-premium { display: flex; align-items: center; gap: 12px; font-size: 0.75rem; font-weight: 800; letter-spacing: 2px; color: var(--text-muted); margin-bottom: 30px; }
.breadcrumb-premium a { text-decoration: none; color: inherit; transition: 0.3s; }
.breadcrumb-premium a:hover { color: var(--primary-color); }
.breadcrumb-premium span { color: var(--primary-color); }
.product-title-large { font-size: 3.5rem; font-weight: 850; letter-spacing: -2px; line-height: 1.1; margin-bottom: 25px; }
.rating-bar-premium { display: flex; align-items: center; gap: 25px; margin-bottom: 40px; }
.rating-badge-elite { background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 6px 16px; border-radius: 50px; font-weight: 850; font-size: 0.95rem; }
.review-count { color: var(--text-muted); font-weight: 600; font-size: 0.95rem; }
.price-box-premium { display: flex; align-items: center; gap: 30px; margin-bottom: 50px; }
.main-price { font-size: 3rem; font-weight: 850; color: var(--text-color); letter-spacing: -1px; }
.offer-pill { color: white; padding: 6px 16px; border-radius: 50px; font-weight: 850; font-size: 0.8rem; letter-spacing: 1px; }
.utility-grid-premium { display: flex; flex-direction: column; gap: 20px; margin-bottom: 50px; background: var(--bg-color); padding: 30px; border-radius: 25px; border: 1px solid var(--border-color); }
.utility-item { display: flex; align-items: center; gap: 20px; }
.utility-item i { font-size: 1.5rem; color: var(--primary-color); width: 40px; }
.utility-item strong { display: block; font-size: 0.95rem; font-weight: 800; color: var(--text-color); }
.utility-item span { font-size: 0.8rem; color: var(--text-muted); font-weight: 600; }
.qty-modern-selector { display: flex; align-items: center; background: var(--container-bg); border: 1px solid var(--border-color); border-radius: 50px; padding: 8px; box-shadow: var(--shadow-sm); }
.ctrl-btn { width: 40px; height: 40px; border: none; background: transparent; cursor: pointer; font-size: 1.2rem; font-weight: 800; border-radius: 50%; transition: 0.3s; color: var(--text-color); }
.ctrl-btn:hover { background: var(--bg-color); }
.qty-modern-selector input { width: 60px; text-align: center; border: none; font-size: 1.2rem; font-weight: 850; color: var(--text-color); outline: none; background: transparent; }
.action-buttons-group { margin-bottom: 40px; }
.btn-cta { width: 100%; padding: 22px; justify-content: center; font-size: 1rem; border-radius: 18px; font-weight: 850; letter-spacing: 1px; }
.btn-sold-out { background: var(--bg-color); color: var(--text-muted); width: 100%; padding: 22px; font-weight: 850; border-radius: 18px; border: none; }
.description-section-premium { border-top: 1px solid var(--border-color); padding-top: 50px; }
.desc-heading { font-size: 0.8rem; font-weight: 850;  letter-spacing: 3px; color: var(--text-color); margin-bottom: 25px; display: block; }
.desc-text { font-size: 1.1rem; color: var(--text-muted); line-height: 1.7; }
</style>

<script>
document.getElementById('plus-btn').addEventListener('click', () => {
    let input = document.getElementById('qty-input');
    if(parseInt(input.value) < parseInt(input.max)) {
        input.value = parseInt(input.value) + 1;
    }
});
document.getElementById('minus-btn').addEventListener('click', () => {
    let input = document.getElementById('qty-input');
    if(parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
});

function changeMainImage(path, thumb) {
    const mainImg = document.getElementById('mainProductImage');
    mainImg.style.opacity = '0';
    setTimeout(() => {
        mainImg.src = path;
        mainImg.style.opacity = '1';
    }, 200);
    document.querySelectorAll('.thumb-box').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}

function addToCartWithQty(id) {
    let qty = document.getElementById('qty-input').value;
    fetch('/cart/add/' + id + '/' + qty)
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            location.href = '/cart';
        } else {
            alert(data.message);
        }
    });
}
</script>

<?php require_once '../views/layout/footer.php'; ?>
