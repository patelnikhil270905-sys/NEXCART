<?php
// public/toggle_currency.php
session_start();

if (isset($_GET['currency'])) {
    $allowed = ['INR', 'USD'];
    $currency = strtoupper($_GET['currency']);
    if (in_array($currency, $allowed)) {
        $_SESSION['currency'] = $currency;
    }
}

// Redirect back to referring page or home
$redirect = $_SERVER['HTTP_REFERER'] ?? '/';
header("Location: $redirect");
exit;
