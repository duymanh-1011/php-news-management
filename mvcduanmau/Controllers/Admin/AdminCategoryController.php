<?php

class AdminCategoryController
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
        $categories = (new Category())->all();
        include_once "Views/admin/categories/list.php";
    }

    public function create()
    {
        include_once "Views/admin/categories/add.php";
    }

    public function store()
    {
        $data = $_POST;
        (new Category())->create($data);
        header('Location: ' . BASE_URL . '?c=admin-category');
        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            (new Category())->delete($id); // Sửa lỗi: trước bạn gọi create() thay vì delete()
        }
        header('Location: ' . BASE_URL . '?c=admin-category');
        exit;
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            die('ID không hợp lệ');
        }
        $category = (new Category())->find($id);
        include_once "Views/admin/categories/edit.php";
    }

    public function update()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            die('ID không hợp lệ');
        }
        $data = $_POST;
        (new Category())->update($id, $data);
        header('Location: ' . BASE_URL . '?c=admin-category');
        exit;
    }
}