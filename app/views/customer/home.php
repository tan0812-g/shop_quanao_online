<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Shop</title>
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

        <form class="search-box" method="GET" action="/shop_quanao_online/public/index.php">
    <input type="hidden" name="url" value="customer/home">
    <input type="text" name="keyword" value="<?= htmlspecialchars($keyword ?? '') ?>" placeholder="Tìm kiếm sản phẩm, áo thun, váy, quần jeans...">
    <button type="submit">Tìm kiếm</button>
</form>

<div class="header-actions">
    <a href="/shop_quanao_online/public/index.php?url=cart/index">Giỏ hàng</a>
    <a href="/shop_quanao_online/public/index.php?url=ordercustomer/history">Đơn hàng</a>

    <?php if (!empty($_SESSION['customer'])): ?>
        <a href="#">Xin chào, <?= $_SESSION['customer']['ho_ten'] ?></a>
        <a href="/shop_quanao_online/public/index.php?url=customerauth/logout">Đăng xuất</a>
    <?php else: ?>
        <a href="/shop_quanao_online/public/index.php?url=customerauth/login">Đăng nhập</a>
        <a href="/shop_quanao_online/public/index.php?url=customerauth/register">Đăng ký</a>
    <?php endif; ?>
</div>
    </div>
</header>

<section class="hero">
    <div class="hero-left">
        <div class="hero-badge">Sale 50%</div>
        <h1>Thời trang đẹp, giá tốt, mua sắm cực dễ</h1>
        <p>Khám phá bộ sưu tập quần áo mới nhất với phong cách trẻ trung và hiện đại.</p>
        <a href="#danh-sach-san-pham" class="hero-btn">Mua ngay</a>
    </div>
    <div class="hero-right">
        <div class="mini-banner">Miễn phí vận chuyển</div>
        <div class="mini-banner">Ưu đãi khách hàng mới</div>
    </div>
</section>

<section class="category-section">
    <div class="section-title">
        <h2>Danh mục nổi bật</h2>
    </div>

    <div class="category-grid">
    <?php foreach ($categories as $cat): ?>
    <a href="/shop_quanao_online/public/index.php?url=customer/home&category_id=<?= $cat['id'] ?>#danh-sach-san-pham" class="category-card">
        <div class="category-icon">🛍️</div>
        <div class="category-name"><?= $cat['ten_danh_muc'] ?></div>
    </a>
<?php endforeach; ?>
    </div>
</section>
<section class="filter-section">
    <form method="GET" action="/shop_quanao_online/public/index.php" class="filter-form">
        <input type="hidden" name="url" value="customer/home">

        <input type="text" name="keyword" value="<?= htmlspecialchars($keyword ?? '') ?>" placeholder="Từ khóa tìm kiếm...">

        <select name="category_id">
            <option value="0">Tất cả danh mục</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= (($categoryId ?? 0) == $cat['id']) ? 'selected' : '' ?>>
                    <?= $cat['ten_danh_muc'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn-filter">Lọc sản phẩm</button>
    </form>
</section>
<section class="product-section" id="danh-sach-san-pham">
    <div class="section-title">
        <h2>Gợi ý hôm nay</h2>
        <p>Sản phẩm nổi bật dành cho bạn</p>
    </div>

    <div class="product-grid">
        <?php foreach ($products as $item): ?>
            <div class="product-card">
                <a href="/shop_quanao_online/public/index.php?url=customer/detail/<?= $item['id'] ?>" class="product-link">
                    <div class="product-image-box">
                        <?php if (!empty($item['hinh_anh'])): ?>
                            <img src="/shop_quanao_online/public/uploads/<?= $item['hinh_anh'] ?>" alt="<?= $item['ten_san_pham'] ?>" class="product-image">
                        <?php else: ?>
                            <div class="no-image">Không có ảnh</div>
                        <?php endif; ?>
                        <span class="tag-mall">Mall</span>
                    </div>

                    <div class="product-info">
                        <h3 class="product-name"><?= $item['ten_san_pham'] ?></h3>
                        <p class="product-category"><?= $item['ten_danh_muc'] ?></p>

                        <div class="product-price-row">
                            <span class="price"><?= number_format($item['gia_min'], 0, ',', '.') ?>đ</span>
                            <span class="sold">Đã bán 1.2k</span>
                        </div>

                        <div class="product-meta">
                            <span>Yêu thích</span>
                            <span>TP.HCM</span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<footer class="shop-footer">
    <p>© 2026 Fashion Shop - Website bán quần áo online</p>
</footer>

<script src="/shop_quanao_online/public/assets/js/shop.js"></script>
</body>
</html>