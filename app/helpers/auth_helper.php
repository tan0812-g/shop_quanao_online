<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isAdminLoggedIn() {
    return isset($_SESSION['user']) && $_SESSION['user']['vai_tro'] === 'admin';
}

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: /shop_quanao_online/public/index.php?url=auth/login');
        exit;
    }
}