<?php
// controllers/ProductController.php

class ProductController extends Controller {
    public function index() {
        $productModel = $this->model('Product');
        $categoryModel = $this->model('Category');
        
        $products = $productModel->getAllProducts();
        $categories = $categoryModel->getAllCategories();
        
        $this->view('products/index', [
            'products' => $products,
            'categories' => $categories
        ]);
    }

    public function view($id) {
        $productModel = $this->model('Product');
        $product = $productModel->getProductById($id);
        
        if (!$product) {
            die("Product not found");
        }
        
        $this->view('products/view', ['product' => $product]);
    }

    public function search() {
        $q = isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '';
        // Simplified search, usually would have a specific search method in model
        $productModel = $this->model('Product');
        $products = $productModel->getAllProducts(); // Filter logic can be added later
        
        $this->view('products/index', ['products' => $products, 'search_query' => $q]);
    }
}
?>
