<?php
// magic_login.php
require_once 'config/init.php';

$email = 'admin@example.com';

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        
        echo "Magic Login Successful! Redirecting to Admin Dashboard...";
        header('Refresh: 2; URL=admin/index.php');
    } else {
        echo "Admin user not found in database. Please run reset_admin.php first.";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
