<!DOCTYPE html>
<html>
<head>
    <title>Quản lý Sản phẩm</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn-edit { text-decoration: none; color: white; background-color: blue; padding: 5px 10px; border-radius: 4px; }
        .btn-del { color: white; background-color: red; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>📦 Danh sách sản phẩm</h1>
    <p>
        <a href="index.php?c=products&a=create">➕ Thêm sản phẩm mới</a> | 
        <a href="index.php?c=orders&a=create">🛒 Tạo Đơn Hàng (Bán lẻ)</a>
    </p>

    <form method="GET" action="index.php">
        <input type="hidden" name="c" value="products">
        <input type="text" name="search" placeholder="Tìm tên hoặc SKU..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        <button type="submit">Tìm kiếm</button>
    </form>
    <br>

    <table>
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Mã SKU</th>
            <th>Giá bán</th>
            <th>Tồn kho</th>
            <th>Hành động</th>
        </tr>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['sku']) ?></td>
            <td><?= number_format($p['price']) ?> VND</td>
            
            <td style="<?= $p['stock'] == 0 ? 'color:red; font-weight:bold;' : '' ?>">
                <?= $p['stock'] ?>
            </td>
            
            <td>
                <a href="index.php?c=products&a=edit&id=<?= $p['id'] ?>" class="btn-edit">✏️ Sửa</a>
                
                <form action="index.php?c=products&a=delete" method="POST" style="display:inline;" onsubmit="return confirm('Bạn chắc chắn muốn xóa?');">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <button type="submit" class="btn-del">Xóa</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>