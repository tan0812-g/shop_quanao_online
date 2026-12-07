<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng</title>
    <link rel="stylesheet" href="/shop_quanao_online/public/assets/css/shop.css">
</head>
<body>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="shop-header">
    <div class="header-top">
        <div class="logo">
            <a href="/shop_quanao_online/public/index.php?url=customer/home">Fashion Shop</a>
        </div>

        <div class="header-actions">
            <a href="/shop_quanao_online/public/index.php?url=cart/index">Giỏ hàng</a>
            <a href="/shop_quanao_online/public/index.php?url=ordercustomer/history">Đơn hàng</a>
            <a href="/shop_quanao_online/public/index.php?url=customerauth/logout">Đăng xuất</a>
        </div>
    </div>
</header>

<main class="history-page">
    <div class="section-title">
        <h2>Chi tiết đơn hàng #<?= $order['id'] ?></h2>
    </div>

    <div class="history-card">
        <p><strong>Ngày đặt:</strong> <?= $order['ngay_dat'] ?></p>
        <p><strong>Trạng thái:</strong> <?= $order['trang_thai'] ?></p>
        <p><strong>Địa chỉ nhận:</strong> <?= $order['dia_chi_nhan'] ?></p>
        <p><strong>Số điện thoại:</strong> <?= $order['so_dien_thoai_nhan'] ?></p>
        <p><strong>Ghi chú:</strong> <?= !empty($order['ghi_chu']) ? $order['ghi_chu'] : 'Không có' ?></p>
        <p><strong>Phương thức thanh toán:</strong> <?= $order['phuong_thuc_thanh_toan'] ?></p>
    </div>

    <div class="section-title" style="margin-top: 24px;">
        <h2>Sản phẩm trong đơn</h2>
    </div>

    <div class="cart-list">
        <?php foreach ($items as $item): ?>
            <div class="cart-item">
                <div class="cart-image">
                    <?php if (!empty($item['hinh_anh'])): ?>
                        <img src="/shop_quanao_online/public/uploads/<?= $item['hinh_anh'] ?>" alt="">
                    <?php else: ?>
                        <div class="no-image">Không có ảnh</div>
                    <?php endif; ?>
                </div>

                <div class="cart-info">
                    <h3><?= $item['ten_san_pham'] ?></h3>
                    <p>Size: <?= $item['size'] ?> | Màu: <?= $item['mau_sac'] ?></p>
                    <p>Đơn giá: <?= number_format($item['don_gia'], 0, ',', '.') ?>đ</p>
                </div>

                <div class="cart-qty">
                    <p><strong>Số lượng:</strong> <?= $item['so_luong'] ?></p>
                </div>

                <div class="cart-total">
                    <?= number_format($item['so_luong'] * $item['don_gia'], 0, ',', '.') ?>đ
                </div>

                <div></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="checkout-box">
        <h3>Tổng tiền đơn hàng: <?= number_format($order['tong_tien'], 0, ',', '.') ?>đ</h3>
        <a href="/shop_quanao_online/public/index.php?url=ordercustomer/history" class="hero-btn">Quay lại lịch sử đơn hàng</a>
    </div>
</main>

</body>
</html>