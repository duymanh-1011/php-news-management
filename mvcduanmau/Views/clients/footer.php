<style>
    .footer {
        background: #fff;
        padding: 40px 20px;
        font-family: Arial, sans-serif;
        color: #000;
        border-top: 1px solid #ddd;
    }

    .footer-container {
        max-width: 1400px;
        margin: auto;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 40px;
    }

    .footer-col {
        flex: 1;
        min-width: 200px;
    }

    .footer-col h3 {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .footer-col ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-col ul li {
        margin-bottom: 10px;
    }

    .footer-col ul li a {
        text-decoration: none;
        color: #444;
        font-size: 14px;
        transition: 0.2s ease;
    }

    .footer-col ul li a:hover {
        color: #000;
    }

    .footer-brand .brand-logo {
        width: 100px;
        margin-bottom: 15px;
    }

    .certificates img {
        height: 40px;
        margin-right: 10px;
    }

    .social-icons {
        display: flex;
        gap: 12px;
        margin: 15px 0;
    }

    .social-icons img {
        width: 28px;
        height: 28px;
        cursor: pointer;
        transition: 0.25s;
    }

    .social-icons img:hover {
        transform: scale(1.1);
    }

    .hotline-box {
        background: #ffd400;
        color: #fff;
        padding: 12px 18px;
        width: fit-content;
        border-radius: 10px;
        font-weight: bold;
        margin-top: 10px;
    }

    .subscribe-box {
        border: 3px solid #ddd;
        padding: 28px;
        border-radius: 70px 0px 70px 0px;
        width: 300px;
        height: 100px;
        background: #fafafa;
    }

    .subscribe-box h3 {
        font-size: 16px;
    }

    .subscribe-input {
        display: flex;
        align-items: center;
        margin-top: 10px;
    }

    .subscribe-input input {
        flex: 1;
        border: none;
        border-bottom: 2px solid #aaa;
        padding: 12px 10px;
        font-size: 15px;
    }

    .subscribe-input button {
        padding: 10px 10px;
        border: 2px solid #ffd400;
        border-radius: 20px 0px 20px 0px;
        font-size: 15px;
    }

    .subscribe-input button:hover {
        background: #ffd400;
        color: #fff;
    }

    .app-buttons img {
        width: 140px;
        margin-right: 10px;
    }


    .footer-bottom {
        text-align: center;
        padding-top: 20px;
        margin-top: 30px;
        border-top: 1px solid #ddd;
        font-size: 14px;
        color: #666;
    }

    @media (max-width: 992px) {
        .footer-container {
            flex-wrap: wrap;
        }
    }
</style>
<footer class="footer">
    <div class="footer-container">
        <div class="footer-col footer-brand">
            <div class="logo">
                <div class="social-icons">
                    <img src="images/ic_fb.jpg">
                    <img src="images/ic_gg.jpg">
                    <img src="images/ic_instagram.jpg">
                    <img src="images/ic_zalo.png">
                    <img src="images/ic_ytb.jpg">
                </div>
                <div class="hotline-box">HOTLINE: 039607328</div>
            </div>
        </div>
        <div class="footer-col">
            <h3>Giới thiệu</h3>
            <ul>
                <li><a href="#">Về Smartphone</a></li>
                <li><a href="#">Tuyển dụng</a></li>
                <li><a href="#">Hệ thống cửa hàng</a></li>
            </ul>
        </div>


        <div class="footer-col">
            <h3>Dịch vụ khách hàng</h3>
            <ul>
                <li><a href="#">Chính sách điều khoản</a></li>
                <li><a href="#">Hướng dẫn mua hàng</a></li>
                <li><a href="#">Chính sách thanh toán</a></li>
                <li><a href="#">Chính sách đổi trả</a></li>
                <li><a href="#">Chính sách bảo hành</a></li>
                <li><a href="#">Chính sách giao nhận vận chuyển</a></li>
                <li><a href="#">Chính sách thẻ thành viên</a></li>
                <li><a href="#">Q&A</a></li>
            </ul>
        </div>


        <div class="footer-col">
            <h3>Liên hệ</h3>
            <ul>
                <li><a href="#">Hotline</a></li>
                <li><a href="#">Email</a></li>
                <li><a href="#">Live Chat</a></li>
                <li><a href="#">Messenger</a></li>
                <li><a href="#">Liên hệ</a></li>
            </ul>
        </div>
        <div class="footer-col subscribe-col">
            <div class="subscribe-box">
                <h3>Nhận thông tin các chương trình của Smartphone</h3>

                <div class="subscribe-input">
                    <input type="email" placeholder="Nhập địa chỉ email">
                    <button>Đăng ký</button>
                </div>
            </div>

            <h3 style="margin-top:25px;">Download App</h3>
            <div class="app-buttons">
                <img src="images/appstore.png">
                <img src="images/googleplay.png">
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        ©Smartphone All rights reserved
    </div>
</footer>
</body>

</html>