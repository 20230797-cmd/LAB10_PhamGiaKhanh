<?php
class Router {
    public function run() {
        // 1. Lấy tên Controller từ URL (ví dụ ?c=products)
        // Nếu không có ?c, mặc định vào 'ProductsController' (Số nhiều)
        $c = isset($_GET['c']) ? $_GET['c'] : 'products';
        $controllerName = ucfirst($c) . 'Controller'; // Viết hoa chữ đầu -> ProductsController

        // 2. Lấy tên Action (ví dụ &a=create)
        $action = isset($_GET['a']) ? $_GET['a'] : 'index';

        // 3. Đường dẫn tới file
        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';

        // 4. Kiểm tra và gọi file
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                if (method_exists($controller, $action)) {
                    $controller->$action();
                } else {
                    die("Lỗi: Method '$action' không tồn tại trong $controllerName.");
                }
            } else {
                die("Lỗi: Class $controllerName không tìm thấy trong file.");
            }
        } else {
            // Đây là chỗ hiện lỗi 404 bạn đang gặp
            die("Lỗi 404: Không tìm thấy Controller ($controllerName). Hãy kiểm tra xem file '$controllerFile' có tồn tại không?");
        }
    }
}