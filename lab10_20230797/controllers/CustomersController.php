<?php
require_once __DIR__ . '/../models/CustomerRepository.php';

class CustomersController {
    private $customerRepo;

    public function __construct() {
        $this->customerRepo = new CustomerRepository();
    }

    // Hiển thị danh sách khách hàng
    public function index() {
        $customers = $this->customerRepo->getAll();
        require __DIR__ . '/../views/customers/index.php';
    }

    // Hiển thị form thêm mới
    public function create() {
        require __DIR__ . '/../views/customers/create.php';
    }

    // Xử lý lưu khách hàng (POST)
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['full_name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];

            if (empty($name) || empty($phone)) {
                die("Tên và Số điện thoại là bắt buộc. <a href='javascript:history.back()'>Quay lại</a>");
            }

            $this->customerRepo->create($name, $email, $phone);
            header("Location: index.php?c=customers");
        }
    }
}