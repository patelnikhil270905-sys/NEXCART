<?php
// config/init.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ob_start();
session_start();
require_once __DIR__ . '/db.php';
// Load Core System & Helpers
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/helpers/security_helper.php';
require_once __DIR__ . '/../app/helpers/validation_helper.php';
require_once __DIR__ . '/../app/helpers/cart_helper.php';
require_once __DIR__ . '/../app/helpers/currency_helper.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

// Auto-login check
check_auto_login($pdo);

// CSRF Handling
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Global variables
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
$toast = $_SESSION['toast'] ?? null;
if ($toast) unset($_SESSION['toast']); // Clear after reading

// Production Error Handling
$production = false; // Set to true for production
if ($production) {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/error.log');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Standardized Function to get Product Image Path
function get_product_image($image_name, $prefix = '') {
    $placeholders = [
        'watch.jpg' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=600',
        'headphones.jpg' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=600',
        'wallet.jpg' => 'https://images.unsplash.com/photo-1627123430984-71bdfe199e62?q=80&w=600',
        'backpack.jpg' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?q=80&w=600',
        'shoe.jpg' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=600'
    ];

    if (empty($image_name)) {
        return 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?q=80&w=600';
    }

    if (filter_var($image_name, FILTER_VALIDATE_URL)) {
        return $image_name;
    }

    // If it's one of the legacy placeholder names (without timestamp/prefix)
    if (isset($placeholders[$image_name])) {
        return $placeholders[$image_name];
    }

    // Check if file exists in uploads
    $path = $prefix . 'uploads/' . $image_name;
    return $path;
}
