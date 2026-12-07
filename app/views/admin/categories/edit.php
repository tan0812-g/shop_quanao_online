<?php require __DIR__ . '/../../partials/header.php'; ?>
<?php require __DIR__ . '/../../partials/sidebar.php'; ?>
<main class="main-content">
    <div class="form-card">
        <h2>Sửa danh mục</h2>
        <form method="POST" class="admin-form validate-form">
            <label>Tên danh mục</label>
            <input type="text" name="ten_danh_muc" value="<?= $category['ten_danh_muc'] ?>" required>

            <label>Mô tả</label>
            <textarea name="mo_ta" rows="4"><?= $category['mo_ta'] ?></textarea>

            <button type="submit" class="btn-primary">Cập nhật</button>
        </form>
    </div>
</main>


<?php require __DIR__ . '/../../partials/footer.php'; ?>