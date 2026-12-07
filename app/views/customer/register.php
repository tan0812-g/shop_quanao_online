<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký khách hàng</title>
    <link rel="stylesheet" href="/shop_quanao_online/public/assets/css/shop.css">
</head>
<body>

<div class="auth-shop-wrapper">
    <div class="auth-shop-card">
        <h2>Đăng ký tài khoản</h2>

        <?php if (!empty($error)): ?>
            <div class="auth-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-shop-form">
            <label>Họ tên</label>
            <input type="text" name="ho_ten" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Mật khẩu</label>
            <input type="password" name="mat_khau" required>

            <label>Số điện thoại</label>
            <input type="text" name="so_dien_thoai">

            <label>Địa chỉ</label>
            <textarea name="dia_chi" rows="3"></textarea>

            <button type="submit" class="btn-buy-now">Đăng ký</button>
        </form>

        <p class="auth-switch">
            Đã có tài khoản?
            <a href="/shop_quanao_online/public/index.php?url=customerauth/login">Đăng nhập</a>
        </p>
    </div>
</div>

</body>
</html>