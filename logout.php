<?php
// logout.php
session_start();
require_once 'includes/db_connect.php';

// Clear Remember Me from DB and Cookie
if (isset($_COOKIE['remember_me'])) {
    $parts = explode(':', $_COOKIE['remember_me']);
    if (count($parts) === 2) {
        $stmt = $pdo->prepare("DELETE FROM user_tokens WHERE selector = ?");
        $stmt->execute([$parts[0]]);
    }
    setcookie('remember_me', '', time() - 3600, '/', '', false, true);
}

session_unset();
session_destroy();
header('Location: login.php');
exit;
?>
