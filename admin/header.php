<?php
// admin/header.php
require_once '../config/init.php';

// Access Control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NexCart</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Check local storage and apply theme instantly to prevent white flash
        const savedAdminTheme = localStorage.getItem('adminTheme') || 'light';
        document.documentElement.setAttribute('data-theme', savedAdminTheme);
    </script>
</head>
<body>
    <div class="admin-sidebar">
        <div class="admin-sidebar-header">
            <h2>NEX <span>CART</span></h2>
        </div>
        <ul class="admin-nav">
            <li>
                <a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-chart-pie"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="products.php" class="<?php echo $current_page == 'products.php' || $current_page == 'add_product.php' || $current_page == 'edit_product.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-box"></i> Products
                </a>
            </li>
            <li>
                <a href="orders.php" class="<?php echo $current_page == 'orders.php' || $current_page == 'order_details.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-cart-shopping"></i> Orders
                </a>
            </li>
            <li>
                <a href="customers.php" class="<?php echo $current_page == 'customers.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-users"></i> Customers
                </a>
            </li>
            <li>
                <a href="sales.php" class="<?php echo $current_page == 'sales.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-chart-line"></i> Sales Stats
                </a>
            </li>
            <li>
                <a href="coupons.php" class="<?php echo $current_page == 'coupons.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-tag"></i> Coupons
                </a>
            </li>
            <li>
                <a href="reviews.php" class="<?php echo $current_page == 'reviews.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-star"></i> Reviews
                </a>
            </li>
            <li style="margin-top: 50px;">
                <a href="../index.php">
                    <i class="fa-solid fa-house"></i> View Store
                </a>
            </li>
            <li>
                <a href="../logout.php" style="color: #ef4444;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </li>
        </ul>
    </div>
    <div class="admin-main">
        <!-- Floating Theme Toggle -->
        <button id="adminThemeBtn" class="theme-toggle-admin" style="position: absolute; top: 30px; right: 40px; z-index: 1000;" onclick="toggleAdminTheme()">
            <i class="fa-solid fa-moon"></i>
        </button>

        <script>
            // Set initial icon state based on theme
            document.addEventListener('DOMContentLoaded', () => {
                const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                const icon = document.querySelector('#adminThemeBtn i');
                icon.className = isDark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            });

            function toggleAdminTheme() {
                const root = document.documentElement;
                const icon = document.querySelector('#adminThemeBtn i');
                
                if (root.getAttribute('data-theme') === 'dark') {
                    root.setAttribute('data-theme', 'light');
                    localStorage.setItem('adminTheme', 'light');
                    icon.className = 'fa-solid fa-moon';
                } else {
                    root.setAttribute('data-theme', 'dark');
                    localStorage.setItem('adminTheme', 'dark');
                    icon.className = 'fa-solid fa-sun';
                }

                // If Chart.js exists on this page, a page reload might be best to redraw colors, 
                // but setting a simple css variable usually works if carefully coded.
            }
        </script>
