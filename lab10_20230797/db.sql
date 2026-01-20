-- DATABASE: lab10_sales
CREATE DATABASE IF NOT EXISTS lab10_sales CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab10_sales;

-- 1. Bảng Khách hàng
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(120),
    phone VARCHAR(20)
);

-- 2. Bảng Sản phẩm
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    sku VARCHAR(50) UNIQUE,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Bảng Đơn hàng
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE NOT NULL,
    total DECIMAL(12,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (customer_id) REFERENCES customers(id)
);

-- 4. Bảng Chi tiết đơn hàng
CREATE TABLE IF NOT EXISTS order_items (
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    qty INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    PRIMARY KEY(order_id, product_id),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Dữ liệu mẫu
INSERT INTO products (name, sku, price, stock) VALUES 
('Laptop Dell Inspiron', 'DELL01', 15000000, 10),
('Chuột Logitech Silent', 'LOGI02', 500000, 50),
('Bàn phím cơ Keychron', 'KEY03', 2500000, 20);

INSERT INTO customers (full_name, email, phone) VALUES 
('Phạm Gia Khánh', 'khanh@example.com', '0987654321'),
('Nguyễn Văn A', 'vana@test.com', '0123456789');