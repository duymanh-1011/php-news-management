<?php
class ProductController
{
    protected $product;
    public function __construct()
    {
        $this->product = new Product();
    }
    public function index()
    {
        $category_id = $_GET['id'] ?? null;
        $products = $this->product->productInCategory($category_id);
        $categories = (new Category)->all();
        include_once __DIR__ . '/../Views/clients/list.php';
    }

    public function show()
    {
        $id = $_GET['id'];
        $categories = (new Category)->all();
        $product = $this->product->find($id);
        include_once __DIR__ . '/../Views/clients/detail.php';
    }
    public function search()
    {
        $q = trim($_GET['q'] ?? '');
        $category_id = $_GET['category_id'] ?? null;
        $price_min = $_GET['price_min'] ?? null;
        $price_max = $_GET['price_max'] ?? null;
        $categories = (new Category)->all();
        $filters = ['q' => $q];
        if ($category_id !== null && $category_id !== '') $filters['category_id'] = $category_id;
        if ($price_min !== null && $price_min !== '') $filters['price_min'] = (float)$price_min;
        if ($price_max !== null && $price_max !== '') $filters['price_max'] = (float)$price_max;
        if ($q === '' && empty($filters['category_id']) && empty($filters['price_min']) && empty($filters['price_max'])) {
            $products = $this->product->productInCategory(null);
        } else {
            $products = $this->product->searchAdvanced($filters);
        }
        include_once __DIR__ . '/../Views/clients/list.php';
    }
}
