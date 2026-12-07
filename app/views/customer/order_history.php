<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử đơn hàng</title>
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
        </div>
    </div>
</header>

<main class="history-page">
    <div class="section-title">
        <h2>Lịch sử đơn hàng</h2>
    </div>

    <?php if (!empty($orders)): ?>
        <div class="history-list">
            <?php foreach ($orders as $order): ?>
                <div class="history-card">
                    <p><strong>Mã đơn:</strong> #<?= $order['id'] ?></p>
                    <p><strong>Ngày đặt:</strong> <?= $order['ngay_dat'] ?></p>
                    <p><strong>Tổng tiền:</strong> <?= number_format($order['tong_tien'], 0, ',', '.') ?>đ</p>
                    <p><strong>Trạng thái:</strong> <?= $order['trang_thai'] ?></p>
                    <p><strong>Địa chỉ nhận:</strong> <?= $order['dia_chi_nhan'] ?></p>
                    <p style="margin-top: 12px;">
    <a href="/shop_quanao_online/public/index.php?url=ordercustomer/detail/<?= $order['id'] ?>" class="btn-small">
        Xem chi tiết
    </a>
</p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-box">Bạn chưa có đơn hàng nào</div>
    <?php endif; ?>
</main>

</body>
</html>