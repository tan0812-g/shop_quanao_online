<?php require __DIR__ . '/../../partials/header.php'; ?>
<?php require __DIR__ . '/../../partials/sidebar.php'; ?>

<main class="main-content">
    <div class="form-card">
        <h2>Sửa sản phẩm</h2>

        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <label>Tên sản phẩm</label>
            <input type="text" name="ten_san_pham" value="<?= $product['ten_san_pham'] ?>" required>

            <label>Danh mục</label>
            <select name="danh_muc_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['danh_muc_id'] ? 'selected' : '' ?>>
                        <?= $cat['ten_danh_muc'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Mô tả</label>
            <textarea name="mo_ta" rows="4"><?= $product['mo_ta'] ?></textarea>

            <label>Ảnh hiện tại</label>
            <?php if (!empty($product['hinh_anh'])): ?>
                <div style="margin-bottom: 12px;">
                    <img src="/shop_quanao_online/public/uploads/<?= $product['hinh_anh'] ?>" alt="Ảnh sản phẩm" style="width:120px;height:120px;object-fit:cover;border-radius:10px;border:1px solid #ddd;">
                </div>
            <?php else: ?>
                <p>Chưa có ảnh</p>
            <?php endif; ?>

            <label>Chọn ảnh mới</label>
            <input type="file" name="hinh_anh" accept=".jpg,.jpeg,.png,.gif,.webp">

            <label>Trạng thái</label>
            <select name="trang_thai">
                <option value="hien" <?= $product['trang_thai'] === 'hien' ? 'selected' : '' ?>>Hiện</option>
                <option value="an" <?= $product['trang_thai'] === 'an' ? 'selected' : '' ?>>Ẩn</option>
            </select>

            <button type="submit" class="btn-primary">Cập nhật sản phẩm</button>
        </form>
    </div>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>