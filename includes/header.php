<?php
// includes/header.php
require_once __DIR__ . '/../config/init.php';

$current_page = basename($_SERVER['PHP_SELF']);

$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}

// SEO Logic
$page_title = "NexCart | Luxury Modern E-Commerce";
$page_desc = "Experience luxury redefined. Discover the latest in premium fashion, timepieces, and tech with NexCart.";

if ($current_page == 'products.php') $page_title = "Products - NexCart";
if ($current_page == 'cart.php') $page_title = "Your Bag - NexCart";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $page_desc; ?>">
    <meta name="keywords" content="luxury ecommerce, premium fashion, watches, electronics, boutique, NexCart">
    
    <!-- Open Graph / SEO -->
    <meta property="og:title" content="<?php echo $page_title; ?>">
    <meta property="og:description" content="<?php echo $page_desc; ?>">
    <meta property="og:type" content="website">
    
    <title><?php echo $page_title; ?></title>
    
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo" style="flex-direction: row; gap: 4px; align-items: center;">
                    <span style="font-size: 28px; color: var(--text-color); font-weight: 850; letter-spacing: -1.5px;">NEX</span>
                    <span style="font-size: 28px; color: var(--primary-color); font-weight: 400; letter-spacing: -1.5px;">CART</span>
                </a>
                
                <div class="search-container">
                    <form action="products.php" method="GET" id="searchForm">
                        <input type="text" name="search" id="ajaxSearch" placeholder="Search products...">
                        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                    <div id="searchSuggestions"></div>
                </div>

                <ul class="nav-links">
                    <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="products.php" class="<?php echo $current_page == 'products.php' ? 'active' : ''; ?>">Shop</a></li>
                    <li class="user-dropdown">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="profile.php" class="login-btn">
                                <i class="fa-solid fa-circle-user" style="margin-right: 8px;"></i> Account
                            </a>
                            <ul class="dropdown-content">
                                <li><a href="profile.php"><i class="fa-solid fa-user-gear"></i> My Profile</a></li>
                                <li><a href="wishlist.php"><i class="fa-solid fa-heart"></i> Wishlist</a></li>
                                <li><a href="my_orders.php"><i class="fa-solid fa-bag-shopping"></i> My Orders</a></li>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                    <li><a href="admin/index.php" style="color: var(--primary-color); font-weight: 700;"><i class="fa-solid fa-screwdriver-wrench"></i> Admin Panel</a></li>
                                <?php endif; ?>
                                <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 5px 0;">
                                <li><a href="logout.php" style="color: #ef4444;"><i class="fa-solid fa-power-off"></i> Sign Out</a></li>
                            </ul>
                        <?php else: ?>
                            <a href="login.php" class="login-btn">Sign In</a>
                        <?php endif; ?>
                    </li>
                    <li style="position: relative;">
                        <a href="cart.php" class="cart-icon" style="color: var(--text-color); font-size: 1.2rem; display: flex; align-items: center; position: relative;">
                            <i class="fa-solid fa-basket-shopping"></i>
                            <span id="cartBadge" style="position: absolute; top: -8px; right: -10px; background: var(--accent-gradient); color: white; border-radius: 50%; width: 18px; height: 18px; display: <?php echo $cart_count > 0 ? 'flex' : 'none'; ?>; align-items: center; justify-content: center; font-size: 10px; font-weight: 800; border: 2px solid var(--glass-bg);"><?php echo $cart_count; ?></span>
                        </a>
                    </li>
                    <li class="theme-toggle">
                        <i class="fa-solid fa-moon" id="themeIcon" onclick="toggleTheme()" title="Toggle Visual Mode"></i>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Mobile Navigation Bar -->
    <nav class="mobile-nav">
        <ul>
            <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
            <li><a href="products.php" class="<?php echo $current_page == 'products.php' ? 'active' : ''; ?>"><i class="fa-solid fa-shop"></i><span>Shop</span></a></li>
            <li>
                <a href="cart.php" class="<?php echo $current_page == 'cart.php' ? 'active' : ''; ?>" style="position: relative;">
                    <i class="fa-solid fa-basket-shopping"></i>
                    <span id="mobileCartBadge" style="position: absolute; top: -5px; right: 8px; background: var(--accent-gradient); color: white; border-radius: 50%; width: 16px; height: 16px; display: <?php echo $cart_count > 0 ? 'flex' : 'none'; ?>; align-items: center; justify-content: center; font-size: 8px; font-weight: 800; border: 1px solid var(--glass-bg);"><?php echo $cart_count; ?></span>
                    <span>Bag</span>
                </a>
            </li>
            <li><a href="profile.php" class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>"><i class="fa-solid fa-user"></i><span>You</span></a></li>
        </ul>
    </nav>

    <!-- Toast Container -->
    <div id="toastContainer" class="toast-container"></div>
    
    <?php if ($toast): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast("<?php echo addslashes($toast['message']); ?>", "<?php echo $toast['type']; ?>");
        });
    </script>
    <?php endif; ?>

    <!-- Global Page Loader -->
    <div id="pageLoader" class="loader-overlay">
        <div class="luxury-loader">
            <div class="loader-circle"></div>
            <div class="loader-logo">NEXCART</div>
        </div>
    </div>

    <script>
    // Theme and Loader Handling
    window.addEventListener('load', () => {
        const loader = document.getElementById('pageLoader');
        loader.style.opacity = '0';
        setTimeout(() => loader.style.display = 'none', 500);
    });

    function showToast(message, type = 'success') {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.innerHTML = `
            <i class="fa-solid ${type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'}"></i>
            <span>${message}</span>
        `;
        container.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'fadeOut 0.4s forwards';
            setTimeout(() => toast.remove(), 400);
        }, 3000);
    }

    document.getElementById('ajaxSearch').addEventListener('input', function() {
        const query = this.value;
        const suggestions = document.getElementById('searchSuggestions');
        if (query.length >= 2) {
            fetch('ajax_search.php?q=' + encodeURIComponent(query))
                .then(response => response.text())
                .then(data => {
                    suggestions.innerHTML = data;
                    suggestions.style.display = 'block';
                });
        } else {
            suggestions.style.display = 'none';
        }
    });

    document.addEventListener('click', function(e) {
        if (!document.querySelector('.search-container').contains(e.target)) {
            const suggestions = document.getElementById('searchSuggestions');
            if (suggestions) suggestions.style.display = 'none';
        }
    });

    function addToCart(productId, quantity = 1) {
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('product_id', productId);
        formData.append('quantity', quantity);

        fetch('ajax_cart.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Update Desktop Badge
                const badge = document.getElementById('cartBadge');
                if (badge) {
                    badge.innerText = data.cart_count;
                    badge.style.display = 'flex';
                }
                // Update Mobile Badge
                const mobileBadge = document.getElementById('mobileCartBadge');
                if (mobileBadge) {
                    mobileBadge.innerText = data.cart_count;
                    mobileBadge.style.display = 'flex';
                }
                showToast(data.message);
            } else {
                showToast(data.message, 'error');
            }
        });
    }

    function toggleWishlist(productId, btn) {
        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('action', 'toggle');

        fetch('ajax_wishlist.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status !== 'error') {
                const icon = btn.querySelector('i');
                if (data.status === 'added') {
                    btn.style.color = 'var(--accent-color)';
                    icon.classList.replace('fa-regular', 'fa-solid');
                } else {
                    btn.style.color = 'var(--text-muted)';
                    icon.classList.replace('fa-solid', 'fa-regular');
                }
                showToast(data.message);
            }
        });
    }

    function toggleTheme() {
        const body = document.body;
        const icon = document.getElementById('themeIcon');
        body.classList.toggle('dark-mode');
        
        if (body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            icon.classList.replace('fa-moon', 'fa-sun');
        } else {
            localStorage.setItem('theme', 'light');
            icon.classList.replace('fa-sun', 'fa-moon');
        }
    }

    (function() {
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') {
            document.body.classList.add('dark-mode');
            const icon = document.getElementById('themeIcon');
            if (icon) icon.classList.replace('fa-moon', 'fa-sun');
        }
    })();
    </script>
    
    <!-- Comparison Floating Bar -->
    <div id="compareBar" style="position: fixed; bottom: 80px; left: 50%; transform: translateX(-50%); background: var(--text-color); color: white; padding: 12px 30px; border-radius: 50px; display: <?php echo !empty($_SESSION['compare']) ? 'flex' : 'none'; ?>; align-items: center; gap: 20px; z-index: 1000; box-shadow: var(--shadow-xl);">
        <span style="font-size: 0.9rem;"><strong id="compareCount" style="color: var(--accent-color);"><?php echo count($_SESSION['compare'] ?? []); ?></strong> items ready to compare</span>
        <a href="compare.php" class="btn btn-primary" style="padding: 6px 15px; font-size: 0.8rem; border-radius: 50px;">Compare</a>
        <i class="fa-solid fa-xmark" onclick="clearCompare()" style="cursor: pointer; opacity: 0.7;"></i>
    </div>

    <script>
    function clearCompare() {
        const formData = new FormData();
        formData.append('action', 'clear');
        fetch('ajax_compare.php', { method: 'POST', body: formData }).then(() => location.reload());
    }
    </script>
    <main>
