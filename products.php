<?php
// products.php
include 'includes/header.php';

// Pagination & Filters
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$gender = isset($_GET['gender']) ? trim($_GET['gender']) : '';
$sort = $_GET['sort'] ?? 'price_low';
$min_price = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (float)$_GET['min_price'] : '';
$max_price = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$query = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($category !== '') { $query .= " AND category = ?"; $params[] = $category; }
if ($gender !== '') { $query .= " AND gender = ?"; $params[] = $gender; }
if ($min_price !== '') { $query .= " AND price >= ?"; $params[] = $min_price; }
if ($max_price !== '') { $query .= " AND price <= ?"; $params[] = $max_price; }
if ($search !== '') { 
    $query .= " AND (name LIKE ? OR description LIKE ?)"; 
    $params[] = "%$search%"; 
    $params[] = "%$search%"; 
}

// Count total results for pagination
$count_query = "SELECT COUNT(*) FROM products WHERE " . substr($query, strpos($query, "WHERE") + 6);
$stmt_count = $pdo->prepare($count_query);
$stmt_count->execute($params);
$total_products = $stmt_count->fetchColumn();
$total_pages = ceil($total_products / $limit);

// If current page is greater than total pages, reset to page 1
if ($page > $total_pages && $total_pages > 0) {
    $page = 1;
    $offset = 0;
}

// Sorting
switch ($sort) {
    case 'newest': $query .= " ORDER BY created_at DESC"; break;
    case 'price_high': $query .= " ORDER BY price DESC"; break;
    case 'price_low': 
    default: 
        $query .= " ORDER BY price ASC"; break;
}

