<?php include_once "header.php" ?>
<style>
    aside {
        width: 260px;
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #eee;
        font-family: Arial, sans-serif;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
    }

    aside h3 {
        font-size: 20px;
        margin-bottom: 15px;
        font-weight: bold;
        color: #333;
        border-bottom: 2px solid #ffd400;
        padding-bottom: 8px;
    }

    .filter-group {
        margin-bottom: 18px;
    }

    .filter-group h4 {
        font-size: 15px;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }

    .filter-group select,
    .filter-group input[type="number"],
    .filter-group input[type="text"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        outline: none;
        transition: 0.2s;
        background: #fafafa;
    }

    .filter-group select:focus,
    .filter-group input:focus {
        border-color: #ffd400;
        background: #fff;
    }

    .filter-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .filter-group button {
        width: 100%;
        padding: 12px;
        background: #ffd400;
        border: none;
        border-radius: 12px 0px 12px 0px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.25s;
    }

    .filter-group button:hover {
        background: #e6c300;
    }

    .filter-group a {
        display: inline-block;
        margin-top: 10px;
        font-size: 14px;
        color: #007bff;
        text-decoration: none;
    }

    .filter-group a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        aside {
            width: 100%;
            margin-bottom: 20px;
        }
    }

    .price-old {
        text-decoration: line-through;
        color: #d4d3d3ff;
        font-size: 15px;
    }

    aside {
        width: 270px;
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #eee;
        font-family: Arial, sans-serif;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
    }

    aside h3 {
        font-size: 20px;
        margin-bottom: 15px;
        font-weight: bold;
        color: #333;
        border-bottom: 2px solid #ffd400;
        padding-bottom: 8px;
    }

    .filter-group {
        margin-bottom: 20px;
    }

    .filter-group h4 {
        font-size: 15px;
        margin-bottom: 10px;
        font-weight: bold;
        color: #333;
    }

    .filter-options {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .filter-options label {
        padding: 7px 10px;
        background: #f5f5f5;
        border: 1px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        user-select: none;
    }

    .filter-options input {
        display: none;
    }

    .filter-options input:checked+label {
        background: #ffe066;
        border-color: #ffcd00;
        font-weight: bold;
    }

    .price-slider {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .price-slider input {
        width: 48%;
        padding: 8px;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    .btn-filter {
        width: 100%;
        padding: 12px;
        background: #ffd400;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-filter:hover {
        background: #e6c300;
    }

    .reset-link {
        margin-top: 10px;
        display: block;
        text-align: center;
        color: #007bff;
        font-size: 14px;
    }
</style>
<div class="breadcrumb">
    <div class="container">
        <a href="?c=" style="list-style: none; color: #000;">Trang chủ</a> → <a href="" style="list-style: none; color: #000;">Apple</a>
    </div>
</div>
<div class="main-content">
    <aside>
        <h3>Bộ lọc</h3>
        <form method="get" action="?c=tim-kiem">
            <div class="filter-group">
                <h4>Hãng</h4>
                <div class="filter-options">
                    <?php
                    $brands = ["Samsung", "iPhone", "OPPO", "Xiaomi", "Vivo", "Realme", "Honor", "Nokia", "Masstel", "Tecno"];
                    foreach ($brands as $b):
                        $slug = strtolower($b);
                    ?>
                        <input type="checkbox" id="brand_<?= $slug ?>" name="brand[]" value="<?= $b ?>"
                            <?= (isset($_GET['brand']) && in_array($b, $_GET['brand'])) ? "checked" : "" ?>>
                        <label for="brand_<?= $slug ?>"><?= $b ?></label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="filter-group">
                <h4>Giá</h4>
                <div class="filter-options">
                    <?php
                    $priceRanges = [
                        "0-2000000" => "Dưới 2 triệu",
                        "2000000-4000000" => "2 - 4 triệu",
                        "4000000-7000000" => "4 - 7 triệu",
                        "7000000-13000000" => "7 - 13 triệu",
                        "13000000-20000000" => "13 - 20 triệu",
                        "20000000-999999999" => "Trên 20 triệu"
                    ];
                    foreach ($priceRanges as $key => $label):
                    ?>
                        <input type="radio" id="price_<?= $key ?>" name="price" value="<?= $key ?>"
                            <?= (isset($_GET['price']) && $_GET['price'] == $key) ? "checked" : "" ?>>
                        <label for="price_<?= $key ?>"><?= $label ?></label>
                    <?php endforeach; ?>
                </div>

                <div class="price-slider">
                    <input type="number" name="price_min" placeholder="Min" value="<?= $_GET['price_min'] ?? "" ?>">
                    <input type="number" name="price_max" placeholder="Max" value="<?= $_GET['price_max'] ?? "" ?>">
                </div>
            </div>
            <div class="filter-group">
                <h4>RAM</h4>
                <div class="filter-options">
                    <?php
                    $rams = ["3 GB", "4 GB", "6 GB", "8 GB", "12 GB", "16 GB"];
                    foreach ($rams as $ram):
                    ?>
                        <input type="checkbox" id="ram_<?= $ram ?>" name="ram[]" value="<?= $ram ?>"
                            <?= (isset($_GET['ram']) && in_array($ram, $_GET['ram'])) ? "checked" : "" ?>>
                        <label for="ram_<?= $ram ?>"><?= $ram ?></label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="filter-group">
                <h4>Độ phân giải</h4>
                <div class="filter-options">
                    <?php
                    $dp = ["QQVGA", "QVGA", "QXGA+", "HD+", "Full HD+", "1.5K", "2K+", "Retina"];
                    foreach ($dp as $x):
                    ?>
                        <input type="checkbox" id="dp_<?= $x ?>" name="resolution[]" value="<?= $x ?>">
                        <label for="dp_<?= $x ?>"><?= $x ?></label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="filter-group">
                <h4>Tần số quét</h4>
                <div class="filter-options">
                    <?php
                    $hz = ["60 Hz", "90 Hz", "120 Hz", "144 Hz"];
                    foreach ($hz as $h):
                    ?>
                        <input type="checkbox" id="hz_<?= $h ?>" name="refresh[]" value="<?= $h ?>">
                        <label for="hz_<?= $h ?>"><?= $h ?></label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="filter-group">
                <h4>Bộ nhớ</h4>
                <div class="filter-options">
                    <?php
                    $rom = ["64 GB", "128 GB", "256 GB", "512 GB", "1 TB"];
                    foreach ($rom as $r):
                    ?>
                        <input type="checkbox" id="rom_<?= $r ?>" name="rom[]" value="<?= $r ?>">
                        <label for="rom_<?= $r ?>"><?= $r ?></label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="filter-group">
                <h4>Tính năng đặc biệt</h4>
                <div class="filter-options">
                    <?php
                    $feat = ["Điện thoại AI", "Chỉnh ảnh AI", "Hỗ trợ 5G", "Kháng nước, bụi", "Bảo mật khuôn mặt 3D", "NFC"];
                    foreach ($feat as $f):
                    ?>
                        <input type="checkbox" id="ft_<?= $f ?>" name="feature[]" value="<?= $f ?>">
                        <label for="ft_<?= $f ?>"><?= $f ?></label>
                    <?php endforeach; ?>
                </div>
            </div>

            <button class="btn-filter">Áp dụng</button>
            <a class="reset-link" href="?c=danh-sach">Đặt lại</a>
        </form>
    </aside>
    <div class="product-list-area">
        <div class="top-bar">
            <?php if (!empty($_GET['q'])): ?>
                <strong>Kết quả tìm kiếm cho "<?= htmlspecialchars($_GET['q']) ?>" (<?= count($products) ?> sản phẩm)</strong>
            <?php else: ?>
                <strong>Điện thoại (<?= count($products) ?> sản phẩm)</strong>
            <?php endif; ?>
            <div class="sort">
                <select>
                    <option>Mới nhất</option>
                    <option>Giá thấp đến cao</option>
                    <option>Giá cao đến thấp</option>
                    <option>Bán chạy</option>
                </select>
            </div>
        </div>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-item">
                    <img src="<?= BASE_URL . $product['image'] ?>" alt="">
                    <div class="info">
                        <a href="<?= BASE_URL . "?c=chi-tiet&id=" . $product['id'] ?>" style="text-decoration: none;">
                            <h3 style="list-style: none; color: #000; font-size: 20px; text-decoration: none;"><?= $product['name'] ?></h3>
                        </a>
                        <div class="price">
                            <?php if (!empty($product['price_sale']) && $product['price_sale'] > 0): ?>
                                <span class="price-sale">
                                    <?= number_format($product['price_sale'], 0, ',', '.') ?>đ
                                </span>
                                <span class="price-old">
                                    <?= number_format($product['price'], 0, ',', '.') ?>đ
                                </span>
                            <?php else: ?>
                                <span class="price-normal">
                                    <?= number_format($product['price'], 0, ',', '.') ?>đ
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="installment">Trả góp 0% • Giảm 2.000.000₫</div>
                        <div class="rating">★★★★★ (125)</div>
                        <button class="buy-btn" data-id="<?= $product['id'] ?>">Thêm vào giỏ</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php include_once "footer.php" ?>
<script>
    (function() {
        const buttons = document.querySelectorAll('.buy-btn[data-id]');
        buttons.forEach(btn => {
            btn.addEventListener('click', async function() {
                const id = this.getAttribute('data-id');
                try {
                    const form = new FormData();
                    form.append('id', id);
                    form.append('quantily', 1);
                    const res = await fetch('?c=cart-ajax-add', {
                        method: 'POST',
                        body: form
                    });
                    const data = await res.json();
                    if (data.need_login) {
                        window.location.href = '?c=login';
                        return;
                    }
                    if (data.ok) {
                        if (typeof fetchCartSummary === 'function') fetchCartSummary();
                        alert('Đã thêm sản phẩm vào giỏ hàng');
                    }
                } catch (e) {
                    console.error(e);
                }
            });
        });
    })();
</script>