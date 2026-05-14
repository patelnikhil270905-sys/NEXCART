<?php
// controllers/AdminController.php

class AdminController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            $this->redirect('/auth/login');
        }
    }

    public function dashboard() {
        $productModel = $this->model('Product');
        $orderModel = $this->model('Order');
        $userModel = $this->model('User');

        $stats = [
            'total_products' => count($productModel->getAllProducts()),
            'total_orders' => count($orderModel->getAllOrders()),
            'total_users' => 0, // Placeholder
            'revenue' => $orderModel->getTotalRevenue()
        ];
        
        $recentOrders = $orderModel->getRecentOrders(5);

        $this->view('admin/dashboard', ['stats' => $stats, 'recentOrders' => $recentOrders]);
    }

    public function products() {
        $productModel = $this->model('Product');
        $products = $productModel->getAllProducts();
        $this->view('admin/products/index', ['products' => $products]);
    }

    public function addProduct() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'title' => htmlspecialchars($_POST['title']),
                'description' => htmlspecialchars($_POST['description']),
                'price' => $_POST['price'],
                'stock' => $_POST['stock'],
                'category_id' => $_POST['category_id'],
                'image' => $this->handleUpload()
            ];

            $productModel = $this->model('Product');
            if ($productModel->createProduct($data)) {
                $this->redirect('/admin/products');
            }
        } else {
            $categoryModel = $this->model('Category');
            $categories = $categoryModel->getAllCategories();
            $this->view('admin/products/add', ['categories' => $categories]);
        }
    }

    private function handleUpload() {
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $targetDir = "../uploads/";
            $fileName = time() . '_' . basename($_FILES["image"]["name"]);
            $targetFilePath = $targetDir . $fileName;
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                return $fileName;
            }
        }
        return 'placeholder.jpg';
    }

    public function orders() {
        $orderModel = $this->model('Order');
        $orders = $orderModel->getAllOrders();
        $this->view('admin/orders/index', ['orders' => $orders]);
    }

    public function order($id) {
        $orderModel = $this->model('Order');
        $order = $orderModel->getOrderById($id);
        $items = $orderModel->getOrderItems($id);
        $this->view('admin/orders/view', ['order' => $order, 'items' => $items]);
    }

    public function updateOrderStatus() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['order_id'];
            $status = $_POST['status'];
            // Simple update, usually would have a specific method in model
            $database = new Database();
            $db = $database->getConnection();
            $query = "UPDATE orders SET order_status = ? WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$status, $id]);
            $this->redirect('/admin/order/' . $id);
        }
    }

    public function categories() {
        $categoryModel = $this->model('Category');
        $categories = $categoryModel->getAllCategories();
        $this->view('admin/categories/index', ['categories' => $categories]);
    }
}
?>
