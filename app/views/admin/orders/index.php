<?php require __DIR__ . '/../../partials/header.php'; ?>
<?php require __DIR__ . '/../../partials/sidebar.php'; ?>

<main class="main-content">
    <div class="page-top">
        <h2>Quản lý đơn hàng</h2>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Khách hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $item): ?>
                    <tr>
                        <td>#<?= $item['id'] ?></td>
                        <td><?= $item['ho_ten'] ?></td>
                        <td><?= $item['ngay_dat'] ?></td>
                        <td><?= number_format($item['tong_tien'], 0, ',', '.') ?> đ</td>
                        <td><?= $item['trang_thai'] ?></td>
                        <td>
                            <a class="btn-primary" href="/shop_quanao_online/public/index.php?url=order/detail/<?= $item['id'] ?>">
                                Chi tiết
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>