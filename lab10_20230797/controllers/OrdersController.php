<?php
require_once __DIR__ . '/../models/OrderRepository.php';
require_once __DIR__ . '/../models/CustomerRepository.php';
require_once __DIR__ . '/../models/ProductRepository.php';

class OrdersController {
    private $orderRepo;
    private $customerRepo;
    private $productRepo;

    public function __construct() {
        $this->orderRepo = new OrderRepository();
        $this->customerRepo = new CustomerRepository();
        $this->productRepo = new ProductRepository();
    }

    // 1. Danh sách đơn hàng
    public function index() {
        $orders = $this->orderRepo->getAllOrders(); 
        require __DIR__ . '/../views/orders/index.php';
    }

    // 2. Form tạo đơn hàng
    public function create() {
        $customers = $this->customerRepo->getAll();
        $products = $this->productRepo->getAll();
        require __DIR__ . '/../views/orders/create.php';
    }

    // 3. Xử lý lưu đơn hàng
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $customerId = $_POST['customer_id'];
            $items = $_POST['products'] ?? [];
            
            // Lọc bỏ sản phẩm số lượng <= 0
            $filteredItems = array_filter($items, function($qty) {
                return $qty > 0;
            });

            if (empty($filteredItems)) {
                die("Vui lòng chọn ít nhất 1 sản phẩm. <a href='javascript:history.back()'>Quay lại</a>");
            }

            if ($this->orderRepo->createOrder($customerId, $filteredItems)) {
                header("Location: index.php?c=orders&a=index");
            } else {
                die("Lỗi: Không thể tạo đơn hàng (có thể do hết hàng trong kho).");
            }
        }
    }

    // 4. Xem chi tiết đơn hàng (Mới bổ sung)
    public function show() {
        $orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $orderDetails = $this->orderRepo->getOrderDetails($orderId);
        
        if (empty($orderDetails)) {
            die("Đơn hàng không tồn tại hoặc không có sản phẩm. <a href='index.php?c=orders'>Quay lại</a>");
        }
        
        require __DIR__ . '/../views/orders/show.php';
    }
}