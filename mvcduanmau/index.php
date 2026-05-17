<?php
session_start();  // Bắt đầu session

require_once './commons/env.php'; // Khai báo biến môi trường
require_once './commons/function.php'; // Hàm hỗ trợ
// Models
require_once "Models/BaseModel.php";
require_once "Models/Product.php";
require_once "Models/Category.php";
require_once "Models/User.php";

// Controllers
require_once "Controllers/HomeController.php";
require_once "Controllers/ProductController.php";
require_once "Controllers/Admin/AdminCategoryController.php";
require_once "Controllers/Admin/AdminProductController.php";
require_once "Controllers/Admin/AdminUserController.php";
require_once "Controllers/Admin/AdminController.php";
require_once "Controllers/AuthorController.php";

// Biến điều khiển lấy dữ liệu từ trên đường dẫn trình duyệt
$act = $_GET['act'] ?? $_GET['c'] ?? '';

match ($act) {
    '' => (new HomeController)->index(),
    'danh-sach' => (new ProductController)->index(),
    'chi-tiet' => (new ProductController)->show(),
    'tim-kiem' => (new ProductController)->search(),
    'admin-product' => (new AdminProductController)->index(),
    'admin-product-add' => (new AdminProductController)->create(),
    'admin-product-store' => (new AdminProductController)->store(),
    'admin-product-delete' => (new AdminProductController)->delete(),
    'admin-product-edit' => (new AdminProductController)->edit(),
    'admin-product-update' => (new AdminProductController)->update(),
    'admin' => (new AdminController)->index(),
    'admin-user' => (new AdminUserController)->index(),
    'admin-user-delete' => (new AdminUserController)->delete(),
    'admin-user-edit' => (new AdminUserController)->edit(),
    'admin-user-update' => (new AdminUserController)->update(),
    'admin-user-show' => (new AdminUserController)->show(),

    'admin-category' => (new AdminCategoryController)->index(),
    'admin-category-add' => (new AdminCategoryController)->create(),
    'admin-category-store' => (new AdminCategoryController)->store(),
    'admin-category-delete' => (new AdminCategoryController)->delete(),
    'admin-category-edit' => (new AdminCategoryController)->edit(),
    'admin-category-update' => (new AdminCategoryController)->update(),

    'login' => (new AuthorController)->login(),
    'register' => (new AuthorController)->register(),
    'logout' => (new AuthorController)->logout(),
    default => (new HomeController())->error404(),
};
