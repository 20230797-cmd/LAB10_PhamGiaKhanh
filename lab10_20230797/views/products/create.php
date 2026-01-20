<!DOCTYPE html>
<html>
<head><title>Thêm Sản Phẩm</title></head>
<body>
    <h1>Thêm mới sản phẩm</h1>
    <form action="index.php?c=products&a=store" method="POST">
        <label>Tên SP:</label><br>
        <input type="text" name="name" required><br>
        
        <label>Mã SKU:</label><br>
        <input type="text" name="sku" required><br>
        
        <label>Giá:</label><br>
        <input type="number" name="price" required min="0"><br>
        
        <label>Số lượng kho:</label><br>
        <input type="number" name="stock" required min="0"><br><br>
        
        <button type="submit">Lưu</button>
    </form>
</body>
</html>