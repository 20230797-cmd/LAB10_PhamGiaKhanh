<?php
// Gọi Model số ít (ProductRepository)
require_once __DIR__ . '/../models/ProductRepository.php';

class ProductsController {
    private $productRepo;

    public function __construct() {
        // Khởi tạo Model
        $this->productRepo = new ProductRepository();
    }

    // 1. Hiển thị danh sách sản phẩm
    public function index() {
        $search = $_GET['search'] ?? '';
        $sort = $_GET['sort'] ?? 'id';
        $products = $this->productRepo->getAll($search, $sort);
        require __DIR__ . '/../views/products/index.php';
    }

    // 2. Hiển thị form tạo mới
    public function create() {
        require __DIR__ . '/../views/products/create.php';
    }

    // 3. Xử lý lưu mới (POST)
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $sku = $_POST['sku'] ?? '';
            $price = $_POST['price'] ?? 0;
            $stock = $_POST['stock'] ?? 0;

            if (empty($name) || empty($sku)) die("Tên và SKU không được để trống");
            
            $this->productRepo->create($name, $sku, $price, $stock);
            header("Location: index.php?c=products");
        }
    }

    // 4. Hiển thị form Sửa (Edit) - Cần thiết để sửa tồn kho
    public function edit() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $product = $this->productRepo->find($id); // Tìm sản phẩm theo ID
        
        if (!$product) {
            die("Sản phẩm không tồn tại. <a href='index.php?c=products'>Quay lại</a>");
        }
        
        require __DIR__ . '/../views/products/edit.php';
    }

    // 5. Xử lý Cập nhật (Update) - Lưu tồn kho mới vào DB
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$_POST['id'];
            $name = $_POST['name'];
            $sku = $_POST['sku'];
            $price = $_POST['price'];
            $stock = $_POST['stock']; // Lấy số lượng từ form

            $this->productRepo->update($id, $name, $sku, $price, $stock);
            header("Location: index.php?c=products");
        }
    }

    // 6. Xóa sản phẩm
    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$_POST['id'];
            $result = $this->productRepo->delete($id);

            if ($result === false) {
                die("<h3>Không thể xóa!</h3><p>Sản phẩm này đã có trong đơn hàng cũ.</p><a href='index.php?c=products'>Quay lại</a>");
            }
            header("Location: index.php?c=products");
        }
    }
}