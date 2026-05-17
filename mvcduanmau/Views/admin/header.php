<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <style>
        :root {
            --sidebar-bg: #2f3b45;
            --sidebar-text: #fff;
            --accent: #20c997
        }

        body {
            background: #f5f6fa;
            font-family: Segoe UI, Roboto, Arial, sans-serif
        }

        .admin-shell {
            display: flex;
            min-height: 100vh
        }

        .admin-sidebar {
            width: 230px;
            background: #ffd400;
            color: var(--sidebar-text);
            padding: 18px 12px;
            position: fixed;
            top: 0;
            bottom: 0
        }

        .admin-sidebar .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 6px;
            margin-bottom: 18px
        }

        .admin-sidebar .brand img {
            width: 40px;
            height: 40px;
            border-radius: 6px
        }

        .admin-sidebar .user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 6px;
            margin-bottom: 18px
        }

        .admin-sidebar .user img {
            width: 38px;
            height: 38px;
            border-radius: 50%
        }

        .admin-sidebar a.menu-item {
            display: block;
            color: var(--sidebar-text);
            padding: 10px 12px;
            border-radius: 6px;
            text-decoration: none;
            margin: 4px 0
        }

        .admin-sidebar a.menu-item:hover {
            background: #ffd400
        }

        .admin-main {
            margin-left: 230px;
            flex: 1;
            padding: 24px
        }

        .admin-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px
        }

        .card-panel {
            background: #fff;
            border-radius: 8px;
            padding: 18px;
            box-shadow: 0 6px 20px rgba(20, 20, 80, 0.04)
        }

        .btn-add {
            background: #28a745;
            color: #fff;
            border: none
        }

        .sidebar-footer {
            position: absolute;
            bottom: 12px;
            left: 12px;
            right: 12px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7)
        }
    </style>
</head>

<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="brand">
                <div>
                    <div style="font-weight:700">Website Smartphone</div>
                    <div style="font-size:13px;opacity:0.8">Admin</div>
                </div>
            </div>
            <div class="user">
                <img src="<?= BASE_URL . 'images/avatar.png' ?>" alt="avatar" onerror="this.style.display='none'">
                <div>
                    <div style="font-weight:600"><?= htmlspecialchars($_SESSION['user']['username'] ?? 'Admin') ?></div>
                    <div style="font-size:12px;opacity:0.8"><?= htmlspecialchars($_SESSION['user']['email'] ?? '') ?></div>
                </div>
            </div>

            <nav>
                <a class="menu-item" href="<?= BASE_URL . '?c=admin' ?>">Trang chủ</a>
                <a class="menu-item" href="<?= BASE_URL . '?c=admin-category' ?>">Danh mục sản phẩm</a>
                <a class="menu-item" href="<?= BASE_URL . '?c=admin-product' ?>">Sản phẩm</a>
                <a class="menu-item" href="<?= BASE_URL . '?c=admin-order' ?>">Đơn hàng</a>
                <a class="menu-item" href="<?= BASE_URL . '?c=admin-user' ?>">Quản lý tài khoản</a>
            </nav>

            <div class="sidebar-footer">
                <a href="<?= BASE_URL . '?c=logout' ?>" style="color:#fff;text-decoration:none">Đăng xuất</a>
            </div>
        </aside>

        <main class="admin-main">
            <div class="admin-top">
                <h2 style="margin:0">Admin Dashboard</h2>
                <div>
                    <button class="btn btn-sm btn-outline-secondary" onclick="location.href='<?= BASE_URL ?>'">Xem website Smartphone</button>
                </div>
            </div>