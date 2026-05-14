<?php
// fix_admin.php
require_once 'includes/db_connect.php';

$email = 'admin@example.com';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Update existing admin
        $stmt = $pdo->prepare("UPDATE users SET password = ?, role = 'admin' WHERE email = ?");
        $stmt->execute([$hashed_password, $email]);
        echo "<h1>Success!</h1><p>Admin password has been reset to: <strong>admin123</strong></p>";
    } else {
        // Create new admin
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES ('Site Admin', ?, ?, 'admin')");
        $stmt->execute([$email, $hashed_password]);
        echo "<h1>Success!</h1><p>Admin account created with password: <strong>admin123</strong></p>";
    }
    
    echo "<p><a href='login.php'>Go to Login Page</a></p>";
    echo "<br><small>Delete this file (fix_admin.php) after use for security.</small>";

} catch (Exception $e) {
    echo "<h1>Error</h1><p>" . $e->getMessage() . "</p>";
}
?>
