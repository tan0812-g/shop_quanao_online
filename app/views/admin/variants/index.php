<?php require __DIR__ . '/../../partials/header.php'; ?>
<?php require __DIR__ . '/../../partials/sidebar.php'; ?>

<main class="main-content">
    <div class="page-top">
        <h2>Quản lý phân loại sản phẩm</h2>
        <a class="btn-primary" href="/shop_quanao_online/public/index.php?url=variant/create">+ Thêm phân loại</a>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sản phẩm</th>
                    <th>Size</th>
                    <th>Màu sắc</th>
                    <th>Giá</th>
                    <th>Tồn kho</th>
                    <th>SKU</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($variants as $item): ?>
                    <tr>
                        <td><?= $item['id'] ?></td>
                        <td><?= $item['ten_san_pham'] ?></td>
                        <td><?= $item['size'] ?></td>
                        <td><?= $item['mau_sac'] ?></td>
                        <td><?= number_format($item['gia'], 0, ',', '.') ?> đ</td>
                        <td><?= $item['so_luong_ton'] ?></td>
                        <td><?= $item['sku'] ?></td>
                        <td>
                            <a class="btn-warning" href="/shop_quanao_online/public/index.php?url=variant/edit/<?= $item['id'] ?>">Sửa</a>
                            <a class="btn-danger btn-delete" href="/shop_quanao_online/public/index.php?url=variant/delete/<?= $item['id'] ?>">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>