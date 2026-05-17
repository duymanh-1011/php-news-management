<?php include_once __DIR__ . '/../header.php'; ?>
<div class="container" style="max-width:800px;margin-top:30px;">
    <h2>Chỉnh sửa người dùng</h2>
    <?php if (empty($user)): ?>
        <p>Người dùng không tồn tại.</p>
    <?php else: ?>
        <form method="post" action="?c=admin-user-update&id=<?= $user['id'] ?>">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu (để trống nếu không đổi)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-control">
                    <option value="0" <?= $user['role'] == 0 ? 'selected' : '' ?>>User</option>
                    <option value="1" <?= $user['role'] == 1 ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <button class="btn btn-primary">Lưu</button>
            <a href="?c=admin-user" class="btn btn-secondary">Hủy</a>
        </form>
    <?php endif; ?>
</div>