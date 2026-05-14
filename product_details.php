<?php
// product_details.php
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$product_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

// Fetch Review Stats for Top Display
$stmt_rev = $pdo->prepare("SELECT COUNT(*) as count, AVG(rating) as avg FROM reviews WHERE product_id = ?");
$stmt_rev->execute([$product_id]);
$stats = $stmt_rev->fetch();
$avg_rating = $stats['avg'] !== null ? round((float)$stats['avg'], 1) : 0;
$total_reviews = $stats['count'];

// Fetch Actual Reviews
$stmt_list = $pdo->prepare("SELECT r.*, u.full_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC");
$stmt_list->execute([$product_id]);
$reviews = $stmt_list->fetchAll();

// Check if current user has already reviewed
$has_reviewed = false;
$has_purchased = false;
if (isset($_SESSION['user_id'])) {
    $stmt_check = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ?");
    $stmt_check->execute([$_SESSION['user_id'], $product_id]);
    $has_reviewed = $stmt_check->fetch() ? true : false;

    // Check if user has purchased this product for "Verified Acquisition" badge
    $stmt_buy = $pdo->prepare("SELECT oi.id FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.user_id = ? AND oi.product_id = ? AND o.status = 'completed'");
    $stmt_buy->execute([$_SESSION['user_id'], $product_id]);
    $has_purchased = $stmt_buy->fetch() ? true : false;
}

// Fetch Related Products (same category, excluding current product)
$stmt_related = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$stmt_related->execute([$product['category'], $product_id]);
$related_products = $stmt_related->fetchAll();
?>

