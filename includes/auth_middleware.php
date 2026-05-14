<?php
// includes/auth_middleware.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db_connect.php';

// Generate CSRF Token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Verify CSRF Token
 */
function verify_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Check Auto Login (Remember Me)
 */
function check_auto_login($pdo) {
    if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
        $parts = explode(':', $_COOKIE['remember_me']);
        if (count($parts) === 2) {
            $selector = $parts[0];
            $validator = $parts[1];

            $stmt = $pdo->prepare("SELECT * FROM user_tokens WHERE selector = ? AND expires_at > NOW()");
            $stmt->execute([$selector]);
            $token_row = $stmt->fetch();

            if ($token_row && hash_equals($token_row['token'], hash('sha256', $validator))) {
                // Fetch user
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$token_row['user_id']]);
                $user = $stmt->fetch();

                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Rotate Token (Optional but good for security)
                    // rotate_token($pdo, $token_row['id'], $user['id']);
                }
            }
        }
    }
}

/**
 * Set Remember Me Cookie
 */
function set_remember_me($pdo, $user_id) {
    $selector = bin2hex(random_bytes(8));
    $validator = bin2hex(random_bytes(32));
    $token = hash('sha256', $validator);
    $expires = date('Y-m-d H:i:s', time() + 864000); // 10 days

    $stmt = $pdo->prepare("INSERT INTO user_tokens (user_id, token, selector, expires_at) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $token, $selector, $expires]);

    setcookie('remember_me', "$selector:$validator", time() + 864000, '/', '', false, true);
}

// Global Auto Login Check
check_auto_login($pdo);
?>
