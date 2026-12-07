<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Product.php';

class CartController extends Controller {
    private $cartModel;
    private $productModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->cartModel = new Cart();
        $this->productModel = new Product();
    }

    private function getCustomerId() {
        if (!isset($_SESSION['customer'])) {
            $this->redirect('/shop_quanao_online/public/index.php?url=customerauth/login');
        }
        return $_SESSION['customer']['id'];
    }

    public function index() {
        $customerId = $this->getCustomerId();
        $cart = $this->cartModel->getCartByUser($customerId);
        $items = [];

        if ($cart) {
            $items = $this->cartModel->getCartItems($cart['id']);
        }

        $this->view('customer/cart', compact('cart', 'items'));
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/shop_quanao_online/public/index.php?url=customer/home');
        }

        $customerId = $this->getCustomerId();
        $bienTheId = $_POST['bien_the_id'] ?? 0;
        $soLuong = max(1, (int)($_POST['so_luong'] ?? 1));

        $variant = $this->productModel->getVariantById($bienTheId);
        if (!$variant) {
            die('Phân loại sản phẩm không tồn tại');
        }

        $cart = $this->cartModel->getCartByUser($customerId);

        if (!$cart) {
            $cartId = $this->cartModel->createCart($customerId);
            $cart = $this->cartModel->findCart($cartId);
        }

        $this->cartModel->addToCart($cart['id'], $bienTheId, $soLuong, $variant['gia']);
        $this->cartModel->updateCartTotal($cart['id']);

        $this->redirect('/shop_quanao_online/public/index.php?url=cart/index');
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/shop_quanao_online/public/index.php?url=cart/index');
        }

        $chiTietId = $_POST['chi_tiet_id'] ?? 0;
        $soLuong = max(1, (int)($_POST['so_luong'] ?? 1));
        $cartId = $_POST['cart_id'] ?? 0;

        $this->cartModel->updateCartItem($chiTietId, $soLuong);
        $this->cartModel->updateCartTotal($cartId);

        $this->redirect('/shop_quanao_online/public/index.php?url=cart/index');
    }

    public function delete($id) {
        $customerId = $this->getCustomerId();
        $cart = $this->cartModel->getCartByUser($customerId);

        $this->cartModel->deleteCartItem($id);

        if ($cart) {
            $this->cartModel->updateCartTotal($cart['id']);
        }

        $this->redirect('/shop_quanao_online/public/index.php?url=cart/index');
    }
}