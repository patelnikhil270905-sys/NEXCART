<?php
// controllers/HomeController.php

class HomeController extends Controller {
    public function index() {
        $productModel = $this->model('Product');
        $products = $productModel->getFeaturedProducts();
        
        $this->view('home', ['products' => $products]);
    }
}
