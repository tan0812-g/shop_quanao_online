<?php require __DIR__ . '/../../partials/header.php'; ?>
<?php require __DIR__ . '/../../partials/sidebar.php'; ?>

<main class="main-content">
    <div class="form-card">
        <h2>Sửa phân loại sản phẩm</h2>
        <form method="POST" class="admin-form validate-form">
            <label>Sản phẩm</label>
            <select name="san_pham_id" required>
                <?php foreach ($products as $product): ?>
                    <option value="<?= $product['id'] ?>" <?= $product['id'] == $variant['san_pham_id'] ? 'selected' : '' ?>>
                        <?= $product['ten_san_pham'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Size</label>
            <input type="text" name="size" value="<?= $variant['size'] ?>" required>

            <label>Màu sắc</label>
            <input type="text" name="mau_sac" value="<?= $variant['mau_sac'] ?>" required>

            <label>Giá</label>
            <input type="number" name="gia" value="<?= $variant['gia'] ?>" min="0" required>

            <label>Số lượng tồn</label>
            <input type="number" name="so_luong_ton" value="<?= $variant['so_luong_ton'] ?>" min="0" required>

            <label>SKU</label>
            <input type="text" name="sku" value="<?= $variant['sku'] ?>">

            <button type="submit" class="btn-primary">Cập nhật phân loại</button>
        </form>
    </div>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>