<div class="container container-premium">
    <div class="product-stage">
        
        <!-- Left: Image Gallery: Tactile & Interactive -->
        <div class="gallery-column">
            <div class="main-image-viewport">
                <div class="exclusive-tag">PREMIUM SELECTION</div>
                <div class="image-zoom-container">
                    <img id="mainProductImage" src="<?php echo get_product_image($product['front_image'] ?: $product['image']); ?>" alt="<?php echo $product['name']; ?>" class="zoom-target">
                </div>
            </div>
            
            <?php
            // Fetch secondary images
            $imgStmt = $pdo->prepare("SELECT image_name FROM product_images WHERE product_id = ?");
            $imgStmt->execute([$product_id]);
            $secondary_images = $imgStmt->fetchAll();
            ?>

            <div class="thumbnail-strip">
                <div class="thumb-box active" onclick="changeMainImage('<?php echo get_product_image($product['front_image'] ?: $product['image']); ?>', this)">
                    <img src="<?php echo get_product_image($product['front_image'] ?: $product['image']); ?>">
                </div>

                <?php foreach ($secondary_images as $sImg): 
                    $thumbPath = get_product_image($sImg['image_name']);
                    if ($sImg['image_name'] == ($product['front_image'] ?: $product['image'])) continue;
                ?>
                <div class="thumb-box" onclick="changeMainImage('<?php echo $thumbPath; ?>', this)">
                    <img src="<?php echo $thumbPath; ?>">
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Right: Info Details: Clean Typography -->
        <div class="info-column animate-side-reveal">
            <nav class="breadcrumb-premium">
                <a href="index.php">HOME</a>
                <i class="fa-solid fa-chevron-right"></i>
                <a href="products.php">COLLECTIONS</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span><?php echo $product['category']; ?></span>
            </nav>
            
            <h1 class="product-title-large"><?php echo $product['name']; ?></h1>
            
            <div class="rating-bar-premium">
                <div class="rating-badge-elite">
                    <?php echo $avg_rating; ?> <i class="fa-solid fa-star"></i>
                </div>
                <span class="review-count"><?php echo format_price($total_reviews); ?> Genuine Reviews</span>
                <span class="divider-lite"></span>
                <div class="quality-verify"><i class="fa-solid fa-check-double"></i> Verified Authentic</div>
            </div>

            <div class="price-box-premium">
                <div class="price-info">
                    <span class="main-price">$<?php echo format_price($product['price']); ?></span>
                    <span class="old-price">$<?php echo format_price($product['price'] * 1.4); ?></span>
                </div>
                <div class="offer-pill">SAVE 40% TODAY</div>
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
                        <button type="button" class="ctrl-btn" onclick="let input = document.getElementById('qtyInput'); if(input.value > 1) input.value--">–</button>
                        <input type="number" id="qtyInput" value="1" min="1" max="<?php echo $product['stock']; ?>" readonly>
                        <button type="button" class="ctrl-btn" onclick="let input = document.getElementById('qtyInput'); if(input.value < <?php echo $product['stock']; ?>) input.value++">+</button>
                    </div>
                    <!-- Stock info removed as per request -->
                </div>
            </div>

            <div class="action-buttons-group">
                <?php if ($product['stock'] > 0): ?>
                    <button onclick="addToCart(<?php echo $product['id']; ?>, document.getElementById('qtyInput').value)" class="btn btn-primary btn-cta">
                        <i class="fa-solid fa-basket-shopping"></i> ADD TO SHOPPING BAG
                    </button>
                    <button onclick="buyNow(<?php echo $product['id']; ?>)" class="btn btn-outline btn-cta">
                        BUY NOW <i class="fa-solid fa-arrow-right-long"></i>
                    </button>
                <?php else: ?>
                    <button class="btn btn-sold-out" disabled>
                        ITEM CURRENTLY EXHAUSTED <i class="fa-solid fa-hourglass-half"></i>
                    </button>
                <?php endif; ?>
            </div>

            <div class="social-actions">
                <button onclick="shareProduct()" class="social-btn"><i class="fa-solid fa-share-nodes"></i> Share</button>
                <button onclick="toggleWishlist(<?php echo $product['id']; ?>, this)" class="social-btn"><i class="fa-regular fa-heart"></i> Add to Wishlist</button>
            </div>

            <div class="trust-grid-product">
                <div class="trust-item-mini">
                    <i class="fa-solid fa-shield-check"></i>
                    <span>Secure Acquisition</span>
                </div>
                <div class="trust-item-mini">
                    <i class="fa-solid fa-truck-fast"></i>
                    <span>Concierge Shipping</span>
                </div>
                <div class="trust-item-mini">
                    <i class="fa-solid fa-arrow-rotate-left"></i>
                    <span>14-Day Returns</span>
                </div>
            </div>

            <div class="description-section-premium">
                <h3 class="desc-heading">Product Narrative</h3>
                <div class="desc-text"><?php echo nl2br(htmlspecialchars($product['description'])); ?></div>
            </div>
        </div>
    </div>

    <!-- Review System Redesign: High Interaction -->
    <div class="reviews-master-section">
        <div class="review-header">
            <h2 class="rev-title">Public <span class="gradient-text">Consensus</span></h2>
            <p class="rev-subtitle">Explore verified feedback from our elite clientele.</p>
        </div>
        
        <div class="review-grid-system">
            <!-- Summary Stats -->
            <div class="rev-sidebar">
                <div class="stats-card-premium">
                    <div class="massive-rating"><?php echo $avg_rating; ?></div>
                    <div class="stars-row-elite">
                        <?php for($i=1;$i<=5;$i++) echo '<i class="fa-'.($i<=$avg_rating?'solid':'regular').' fa-star"></i>'; ?>
                    </div>
                    <div class="total-count">Verified reviews (<?php echo format_price($total_reviews); ?>)</div>
                </div>

                <div id="reviewTarget" class="review-action-area">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($has_reviewed): ?>
                        <div class="review-status-confirmed">
                            <i class="fa-solid fa-circle-check"></i>
                            <h4>Insight Shared</h4>
                            <p>Thank you for your valuable contribution to our community.</p>
                        </div>
                    <?php else: ?>
                        <form id="reviewForm" class="review-form-premium">
                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                            <input type="hidden" name="rating" id="selectedRating" value="0">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <label class="desc-heading">YOUR EXPERIENCE</label>
                            <div class="stars-interaction">
                                <?php for ($i=1; $i<=5; $i++): ?>
                                    <i class="fa-regular fa-star interactive-star" data-value="<?php echo $i; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <textarea name="comment" placeholder="Articulate your thoughts on the quality, fit, and aesthetic of this item..."></textarea>
                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">PUBLISH REVIEW</button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="review-login-prompt">
                        <p>Sign in to contribute your experience with this masterpiece.</p>
                        <a href="login.php" class="btn btn-outline" style="width: 100%; justify-content: center;">SIGN IN TO REVIEW</a>
                    </div>
                <?php endif; ?>
                </div>
            </div>

            <!-- Review Feed -->
            <div class="rev-feed">
                <?php
                if ($reviews): ?>
                    <?php foreach ($reviews as $rev): ?>
                        <div class="review-card-premium">
                            <div class="rev-card-header">
                                <div class="rev-user-info">
                                    <div class="rev-avatar"><?php echo strtoupper(substr($rev['full_name'], 0, 1)); ?></div>
                                    <div>
                                        <div class="rev-user-name"><?php echo $rev['full_name']; ?></div>
                                        <?php if ($has_purchased): ?>
                                            <div class="verified-purchase-badge"><i class="fa-solid fa-certificate"></i> Verified Acquisition</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="rev-stars-box">
                                    <?php for($i=1;$i<=5;$i++) echo '<i class="fa-'.($i<=$rev['rating']?'solid':'regular').' fa-star"></i>'; ?>
                                </div>
                            </div>
                            <p class="rev-comment-text"><?php echo nl2br(htmlspecialchars($rev['comment'])); ?></p>
                            <div class="rev-date">PUBLISHED ON <?php echo strtoupper(date('F d, Y', strtotime($rev['created_at']))); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-rev-state">
                        <i class="fa-solid fa-pen-nib"></i>
                        <p>No narratives shared yet. Be the first to define the excellence of this piece.</p>
                    </div>
                <?php endif; ?>
            </div>
    </div>
    
    <!-- Related Treasures Section -->
    <?php if ($related_products): ?>
    <div class="related-products-section">
        <div class="review-header" style="margin-top: 100px; margin-bottom: 60px;">
            <h2 class="rev-title">Similar <span class="gradient-text">Masterpieces</span></h2>
            <p class="rev-subtitle">Curated items that resonate with your current selection.</p>
        </div>
        <div class="product-grid-premium" style="grid-template-columns: repeat(4, 1fr); gap: 30px;">
            <?php foreach ($related_products as $rp): ?>
            <div class="product-card-modern">
                <div class="image-box" style="height: 300px;">
                    <a href="product_details.php?id=<?php echo $rp['id']; ?>">
                        <img src="<?php echo get_product_image($rp['image']); ?>" alt="<?php echo $rp['name']; ?>" class="product-main-img">
                    </a>
                </div>
                <div class="info-box" style="padding: 25px;">
                    <div class="cat-label"><?php echo $rp['category']; ?></div>
                    <a href="product_details.php?id=<?php echo $rp['id']; ?>" class="product-link">
                        <h3 class="product-title" style="font-size: 1.1rem;"><?php echo $rp['name']; ?></h3>
                    </a>
                    <div class="price-action-row" style="margin-top: 15px;">
                        <span class="price-tag">$<?php echo format_price($rp['price']); ?></span>
                        <button onclick="addToCart(<?php echo $rp['id']; ?>)" class="quick-add-btn">
                            <i class="fa-solid fa-basket-shopping"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
