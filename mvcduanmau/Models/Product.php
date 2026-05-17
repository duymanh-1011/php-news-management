<?php
class Product extends BaseModel
{
    public function all()
    {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Thêm hàm count để dùng trong dashboard
    public function count()
    {
        $sql = "SELECT COUNT(*) FROM products";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function productInCategory($category_id = null)
    {
        if ($category_id === null) {
            $sql = "SELECT * FROM products ORDER BY id DESC";
        } else {
            $sql = "SELECT * FROM products WHERE category_id = ? ORDER BY id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$category_id]);
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($category_id ? [$category_id] : []);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchByName($keyword)
    {
        $sql = "SELECT * FROM products WHERE name LIKE ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['%' . $keyword . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $sql = "INSERT INTO products(name, price, price_sale, image, album, descreption, quantily, color, storage, ngay_nhap, category_id) 
                VALUES(:name, :price, :price_sale, :image, :album, :descreption, :quantily, :color, :storage, :ngay_nhap, :category_id)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'name' => $data['name'] ?? '',
            'price' => $data['price'] ?? 0,
            'price_sale' => $data['price_sale'] ?? 0,
            'image' => $data['image'] ?? '',
            'album' => $data['album'] ?? '',
            'descreption' => $data['descreption'] ?? '',
            'quantily' => $data['quantily'] ?? 0,
            'color' => $data['color'] ?? '',
            'storage' => $data['storage'] ?? '',
            'ngay_nhap' => $data['ngay_nhap'] ?? date('Y-m-d H:i:s'),
            'category_id' => $data['category_id'] ?? null,
        ]);
    }

    public function update($id, $data)
{
    // Ép tất cả các trường số về 0 nếu trống
    $data['price']       = (int)($data['price'] ?? 0);
    $data['price_sale']  = (int)($data['price_sale'] ?? 0);
    $data['quantily']    = (int)($data['quantily'] ?? 0);
    $data['category_id'] = (int)($data['category_id'] ?? 0);

    $sql = "UPDATE products SET 
                name = ?, price = ?, price_sale = ?, image = ?, album = ?, 
                descreption = ?, quantily = ?, color = ?, storage = ?, 
                ngay_nhap = ?, category_id = ? 
            WHERE id = ?";

    $stmt = $this->conn->prepare($sql);
    
    return $stmt->execute([
        $data['name'] ?? '',
        $data['price'],
        $data['price_sale'],
        $data['image'] ?? '',
        $data['album'] ?? '',
        $data['descreption'] ?? '',
        $data['quantily'],
        $data['color'] ?? '',
        $data['storage'] ?? '',
        $data['ngay_nhap'] ?? date('Y-m-d H:i:s'),
        $data['category_id'],
        $id
    ]);
}
    public function delete($id)
    {
        $sql = "DELETE FROM products WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
    }
}