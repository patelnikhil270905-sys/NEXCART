<?php require_once 'layout/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section py-5 mb-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3 fw-bold">NEW COLLECTION 2026</span>
                <h1 class="display-3 fw-bold mb-4">Elevate Your Style with <span class="text-primary">E-Shop Plus</span></h1>
                <p class="lead text-muted mb-5">Discover our curated collection of premium electronics, clothing, and accessories. Designed for your lifestyle.</p>
                <div class="d-flex gap-3">
                    <a href="/products" class="btn btn-primary btn-lg shadow-sm">Shop Now <i class="fas fa-arrow-right ms-2"></i></a>
                    <a href="#featured" class="btn btn-outline-dark btn-lg">View Collections</a>
                </div>
                <div class="mt-5 d-flex gap-4">
                    <div>
                        <h4 class="fw-bold mb-0">10k+</h4>
                        <p class="text-muted small">Products</p>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">50k+</h4>
                        <p class="text-muted small">Customers</p>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">4.9/5</h4>
                        <p class="text-muted small">Rating</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&q=80&w=800" class="img-fluid rounded-4 shadow-lg" alt="Featured Product">
                    <div class="position-absolute bottom-0 start-0 m-4 bg-white p-3 rounded-3 shadow-sm d-flex align-items-center gap-3 animate-bounce">
                        <div class="bg-success-subtle text-success p-2 rounded-circle">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-bold small">Fast Delivery</p>
                            <p class="mb-0 text-muted small">Across India</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section id="featured" class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold">Featured Products</h2>
            <p class="text-muted mb-0">Handpicked items just for you</p>
        </div>
        <a href="/products" class="text-primary text-decoration-none fw-bold">View All <i class="fas fa-chevron-right ms-1"></i></a>
    </div>

    <div class="row g-4">
        <?php if(!empty($products)): ?>
            <?php foreach($products as $product): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm product-card transition-all">
                        <div class="position-relative overflow-hidden rounded-top-4">
                            <img src="/uploads/<?= $product['image'] ? $product['image'] : 'placeholder.jpg' ?>" class="card-img-top" alt="<?= htmlspecialchars($product['title']) ?>" style="height: 250px; object-fit: cover;">
                            <div class="product-overlay">
                                <a href="/products/view/<?= $product['id'] ?>" class="btn btn-white btn-sm rounded-pill px-3 shadow-sm">Quick View</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small mb-1"><?= htmlspecialchars($product['category_name'] ?? 'General') ?></p>
                            <h6 class="card-title fw-bold mb-2"><?= htmlspecialchars($product['title']) ?></h6>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="h6 fw-bold text-primary mb-0"><?= format_price($product['price']) ?></span>
                                <button onclick="addToCart(<?= $product['id'] ?>)" class="btn btn-soft-primary btn-sm rounded-pill px-3">
                                    <i class="fas fa-plus me-1"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No products found.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Features Section -->
<section class="bg-white py-5 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary-subtle text-primary p-3 rounded-circle">
                        <i class="fas fa-shipping-fast fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Free Shipping</h6>
                        <p class="text-muted small mb-0">Orders over <?= format_price(999) ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success p-3 rounded-circle">
                        <i class="fas fa-shield-alt fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Secure Payment</h6>
                        <p class="text-muted small mb-0">100% Protected</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-info-subtle text-info p-3 rounded-circle">
                        <i class="fas fa-sync fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Easy Returns</h6>
                        <p class="text-muted small mb-0">30 Days Return</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning-subtle text-warning p-3 rounded-circle">
                        <i class="fas fa-headset fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">24/7 Support</h6>
                        <p class="text-muted small mb-0">Dedicated Team</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .product-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .product-card:hover .product-overlay {
        opacity: 1;
    }
    .btn-white {
        background: white;
        color: var(--text-dark);
        border: none;
    }
    .btn-soft-primary {
        background-color: var(--primary-color-subtle, #e0e7ff);
        color: var(--primary-color);
        border: none;
    }
    .btn-soft-primary:hover {
        background-color: var(--primary-color);
        color: white;
    }
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .animate-bounce {
        animation: bounce 3s infinite ease-in-out;
    }
</style>

<script>
function addToCart(id) {
    fetch('/cart/add/' + id)
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            location.reload();
        } else {
            alert(data.message);
        }
    });
}
</script>

<?php require_once 'layout/footer.php'; ?>