/* Product Details Premium Refinements */
.container-premium { padding: 80px 40px; }
.product-stage { display: grid; grid-template-columns: 1fr 1.1fr; gap: 80px; align-items: start; }

.gallery-column { position: sticky; top: 120px; }
.main-image-viewport {
    background: var(--container-bg); border-radius: 40px; border: 1px solid var(--border-color);
    height: 650px; display: flex; align-items: center; justify-content: center;
    padding: 60px; position: relative; box-shadow: var(--shadow-xl); overflow: hidden;
}

.exclusive-tag {
    position: absolute; top: 40px; left: 40px; background: var(--text-color); color: var(--bg-color);
    padding: 6px 18px; font-size: 0.75rem; font-weight: 850; border-radius: 50px; z-index: 10;
    letter-spacing: 1.5px;
}
body.dark-mode .exclusive-tag {
    background: rgba(255, 255, 255, 0.1); color: var(--text-color);
    backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1);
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

/* Info Area */
.breadcrumb-premium { display: flex; align-items: center; gap: 12px; font-size: 0.75rem; font-weight: 800; letter-spacing: 2px; color: var(--text-muted); margin-bottom: 30px; }
.breadcrumb-premium a { text-decoration: none; color: inherit; transition: 0.3s; }
.breadcrumb-premium a:hover { color: var(--primary-color); }
.breadcrumb-premium span { color: var(--primary-color); }

