<!DOCTYPE html>
<html>
<head><title>Cập nhật sản phẩm</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>📝 Cập nhật thông tin sản phẩm</h1>
    <a href="index.php?c=products">⬅️ Quay lại danh sách</a>
    <hr>

    <form action="index.php?c=products&a=update" method="POST" style="max-width: 500px;">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">

        <label><strong>Tên sản phẩm:</strong></label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>
        
        <label><strong>Mã SKU:</strong></label><br>
        <input type="text" name="sku" value="<?= htmlspecialchars($product['sku']) ?>" required style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>
        
        <label><strong>Giá bán:</strong></label><br>
        <input type="number" name="price" value="<?= $product['price'] ?>" required min="0" style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>
        
        <label style="color: blue;"><strong>Số lượng tồn kho (Stock):</strong></label><br>
        <input type="number" name="stock" value="<?= $product['stock'] ?>" required min="0" style="width: 100%; padding: 8px; margin-bottom: 20px; border: 2px solid blue;"><br>
        
        <button type="submit" style="padding: 10px 20px; background-color: green; color: white; border: none; cursor: pointer;">Lưu cập nhật</button>
    </form>
</body>
</html>