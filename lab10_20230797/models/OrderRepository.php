<?php
class OrderRepository {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getPDO();
    }

    // Lấy danh sách toàn bộ đơn hàng (kèm tên khách hàng)
    public function getAllOrders() {
        // Sử dụng JOIN để lấy tên khách hàng thay vì chỉ hiện ID
        $sql = "SELECT orders.*, customers.full_name, customers.email 
                FROM orders 
                JOIN customers ON orders.customer_id = customers.id 
                ORDER BY orders.order_date DESC, orders.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Lấy chi tiết sản phẩm của 1 đơn hàng cụ thể
    public function getOrderDetails($orderId) {
        $sql = "SELECT oi.*, p.name, p.sku 
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = :order_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['order_id' => $orderId]);
        return $stmt->fetchAll();
    }

    // Tạo đơn hàng mới (Có Transaction + Trừ tồn kho)
    // $items là mảng dạng: [product_id => quantity]
    public function createOrder($customerId, $items) {
        try {
            // 1. Bắt đầu giao dịch (Transaction)
            // Nếu có bất kỳ lỗi nào xảy ra ở dưới, mọi thay đổi sẽ bị hủy bỏ (Rollback)
            $this->db->beginTransaction();

            // 2. Tạo đơn hàng tạm thời (Total = 0)
            $stmt = $this->db->prepare("INSERT INTO orders (customer_id, order_date, total) VALUES (:cid, NOW(), 0)");
            $stmt->execute(['cid' => $customerId]);
            $orderId = $this->db->lastInsertId();

            $totalOrder = 0;

            // 3. Xử lý từng sản phẩm trong giỏ hàng
            foreach ($items as $productId => $qty) {
                $qty = (int)$qty;
                if ($qty <= 0) continue; // Bỏ qua nếu số lượng không hợp lệ

                // Lấy thông tin sản phẩm mới nhất từ DB để check giá và tồn kho
                // (KHÔNG dùng giá từ form gửi lên để tránh bị sửa HTML hack giá)
                $stmtProduct = $this->db->prepare("SELECT price, stock FROM products WHERE id = :id");
                $stmtProduct->execute(['id' => $productId]);
                $product = $stmtProduct->fetch();

                // Kiểm tra tồn tại và số lượng kho
                if (!$product) {
                    throw new Exception("Sản phẩm ID $productId không tồn tại.");
                }
                if ($product['stock'] < $qty) {
                    throw new Exception("Sản phẩm ID $productId không đủ hàng (Còn: {$product['stock']}).");
                }

                $price = $product['price'];
                $lineTotal = $price * $qty;
                $totalOrder += $lineTotal;

                // Thêm vào bảng chi tiết đơn hàng (order_items)
                $stmtItem = $this->db->prepare("INSERT INTO order_items (order_id, product_id, qty, price) VALUES (:oid, :pid, :qty, :price)");
                $stmtItem->execute([
                    'oid' => $orderId,
                    'pid' => $productId,
                    'qty' => $qty,
                    'price' => $price
                ]);

                // Trừ số lượng tồn kho trong bảng products
                $stmtStock = $this->db->prepare("UPDATE products SET stock = stock - :qty WHERE id = :id");
                $stmtStock->execute(['qty' => $qty, 'id' => $productId]);
            }

            // 4. Nếu không có sản phẩm nào hợp lệ -> Hủy đơn
            if ($totalOrder == 0) {
                throw new Exception("Đơn hàng rỗng hoặc không có sản phẩm hợp lệ.");
            }

            // 5. Cập nhật lại tổng tiền chính xác cho đơn hàng
            $stmtUpdate = $this->db->prepare("UPDATE orders SET total = :total WHERE id = :id");
            $stmtUpdate->execute(['total' => $totalOrder, 'id' => $orderId]);

            // 6. Hoàn tất giao dịch (Commit)
            $this->db->commit();
            return true;

        } catch (Exception $e) {
            // Có lỗi -> Hủy toàn bộ thao tác nãy giờ
            $this->db->rollBack();
            // Ghi log lỗi để dev xem (không hiện chi tiết lỗi SQL ra view user)
            error_log("Order Error: " . $e->getMessage());
            return false;
        }
    }
}