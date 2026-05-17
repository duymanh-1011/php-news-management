<?php include_once __DIR__ . '/../header.php'; ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

<div class="container mt-4">
    <h2>Chi tiết người dùng</h2>
    <div class="card" style="max-width: 500px;">
        <div class="card-body">
            <p><strong>ID:</strong> <?= htmlspecialchars($user['id']) ?></p>
            <p><strong>Username:</strong> <?= htmlspecialchars($user['name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>Role:</strong> <?= htmlspecialchars($user['role']) ?></p>
            <p><strong>Ngày tạo:</strong>
                <?= isset($user['created_at']) && $user['created_at'] !== null
                    ? htmlspecialchars($user['created_at'])
                    : 'Không có dữ liệu' ?>
            </p>
        </div>
    </div>
    <a href="?c=admin-user" class="btn btn-secondary mt-3">Quay lại danh sách</a>
</div>
<?php include_once __DIR__ . '/../footer.php'; ?>