<?php
// app/helpers/security_helper.php

/**
 * Sanitize output to prevent XSS
 */
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF Token for forms
 */
function csrf_token_tag() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

/**
 * Verify CSRF Token
 */
function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        die("Security Validation Failed: CSRF Token Mismatch.");
    }
    return true;
}

/**
 * Hash password securely
 */
function secure_hash($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify hashed password
 */
function secure_verify($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Redirect with messaging
 */
function redirect_with($url, $message, $type = 'info') {
    $_SESSION['toast'] = ['message' => $message, 'type' => $type];
    header("Location: $url");
    exit;
}
?>
