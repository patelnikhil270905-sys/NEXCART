<?php
// public/index.php

session_start();

// Autoload classes
spl_autoload_register(function ($class_name) {
    if (file_exists('../controllers/' . $class_name . '.php')) {
        require_once '../controllers/' . $class_name . '.php';
    } elseif (file_exists('../models/' . $class_name . '.php')) {
        require_once '../models/' . $class_name . '.php';
    } elseif (file_exists('../config/' . $class_name . '.php')) {
        require_once '../config/' . $class_name . '.php';
    }
});

require_once '../config/database.php';
require_once '../config/Controller.php';

// Simple Router
$url = isset($_GET['url']) ? $_GET['url'] : 'home';
$url = rtrim($url, '/');
$url = explode('/', $url);

$controllerName = ucfirst($url[0]) . 'Controller';
$methodName = isset($url[1]) ? $url[1] : 'index';
$params = array_slice($url, 2);

if (file_exists('../controllers/' . $controllerName . '.php')) {
    $controller = new $controllerName();
    if (method_exists($controller, $methodName)) {
        call_user_func_array([$controller, $methodName], $params);
    } else {
        // Handle 404
        echo "404 - Method Not Found";
    }
} else {
    // Handle 404
    if ($url[0] == 'home' || $url[0] == '') {
        require_once '../controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
    } else {
        echo "404 - Controller Not Found: " . $controllerName;
    }
}
