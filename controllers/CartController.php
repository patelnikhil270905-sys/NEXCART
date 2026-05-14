<?php
// controllers/CartController.php

class CartController extends Controller {
    public function index() {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        $cartItems = [];
        $total = 0;

        if (!empty($cart)) {
            $productModel = $this->model('Product');
            foreach ($cart as $id => $qty) {
                $product = $productModel->getProductById($id);
                if ($product) {
                    $product['quantity'] = $qty;
                    $product['subtotal'] = $product['price'] * $qty;
                    $cartItems[] = $product;
                    $total += $product['subtotal'];
                }
            }
        }

        $this->view('cart/index', [
            'cartItems' => $cartItems,
            'total' => $total
        ]);
    }

    public function add($id, $qty = 1) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] += (int)$qty;
        } else {
            $_SESSION['cart'][$id] = (int)$qty;
        }

        echo json_encode(['success' => true, 'message' => 'Product added to cart']);
    }

    public function update($id, $qty) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = (int)$qty;
            if ($_SESSION['cart'][$id] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        }
        $this->redirect('/cart');
    }

    public function remove($id) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        $this->redirect('/cart');
    }
}
?>
