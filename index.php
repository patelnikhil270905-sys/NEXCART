<?php
// index.php
include 'includes/header.php';

// Fetch featured products (latest 8)
$db = Database::getInstance();
$products = $db->fetchAll("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
?>

<!-- Hero Section: Ultra Modern -->
<section class="hero-premium">
    <div class="hero-bg-accent"></div>
    <div class="container hero-grid">
        <div class="hero-text-content animate-reveal">
            <div class="badge-modern">
                <span class="pulse"></span> 2026 LUXURY COLLECTION
            </div>
            <h1 class="hero-title">
                Elegance in the <br>
                <span class="gradient-text">Modern Era</span>
            </h1>
            <p class="hero-description">
                Transcend ordinary living with our exclusive curation of world-class artifacts. From bespoke timepieces to elite tech, experience excellence delivered.
            </p>
            <div class="hero-actions">
                <a href="products.php" class="btn btn-primary btn-hero">DISCOVER MORE <i class="fa-solid fa-chevron-right"></i></a>
                <a href="#trending" class="btn btn-outline btn-hero">VIEW TRENDS</a>
            </div>
            <div class="hero-stats-premium">
                <div class="stat-box">
                    <span class="stat-val">12k+</span>
                    <span class="stat-tit">Elite Products</span>
                </div>
                <div class="stat-box">
                    <span class="stat-val">4.9/5</span>
                    <span class="stat-tit">Client Rating</span>
                </div>
                <div class="stat-box">
                    <span class="stat-val">GLOBAL</span>
                    <span class="stat-tit">Concierge Shipping</span>
                </div>
            </div>
        </div>
        <div class="hero-visual-premium animate-reveal-right">
            <div class="visual-inner">
                <div class="main-image-card">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1200" alt="Exquisite Sneaker" class="hero-main-img">
                    <div class="floating-price-tag">
                        <span>Starting at</span>
                        <strong>$249.00</strong>
                    </div>
                </div>
                <div class="decor-circle circle-1"></div>
                <div class="decor-circle circle-2"></div>
            </div>
        </div>
    </div>
</section>

<!-- Category Selection: Minimalist & Tactile -->
<section class="categories-section">
    <div class="container">
        <div class="category-header">
            <div class="header-content">
                <div class="section-tag-premium">CURATED COLLECTIONS</div>
                <h2 class="sub-heading-premium">Excellence in Every Form</h2>
            </div>
            <p class="header-desc">Each category represents a refined selection of the world's most desired acquisitions.</p>
        </div>
        
        <div class="category-grid-premium">
            <?php 
            $categories_data = [
                ['name' => 'Footwear', 'desc' => 'Handcrafted steps', 'icon' => 'fa-shoe-prints', 'slug' => 'Shoes', 'color' => '#6366f1'],
                ['name' => 'Fashion', 'desc' => 'Bespoke tailoring', 'icon' => 'fa-shirt', 'slug' => 'Clothes', 'color' => '#a855f7'],
                ['name' => 'Timeless', 'desc' => 'Mechanical art', 'icon' => 'fa-clock', 'slug' => 'Watches', 'color' => '#f59e0b'],
                ['name' => 'Jewelry', 'desc' => 'Pure brilliance', 'icon' => 'fa-gem', 'slug' => 'Accessories', 'color' => '#10b981'],
                ['name' => 'Elite Tech', 'desc' => 'Future classic', 'icon' => 'fa-laptop', 'slug' => 'Electronics', 'color' => '#1e293b']
            ];
            foreach($categories_data as $cat): ?>
            <a href="products.php?category=<?php echo $cat['slug']; ?>" class="category-card-premium">
                <div class="cat-card-inner">
                    <div class="cat-icon-glow" style="background: <?php echo $cat['color']; ?>;"></div>
                    <div class="cat-icon-wrapper" style="color: <?php echo $cat['color']; ?>;">
                        <i class="fa-solid <?php echo $cat['icon']; ?>"></i>
                    </div>
                    <div class="cat-info">
                        <span class="cat-name"><?php echo $cat['name']; ?></span>
                        <p class="cat-desc"><?php echo $cat['desc']; ?></p>
                    </div>
                    <div class="cat-indicator">EXPLORE <i class="fa-solid fa-arrow-right-long"></i></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- Trending Section: Product Showcase -->
<section id="trending" class="trending-section">
    <div class="container">
        <div class="header-flex">
            <div class="section-title-group" style="margin-bottom: 0;">
                <h2 class="section-title">Newest <span class="gradient-text">Masterpieces</span></h2>
                <p class="section-subtitle">Discover the latest additions to our exclusive portfolio.</p>
            </div>
        </div>
        
        <div class="product-grid-premium">
            <?php foreach ($products as $p): ?>
            <div class="product-card-modern">
                <div class="card-image-box">
                    <span class="badge-premium">NEW ARRIVAL</span>
                    <a href="product_details.php?id=<?php echo $p['id']; ?>">
                        <img src="<?php echo get_product_image($p['image']); ?>" alt="<?php echo $p['name']; ?>" class="product-img">
                    </a>
                    <button class="wishlist-btn" onclick="toggleWishlist(<?php echo $p['id']; ?>, this)">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                </div>
                <div class="card-content">
                    <div class="card-meta">
                        <span class="card-category"><?php echo strtoupper($p['category']); ?></span>
                    </div>
                    <a href="product_details.php?id=<?php echo $p['id']; ?>" class="card-title">
                        <h3><?php echo $p['name']; ?></h3>
                    </a>
                    <div class="card-footer">
                        <span class="card-price">$<?php echo format_price($p['price']); ?></span>
                        <button onclick="addToCart(<?php echo $p['id']; ?>)" class="add-cart-btn">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- View Everything Action: Ultra Premium -->
        <div class="view-all-container">
            <a href="products.php" class="btn-view-everything">
                <span class="btn-text">Explore Full Collection</span>
                <span class="btn-icon">
                    <i class="fa-solid fa-arrow-right-long"></i>
                </span>
                <div class="btn-glow"></div>
            </a>
        </div>
    </div>
</section>

<!-- Featured Banner: Trust & Value -->
<section class="trust-banner-premium">
    <div class="container">
        <div class="trust-grid-premium">
            <div class="trust-card-glass">
                <div class="trust-icon-box"><i class="fa-solid fa-gem"></i></div>
                <h3>Bespoke Quality</h3>
                <p>Every item is handpicked and verified by our board of curators.</p>
            </div>
            <div class="trust-card-glass">
                <div class="trust-icon-box"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>Elite Security</h3>
                <p>Your transactions are safeguarded with private bank-grade encryption.</p>
            </div>
            <div class="trust-card-glass">
                <div class="trust-icon-box"><i class="fa-solid fa-globe"></i></div>
                <h3>Concierge Delivery</h3>
                <p>White-glove worldwide shipping on every single coordinated order.</p>
            </div>
        </div>
    </div>
</section>

<style>
/* Index Specific Premium Styles */
.hero-premium {
    padding: var(--space-xl) 0 var(--space-lg);
    position: relative;
    overflow: hidden;
    background: radial-gradient(circle at 10% 20%, rgba(99, 102, 241, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 90% 80%, rgba(168, 85, 247, 0.05) 0%, transparent 50%);
}

.hero-bg-accent {
    position: absolute;
    top: -100px;
    right: -100px;
    width: 600px;
    height: 600px;
    background: var(--primary-gradient);
    filter: blur(150px);
    opacity: 0.07;
    border-radius: 50%;
    z-index: 1;
}

.hero-grid {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: var(--space-lg);
    align-items: center;
    position: relative;
    z-index: 2;
}

.hero-title {
    font-size: var(--font-display);
    line-height: 1;
    font-weight: 850;
    color: var(--text-color);
    letter-spacing: -4px;
    margin-bottom: 30px;
    transition: 0.3s;
}

.hero-description {
    font-size: 1.2rem;
    color: var(--text-muted);
    max-width: 580px;
    line-height: 1.8;
    margin-bottom: 50px;
    font-weight: 500;
}

.hero-actions {
    display: flex;
    gap: 20px;
    margin-bottom: 70px;
}

.btn-hero {
    padding: 22px 50px;
    font-size: 0.95rem;
    font-weight: 850;
    letter-spacing: 1.5px;
    
}

.hero-stats-premium {
    display: flex;
    gap: 50px;
}

.stat-box {
    display: flex;
    flex-direction: column;
}

.stat-val {
    font-size: 2rem;
    font-weight: 850;
    color: var(--text-color);
    letter-spacing: -1px;
}

.stat-tit {
    font-size: 0.8rem;
    color: var(--text-dim);
    font-weight: 700;
    
    letter-spacing: 2px;
}

/* Visual Container Premium */
.hero-visual-premium {
    position: relative;
}

.visual-inner {
    position: relative;
    z-index: 10;
}

.main-image-card {
    background: white;
    padding: 20px;
    border-radius: var(--border-radius-lg);
    box-shadow: var(--shadow-xl);
    transform: perspective(1000px) rotateY(-15deg) rotateX(10deg);
    transition: var(--transition);
    position: relative;
    z-index: 20;
}

body.dark-mode .main-image-card {
    background: var(--container-bg);
    border: 1px solid var(--border-color);
    box-shadow: 0 20px 50px rgba(0,0,0,0.8), 0 0 0 1px rgba(255,255,255,0.05) inset;
}

.main-image-card:hover {
    transform: perspective(1000px) rotateY(-5deg) rotateX(5deg) translateY(-20px);
}

.hero-main-img {
    width: 100%;
    height: auto;
    border-radius: 30px;
    display: block;
}

.floating-price-tag {
    position: absolute;
    bottom: 30px;
    left: -30px;
    background: var(--text-color);
    color: white;
    padding: 20px 30px;
    border-radius: 20px;
    box-shadow: var(--shadow-xl);
    display: flex;
    flex-direction: column;
    z-index: 30;
    animation: float 4s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.floating-price-tag span { font-size: 0.7rem; font-weight: 700;  opacity: 0.7; }
.floating-price-tag strong { font-size: 1.4rem; font-weight: 850; color: var(--primary-color); }

.decor-circle {
    position: absolute;
    border-radius: 50%;
    z-index: 5;
    filter: blur(2px);
}

.circle-1 {
    top: -40px;
    right: -40px;
    width: 150px;
    height: 150px;
    border: 30px solid var(--primary-color);
    opacity: 0.1;
}

.circle-2 {
    bottom: -60px;
    left: 20%;
    width: 200px;
    height: 200px;
    background: var(--accent-gradient);
    opacity: 0.05;
}

/* View Everything Button - Ultra Premium */
.view-all-container {
    display: flex;
    justify-content: center;
    margin-top: 60px;
}

.btn-view-everything {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 20px;
    padding: 22px 50px;
    background: var(--text-color);
    color: white;
    text-decoration: none;
    border-radius: var(--border-radius-full);
    font-weight: 850;
    font-size: 0.9rem;
    letter-spacing: 2.5px;
    
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.1);
    z-index: 1;
}

body.dark-mode .btn-view-everything {
    background: rgba(255, 255, 255, 0.03);
    border-color: rgba(255, 255, 255, 0.1);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), inset 0 0 0 1px rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
}

.btn-view-everything .btn-text {
    position: relative;
    z-index: 2;
}

.btn-view-everything .btn-icon {
    position: relative;
    z-index: 2;
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-view-everything .btn-glow {
    position: absolute;
    top: 0;
    left: 0;
    width: 0;
    height: 100%;
    background: var(--primary-gradient);
    transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 1;
}

.btn-view-everything:hover {
    transform: translateY(-8px);
    box-shadow: 0 30px 60px rgba(99, 102, 241, 0.3);
    border-color: var(--primary-color);
    color: white;
}

.btn-view-everything:hover .btn-glow {
    width: 100%;
}

.btn-view-everything:hover .btn-icon {
    transform: translateX(10px);
}

.btn-view-everything::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    opacity: 0;
    transition: opacity 0.5s;
    pointer-events: none;
    z-index: 2;
}

.btn-view-everything:hover::after {
    opacity: 1;
}

.header-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 50px;
}

@media (max-width: 768px) {
    .header-flex {
        flex-direction: column;
        text-align: center;
    }
    .view-all-container {
        margin-top: 40px;
    }
    .btn-view-everything {
        padding: 18px 35px;
        font-size: 0.8rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
