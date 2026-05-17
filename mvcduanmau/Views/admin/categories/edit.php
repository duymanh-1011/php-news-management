<?php include_once __DIR__ . '/../header.php'; ?>
<div class="card-panel">
    <h3>Chỉnh sửa danh mục</h3>
    <form action="<?= BASE_URL . '?c=admin-category-update&id=' . ($category['id'] ?? '') ?>" method="post" style="margin-top:12px">
        <div class="mb-3">
            <label class="form-label">Tên</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($category['name'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($category['slug'] ?? '') ?>">
        </div>
        <div>
            <button class="btn btn-success">Cập nhật</button>
            <a href="<?= BASE_URL . '?c=admin-category' ?>" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>

<?php include_once __DIR__ . '/../footer.php'; ?>