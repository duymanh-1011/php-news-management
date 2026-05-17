<?php include_once "header.php" ?>
<style>
    .product-comments {
        padding: 20px;
        background: #fff;
        font-family: Arial, sans-serif;
        border-top: 1px solid #eee;
        max-width: 1200px;
        margin: 30px auto;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .product-comments h2 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 15px;
        color: #333;
        text-align: left;
    }

    .comment-box {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .comment-input {
        padding: 10px 12px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 6px;
        resize: vertical;
        min-height: 60px;
        transition: border-color 0.3s;
    }

    .comment-input:focus {
        outline: none;
        border-color: #ffd400;
        box-shadow: 0 0 5px rgba(255, 127, 80, 0.3);
    }

    .comment-btn {
        align-self: flex-start;
        padding: 8px 20px;
        font-size: 14px;
        font-weight: 600;
        color: #fff;
        background: linear-gradient(135deg, #ffd400, #ffd400);
        border: none;
        border-radius: 12px 0px 12px 0px;
        cursor: pointer;
        transition: background 0.3s, transform 0.2s;
    }

    .comment-btn:hover {
        background: linear-gradient(135deg, #ffd400, #ffd400);
        transform: translateY(-2px);
    }

    .comment-btn:active {
        transform: translateY(0);
        background: linear-gradient(135deg, #ffd400, #ffd400);
    }

    .tech-specs {
        max-width: 1200px;
        margin: 30px auto;
        background: #fff;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        font-family: Arial, sans-serif;
    }

    .tech-specs h2 {
        font-size: 22px;
        font-weight: 700;
        color: #222;
        margin-bottom: 18px;
    }

    .tech-specs ul {
        list-style: disc;
        margin-left: 20px;
        line-height: 1.6;
        color: #333;
        font-size: 15px;
    }

    .tech-specs li {
        margin-bottom: 6px;
        white-space: pre-line;
    }

    .price-old {
        text-decoration: line-through;
        color: #999;
        font-size: 1rem;
    }
</style>
<div class="breadcrumb">
    <div class="container" style="max-width:1200px;margin:0 auto;padding:0 20px;">
        <a href="?c=" style="list-style: none; color: #000;">Trang chủ</a> →
        <a href="?c=danh-sach" style="list-style: none; color: #000;">Điện thoại</a> →
        <a href="" style="list-style: none; color: #000;"><?php echo htmlspecialchars($product['name'] ?? ''); ?></a>
    </div>
</div>
<section class="product-detail">
    <div class="product-gallery">
        <?php
        $images = [];
        if (!empty($product['image'])) $images[] = $product['image'];
        if (!empty($product['album'])) {
            $more = explode(',', $product['album']);
            foreach ($more as $m) {
                if (!empty($m) && !in_array($m, $images)) $images[] = $m;
            }
        }
        if (empty($images)) $images[] = 'images/tải xuống.jpg';
        ?>
        <img id="mainImage" src="<?= BASE_URL . $images[0] ?>" alt="<?= htmlspecialchars($product['name'] ?? '') ?>" class="main-img">
        <div class="thumb-list">
            <?php foreach ($images as $i => $img): ?>
                <img src="<?= BASE_URL . $img ?>" class="<?= $i === 0 ? 'active' : '' ?> thumb-item" data-src="<?= BASE_URL . $img ?>">
            <?php endforeach ?>
        </div>
    </div>
    <div class="product-info">
        <h1><?= htmlspecialchars($product['name'] ?? '') ?></h1>
        <div class="rating">
            <span>★★★★★</span> 4.9 (128 đánh giá) •
            <a href="#">Xem 128 đánh giá</a>
        </div>
        <div class="stock-info" style="margin-top:10px; color:#27ae60; font-weight:600;">
            <?php
            $qty = isset($product['quantily']) ? (int)$product['quantily'] : 0;
            if ($qty > 0) {
                echo "Còn $qty sản phẩm";
            } else {
                echo "Hết hàng";
            }
            ?>
        </div>
        <ul class="promo-list">
            <?php if (!empty($product['price_sale']) && $product['price_sale'] > 0 && $product['price_sale'] < $product['price']): ?>
                <div class="current-price" style="color:#e74c3c; font-weight:700; font-size:1.6rem;">
                    <?= number_format($product['price_sale'], 0, ',', '.') . 'vnđ' ?>
                </div>
                <?php if ($product['price_sale'] > 0): ?>
                    <p class="price-old"><?= number_format($product['price'], 0, ',', '.') ?>vnđ</p>
                <?php else: ?>
                    <p class="price-normal"><?= number_format($product['price'], 0, ',', '.') ?>vnđ</p>
                <?php endif; ?>
            <?php else: ?>
                <div class="current-price"><?= isset($product['price']) ? number_format($product['price'], 0, ',', '.') . '₫' : '' ?></div>
            <?php endif; ?>
        </ul>
        <div class="color-options">
            <input type="radio" id="color" checked hidden>
            <label for="color"><?= $product['color'] ?></label>
        </div>

        <div class="storage-options">
            <input type="radio" id="storage" checked hidden>
            <label for="storage"><?= $product['storage'] ?></label>
        </div>

        <div class="storage-options">
            <input id="product-qty" type="number" value="1" min="1" style="width:60px; padding: 10px; border: none; border: 1px solid #ee3434ff; border-radius: 5px;">
        </div>
        <div class="buy-actions">
            <button type="button" id="btn-add-to-cart" class="btn-buy btn-add-cart">Thêm vào giỏ</button>
            <button type="button" id="btn-buy-now" class="btn-buy btn-add-cart">Mua ngay</button>
        </div>
    </div>
</section>
<section class="tech-specs">
    <h2>Thông số kỹ thuật</h2>
    <ul>
        <?php if (!empty($product['descreption'])): ?>
            <li><?= nl2br(htmlspecialchars($product['descreption'])) ?></li>
        <?php endif; ?>
    </ul>
</section>
<section class="product-comments">
    <h2>Bình luận & Đánh giá</h2>

    <div class="comment-box">
        <textarea placeholder="Nhập bình luận của bạn..." class="comment-input"></textarea>
        <button class="comment-btn">Gửi bình luận</button>
    </div>
</section>
<section class="related-products">
    <h2>Sản phẩm tương tự</h2>
    <div class="container" style="max-width:1200px;margin:0 auto;padding:0 20px;">
        <div class="related-grid">
            <div class="related-item">
                <img src="images/tải xuống.jpg" alt="">
                <h4>Samsung Galaxy S23 Ultra</h4>
                <div class="price">22.990.000₫</div>
            </div>
        </div>
    </div>
</section>
<?php include_once "footer.php" ?>
<script>
    (function() {
        const productId = <?= (int)($product['id'] ?? 0) ?>;
        const addBtn = document.getElementById('btn-add-to-cart');
        const buyNowBtn = document.getElementById('btn-buy-now');
        const qtyInput = document.getElementById('product-qty');

        async function ajaxAdd(quantily = 1) {
            try {
                const form = new FormData();
                form.append('id', productId);
                form.append('quantily', quantily);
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
                    alert('Đã thêm vào giỏ hàng');
                }
            } catch (e) {
                console.error(e);
            }
        }

        addBtn && addBtn.addEventListener('click', function() {
            const q = parseInt(qtyInput.value) || 1;
            ajaxAdd(q);
        });

        buyNowBtn && buyNowBtn.addEventListener('click', async function() {
            const q = parseInt(qtyInput.value) || 1;
            await ajaxAdd(q);
            window.location.href = '?c=gio-hang';
        });
    })();
</script>
<script>
    // === ĐỔI ẢNH CHÍNH KHI CLICK ẢNH NHỎ ===
    document.querySelectorAll('.thumb-item').forEach(img => {
        img.addEventListener('click', function() {
            document.getElementById('mainImage').src = this.dataset.src;

            document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // === PHÓNG TO ẢNH CHÍNH ===
    const viewer = document.getElementById('imgViewer');
    const viewerImg = document.getElementById('viewerImage');
    const closeViewer = document.getElementById('closeViewer');

    document.getElementById('mainImage').onclick = function() {
        viewer.style.display = "flex";
        viewerImg.src = this.src;
    };
    closeViewer.onclick = function() {
        viewer.style.display = "none";
    };
    viewer.onclick = function(e) {
        if (e.target === viewer) {
            viewer.style.display = "none";
        }
    };
</script>