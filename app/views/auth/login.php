<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Admin</title>
    <link rel="stylesheet" href="/shop_quanao_online/public/assets/css/auth.css">
</head>
<body>
    <div class="login-wrapper">
        <form class="login-card" method="POST">
            <h2>Đăng nhập Admin</h2>
            <p class="subtitle">Quản lý hệ thống bán quần áo online</p>

            <?php if (!empty($error)): ?>
                <div class="alert-error"><?= $error ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Nhập email admin" required>
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="mat_khau" placeholder="Nhập mật khẩu" required>
            </div>

            <button type="submit" class="btn-login">Đăng nhập</button>
        </form>
    </div>
</body>
</html>