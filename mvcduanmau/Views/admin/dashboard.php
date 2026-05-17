<?php include_once __DIR__ . '/header.php'; ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
<div class="container mt-4">
    <h1 class="mb-4">Dashboard Admin</h1>
    <div class="row">
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Sản phẩm</h5>
                <p class="display-6"><?= isset($products) ? count($products) : 0 ?></p>
                <a href="<?= BASE_URL . '?c=admin-product' ?>" class="btn btn-primary">Quản lý sản phẩm</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Đơn hàng</h5>
                <p class="display-6"><?= isset($orders) ? count($orders) : 0 ?></p>
                <a href="<?= BASE_URL . '?c=admin-order' ?>" class="btn btn-primary">Quản lý đơn hàng</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Người dùng</h5>
                <p class="display-6"><?= isset($users) ? count($users) : 0 ?></p>
                <a href="<?= BASE_URL . '?c=admin-user' ?>" class="btn btn-primary">Quản lý người dùng</a>
            </div>
        </div>
    </div>
</div>
<?php include_once __DIR__ . '/footer.php'; ?>