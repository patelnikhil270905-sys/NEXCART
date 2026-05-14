<?php
// includes/db_connect.php

$is_local = false;
if (isset($_SERVER['HTTP_HOST'])) {
    if (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false) {
        $is_local = true;
    }
}
if (php_sapi_name() === 'cli' || strpos(dirname(__FILE__), 'xampp') !== false) {
    $is_local = true;
}

if ($is_local) {
    $host = '127.0.0.1';
    $user = 'root';
    $pass = '';
    $db   = 'nextcart_db'; // Or whatever your local database name is
} else {
    $host = 'sql200.infinityfree.com';
    $user = 'if0_41275782';
    $pass = 'Jvqcaa91MdufNu';
    $db   = 'if0_41275782_nextcart';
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
    // In production, don't show the error message
    die("Connection failed: " . $e->getMessage());
}
