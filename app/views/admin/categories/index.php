<?php require __DIR__ . '/../../partials/header.php'; ?>
<?php require __DIR__ . '/../../partials/sidebar.php'; ?>

<main class="main-content">
    <div class="page-top">
        <h2>Quản lý danh mục</h2>
        <a class="btn-primary" href="/shop_quanao_online/public/index.php?url=category/create">+ Thêm danh mục</a>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $item): ?>
                    <tr>
                        <td><?= $item['id'] ?></td>
                        <td><?= $item['ten_danh_muc'] ?></td>
                        <td><?= $item['mo_ta'] ?></td>
                        <td>
                            <a class="btn-warning" href="/shop_quanao_online/public/index.php?url=category/edit/<?= $item['id'] ?>">Sửa</a>
                            <a class="btn-danger btn-delete" href="/shop_quanao_online/public/index.php?url=category/delete/<?= $item['id'] ?>">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>


<?php require __DIR__ . '/../../partials/footer.php'; ?>