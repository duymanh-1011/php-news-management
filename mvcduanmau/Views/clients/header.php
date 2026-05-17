<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Điện Thoại</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <style>
        .cart-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            backdrop-filter: blur(2px);
            display: none;
            z-index: 90;
        }

        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -520px;
            width: 420px;
            height: 100vh;
            background: #fff;
            box-shadow: -4px 0 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: right 0.35s ease;
            overflow-y: auto;
            z-index: 100;
            font-family: Arial, sans-serif;
        }

        .cart-sidebar.open {
            right: 0;
        }

        .cart-close {
            font-size: 28px;
            cursor: pointer;
            float: right;
            color: #999;
        }

        .cart-item {
            display: flex;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
        }

        .cart-item-info h4 {
            font-size: 15px;
            margin: 0 0 6px 0;
            line-height: 1.3;
        }

        .cart-item-info p {
            font-size: 14px;
            color: #d47d0c;
            font-weight: bold;
            margin: 0;
        }

        .cart-item-remove {
            cursor: pointer;
            font-size: 20px;
            color: #ccc;
        }

        .cart-item-remove:hover { color: #e74c3c; }

        .cart-total {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #eee;
            font-size: 18px;
        }

        .cart-total p {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
        }

        .cart-buttons a {
            display: block;
            width: 100%;
            padding: 14px;
            text-align: center;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            margin-top: 10px;
            font-size: 16px;
        }

        .view-cart-btn {
            background: #f8f9fa;
            color: #333;
            border: 1px solid #ddd;
        }

        .checkout-btn {
            background: #d47d0c;
            color: white;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            background: #ffd400;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            height: 68px;
        }

        header .logo img {
            height: 46px;
            transition: transform 0.3s;
        }

        header .logo img:hover { transform: scale(1.08); }

        header nav ul {
            display: flex;
            list-style: none;
            gap: 20px;
            margin: 0;
            padding: 0;
        }

        header nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: 600;
            font-size: 15px;
            padding: 6px 10px;
            border-radius: 6px;
            transition: all 0.3s;
        }

        header nav ul li a:hover {
            background: #d47d0c;
            color: white;
        }

        header .search-bar form {
            display: flex;
            gap: 0;
        }

        header .search-bar input[type="text"] {
            padding: 10px 14px;
            border: 1px solid #ccc;
            border-radius: 6px 0 0 6px;
            outline: none;
            width: 320px;
            font-size: 14px;
        }

        header .search-bar button {
            padding: 10px 24px;
            background: #d47d0c;
            border: none;
            color: white;
            border-radius: 0 6px 6px 0;
            cursor: pointer;
            font-weight: bold;
        }

        header .search-bar button:hover { background: #b35f00; }

        header ul.auth {
            display: flex;
            align-items: center;
            gap: 16px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .user-icon {
            position: relative;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: #333;
        }

        .user-icon img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        .user-icon .dropdown-menu {
            position: absolute;
            top: 48px;
            right: 0;
            background: white;
            min-width: 160px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            overflow: hidden;
            display: none;
            z-index: 999;
        }

        .user-icon:hover .dropdown-menu,
        .user-icon.active .dropdown-menu {
            display: block;
        }

        .dropdown-menu a {
            display: block;
            padding: 12px 16px;
            color: #333;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.2s;
        }

        .dropdown-menu a:hover {
            background: #ffd400;
        }

        #cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #e74c3c;
            color: white;
            font-size: 11px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        @media (max-width: 992px) {
            header { flex-wrap: wrap; height: auto; padding: 10px; }
            header .search-bar input[type="text"] { width: 200px; }
            header nav { order: 3; width: 100%; margin-top: 10px; justify-content: center; }
        }

        @media (max-width: 768px) {
            header .search-bar input[type="text"] { width: 150px; }
            header nav ul { gap: 12px; font-size: 14px; }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
    </div>

    <nav>
        <ul>
            <li><a href="<?= BASE_URL ?>">Trang chủ</a></li>
            <li><a href="#">Khuyến mãi</a></li>
            <li><a href="#">Điện thoại</a></li>
            <li><a href="#">Phụ kiện</a></li>
            <li><a href="#">Trả góp</a></li>
            <li><a href="#">Bảo hành</a></li>
            <li><a href="#">Liên hệ</a></li>
        </ul>
    </nav>

    <div class="search-bar">
        <form method="get" action="<?= BASE_URL ?>">
            <input type="hidden" name="c" value="tim-kiem">
            <input type="text" name="q" placeholder="Tìm điện thoại, phụ kiện..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
            <button type="submit">Tìm</button>
        </form>
    </div>

    <ul class="auth">
        <!-- PHẦN ĐĂNG NHẬP / ĐĂNG KÝ / TÊN NGƯỜI DÙNG - ĐÃ SỬA SẠCH LỖI -->
        <?php 
        // Lấy thông tin user an toàn, tránh lỗi undefined
        $isLoggedIn = isset($_SESSION['user']) && is_array($_SESSION['user']);
        $username = '';
        $avatar = BASE_URL . 'images/unnamed.png'; // ảnh mặc định

        if ($isLoggedIn) {
            $username = $_SESSION['user']['username'] ?? $_SESSION['user']['name'] ?? 'User';
            $avatar = $_SESSION['user']['avatar'] ?? $avatar;
        }
        ?>

        <?php if (!$isLoggedIn): ?>
            <li class="user-icon">
                <i class="fas fa-user-circle" style="font-size:36px;color:#333;"></i>
                <div class="dropdown-menu">
                    <a href="<?= BASE_URL ?>?c=login">Đăng nhập</a>
                    <a href="<?= BASE_URL ?>?c=register">Đăng ký</a>
                </div>
            </li>
        <?php else: ?>
            <li class="user-icon">
                <img src="<?= htmlspecialchars($avatar) ?>" alt="Avatar">
                <span><?= htmlspecialchars($username) ?></span>
                <div class="dropdown-menu">
                    <a href="<?= BASE_URL ?>?c=profile">Thông tin cá nhân</a>
                    <a href="<?= BASE_URL ?>?c=don-hang">Đơn hàng của tôi</a>
                    <a href="<?= BASE_URL ?>?c=logout">Đăng xuất</a>
                </div>
            </li>
        <?php endif; ?>

        <!-- GIỎ HÀNG -->
        <li style="position:relative;">
            <a href="javascript:void(0)" id="cart-toggle" style="font-size:24px;position:relative;">
                <i class="fas fa-shopping-cart"></i>
                <span id="cart-count">0</span>
            </a>
        </li>
    </ul>
</header>

<!-- CART SIDEBAR -->
<div class="cart-overlay" onclick="closeCart()"></div>
<div class="cart-sidebar">
    <span class="cart-close" onclick="closeCart()">×</span>
    <h2 style="margin:20px 0 10px;font-size:22px;">Giỏ hàng của bạn</h2>
    <div id="cart-contents">
        <p>Đang tải giỏ hàng...</p>
    </div>
    <div class="cart-total">
        <p><span>Tổng tiền:</span> <span id="cart-total">0 đ</span></p>
    </div>
    <div class="cart-buttons">
        <a href="<?= BASE_URL ?>?c=gio-hang" class="view-cart-btn">Xem giỏ hàng</a>
        <a href="<?= BASE_URL ?>?c=thanhtoan" class="checkout-btn">Thanh toán ngay</a>
    </div>
</div>

<script>
    // Mở/đóng giỏ hàng
    document.getElementById('cart-toggle').addEventListener('click', openCart);

    function openCart() {
        document.querySelector('.cart-overlay').style.display = 'block';
        document.querySelector('.cart-sidebar').classList.add('open');
        fetchCartSummary();
    }

    function closeCart() {
        document.querySelector('.cart-overlay').style.display = 'none';
        document.querySelector('.cart-sidebar').classList.remove('open');
    }

    // Format tiền tệ
    function moneyFormat(n) {
        return new Intl.NumberFormat('vi-VN').format(n) + ' đ';
    }

    const BASE_URL = '<?= BASE_URL ?>';

    // Hiển thị giỏ hàng
    function renderCart(items) {
        const container = document.getElementById('cart-contents');
        if (!items || items.length === 0) {
            container.innerHTML = '<p style="text-align:center;color:#999;padding:20px;">Giỏ hàng trống</p>';
            document.getElementById('cart-total').textContent = '0 đ';
            document.getElementById('cart-count').textContent = '0';
            return;
        }

        let html = '';
        items.forEach(item => {
            const img = item.image ? (item.image.startsWith('http') ? item.image : BASE_URL + item.image) : 'images/no-image.jpg';
            html += `
            <div class="cart-item" data-id="${item.id}">
                <img src="${img}" alt="${item.name}">
                <div class="cart-item-info">
                    <h4>${item.name}</h4>
                    <p>${moneyFormat(item.price)} × ${item.quantily}</p>
                    <div style="margin-top:8px;">
                        <button onclick="changeQty(${item.id}, ${item.quantily-1})">-</button>
                        <input type="number" value="${item.quantily}" min="1" style="width:50px;text-align:center;" readonly>
                        <button onclick="changeQty(${item.id}, ${item.quantily+1})">+</button>
                    </div>
                </div>
                <span class="cart-item-remove" onclick="removeItem(${item.id})">×</span>
            </div>`;
        });
        container.innerHTML = html;
        document.getElementById('cart-total').textContent = moneyFormat(items.reduce((a,b) => a + b.price * b.quantily, 0));
        document.getElementById('cart-count').textContent = items.length;
    }

    // Load giỏ hàng khi mở
    async function fetchCartSummary() {
        try {
            const res = await fetch('?c=cart-ajax-summary');
            const data = await res.json();
            if (data.ok) {
                renderCart(data.items || []);
                document.getElementById('cart-total').textContent = moneyFormat(data.total || 0);
                document.getElementById('cart-count').textContent = data.count || 0;
            }
        } catch (e) { console.error(e); }
    }

    // Xóa sản phẩm
    async function removeItem(id) {
        if (!confirm('Xóa sản phẩm này khỏi giỏ hàng?')) return;
        const res = await fetch('?c=cart-ajax-remove&id=' + id);
        const data = await res.json();
        if (data.ok) fetchCartSummary();
    }

    // Cập nhật số lượng
    async function changeQty(id, qty) {
        if (qty < 1) return;
        const form = new FormData();
        form.append('id', id);
        form.append('quantily', qty);
        const res = await fetch('?c=cart-ajax-update', { method: 'POST', body: form });
        const data = await res.json();
        if (data.ok) fetchCartSummary();
    }

    // Dropdown user menu
    document.querySelectorAll('.user-icon').forEach(el => {
        el.addEventListener('click', function(e) {
            e.stopPropagation();
            this.classList.toggle('active');
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('.user-icon').forEach(el => el.classList.remove('active'));
    });

    // Tự động load số lượng giỏ hàng khi trang load
    document.addEventListener('DOMContentLoaded', fetchCartSummary);
</script>

</body>
</html>