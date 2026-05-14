<?php
// reset_admin.php
require_once 'config/db.php';

echo "<h2>Resetting Admin Credentials</h2>";

$full_name = "Super Admin";
$email = "admin@example.com";
$password = "admin123";
$role = "admin";

// Hash the password
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

try {
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Update existing admin
        $stmt = $pdo->prepare("UPDATE users SET password = ?, role = ? WHERE email = ?");
        $stmt->execute([$hashed_password, $role, $email]);
        echo "<p style='color: green;'>✅ Admin credentials updated successfully!</p>";
    } else {
        // Create new admin
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$full_name, $email, $hashed_password, $role]);
        echo "<p style='color: green;'>✅ New Admin user created successfully!</p>";
    }

    echo "<div style='background: #f4f4f4; padding: 20px; border-radius: 5px; border: 1px solid #ddd; margin-top: 20px;'>";
    echo "<strong>Use these credentials to login:</strong><br>";
    echo "Email: <code>$email</code><br>";
    echo "Password: <code>$password</code>";
    echo "</div>";

} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<br><a href='login.php'>Go to Login Page</a>";
?>
