<!DOCTYPE html>
<html>
<head>
    <title>Tạo Đơn Hàng</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .btn-add { text-decoration: none; color: blue; font-weight: bold; font-size: 0.9em; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>🛒 Tạo Đơn Hàng Mới</h1>
    <p>
        <a href="index.php?c=products">⬅️ Quay lại trang chủ</a> | 
        <a href="index.php?c=orders">📋 Xem lịch sử đơn hàng</a>
    </p>
    <hr>

    <form action="index.php?c=orders&a=store" method="POST">
        <h3>1. Chọn Khách hàng</h3>
        <p>
            Nếu chưa có tên, hãy: 
            <a href="index.php?c=customers&a=create" target="_blank" class="btn-add">➕ Thêm khách hàng mới tại đây</a> 
            (sau đó tải lại trang này)
        </p>
        
        <select name="customer_id" required style="padding: 5px; font-size: 1em;">
            <option value="">-- Chọn khách hàng --</option>
            <?php foreach ($customers as $c): ?>
                <option value="<?= $c['id'] ?>">
                    <?= htmlspecialchars($c['full_name']) ?> (SĐT: <?= $c['phone'] ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <h3>2. Chọn Sản phẩm & Nhập số lượng</h3>
        <p><em>Lưu ý: Không thể mua quá số lượng tồn kho.</em></p>
        
        <table border="1" cellpadding="8" style="border-collapse: collapse; width: 100%;">
            <tr style="background-color: #f2f2f2;">
                <th>Sản phẩm</th>
                <th>Giá bán</th>
                <th>Tồn kho</th>
                <th>Nhập số lượng mua</th>
            </tr>
            <?php foreach ($products as $p): ?>
            <tr>
                <td>
                    <strong><?= htmlspecialchars($p['name']) ?></strong><br>
                    <small>SKU: <?= htmlspecialchars($p['sku']) ?></small>
                </td>
                <td><?= number_format($p['price']) ?> VND</td>
                
                <td style="<?= $p['stock'] == 0 ? 'color:red; font-weight:bold;' : '' ?>">
                    <?= $p['stock'] ?>
                </td>
                
                <td>
                    <?php if ($p['stock'] > 0): ?>
                        <input type="number" 
                               name="products[<?= $p['id'] ?>]" 
                               min="0" 
                               max="<?= $p['stock'] ?>" 
                               placeholder="0"
                               style="width: 80px;">
                    <?php else: ?>
                        <span class="error">Hết hàng</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <br>
        <button type="submit" style="padding: 10px 20px; font-size: 1.1em; cursor: pointer; background-color: #4CAF50; color: white; border: none;">
            ✅ Hoàn tất đơn hàng
        </button>
    </form>
</body>
</html>