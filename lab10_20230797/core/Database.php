<?php
class Database {
    private $pdo;

    public function __construct() {
        $config = require __DIR__ . '/../app/config/db.php';
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";

        try {
            $this->pdo = new PDO($dsn, $config['username'], $config['password']);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Yêu cầu: Không hiện lỗi SQL ra màn hình cho người dùng
            error_log($e->getMessage()); // Ghi vào file log của server
            die("Lỗi hệ thống (Database Error). Vui lòng quay lại sau.");
        }
    }

    public function getPDO() {
        return $this->pdo;
    }
}