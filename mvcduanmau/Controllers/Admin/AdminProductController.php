<?php
class AdminProductController
{
    public function __construct()
    {
        if (!isset($_SESSION['user'])) {
            header("location:" . BASE_URL . '?c=login');
            exit;
        }
        if (empty($_SESSION['user']['role']) || intval($_SESSION['user']['role']) !== 1) {
            header("location:" . BASE_URL . '?c=login');
            exit;
        }
    }

    public function index()
    {
        $products = (new Product())->all();
        $categories = (new Category())->all();
        $categoriesMap = [];
        foreach ($categories as $c) {
            $categoriesMap[$c['id']] = $c['name'];
        }
        include_once "Views/admin/products/list.php";
    }

    public function create()
    {
        $categories = (new Category())->all();
        include_once "Views/admin/products/add.php";
    }

    public function store()
    {
        $data = $_POST;
        $data['image'] = '';
        $data['album'] = '';
        $data['price_sale'] = $data['price_sale'] ?? 0;
        $data['ngay_nhap'] = !empty($data['ngay_nhap']) ? $data['ngay_nhap'] : date('Y-m-d H:i:s');

        if (!empty($data['ngay_nhap']) && strpos($data['ngay_nhap'], 'T') !== false) {
            $d = str_replace('T', ' ', $data['ngay_nhap']);
            if (strlen($d) <= 16) $d .= ':00';
            $data['ngay_nhap'] = $d;
        }

        // Upload ảnh chính
        $file = $_FILES['image'] ?? null;
        if ($file && $file['size'] > 0) {
            $image = 'uploads/' . time() . '_' . $file['name'];
            move_uploaded_file($file['tmp_name'], $image);
            $data['image'] = $image;
        }

        // Upload album
        if (isset($_FILES['album']) && is_array($_FILES['album']['name'])) {
            $albums = $_FILES['album'];
            $paths = [];
            for ($i = 0; $i < count($albums['name']); $i++) {
                if ($albums['error'][$i] === 0 && $albums['size'][$i] > 0) {
                    $name = time() . '_' . basename($albums['name'][$i]);
                    $dest = 'uploads/imgproduct/' . $name;
                    move_uploaded_file($albums['tmp_name'][$i], $dest);
                    $paths[] = $dest;
                }
            }
            if (!empty($paths)) {
                $data['album'] = implode(',', $paths);
            }
        }

        (new Product())->create($data);
        header("location:" . BASE_URL . '?c=admin-product');
        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            (new Product())->delete($id);
        }
        header("location:" . BASE_URL . '?c=admin-product');
        exit;
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) die('ID không hợp lệ');

        $product = (new Product())->find($id);
        $categories = (new Category())->all();
        include_once "Views/admin/products/edit.php";
    }

    // ĐÃ SỬA LỖI LỚN: dùng update() chứ không phải create()
    public function update()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) die('ID không hợp lệ');

        $product = (new Product())->find($id);
        $data = $_POST;

        // Giữ lại ảnh cũ nếu không upload mới
        $data['image'] = $product['image'] ?? '';
        $data['album'] = $product['album'] ?? '';
        $data['price_sale'] = $data['price_sale'] ?? $product['price_sale'] ?? 0;
        $data['ngay_nhap'] = !empty($data['ngay_nhap']) ? $data['ngay_nhap'] : ($product['ngay_nhap'] ?? date('Y-m-d H:i:s'));

        if (!empty($data['ngay_nhap']) && strpos($data['ngay_nhap'], 'T') !== false) {
            $d = str_replace('T', ' ', $data['ngay_nhap']);
            if (strlen($d) <= 16) $d .= ':00';
            $data['ngay_nhap'] = $d;
        }

        // Upload ảnh chính mới (nếu có)
        $file = $_FILES['image'] ?? null;
        if ($file && $file['size'] > 0) {
            $image = 'uploads/' . time() . '_' . $file['name'];
            move_uploaded_file($file['tmp_name'], $image);
            $data['image'] = $image;
        }

        // Upload album mới (nếu có)
        if (isset($_FILES['album']) && is_array($_FILES['album']['name'])) {
            $albums = $_FILES['album'];
            $paths = [];
            for ($i = 0; $i < count($albums['name']); $i++) {
                if ($albums['error'][$i] === 0 && $albums['size'][$i] > 0) {
                    $name = time() . '_' . basename($albums['name'][$i]);
                    $dest = 'uploads/imgproduct/' . $name;
                    move_uploaded_file($albums['tmp_name'][$i], $dest);
                    $paths[] = $dest;
                }
            }
            if (!empty($paths)) {
                $data['album'] = implode(',', $paths);
            }
        }

        (new Product())->update($id, $data);   // ĐÃ SỬA: update chứ không phải create

        header("location:" . BASE_URL . '?c=admin-product');
        exit;
    }
}