<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>

<main class="main-content">
    <div class="page-header">
        <h1>Dashboard Admin</h1>
        <p>Chào mừng bạn đến với trang quản trị shop quần áo online</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3><?= $totalCategories ?></h3>
            <p>Tổng danh mục</p>
        </div>

        <div class="stat-card">
            <h3><?= $totalProducts ?></h3>
            <p>Tổng sản phẩm</p>
        </div>

        <div class="stat-card">
            <h3><?= $totalVariants ?></h3>
            <p>Tổng phân loại</p>
        </div>

        <div class="stat-card">
            <h3><?= $totalCustomers ?></h3>
            <p>Khách hàng</p>
        </div>

        <div class="stat-card">
            <h3><?= $totalOrders ?></h3>
            <p>Tổng đơn hàng</p>
        </div>

        <div class="stat-card">
            <h3><?= $pendingOrders ?></h3>
            <p>Đơn chờ xác nhận</p>
        </div>

        <div class="stat-card">
            <h3><?= number_format($totalRevenue, 0, ',', '.') ?>đ</h3>
            <p>Tổng doanh thu</p>
        </div>
    </div>

    <div class="dashboard-grid-2">
        <div class="card">
            <h2 style="margin-bottom: 16px;">Đơn hàng mới nhất</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($latestOrders as $order): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= $order['ho_ten'] ?></td>
                            <td><?= $order['ngay_dat'] ?></td>
                            <td><?= number_format($order['tong_tien'], 0, ',', '.') ?>đ</td>
                            <td><?= $order['trang_thai'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2 style="margin-bottom: 16px;">Sản phẩm bán chạy</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng bán</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($topSellingProducts as $product): ?>
                        <tr>
                            <td><?= $product['ten_san_pham'] ?></td>
                            <td><?= $product['total_sold'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>