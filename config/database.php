<?php
// config/database.php

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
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
            $this->host = "127.0.0.1";
            $this->db_name = "nextcart_db"; // Or whatever your local database name is
            $this->username = "root";
            $this->password = "";
        } else {
            $this->host = "sql200.infinityfree.com";
            $this->db_name = "if0_41275782_nextcart";
            $this->username = "if0_41275782";
            $this->password = "Jvqcaa91MdufNu";
        }
    }

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>
