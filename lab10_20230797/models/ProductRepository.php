<?php
class ProductRepository {  // <--- QUAN TRỌNG: Tên này phải KHÔNG có chữ 's'
    private $db;

    public function __construct() {
        // Đảm bảo file Database.php được load đúng
        // Nếu file Database.php có namespace thì phải use, nhưng ở đây ta không dùng namespace
        if (class_exists('Database')) {
            $this->db = (new Database())->getPDO();
        } else {
            // Fallback nếu chưa load Database
            require_once __DIR__ . '/../core/Database.php';
            $this->db = (new Database())->getPDO();
        }
    }

    public function getAll($search = '', $sort = 'id') {
        $allowedSort = ['id', 'name', 'price', 'stock'];
        if (!in_array($sort, $allowedSort)) $sort = 'id';

        $sql = "SELECT * FROM products WHERE name LIKE :search OR sku LIKE :search ORDER BY $sort DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['search' => "%$search%"]);
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($name, $sku, $price, $stock) {
        $sql = "INSERT INTO products (name, sku, price, stock) VALUES (:name, :sku, :price, :stock)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['name' => $name, 'sku' => $sku, 'price' => $price, 'stock' => $stock]);
    }

    public function update($id, $name, $sku, $price, $stock) {
        $sql = "UPDATE products SET name=:name, sku=:sku, price=:price, stock=:stock WHERE id=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id'=>$id, 'name'=>$name, 'sku'=>$sku, 'price'=>$price, 'stock'=>$stock]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}