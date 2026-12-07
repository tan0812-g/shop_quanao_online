<?php require __DIR__ . '/../../partials/header.php'; ?>
<?php require __DIR__ . '/../../partials/sidebar.php'; ?>

<main class="main-content">
    <div class="form-card">
        <h2>Thêm sản phẩm</h2>

        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <label>Tên sản phẩm</label>
            <input type="text" name="ten_san_pham" required>

            <label>Danh mục</label>
            <select name="danh_muc_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= $cat['ten_danh_muc'] ?></option>
                <?php endforeach; ?>
            </select>

            <label>Mô tả</label>
            <textarea name="mo_ta" rows="4"></textarea>

            <label>Hình ảnh</label>
            <input type="file" name="hinh_anh" accept=".jpg,.jpeg,.png,.gif,.webp">

            <label>Trạng thái</label>
            <select name="trang_thai">
                <option value="hien">Hiện</option>
                <option value="an">Ẩn</option>
            </select>

            <button type="submit" class="btn-primary">Lưu sản phẩm</button>
        </form>
    </div>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>