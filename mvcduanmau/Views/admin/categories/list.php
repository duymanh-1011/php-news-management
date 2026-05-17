<?php include_once __DIR__ . '/../header.php'; ?>
<div class="card-panel">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <h3 style="margin:0">Quản lý danh mục sản phẩm</h3>
        <a href="<?= BASE_URL . '?c=admin-category-add' ?>" class="btn btn-success btn-add">Thêm danh mục</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Tên danh mục</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $c): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td><?= htmlspecialchars($c['name']) ?></td>
                        <td>
                            <a href="<?= BASE_URL . '?act=admin-category-edit&id=' . $c['id'] ?>" class="btn btn-primary">Sửa</a>
                            <a href="<?= BASE_URL . '?act=admin-category-delete&id=' . $c['id'] ?>" onclick="return confirm('Bạn có muốn xóa không?')" class="btn btn-danger">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include_once __DIR__ . '/../footer.php'; ?>