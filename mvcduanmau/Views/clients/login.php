<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        .container1 {
            max-width: 400px;
            margin: 50px auto;
            padding: 40px 30px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            text-align: center;
            position: relative;
        }

        .container1>a {
            position: absolute;
            top: 15px;
            left: 20px;
            text-decoration: none;
            color: #555;
            font-size: 14px;
            transition: 0.3s;
        }

        .container1>a:hover {
            color: #f39c12;
        }

        .container1 .logo {
            font-size: 50px;
            color: #f1c40f;
            margin-bottom: 20px;
        }

        .container1 h2 {
            font-size: 22px;
            margin-bottom: 10px;
            color: #333;
        }

        .container1 .subtitle {
            font-size: 14px;
            color: #777;
            margin-bottom: 25px;
        }

        .container1 .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .container1 .input-group i {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #777;
            font-size: 16px;
        }

        .container1 .input-group input {
            width: 90%;
            padding: 12px 15px 12px 35px;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-size: 14px;
            outline: none;
            transition: all 0.3s;
        }

        .container1 .input-group input:focus {
            border-color: #f1c40f;
            box-shadow: 0 0 8px rgba(241, 196, 15, 0.3);
        }

        .container1 .input-group span.text-danger {
            display: block;
            font-size: 12px;
            color: #e74c3c;
            margin-top: 5px;
            text-align: left;
        }

        .container1 button {
            width: 100%;
            padding: 12px;
            background: #f1c40f;
            border: none;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(241, 196, 15, 0.3);
        }

        .container1 button:hover {
            background: #f39c12;
            box-shadow: 0 7px 20px rgba(243, 156, 18, 0.4);
        }

        .container1 .links {
            margin-top: 20px;
            font-size: 13px;
            color: #555;
        }

        .container1 .links a {
            color: #f1c40f;
            text-decoration: none;
            transition: 0.3s;
        }

        .container1.links a:hover {
            text-decoration: underline;
            color: #f39c12;
        }

        .container1 .alert {
            margin-bottom: 15px;
            font-size: 13px;
        }
    </style>

</head>
<?php include_once "header.php" ?>

<body>
    <div class="container1">
        <a href="?c=">Quay lại</a>
        <div class="logo">
            <i class="fas fa-user-lock"></i>
        </div>
        <h2>chào mừng trở lại</h2>
        <p class="subtitle">Đăng nhập để tiếp tục hành trình của bạn</p>
        <?php if (isset($message)): ?>
            <div class="alert text-danger"><?= $message ?></div>
        <?php endif; ?>
        <form action="" method="post">
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required />
                <span class="text-danger"><?= $email['email'] ?? '' ?></span>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Mật khẩu" required />
                <span class="text-danger"><?= $password['password'] ?? '' ?></span>
            </div>
            <button type="submit">Đăng nhập</button>
        </form>
        <div class="links">
            <p>Chưa có tài khoản? <a href="?c=register">Đăng ký</a></p>
            <p><a href="#">Quên mật khẩu?</a></p>
        </div>
    </div>
    <?php include_once "footer.php" ?>
</body>

</html>