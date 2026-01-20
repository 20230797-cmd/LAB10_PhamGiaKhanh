<?php
class CustomerRepository {
    private $db;
    public function __construct() {
        $this->db = (new Database())->getPDO();
    }

    // Lấy tất cả khách hàng
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM customers ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    // Thêm khách hàng mới (Code bổ sung)
    public function create($fullName, $email, $phone) {
        $sql = "INSERT INTO customers (full_name, email, phone) VALUES (:name, :email, :phone)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'name' => $fullName, 
            'email' => $email, 
            'phone' => $phone
        ]);
    }
}