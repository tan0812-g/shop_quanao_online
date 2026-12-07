<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller {
    public function login() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $mat_khau = trim($_POST['mat_khau'] ?? '');

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && $user['mat_khau'] === $mat_khau && $user['vai_tro'] === 'admin') {
                $_SESSION['user'] = $user;
                $this->redirect('/shop_quanao_online/public/index.php?url=admin/dashboard');
            } else {
                $this->view('auth/login', ['error' => 'Sai email, mật khẩu hoặc không phải admin']);
                return;
            }
        }

        $this->view('auth/login');
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        $this->redirect('/shop_quanao_online/public/index.php?url=auth/login');
    }
}
   