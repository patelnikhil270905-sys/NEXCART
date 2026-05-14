<?php
// config/db.php

$is_local = false;
if (isset($_SERVER['HTTP_HOST'])) {
    if (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false) {
        $is_local = true;
    }
}
if (php_sapi_name() === 'cli' || dirname(__FILE__) === 'C:\\xampp\\htdocs\\E Commerce web\\config') {
    $is_local = true; // Hardcode true if running in local XAMPP dir directly
}

if ($is_local) {
    $host = '127.0.0.1';
    $db   = 'nextcart_db'; // Or whatever your local database name is
    $user = 'root';
    $pass = '';
} else {
    $host = 'sql200.infinityfree.com';
    $db   = 'if0_41275782_nextcart'; 
    $user = 'if0_41275782';
    $pass = 'Jvqcaa91MdufNu';
}

$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("<strong>Database Connection Failed:</strong><br>" . $e->getMessage() . "<br><br>Check your InfinityFree Database Host, Username, Password, and Database Name in config/db.php!");
}
