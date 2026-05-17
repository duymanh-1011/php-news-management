<?php include_once "header.php" ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<style>
    /* === BANNER CHÍNH FULL MÀN HÌNH === */
    .homepage-banner-slider-full {
        width: 100vw;
        height: 70vh;
        min-height: 360px;
        max-height: 620px;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
        overflow: hidden;
    }

    .homepage-banner-slider-full .swiper-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .homepage-banner-slider-full:hover img {
        transform: scale(1.03);
    }

    .homepage-next-full,
    .homepage-prev-full {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.85);
        border-radius: 50%;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .homepage-next-full:after,
    .homepage-prev-full:after {
        font-size: 24px;
        color: #333;
        font-weight: bold;
    }

    .homepage-pagination-full {
        bottom: 20px !important;
    }

    /* === BANNER ĐÔI GIỮA TRANG === */
    .double-banner-slider {
        margin: 30px auto;
        max-width: 1180px;
        padding: 0 15px;
    }

    .double-banner-slider img {
        width: 100%;
        height: auto;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        transition: transform 0.4s ease;
    }

    .double-banner-slider img:hover {
        transform: scale(1.03);
    }

    .double-banner-slider .swiper-button-next,
    .double-banner-slider .swiper-button-prev {
        width: 46px;
        height: 46px;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 50%;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .double-banner-slider .swiper-button-next:after,
    .double-banner-slider .swiper-button-prev:after {
        font-size: 22px;
        color: #333;
        font-weight: bold;
    }

    /* === CÁC PHẦN KHÁC === */
    .price-old {
        text-decoration: line-through;
        color: #aaa;
        font-size: 14px;
        margin-left: 8px;
    }

    .tgdd-social-section {
        margin: 40px 0;
        padding: 0 15px;
    }

    .tgdd-social-block {
        max-width: 1140px;
        margin: 0 auto;
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .tgdd-social-block h3 {
        font-size: 24px;
        font-weight: bold;
        color: #333;
        margin: 0 0 25px 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .tgdd-social-block h3::before {
        content: "";
        width: 36px;
        height: 36px;
        background: url('https://cdn.tgdd.vn/2024/12/crop/icon-laurel-36x36.png') center/contain no-repeat;
        flex-shrink: 0;
    }

    .tgdd-social-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }

    .tgdd-social-item1 {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .tgdd-social-item1:hover {
        transform: scale(1.03);
    }

    .tgdd-social-item1 img {
        width: 100%;
        height: 467px;
        object-fit: cover;
        display: block;
    }

    .tgdd-social-item {
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease;
    }

    .tgdd-social-item:hover {
        transform: translateY(-6px);
    }

    .tgdd-social-item img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        margin-bottom: 12px;
    }

    .tgdd-social-item p {
        flex-grow: 1;
        font-size: 15px;
        line-height: 1.5;
        color: #333;
        margin: 0 0 10px 0;
    }

    .tgdd-social-item a {
        color: #ee2a24;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
    }

    .tgdd-social-more {
        text-align: center;
        margin-top: 30px;
    }

    .tg-social-more a {
        color: #ee2a24;
        font-weight: bold;
        font-size: 16px;
    }

    .search-trend-block {
        max-width: 1240px;
        margin: 40px auto;
        padding: 20px;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .search-trend-block h3 {
        font-size: 20px;
        margin-bottom: 15px;
        color: #333;
    }

    .search-trend-block ul {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .search-trend-block li {
        background: #f5f5f5;
        padding: 9px 16px;
        border-radius: 30px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .search-trend-block li:hover {
        background: #ee2a24;
        color: white;
    }

    .product-item img {
        transition: transform 0.3s ease;
    }

    .product-item img:hover {
        transform: scale(1.05);
    }
    }

    @media (max-width: 1024px) {
        .tgdd-social-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .tgdd-social-item1 img {
            height: 360px;
        }
    }

    @media (max-width: 640px) {
        .tgdd-social-grid {
            grid-template-columns: 1fr;
        }
        .tgdd-social-item1 img {
            height: 300px;
        }
        .homepage-banner-slider-full {
            height: 50vh;
        }
    }
</style>

<!-- BANNER CHÍNH -->
<div class="homepage-banner-slider-full swiper" id="homepageBannerFull">
    <div class="swiper-wrapper">
        <div class="swiper-slide"><a href="#"><img src="images/banner1.png" alt="Banner 1"></a></div>
        <div class="swiper-slide"><a href="#"><img src="images/banner2.png" alt="Banner 2"></a></div>
        <div class="swiper-slide"><a href="#"><img src="images/banner3.png" alt="Banner 3"></a></div>
        <div class="swiper-slide"><a href="#"><img src="images/banner4.png" alt="Banner 4"></a></div>
    </div>
    <div class="swiper-button-next homepage-next-full"></div>
    <div class="swiper-button-prev homepage-prev-full"></div>
    <div class="swiper-pagination homepage-pagination-full"></div>
</div>

<section class="category-section">
    <div class="container">
        <!-- Danh mục nổi bật -->
        <h3>Danh mục nổi bật</h3>
        <div class="category-grid">
            <a href="?c=danh-sach" class="category-item">
                <img src="images/logo-apple-220x48.png" alt="Apple"><span>Apple</span>
            </a>
            <a href="#" class="category-item">
                <img src="images/logo-samsung-220x48.png" alt="Samsung"><span>Samsung</span>
            </a>
            <a href="#" class="category-item">
                <img src="images/logo-xiaomi-220x48.png" alt="Xiaomi"><span>Xiaomi</span>
            </a>
            <a href="#" class="category-item">
                <img src="images/logo-oppo.jpg" alt="Oppo"><span>Oppo</span>
            </a>
            <a href="#" class="category-item">
                <img src="images/1024px-Vivo_logo_2019.png" alt="Vivo"><span>Vivo</span>
            </a>
            <a href="#" class="category-item">
                <img src="images/unnamed.png" alt="Realme"><span>Realme</span>
            </a>
            <a href="#" class="category-item">
                <img src="images/logo-huawei-to.png" alt="Huawei"><span>Huawei</span>
            </a>
            <a href="#" class="category-item">
                <img src="images/logo-sony.png" alt="Sony"><span>Sony</span>
            </a>
        </div>

        <!-- Sản phẩm hot -->
        <div class="product-list-area">
            <h3>Sản phẩm hot</h3>
            <div class="product-grid">
                <?php if (!empty($products) && is_array($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product-item">
                            <img src="<?= BASE_URL . ($product['image'] ?? 'images/tải xuống.jpg') ?>"
                                 alt="<?= htmlspecialchars($product['name'] ?? '') ?>">
                            <div class="info">
                                <a href="<?= BASE_URL ?>?c=chi-tiet&id=<?= $product['id'] ?>" style="text-decoration:none;color:#000;">
                                    <h3><?= htmlspecialchars($product['name'] ?? '') ?></h3>
                                </a>
                                <div class="price">
                                    <?php if (!empty($product['price_sale']) && $product['price_sale'] > 0): ?>
                                        <span style="color:#ee2a24;font-weight:bold;font-size:18px;">
                                            <?= number_format($product['price_sale'], 0, ',', '.') ?>đ
                                        </span>
                                        <span class="price-old"><?= number_format($product['price'], 0, ',', '.') ?>đ</span>
                                    <?php else: ?>
                                        <span style="color:#ee2a24;font-weight:bold;font-size:18px;">
                                            <?= number_format($product['price'], 0, ',', '.') ?>đ
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="installment">Trả góp 0% • Giảm thêm tới 2 triệu</div>
                                <div class="rating">4.9 • Đã bán 1k+</div>
                                <form method="post" action="?c=cart-add&id=<?= $product['id'] ?>">
                                    <input type="hidden" name="quantily" value="1">
                                    <button type="submit" class="buy-btn">MUA NGAY</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- BANNER ĐÔI GIỮA TRANG (ĐÃY LÀ PHẦN QUAN TRỌNG NHẤT) -->
    <div class="double-banner-slider swiper" id="doubleBanner">
        <div class="swiper-wrapper">
            <div class="swiper-slide"><a href="#"><img src="images/slider1.png" alt="Sạc Xiaomi"></a></div>
            <div class="swiper-slide"><a href="#"><img src="images/slider3.png" alt="Sạc Anker"></a></div>
            <div class="swiper-slide"><a href="#"><img src="images/slider1.png" alt="Sạc Xiaomi"></a></div>
            <div class="swiper-slide"><a href="#"><img src="images/slider3.png" alt="Sạc Anker"></a></div>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>

    <!-- 4 ẢNH TO DƯỚI BANNER ĐÔI -->
    <div class="tgdd-social-section">
        <div class="tgdd-social-block">
            <div class="tgdd-social-grid">
                <div class="tgdd-social-item1"><img src="images/Screenshot 2025-12-05 204900.png" alt="YouTube Recap"></div>
                <div class="tgdd-social-item1"><img src="images/Screenshot 2025-12-05 204915.png" alt="Word"></div>
                <div class="tgdd-social-item1"><img src="images/Screenshot 2025-12-05 204931.png" alt="OnePlus"></div>
                <div class="tgdd-social-item1"><img src="images/Screenshot 2025-12-05 204956.png" alt="Vị trí"></div>
            </div>
        </div>
    </div>

    <!-- TIN TỨC - MẠNG XÃ HỘI -->
    <div class="tgdd-social-section">
        <div class="tgdd-social-block">
            <h3>Mạng xã hội</h3>
            <div class="tgdd-social-grid">
                <div class="tgdd-social-item">
                    <img src="images/Screenshot 2025-12-05 203203.png" alt="YouTube">
                    <p>Hướng dẫn cách xem YouTube Music Recap 2025...</p>
                    <a href="#">Xem chi tiết →</a>
                </div>
                <div class="tgdd-social-item">
                    <img src="images/video-cach-chen-clip-art-trong-word-2010-2016-2019-365-don-6-800x451.jpg" alt="Word">
                    <p>4 cách nhặt trang trong Word nhanh chóng...</p>
                    <a href="#">Xem chi tiết →</a>
                </div>
                <div class="tgdd-social-item">
                    <img src="images/Screenshot 2025-12-05 203233.png" alt="OnePlus">
                    <p>OnePlus Ace 5/5 Pro ra mắt: Snapdragon 8 Gen 3...</p>
                    <a href="#">Xem chi tiết →</a>
                </div>
                <div class="tgdd-social-item">
                    <img src="images/cach-xac-dinh-vi-tri-hien-tai-cua-toi-tren-ban-do-thumbnail.jpg" alt="Vị trí">
                    <p>4 cách xác định vị trí hiện tại trên điện thoại...</p>
                    <a href="#">Xem chi tiết →</a>
                </div>
            </div>
            <div class="tg-social-more">
                <a href="#">Xem thêm →</a>
            </div>
        </div>
    </div>

    <!-- TỪ KHÓA HOT -->
    <div class="search-trend-block">
        <div class="container" style="max-width:1240px;margin:0 auto;padding:0 15px;">
            <h3>Mọi người đang tìm kiếm</h3>
            <ul>
                <li>iPhone 16 series</li><li>điện thoại</li><li>oppo reno12</li><li>laptop</li>
                <li>tai nghe bluetooth</li><li>samsung galaxy s24</li><li>xiaomi 14</li>
                <li>máy lạnh</li><li>đồng hồ thông minh</li><li>tai nghe</li><li>ipad</li>
                <li>macbook</li><li>iphone 15</li><li>oppo</li><li>vivo</li><li>realme</li>
            </ul>
        </div>
    </div>
</section>

<?php include_once "footer.php" ?>

<!-- CHỈ GIỮ LẠI 1 KHỐI SCRIPT DUY NHẤT -->
<script>
    // Banner full màn hình
    new Swiper('#homepageBannerFull', {
        loop: true,
        autoplay: { delay: 4000, disableOnInteraction: false },
        speed: 800,
        pagination: { el: '.homepage-pagination-full', clickable: true },
        navigation: {
            nextEl: '.homepage-next-full',
            prevEl: '.homepage-prev-full'
        }
    });

    // Banner đôi giữa trang
    new Swiper('#doubleBanner', {
        loop: true,
        autoplay: { delay: 3000, disableOnInteraction: false },
        speed: 800,
        slidesPerView: 1,
        spaceBetween: 20,
        pagination: { el: '#doubleBanner .swiper-pagination', clickable: true },
        navigation: {
            nextEl: '#doubleBanner .swiper-button-next',
            prevEl: '#doubleBanner .swiper-button-prev'
        },
        breakpoints: {
            768: { slidesPerView: 2, spaceBetween: 30 },
            1024: { slidesPerView: 2, spaceBetween: 40 }
        }
    });
</script>