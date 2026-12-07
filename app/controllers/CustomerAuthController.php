<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class CustomerAuthController extends Controller {
    private $userModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = new User();
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $hoTen = trim($_POST['ho_ten'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $matKhau = trim($_POST['mat_khau'] ?? '');
            $soDienThoai = trim($_POST['so_dien_thoai'] ?? '');
            $diaChi = trim($_POST['dia_chi'] ?? '');

            $checkUser = $this->userModel->findByEmail($email);
            if ($checkUser) {
                $error = 'Email đã tồn tại';
                $this->view('customer/register', compact('error'));
                return;
            }

            $this->userModel->createCustomer([
                'ho_ten' => $hoTen,
                'email' => $email,
                'mat_khau' => $matKhau,
                'so_dien_thoai' => $soDienThoai,
                'dia_chi' => $diaChi
            ]);

            $this->redirect('/shop_quanao_online/public/index.php?url=customerauth/login');
        }

        $this->view('customer/register');
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $matKhau = trim($_POST['mat_khau'] ?? '');

            $user = $this->userModel->findByEmail($email);

            if ($user && $user['mat_khau'] === $matKhau && $user['vai_tro'] === 'khach_hang') {
                $_SESSION['customer'] = $user;
                $this->redirect('/shop_quanao_online/public/index.php?url=customer/home');
                return;
            }

            $error = 'Sai email hoặc mật khẩu';
            $this->view('customer/login', compact('error'));
            return;
        }

        $this->view('customer/login');
    }

    public function logout() {
        unset($_SESSION['customer']);
        $this->redirect('/shop_quanao_online/public/index.php?url=customer/home');
    }
}