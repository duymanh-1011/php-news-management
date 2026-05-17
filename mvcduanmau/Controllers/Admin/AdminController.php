<?php
class AdminController
{
    public function __construct()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '?c=login');
            exit;
        }
        if (empty($_SESSION['user']['role']) || intval($_SESSION['user']['role']) !== 1) {
            header('Location: ' . BASE_URL . '?c=login');
            exit;
        }
    }

    public function index()
    {
        $totalProducts = (new Product())->count();
        $totalCategories = (new Category())->count();

        // Nếu bạn có User model thì thêm
        // $totalUsers = (new User())->count();

        include_once __DIR__ . '/../../Views/admin/dashboard.php';
    }
}