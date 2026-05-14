<?php
// test_admin_login.php
require_once 'config/init.php';

$email = 'admin@example.com';
$password = 'admin123';

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        echo "User found: " . $user['email'] . "\n";
        echo "Role: " . $user['role'] . "\n";
        if (password_verify($password, $user['password'])) {
            echo "Password verification: SUCCESS\n";
        } else {
            echo "Password verification: FAILED\n";
            // Show start of hash to compare
            echo "Hash in DB: " . substr($user['password'], 0, 10) . "...\n";
            echo "Generated Hash: " . substr(password_hash($password, PASSWORD_BCRYPT), 0, 10) . "...\n";
        }
    } else {
        echo "User not found.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
