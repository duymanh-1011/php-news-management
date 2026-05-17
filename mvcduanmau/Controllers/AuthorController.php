<?php
class AuthorController
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            $email = $_POST['email'];
            $password = $_POST['password'];

            if (trim($email) == "" || trim($password) == "") {
                $error = "Vui lòng nhập đầy đủ thông tin";
                include_once "Views/clients/login.php";
                return;
            }

            $user = (new User())->findByEmail($email);

            if ($user) {
                // SO SÁNH MẬT KHẨU THƯỜNG — KHÔNG HASH
                if ($password === $user['password']) {

                    $_SESSION['user'] = $user;

                    if (isset($_SESSION['intended_cart_product'])) {
                        $p = $_SESSION['intended_cart_product'];
                        $cart = new Cart();
                        $cart->add($p['id'], $p['quantily'] ?? 1);
                        unset($_SESSION['intended_cart_product']);
                        header('Location: ?c=gio-hang');
                        return;
                    }

                    if (!empty($user['role']) && intval($user['role']) === 1) {
                        header('Location: ?c=admin');
                    } else {
                        header('Location: ?c=');
                    }
                } else {
                    $message = "Mật khẩu không đúng";
                    include_once "Views/clients/login.php";
                }

            } else {
                $message = "Email không tồn tại";
                include_once "Views/clients/login.php";
            }
        }

        include_once "Views/clients/login.php";
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            $username = $_POST['username'];
            $password = $_POST['password'];    // LƯU MẬT KHẨU THƯỜNG
            $email = $_POST['email'];

            $user = new User();
            $user->create([
                'username' => $username,
                'password' => $password, // không hash nữa
                'email' => $email,
                'role' => 0
            ]);

            header('Location: ?c=login');
        }

        include_once "Views/clients/register.php";
    }

    public function logout()
    {
        unset($_SESSION['user']);
        header('Location: ?c=login');
    }
}
