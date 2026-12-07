<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product['ten_san_pham'] ?></title>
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
            <a href="#">Thông báo</a>
            <a href="/shop_quanao_online/public/index.php?url=cart/index">Giỏ hàng</a>
            <a href="/shop_quanao_online/public/index.php?url=auth/login">Admin</a>
        </div>
    </div>
</header>

<main class="detail-page">
    <div class="detail-container">
        <div class="detail-image-box">
            <?php if (!empty($product['hinh_anh'])): ?>
                <img src="/shop_quanao_online/public/uploads/<?= $product['hinh_anh'] ?>" alt="<?= $product['ten_san_pham'] ?>" class="detail-image">
            <?php else: ?>
                <div class="no-image detail-no-image">Không có ảnh</div>
            <?php endif; ?>
        </div>

        <div class="detail-info">
            <h1><?= $product['ten_san_pham'] ?></h1>
            <p class="detail-desc"><?= $product['mo_ta'] ?></p>

            <?php if (!empty($variants)): ?>
                <div class="detail-price">
                    Giá từ: <?= number_format($variants[0]['gia'], 0, ',', '.') ?>đ
                </div>
            <?php else: ?>
                <div class="detail-price">Liên hệ</div>
            <?php endif; ?>

            <div class="variant-block">
                <h3>Chọn phân loại</h3>

                <?php if (!empty($variants)): ?>
                    <form method="POST" action="/shop_quanao_online/public/index.php?url=cart/add">
                        <div class="variant-list">
                            <?php foreach ($variants as $index => $variant): ?>
                                <label class="variant-card variant-option">
                                    <input type="radio" name="bien_the_id" value="<?= $variant['id'] ?>" <?= $index === 0 ? 'checked' : '' ?>>
                                    <p><strong>Size:</strong> <?= $variant['size'] ?></p>
                                    <p><strong>Màu:</strong> <?= $variant['mau_sac'] ?></p>
                                    <p><strong>Giá:</strong> <?= number_format($variant['gia'], 0, ',', '.') ?>đ</p>
                                    <p><strong>Tồn:</strong> <?= $variant['so_luong_ton'] ?></p>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <div class="qty-box">
                            <label>Số lượng</label>
                            <input type="number" name="so_luong" value="1" min="1">
                        </div>

                        <div class="detail-actions">
                            <button type="submit" class="btn-add-cart">Thêm vào giỏ hàng</button>
                            <!-- <a href="/shop_quanao_online/public/index.php?url=cart/index" class="btn-buy-now" style="display:inline-flex;align-items:center;justify-content:center;">Xem giỏ hàng</a> -->
                        </div>
                    </form>
                <?php else: ?>
                    <p>Chưa có phân loại</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <section class="related-section">
        <div class="section-title">
            <h2>Sản phẩm liên quan</h2>
        </div>

        <div class="product-grid">
            <?php foreach ($relatedProducts as $item): ?>
                <div class="product-card">
                    <a href="/shop_quanao_online/public/index.php?url=customer/detail/<?= $item['id'] ?>" class="product-link">
                        <div class="product-image-box">
                            <?php if (!empty($item['hinh_anh'])): ?>
                                <img src="/shop_quanao_online/public/uploads/<?= $item['hinh_anh'] ?>" alt="<?= $item['ten_san_pham'] ?>" class="product-image">
                            <?php else: ?>
                                <div class="no-image">Không có ảnh</div>
                            <?php endif; ?>
                        </div>

                        <div class="product-info">
                            <h3 class="product-name"><?= $item['ten_san_pham'] ?></h3>
                            <div class="product-price-row">
                                <span class="price"><?= number_format($item['gia_min'], 0, ',', '.') ?>đ</span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<script src="/shop_quanao_online/public/assets/js/shop.js"></script>
</body>
</html>