<?php include_once __DIR__ . '/../header.php'; ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
<div class="container">
    <h2>Danh sách người dùng</h2>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Username</th>
                <th scope="col">Email</th>
                <th scope="col">Role</th>
                <th scope="col">Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['id']) ?></td>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['role']) ?></td>
                    <td>
                        <a href="?c=admin-user-show&id=<?= $u['id'] ?>" class="btn btn-info">Xem</a>
                        <a href="?c=admin-user-edit&id=<?= $u['id'] ?>" class="btn btn-primary">Sửa</a>
                        <a href="?c=admin-user-delete&id=<?= $u['id'] ?>" onclick="return confirm('Xóa người dùng?')" class="btn btn-danger">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include_once __DIR__ . '/../footer.php'; ?>