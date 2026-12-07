<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../helpers/auth_helper.php';
require_once __DIR__ . '/../models/Order.php';

class OrderController extends Controller {
    private $orderModel;

    public function __construct() {
        $this->orderModel = new Order();
    }

    public function index() {
        requireAdmin();
        $orders = $this->orderModel->getAll();
        $this->view('admin/orders/index', compact('orders'));
    }

    public function detail($id) {
        requireAdmin();
        $order = $this->orderModel->find($id);
        $items = $this->orderModel->getOrderItems($id);
        $this->view('admin/orders/detail', compact('order', 'items'));
    }

    public function updateStatus($id) {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $trangThai = $_POST['trang_thai'] ?? 'cho_xac_nhan';
            $this->orderModel->updateStatus($id, $trangThai);
        }

        $this->redirect('/shop_quanao_online/public/index.php?url=order/index');
    }
}