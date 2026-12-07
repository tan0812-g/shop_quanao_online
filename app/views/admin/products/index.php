<?php require __DIR__ . '/../../partials/header.php'; ?>
<?php require __DIR__ . '/../../partials/sidebar.php'; ?>

<main class="main-content">
    <div class="page-top">
        <h2>Quản lý sản phẩm</h2>
        <a class="btn-primary" href="/shop_quanao_online/public/index.php?url=product/create">+ Thêm sản phẩm</a>
    </div>

    <div class="card" style="margin-bottom: 20px;">
        <form method="GET" action="/shop_quanao_online/public/index.php" class="admin-filter-form">
            <input type="hidden" name="url" value="product/index">

            <input type="text" name="keyword" placeholder="Tìm theo tên sản phẩm..." value="<?= htmlspecialchars($keyword ?? '') ?>">

            <select name="category_id">
                <option value="0">Tất cả danh mục</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= (($categoryId ?? 0) == $cat['id']) ? 'selected' : '' ?>>
                        <?= $cat['ten_danh_muc'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status">
                <option value="">Tất cả trạng thái</option>
                <option value="hien" <?= (($status ?? '') === 'hien') ? 'selected' : '' ?>>Hiện</option>
                <option value="an" <?= (($status ?? '') === 'an') ? 'selected' : '' ?>>Ẩn</option>
            </select>

            <button type="submit" class="btn-primary">Lọc / Tìm kiếm</button>
        </form>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Hình ảnh</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $item): ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td><?= $item['ten_san_pham'] ?></td>
                            <td><?= $item['ten_danh_muc'] ?></td>
                            <td>
                                <?php if (!empty($item['hinh_anh'])): ?>
                                    <img src="/shop_quanao_online/public/uploads/<?= $item['hinh_anh'] ?>" alt="Ảnh sản phẩm" style="width:70px; height:70px; object-fit:cover; border-radius:8px; border:1px solid #ddd;">
                                <?php else: ?>
                                    Không có ảnh
                                <?php endif; ?>
                            </td>
                            <td><?= $item['trang_thai'] ?></td>
                            <td>
                                <a class="btn-warning" href="/shop_quanao_online/public/index.php?url=product/edit/<?= $item['id'] ?>">Sửa</a>
                                <a class="btn-danger btn-delete" href="/shop_quanao_online/public/index.php?url=product/delete/<?= $item['id'] ?>">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">Không tìm thấy sản phẩm phù hợp</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>