.product-title-large { font-size: 4rem; font-weight: 850; letter-spacing: -2px; line-height: 1; margin-bottom: 25px; }

.rating-bar-premium { display: flex; align-items: center; gap: 25px; margin-bottom: 40px; }
.rating-badge-elite { background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 6px 16px; border-radius: 50px; font-weight: 850; font-size: 0.95rem; }
.review-count { color: var(--text-muted); font-weight: 600; font-size: 0.95rem; }
.divider-lite { height: 20px; width: 1px; background: var(--border-color); }
.quality-verify { color: var(--primary-color); font-weight: 850; font-size: 0.8rem;  letter-spacing: 1.5px; }

.price-box-premium { display: flex; align-items: center; gap: 30px; margin-bottom: 50px; }
.main-price { font-size: 3.5rem; font-weight: 850; color: var(--text-color); letter-spacing: -2px; }
.old-price { font-size: 1.5rem; color: var(--text-muted); text-decoration: line-through; }
.offer-pill { background: var(--accent-gradient); color: white; padding: 6px 16px; border-radius: 50px; font-weight: 850; font-size: 0.8rem; letter-spacing: 1px; }

.utility-grid-premium { display: flex; flex-direction: column; gap: 20px; margin-bottom: 50px; background: var(--bg-color); padding: 30px; border-radius: 25px; border: 1px solid var(--border-color); }
.utility-item { display: flex; align-items: center; gap: 20px; }
.utility-item i { font-size: 1.5rem; color: var(--primary-color); width: 40px; }
.utility-item strong { display: block; font-size: 0.95rem; font-weight: 800; color: var(--text-color); }
.utility-item span { font-size: 0.8rem; color: var(--text-muted); font-weight: 600; }

.purchase-controls-premium { margin-bottom: 40px; }
.control-label { display: block; font-size: 0.75rem; font-weight: 850; color: var(--text-muted); letter-spacing: 2.5px; margin-bottom: 20px; }
.qty-modern-selector { display: inline-flex; align-items: center; background: var(--container-bg); border: 1px solid var(--border-color); border-radius: 50px; padding: 4px; box-shadow: var(--shadow-sm); width: max-content; }
.ctrl-btn { width: 35px; height: 35px; border: none; background: transparent; cursor: pointer; font-size: 1rem; font-weight: 800; border-radius: 50%; transition: 0.3s; }
.ctrl-btn:hover { background: var(--bg-color); color: var(--text-color); }
.qty-modern-selector input { width: 50px; text-align: center; border: none; font-size: 1.1rem; font-weight: 850; color: var(--text-color); outline: none; background: transparent; }

.action-buttons-group { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 40px; }
.btn-cta { padding: 25px; justify-content: center; font-size: 1rem; border-radius: 20px; font-weight: 850; letter-spacing: 1px; }
.btn-sold-out { background: var(--bg-color); color: var(--text-muted); grid-column: 1/-1; padding: 25px; font-weight: 850; border-radius: 20px; cursor: not-allowed; gap: 15px; }

.social-actions { display: flex; gap: 30px; margin-bottom: 60px; }
.social-btn { background: transparent; border: none; color: var(--text-muted); font-weight: 800; font-size: 0.85rem; letter-spacing: 1px;  cursor: pointer; display: flex; align-items: center; gap: 10px; transition: 0.3s; }
.social-btn:hover { color: var(--primary-color); }

.description-section-premium { border-top: 2px solid var(--bg-color); padding-top: 50px; }
.desc-heading { font-size: 0.85rem; font-weight: 850;  letter-spacing: 3px; color: var(--text-color); margin-bottom: 25px; display: block; }
.desc-text { font-size: 1.2rem; color: var(--text-muted); line-height: 1.8; letter-spacing: -0.3px; }

/* Review System Styles */
.reviews-master-section { margin-top: 120px; border-top: 1px solid var(--border-color); padding-top: 80px; }
.review-header { text-align: center; margin-bottom: 80px; }
.rev-title { font-size: 3.5rem; font-weight: 850; letter-spacing: -2px; }
.rev-subtitle { color: var(--text-muted); font-size: 1.2rem; margin-top: 10px; }

