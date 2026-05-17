<?php include_once __DIR__ . '/../header.php'; ?>
<div class="card-panel">
    <h3>Thêm danh mục</h3>
    <form action="<?= BASE_URL . '?c=admin-category-store' ?>" method="post" style="margin-top:12px">
        <div class="mb-3">
            <label class="form-label">Tên</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control">
        </div>
        <div>
            <button class="btn btn-success">Lưu</button>
            <a href="<?= BASE_URL . '?c=admin-category' ?>" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>

<?php include_once __DIR__ . '/../footer.php'; ?>