// Limit for pagination
$query .= " LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<div class="container" style="padding: 60px 0;">
    <div class="dashboard-grid">
        
        <!-- Sidebar Filters: Ultra Modern -->
        <aside style="background: var(--container-bg); border-radius: 30px; border: 1px solid var(--border-color); position: sticky; top: 120px; box-shadow: var(--shadow-md); overflow: hidden;">
            <div style="padding: 25px 30px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: rgba(99, 102, 241, 0.03);">
                <h2 style="font-size: 1.1rem; letter-spacing: -0.5px; margin: 0; font-weight: 850; color: var(--text-color);">Filters</h2>
                <a href="products.php" style="font-size: 0.7rem; color: var(--primary-color); font-weight: 850; text-decoration: none;  letter-spacing: 1.5px;">Reset All</a>
            </div>
            
            <form action="products.php" method="GET" style="padding: 35px;">
                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                
                <?php if ($category !== 'Electronics'): ?>
                <div style="margin-bottom: 40px;">
                    <label style="font-size: 0.7rem; font-weight: 850;  color: var(--text-muted); letter-spacing: 2.5px; margin-bottom: 25px; display: block;">Gender</label>
                    <div style="display: flex; flex-direction: column; gap: 18px;">
                        <?php foreach(['Male' => 'Men', 'Female' => 'Women', 'Unisex' => 'Unisex'] as $val => $label): ?>
                            <label class="filter-radio-container">
                                <input type="radio" name="gender" value="<?php echo $val; ?>" <?php echo $gender == $val ? 'checked' : ''; ?> onchange="this.form.submit()">
                                <span class="radio-label"><?php echo $label; ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div style="margin-bottom: 40px;">
                    <label style="font-size: 0.7rem; font-weight: 850;  color: var(--text-muted); letter-spacing: 2.5px; margin-bottom: 25px; display: block;">Collections</label>
                    <div style="display: flex; flex-direction: column; gap: 18px;">
                        <?php 
                        $cats = ['Shoes', 'Clothes', 'Watches', 'Accessories', 'Electronics'];
                        foreach($cats as $c): ?>
                            <label class="filter-radio-container">
                                <input type="radio" name="category" value="<?php echo $c; ?>" <?php echo $category == $c ? 'checked' : ''; ?> onchange="this.form.submit()">
                                <span class="radio-label"><?php echo $c; ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div style="margin-bottom: 45px;">
                    <label style="font-size: 0.7rem; font-weight: 850;  color: var(--text-muted); letter-spacing: 2.5px; margin-bottom: 25px; display: block;">Price Range</label>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <input type="number" name="min_price" placeholder="Min" value="<?php echo $min_price; ?>" class="price-input">
                        <span style="color: var(--border-color); font-weight: 800;">–</span>
                        <input type="number" name="max_price" placeholder="Max" value="<?php echo $max_price; ?>" class="price-input">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; border-radius: 15px; justify-content: center; font-weight: 850; letter-spacing: 1px;">SHOW RESULTS</button>
            </form>
        </aside>

        <!-- Main Product Listing -->
        <div>
            <!-- Top Bar Refined -->
            <div style="padding: 0 0 50px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 style="font-size: 2.5rem; font-weight: 850; margin: 0; letter-spacing: -1.5px;"><?php echo $category ?: 'Discovery'; ?></h1>
                    <span style="font-size: 0.95rem; color: var(--text-muted); font-weight: 600;"><?php echo $total_products; ?> curated items found</span>
                </div>
                <div style="display: flex; align-items: center; gap: 25px;">
                    <span style="font-size: 0.75rem; font-weight: 850;  letter-spacing: 2px; color: var(--text-muted);">Sort By</span>
                    <select onchange="location.href='products.php?search=<?php echo $search; ?>&category=<?php echo $category; ?>&gender=<?php echo $gender; ?>&sort='+this.value" style="padding: 14px 28px; border: 1px solid var(--border-color); outline: none; border-radius: 15px; font-size: 0.9rem; font-weight: 700; background: var(--container-bg); color: var(--text-color); cursor: pointer; box-shadow: var(--shadow-sm); min-width: 220px;">
                        <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Latest Arrivals</option>
                        <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                    </select>
                </div>
            </div>

            <div class="product-grid-premium">
                <?php if (empty($products)): ?>
                    <div style="grid-column: 1/-1; text-align: center; background: var(--container-bg); padding: 120px 40px; border-radius: 40px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                        <div style="width: 120px; height: 120px; background: rgba(99, 102, 241, 0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; color: var(--primary-color);">
                            <i class="fa-solid fa-cloud-moon" style="font-size: 3.5rem; opacity: 0.4;"></i>
                        </div>
                        <h2 style="font-size: 2rem; color: var(--text-color); margin-bottom: 20px; font-weight: 850; letter-spacing: -1.5px;">No Treasures Found</h2>
                        <p style="color: var(--text-muted); font-size: 1.1rem; max-width: 450px; margin: 0 auto 40px; line-height: 1.8;">We couldn't find any items matching your current filters. Try resetting your search.</p>
                        <a href="products.php" class="btn btn-primary" style="padding: 18px 50px; border-radius: 15px;">EXPLORE ALL PRODUCTS</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <div class="product-card-modern">
                            <div class="card-image-box">
                                <span class="badge-premium">PREMIUM</span>
                                <a href="product_details.php?id=<?php echo $p['id']; ?>">
                                    <img src="<?php echo get_product_image($p['front_image'] ?: $p['image']); ?>" alt="<?php echo $p['name']; ?>" class="product-img">
                                </a>
                                <div class="card-image-actions">
                                    <button class="wishlist-btn" onclick="toggleWishlist(<?php echo $p['id']; ?>, this)">
                                        <i class="<?php echo isset($_SESSION['wishlist']) && in_array($p['id'], $_SESSION['wishlist']) ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
                                    </button>
                                    <label class="compare-btn" title="Compare Product">
                                        <input type="checkbox" onchange="toggleCompare(<?php echo $p['id']; ?>)" <?php echo isset($_SESSION['compare']) && in_array($p['id'], $_SESSION['compare']) ? 'checked' : ''; ?>>
                                        <i class="fa-solid fa-layer-group"></i>
                                    </label>
                                </div>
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
                                    <?php if ($p['stock'] > 0): ?>
                                        <button onclick="addToCart(<?php echo $p['id']; ?>)" class="add-cart-btn">
                                            <i class="fa-solid fa-plus"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="sold-out-pill">SOLD OUT</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Pagination: Ultra Modern -->
            <?php if ($total_pages > 1): ?>
                <div style="display: flex; justify-content: center; gap: 15px; margin-top: 80px;">
                    <?php if ($page > 1): ?>
                        <a href="products.php?page=<?php echo $page-1; ?>&search=<?php echo $search; ?>&category=<?php echo $category; ?>&gender=<?php echo $gender; ?>&sort=<?php echo $sort; ?>" class="pagination-btn"><i class="fa-solid fa-arrow-left"></i></a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="products.php?page=<?php echo $i; ?>&search=<?php echo $search; ?>&category=<?php echo $category; ?>&gender=<?php echo $gender; ?>&sort=<?php echo $sort; ?>" 
                           class="pagination-num <?php echo $page == $i ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="products.php?page=<?php echo $page+1; ?>&search=<?php echo $search; ?>&category=<?php echo $category; ?>&gender=<?php echo $gender; ?>&sort=<?php echo $sort; ?>" class="pagination-btn"><i class="fa-solid fa-arrow-right"></i></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.filter-radio-container {
    display: flex;
    align-items: center;
    gap: 15px;
    cursor: pointer;
    margin-bottom: 5px;
    transition: 0.3s;
}

.filter-radio-container:hover .radio-label { color: var(--primary-color); }

.filter-radio-container input {
    accent-color: var(--primary-color);
    width: 20px;
    height: 20px;
    cursor: pointer;
}

.radio-label {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--text-color);
}

.price-input {
    flex: 1;
    padding: 14px 20px;
    border: 1px solid var(--border-color);
    border-radius: 15px;
    font-size: 0.9rem;
    font-weight: 700;
    background: var(--bg-color);
    color: var(--text-color);
    outline: none;
    transition: 0.3s;
}

.price-input:focus { 
    border-color: var(--primary-color); 
    background: var(--container-bg);
    box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
}

.pagination-btn, .pagination-num {
    width: 55px;
    height: 55px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--container-bg);
    border: 1px solid var(--border-color);
    border-radius: 18px;
    color: var(--text-color);
    text-decoration: none;
    font-size: 1rem;
    font-weight: 800;
    transition: 0.3s;
}

.pagination-num.active {
    background: var(--primary-gradient);
    color: white;
    border: none;
    box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
}

.pagination-btn:hover, .pagination-num:hover:not(.active) {
    border-color: var(--primary-color);
    color: var(--primary-color);
    transform: translateY(-3px);
}
</style>

<?php include 'includes/footer.php'; ?>