.review-grid-system { display: grid; grid-template-columns: 400px 1fr; gap: 80px; align-items: start; }
.stats-card-premium { background: var(--container-bg); border: 1px solid var(--border-color); border-radius: 30px; padding: 30px; text-align: center; box-shadow: var(--shadow-lg); margin-bottom: 30px; }
.massive-rating { font-size: clamp(4rem, 10vw, 6rem); font-weight: 850; color: var(--text-color); line-height: 1; margin-bottom: 20px; }
.stars-row-elite { font-size: 1.2rem; color: var(--accent-color); margin-bottom: 20px; display: flex; justify-content: center; gap: 8px; }
.total-count { font-size: 0.75rem; font-weight: 850; color: var(--text-muted);  letter-spacing: 2px; }

.review-form-premium { background: var(--bg-color); padding: 40px; border-radius: 40px; border: 1px solid var(--border-color); }
body.dark-mode .review-form-premium { background: rgba(255, 255, 255, 0.02); box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.05); }
.stars-interaction { display: flex; justify-content: space-between; margin-bottom: 30px; }
.interactive-star { font-size: 2.2rem; color: var(--accent-color); cursor: pointer; transition: 0.3s; }
.review-form-premium textarea { width: 100%; height: 180px; padding: 25px; border-radius: 20px; border: 1px solid var(--border-color); background: var(--container-bg); margin-bottom: 30px; outline: none; font-family: inherit; font-size: 1rem; color: var(--text-color); transition: 0.3s; }
.review-form-premium textarea:focus { border-color: var(--primary-color); box-shadow: 0 0 0 5px rgba(99, 102, 241, 0.05); }

.review-card-premium { background: var(--container-bg); border-radius: 25px; padding: 30px; border: 1px solid var(--border-color); margin-bottom: 30px; box-shadow: var(--shadow-sm); transition: 0.4s; }
.review-card-premium:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); border-color: var(--primary-color); }
.rev-card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; }
.rev-user-info { display: flex; align-items: center; gap: 20px; }
.rev-avatar { width: 60px; height: 60px; background: var(--primary-gradient); color: white; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 850; }
.rev-user-name { font-size: 1.3rem; font-weight: 850; color: var(--text-color); }
.verified-purchase-badge { color: #10b981; font-size: 0.8rem; font-weight: 850;  letter-spacing: 1px; }
.rev-stars-box { color: var(--accent-color); font-size: 1.1rem; display: flex; gap: 4px; }
.rev-comment-text { font-size: 1.2rem; line-height: 1.8; color: var(--text-color); margin-bottom: 30px; }
.rev-date { font-size: 0.75rem; font-weight: 850; color: var(--text-muted); letter-spacing: 2px; }

.empty-rev-state { text-align: center; padding: 120px 40px; background: var(--bg-color); border-radius: 40px; border: 2px dashed var(--border-color); color: var(--text-muted); }
.empty-rev-state i { font-size: 4rem; margin-bottom: 30px; opacity: 0.3; }

@media (max-width: 1200px) {
    .product-stage { grid-template-columns: 1fr; gap: 40px; }
    .gallery-column { position: relative; top: 0; }
    .review-grid-system { grid-template-columns: 1fr; gap: 40px; }
    .review-header { margin-bottom: 40px; }
    .rev-title { font-size: 2.5rem; }
    .product-title-large { font-size: 2.2rem; }
    .related-products-section .product-grid-premium { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)) !important; }
}

@media (max-width: 600px) {
    .related-products-section .product-grid-premium { grid-template-columns: 1fr !important; }
}
</style>

<script>
function changeMainImage(path, thumb) {
    const mainImg = document.getElementById('mainProductImage');
    mainImg.style.opacity = '0';
    mainImg.style.transform = 'scale(0.95)';
    
    setTimeout(() => {
        mainImg.src = path;
        mainImg.style.opacity = '1';
        mainImg.style.transform = 'scale(1)';
    }, 300);

    document.querySelectorAll('.thumb-box').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}

document.querySelectorAll('.interactive-star').forEach(star => {
    star.addEventListener('click', function() {
        const val = this.dataset.value;
        document.getElementById('selectedRating').value = val;
        document.querySelectorAll('.interactive-star').forEach(s => {
            if (s.dataset.value <= val) {
                s.classList.replace('fa-regular', 'fa-solid');
            } else {
                s.classList.replace('fa-solid', 'fa-regular');
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
