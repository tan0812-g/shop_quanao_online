<?php require __DIR__ . '/../../partials/header.php'; ?>
<?php require __DIR__ . '/../../partials/sidebar.php'; ?>

<main class="main-content">
    <div class="form-card">
        <h2>Chi tiết đơn hàng #<?= $order['id'] ?></h2>

        <p><strong>Khách hàng:</strong> <?= $order['ho_ten'] ?></p>
        <p><strong>Địa chỉ nhận:</strong> <?= $order['dia_chi_nhan'] ?></p>
        <p><strong>Số điện thoại:</strong> <?= $order['so_dien_thoai_nhan'] ?></p>
        <p><strong>Tổng tiền:</strong> <?= number_format($order['tong_tien'], 0, ',', '.') ?> đ</p>
        <p><strong>Trạng thái:</strong> <?= $order['trang_thai'] ?></p>

        <hr style="margin: 20px 0;">

        <h3>Sản phẩm trong đơn</h3>

        <table class="table">
            <thead>
                <tr>
                    <th>Tên sản phẩm</th>
                    <th>Size</th>
                    <th>Màu</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= $item['ten_san_pham'] ?></td>
                        <td><?= $item['size'] ?></td>
                        <td><?= $item['mau_sac'] ?></td>
                        <td><?= $item['so_luong'] ?></td>
                        <td><?= number_format($item['don_gia'], 0, ',', '.') ?> đ</td>
                        <td><?= number_format($item['thanh_tien'], 0, ',', '.') ?> đ</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <hr style="margin: 20px 0;">

        <h3>Cập nhật trạng thái</h3>

        <form method="POST" action="/shop_quanao_online/public/index.php?url=order/updateStatus/<?= $order['id'] ?>" class="admin-form">
            <select name="trang_thai">
                <option value="cho_xac_nhan" <?= $order['trang_thai'] === 'cho_xac_nhan' ? 'selected' : '' ?>>Chờ xác nhận</option>
                <option value="da_xac_nhan" <?= $order['trang_thai'] === 'da_xac_nhan' ? 'selected' : '' ?>>Đã xác nhận</option>
                <option value="dang_giao" <?= $order['trang_thai'] === 'dang_giao' ? 'selected' : '' ?>>Đang giao</option>
                <option value="da_giao" <?= $order['trang_thai'] === 'da_giao' ? 'selected' : '' ?>>Đã giao</option>
                <option value="da_huy" <?= $order['trang_thai'] === 'da_huy' ? 'selected' : '' ?>>Đã hủy</option>
            </select>

            <button type="submit" class="btn-primary">Cập nhật</button>
        </form>
    </div>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>