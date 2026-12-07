<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng</title>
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

        <form class="search-box" onsubmit="return false;">
            <input type="text" placeholder="Tìm kiếm sản phẩm...">
            <button type="submit">Tìm kiếm</button>
        </form>

        <div class="header-actions">
            <a href="/shop_quanao_online/public/index.php?url=cart/index">Giỏ hàng</a>
            <a href="/shop_quanao_online/public/index.php?url=ordercustomer/history">Đơn hàng</a>
        </div>
    </div>
</header>

<main class="cart-page">
    <div class="section-title">
        <h2>Giỏ hàng của bạn</h2>
    </div>

    <?php if (!empty($items)): ?>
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
                        <form method="POST" action="/shop_quanao_online/public/index.php?url=cart/update">
                            <input type="hidden" name="chi_tiet_id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="cart_id" value="<?= $cart['id'] ?>">
                            <input type="number" name="so_luong" value="<?= $item['so_luong'] ?>" min="1">
                            <button type="submit" class="btn-small">Cập nhật</button>
                        </form>
                    </div>

                    <div class="cart-total">
                        <?= number_format($item['so_luong'] * $item['don_gia'], 0, ',', '.') ?>đ
                    </div>

                    <div class="cart-delete">
                        <a href="/shop_quanao_online/public/index.php?url=cart/delete/<?= $item['id'] ?>" class="btn-delete-cart">Xóa</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="checkout-box">
            <h3>Tổng tiền: <?= number_format($cart['tong_tien'], 0, ',', '.') ?>đ</h3>
            <a href="/shop_quanao_online/public/index.php?url=ordercustomer/checkout" class="hero-btn">Tiến hành đặt hàng</a>
        </div>
    <?php else: ?>
        <div class="empty-box">Giỏ hàng của bạn đang trống</div>
    <?php endif; ?>
</main>

</body>
</html>