<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Order.php';

class OrderCustomerController extends Controller {
    private $cartModel;
    private $orderModel;

    public function __construct() {
        $this->cartModel = new Cart();
        $this->orderModel = new Order();
    }

    private function getCustomerId() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    
        if (!isset($_SESSION['customer'])) {
            $this->redirect('/shop_quanao_online/public/index.php?url=customerauth/login');
        }
    
        return $_SESSION['customer']['id'];
    }

    public function checkout() {
        $customerId = $this->getCustomerId();
        $cart = $this->cartModel->getCartByUser($customerId);
        $items = [];
    
        if ($cart) {
            $items = $this->cartModel->getCartItems($cart['id']);
        }
    
        $lastOrder = $this->orderModel->getLastOrderByCustomer($customerId);
    
        $this->view('customer/checkout', compact('cart', 'items', 'lastOrder'));
    }

    public function placeOrder() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/shop_quanao_online/public/index.php?url=customer/home');
        }
    
        $customerId = $this->getCustomerId();
        $cart = $this->cartModel->getCartByUser($customerId);
    
        if (!$cart) {
            die('Giỏ hàng không tồn tại');
        }
    
        $items = $this->cartModel->getCartItems($cart['id']);
    
        if (empty($items)) {
            die('Giỏ hàng đang trống');
        }
    
        $diaChiNhan = trim($_POST['dia_chi_nhan'] ?? '');
        $soDienThoaiNhan = trim($_POST['so_dien_thoai_nhan'] ?? '');
        $ghiChu = trim($_POST['ghi_chu'] ?? '');
    
        if ($diaChiNhan === '' || $soDienThoaiNhan === '') {
            die('Vui lòng nhập đầy đủ địa chỉ và số điện thoại');
        }
        //
        foreach ($items as $item) {
            if (!$this->orderModel->checkStock($item['bien_the_id'], $item['so_luong'])) {
                die('Sản phẩm "' . $item['ten_san_pham'] . '" không đủ tồn kho');
            }
        }
        $orderId = $this->orderModel->createCustomerOrder([
            'nguoi_dung_id' => $customerId,
            'tong_tien' => $cart['tong_tien'],
            'dia_chi_nhan' => $diaChiNhan,
            'so_dien_thoai_nhan' => $soDienThoaiNhan,
            'ghi_chu' => $ghiChu,
            'phuong_thuc_thanh_toan' => 'cod'
        ]);
    
        if (!$orderId) {
            die('Không tạo được đơn hàng');
        }
    
        foreach ($items as $item) {
            $ok = $this->orderModel->addOrderItem([
                'don_hang_id' => $orderId,
                'bien_the_id' => $item['bien_the_id'],
                'so_luong' => $item['so_luong'],
                'don_gia' => $item['don_gia']
            ]);
    
            if (!$ok) {
                die('Lỗi khi lưu chi tiết đơn hàng');
            }
    
            // $this->orderModel->reduceStock($item['bien_the_id'], $item['so_luong']);
            $stockOk = $this->orderModel->reduceStock($item['bien_the_id'], $item['so_luong']);

if (!$stockOk) {
    die('Không thể cập nhật tồn kho');
}
        }
    
        $this->orderModel->createPayment($orderId, $cart['tong_tien']);
    
        $this->cartModel->clearCart($cart['id']);
        $this->cartModel->resetCartTotal($cart['id']);
    
        $this->redirect('/shop_quanao_online/public/index.php?url=ordercustomer/history');
    }

    public function history() {
        $customerId = $this->getCustomerId();
        $orders = $this->orderModel->getOrdersByCustomer($customerId);
        $this->view('customer/order_history', compact('orders'));
    }
    public function detail($id) {
        $customerId = $this->getCustomerId();
    
        $order = $this->orderModel->getOrderByIdAndCustomer($id, $customerId);
    
        if (!$order) {
            die('Đơn hàng không tồn tại hoặc bạn không có quyền xem');
        }
    
        $items = $this->orderModel->getOrderItemsByOrderId($id);
    
        $this->view('customer/order_detail', compact('order', 'items'));
    }
}