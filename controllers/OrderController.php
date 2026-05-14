<?php
// controllers/OrderController.php

class OrderController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/login');
        }
    }

    public function checkout() {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        if (empty($cart)) {
            $this->redirect('/cart');
        }

        $total = 0;
        $productModel = $this->model('Product');
        $cartItems = [];
        foreach ($cart as $id => $qty) {
            $product = $productModel->getProductById($id);
            if ($product) {
                $product['quantity'] = $qty;
                $product['subtotal'] = $product['price'] * $qty;
                $cartItems[] = $product;
                $total += $product['subtotal'];
            }
        }

        $totalWithTax = $total * 1.18;

        $this->view('order/checkout', [
            'cartItems' => $cartItems,
            'total' => $total,
            'totalWithTax' => $totalWithTax
        ]);
    }

    public function process() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'user_id' => $_SESSION['user_id'],
                'total_amount' => $_POST['total_amount'],
                'shipping_address' => htmlspecialchars($_POST['address']),
                'payment_id' => $_POST['razorpay_payment_id'],
                'payment_status' => 'paid'
            ];

            $orderModel = $this->model('Order');
            $orderId = $orderModel->createOrder($data);

            if ($orderId) {
                // Save items
                $cart = $_SESSION['cart'];
                foreach ($cart as $productId => $qty) {
                    $product = $this->model('Product')->getProductById($productId);
                    $orderModel->createOrderItem([
                        'order_id' => $orderId,
                        'product_id' => $productId,
                        'quantity' => $qty,
                        'price' => $product['price']
                    ]);
                }

                // Clear cart
                unset($_SESSION['cart']);

                // Send Invoice Email
                require_once 'app/helpers/order_mail_helper.php';
                $pdo = $orderModel->getDB(); 
                OrderMailHelper::sendOrderInvoice($pdo, $orderId);

                $this->redirect('/order/success/' . $orderId);
            }
        }
    }

    public function success($orderId) {
        $orderModel = $this->model('Order');
        $order = $orderModel->getOrderById($orderId);
        $this->view('order/success', ['order' => $order]);
    }

    public function myOrders() {
        $orderModel = $this->model('Order');
        $orders = $orderModel->getOrdersByUserId($_SESSION['user_id']);
        $this->view('order/my_orders', ['orders' => $orders]);
    }

    public function invoice($id) {
        $orderModel = $this->model('Order');
        $order = $orderModel->getOrderById($id);
        $items = $orderModel->getOrderItems($id);
        
        // Authorization check: only owner or admin can see invoice
        if ($_SESSION['user_role'] !== 'admin' && $order['user_id'] !== $_SESSION['user_id']) {
            $this->redirect('/home');
        }

        $this->view('order/invoice', ['order' => $order, 'items' => $items]);
    }
}
?>
