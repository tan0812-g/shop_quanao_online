<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập khách hàng</title>
    <link rel="stylesheet" href="/shop_quanao_online/public/assets/css/shop.css">
</head>
<body>

<div class="auth-shop-wrapper">
    <div class="auth-shop-card">
        <h2>Đăng nhập khách hàng</h2>

        <?php if (!empty($error)): ?>
            <div class="auth-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-shop-form">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Mật khẩu</label>
            <input type="password" name="mat_khau" required>

            <button type="submit" class="btn-buy-now">Đăng nhập</button>
        </form>

        <p class="auth-switch">
            Chưa có tài khoản?
            <a href="/shop_quanao_online/public/index.php?url=customerauth/register">Đăng ký</a>
        </p>
    </div>
</div>

</body>
</html>