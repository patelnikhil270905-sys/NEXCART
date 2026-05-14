<?php
// migrate_otp.php
require_once __DIR__ . '/config/db.php';

echo "<h2>Database Migration: OTP Support</h2>";

try {
    $columns = ['otp_code', 'otp_expires_at'];
    foreach ($columns as $column) {
        $check = $pdo->query("SHOW COLUMNS FROM users LIKE '$column'")->fetch();
        if (!$check) {
            $type = ($column == 'otp_code') ? "VARCHAR(10) DEFAULT NULL" : "DATETIME DEFAULT NULL";
            $pdo->exec("ALTER TABLE users ADD COLUMN $column $type");
            echo "<p style='color: green;'>✅ Migration successful: Column '$column' added to 'users' table.</p>";
        } else {
            echo "<p style='color: orange;'>ℹ️ Column '$column' already exists in 'users' table.</p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Migration error: " . $e->getMessage() . "</p>";
}

echo "<br><a href='login.php'>Go to Login</a>";
?>
