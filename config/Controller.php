<?php
// config/Controller.php

class Controller {
    public function view($view, $data = []) {
        if (file_exists('../views/' . $view . '.php')) {
            extract($data);
            require_once '../views/' . $view . '.php';
        } else {
            die("View does not exist: " . $view);
        }
    }

    public function model($model) {
        if (file_exists('../models/' . $model . '.php')) {
            require_once '../models/' . $model . '.php';
            return new $model();
        } else {
            die("Model does not exist: " . $model);
        }
    }
    
    // CSRF Protection
    public function generateToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public function checkToken($token) {
        if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
            return true;
        }
        return false;
    }

    public function redirect($url) {
        header("Location: " . $url);
        exit();
    }
}
