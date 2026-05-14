
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexCart | Luxury Modern E-Commerce</title>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="/" class="logo" style="flex-direction: row; gap: 4px; align-items: center; text-decoration: none;">
                    <span style="font-size: 28px; color: var(--text-color); font-weight: 850; letter-spacing: -1.5px;">NEX</span>
                    <span style="font-size: 28px; color: var(--primary-color); font-weight: 400; letter-spacing: -1.5px;">CART</span>
                </a>
                
                <div class="search-container">
                    <form action="/products/search" method="GET">
                        <input type="text" name="q" placeholder="Search products...">
                        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                </div>

                <ul class="nav-links">
                    <li><a href="/">Home</a></li>
                    <li><a href="/products">Shop</a></li>
                    <li><a href="/categories">Categories</a></li>
                    
                    <li class="user-dropdown">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="/profile" class="login-btn">
                                <i class="fa-solid fa-circle-user" style="margin-right: 8px;"></i> Account
                            </a>
                            <ul class="dropdown-content">
                                <li><a href="/profile"><i class="fa-solid fa-user-gear"></i> Profile</a></li>
                                <li><a href="/orders"><i class="fa-solid fa-bag-shopping"></i> My Orders</a></li>
                                <?php if($_SESSION['user_role'] == 'admin'): ?>
                                    <li><hr style="border: 0; border-top: 1px solid var(--border-color); margin: 5px 0;"></li>
                                    <li><a href="/admin/dashboard" style="color: var(--primary-color); font-weight: 700;"><i class="fa-solid fa-screwdriver-wrench"></i> Admin Panel</a></li>
                                <?php endif; ?>
                                <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 5px 0;">
                                <li><a href="/auth/logout" style="color: #ef4444;"><i class="fa-solid fa-power-off"></i> Sign Out</a></li>
                            </ul>
                        <?php else: ?>
                            <a href="/auth/login" class="login-btn">Sign In</a>
                        <?php endif; ?>
                    </li>
                    <?php 
                    $current_currency = $_SESSION['currency'] ?? 'USD'; 
                    $next_currency = $current_currency === 'INR' ? 'USD' : 'INR';
                    $btn_lbl = $current_currency === 'INR' ? '₹ → $' : '$ → ₹';
                    ?>
                    <li style="margin-right: 15px; display: flex; align-items: center;">
                        <a href="/toggle_currency.php?currency=<?= $next_currency ?>" style="padding: 6px 12px; background: var(--primary-color, #1a1a1a); color: white; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 0.9rem; border: 1px solid var(--border-color); white-space: nowrap;">
                            <?= $btn_lbl ?>
                        </a>
                    </li>
                    <li style="position: relative;">
                        <a href="/cart" class="cart-icon" style="color: var(--text-color); font-size: 1.2rem; display: flex; align-items: center;">
                            <i class="fa-solid fa-basket-shopping"></i>
                            <span class="badge rounded-pill bg-danger" style="position: absolute; top: -8px; right: -10px; font-size: 10px; padding: 2px 5px;">
                                <?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>
                            </span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Mobile Navigation -->
    <nav class="mobile-nav">
        <ul>
            <li><a href="/"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
            <li><a href="/products"><i class="fa-solid fa-shop"></i><span>Shop</span></a></li>
            <li><a href="/cart"><i class="fa-solid fa-basket-shopping"></i><span>Bag</span></a></li>
            <li><a href="/profile"><i class="fa-solid fa-user"></i><span>You</span></a></li>
        </ul>
    </nav>

    <main class="py-4">
