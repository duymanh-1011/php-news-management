<?php
class AdminUserController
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
        $users = (new User)->all();
        include_once __DIR__ . '/../../Views/admin/users/list.php';
    }
    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            (new User)->delete($id);
        }
        header('Location: ?c=admin-user');
        exit;
    }
    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: ?c=admin-user');
            exit;
        }
        $user = (new User)->find($id);
        include_once __DIR__ . '/../../Views/admin/users/edit.php';
    }
    public function update()
    {
        $id = $_GET['id'] ?? null;
        if (!$id || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?c=admin-user');
            exit;
        }
        $data = [];
        $data['username'] = $_POST['username'] ?? '';
        $data['email'] = $_POST['email'] ?? '';
        $data['role'] = isset($_POST['role']) ? (int)$_POST['role'] : 0;
        if (!empty($_POST['password'])) {
            $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }
        (new User)->update($id, $data);
        header('Location: ?c=admin-user');
        exit;
    }
    public function show()
    {
        $id = $_GET['id'] ?? 0;
        $model = new User();
        $user = $model->find($id);
        include_once __DIR__ . '/../../Views/admin/users/Detail.php';
    }
}
