<?php
// migrate.php
require_once __DIR__ . '/config/db.php';

echo "<h2>Database Migration</h2>";

try {
    // Check if column exists first to avoid error on re-run
    $check = $pdo->query("SHOW COLUMNS FROM users LIKE 'profile_pic'")->fetch();
    
    if (!$check) {
        $pdo->exec("ALTER TABLE users ADD COLUMN profile_pic VARCHAR(255) DEFAULT NULL AFTER email");
        echo "<p style='color: green;'>✅ Migration successful: Column 'profile_pic' added to 'users' table.</p>";
    } else {
        echo "<p style='color: orange;'>ℹ️ Column 'profile_pic' already exists in 'users' table.</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Migration error: " . $e->getMessage() . "</p>";
}

echo "<br><a href='index.php'>Return to Site</a>";
?>
