<?php
// wishlist.php
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT p.* FROM products p JOIN wishlist w ON p.id = w.product_id WHERE w.user_id = ?");
$stmt->execute([$user_id]);
$products = $stmt->fetchAll();
?>

<div class="container" style="padding: 80px 0;">
    <div class="page-header" style="margin-bottom: 60px;">
        <div>
            <h1 class="page-title">Curated <span class="gradient-text">Picks</span></h1>
            <p style="color: var(--text-muted); margin-top: 10px; font-size: 1.1rem; font-weight: 600;">Your personal collection of future acquisitions.</p>
        </div>
        <a href="products.php" class="btn btn-outline" style="width: auto; padding: 12px 30px;">EXPLORE COLLECTIONS</a>
    </div>

    <?php if ($products): ?>
        <div class="product-grid-premium" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
            <?php foreach ($products as $p): ?>
                <div class="product-card-modern animate-fade-in" style="background: var(--glass-bg); backdrop-filter: blur(10px); border: 1px solid var(--glass-border);">
                    <div class="card-image-wrapper">
                        <div class="exclusive-badge">WISH LISTED</div>
                        <img src="<?php echo get_product_image($p['image']); ?>" alt="<?php echo $p['name']; ?>" class="product-image">
                        <div class="wishlist-btn active" onclick="toggleWishlist(<?php echo $p['id']; ?>, this)">
                            <i class="fa-solid fa-heart"></i>
                        </div>
                    </div>
                    <div class="product-card-info">
                        <div class="product-meta">
                            <span class="category"><?php echo strtoupper($p['category']); ?></span>
                        </div>
                        <h3 class="product-name"><?php echo $p['name']; ?></h3>
                        <div class="product-footer">
                            <div class="price-section">
                                <span class="current-price">$<?php echo format_price($p['price']); ?></span>
                            </div>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 20px;">
                            <a href="product_details.php?id=<?php echo $p['id']; ?>" class="btn btn-outline" style="padding: 12px; font-size: 0.75rem;">VIEW DETAILS</a>
                            <button onclick="addToCart(<?php echo $p['id']; ?>)" class="btn btn-primary" style="padding: 12px; font-size: 0.75rem;">MOVE TO BAG</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; background: var(--glass-bg); padding: 100px 40px; border-radius: var(--border-radius-lg); border: 1px solid var(--glass-border); backdrop-filter: blur(10px); box-shadow: var(--shadow-xl);">
            <div style="width: 120px; height: 120px; background: rgba(239, 68, 68, 0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; border: 1px solid rgba(239, 68, 68, 0.1);">
                <i class="fa-solid fa-heart-crack" style="font-size: 3.5rem; color: #ef4444; opacity: 0.3;"></i>
            </div>
            <h2 style="font-size: 1.8rem; font-weight: 850; color: var(--text-color); margin-bottom: 15px;">Awaiting Your Inspiration</h2>
            <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 40px; max-width: 450px; margin-left: auto; margin-right: auto; line-height: 1.6; font-weight: 600;">Your curation list is currently empty. Discover excellence in our latest collections.</p>
            <a href="products.php" class="btn btn-primary" style="width: auto; padding: 18px 45px; border-radius: 50px;">DISCOVER COLLECTIONS</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
