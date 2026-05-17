<?php

class Category extends BaseModel
{
    public function all()
    {
        $sql = "SELECT * FROM categories ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $sql = "INSERT INTO categories (name, slug) VALUES (:name, :slug)";
        $stmt = $this->conn->prepare($sql);
        try {
            $stmt->execute([
                'name' => $data['name'] ?? '',
                'slug' => $data['slug'] ?? $this->toSlug($data['name'] ?? '')
            ]);
        } catch (PDOException $e) {
            // Nếu không có cột slug thì chỉ insert name
            if (stripos($e->getMessage(), 'Unknown column') !== false) {
                $sql = "INSERT INTO categories (name) VALUES (:name)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute(['name' => $data['name'] ?? '']);
            } else {
                throw $e;
            }
        }
    }

    public function find($id)
    {
        $sql = "SELECT * FROM categories WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE categories SET name = :name, slug = :slug WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        try {
            $stmt->execute([
                'name' => $data['name'] ?? '',
                'slug' => $data['slug'] ?? $this->toSlug($data['name'] ?? ''),
                'id'   => $id
            ]);
        } catch (PDOException $e) {
            if (stripos($e->getMessage(), 'Unknown column') !== false) {
                $sql = "UPDATE categories SET name = :name WHERE id = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute(['name' => $data['name'] ?? '', 'id' => $id]);
            } else {
                throw $e;
            }
        }
    }

    public function delete($id)
    {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    // Thêm hàm count để dùng trong dashboard
    public function count()
    {
        $sql = "SELECT COUNT(*) FROM categories";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    // Hàm tạo slug tự động
    private function toSlug($str)
    {
        $str = trim(mb_strtolower($str));
        $str = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $str);
        $str = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $str);
        $str = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $str);
        $str = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $str);
        $str = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $str);
        $str = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $str);
        $str = preg_replace('/(đ)/', 'd', $str);
        $str = preg_replace('/[^a-z0-9\s-]/', '', $str);
        $str = preg_replace('/[\s+]/', '-', $str);
        return $str;
    }
}