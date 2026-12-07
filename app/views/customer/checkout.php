<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng</title>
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
    </div>
</header>

<main class="checkout-page">
    <div class="checkout-grid">
        <div class="form-card-shop">
            <h2>Thông tin nhận hàng</h2>

            <form method="POST" action="/shop_quanao_online/public/index.php?url=ordercustomer/placeOrder" class="checkout-form">
    <label>Địa chỉ nhận hàng</label>
    <textarea name="dia_chi_nhan" rows="4" required><?= htmlspecialchars($lastOrder['dia_chi_nhan'] ?? '') ?></textarea>

    <label>Số điện thoại nhận hàng</label>
    <input type="text" name="so_dien_thoai_nhan" required
           value="<?= htmlspecialchars($lastOrder['so_dien_thoai_nhan'] ?? '') ?>">

    <label>Ghi chú</label>
    <textarea name="ghi_chu" rows="3"><?= htmlspecialchars($lastOrder['ghi_chu'] ?? '') ?></textarea>

    <button type="submit" class="btn-buy-now">Đặt hàng COD</button>
</form>
        </div>

        <div class="order-summary">
            <h2>Tóm tắt đơn hàng</h2>

            <?php foreach ($items as $item): ?>
                <div class="summary-item">
                    <span><?= $item['ten_san_pham'] ?> (<?= $item['size'] ?> - <?= $item['mau_sac'] ?>)</span>
                    <span><?= number_format($item['so_luong'] * $item['don_gia'], 0, ',', '.') ?>đ</span>
                </div>
            <?php endforeach; ?>

            <hr>

            <div class="summary-total">
                <strong>Tổng cộng</strong>
                <strong><?= number_format($cart['tong_tien'], 0, ',', '.') ?>đ</strong>
            </div>
        </div>
    </div>
</main>

</body>
</html>