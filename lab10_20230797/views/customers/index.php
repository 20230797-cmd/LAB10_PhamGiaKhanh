<!DOCTYPE html>
<html>
<head><title>Quản lý Khách Hàng</title></head>
<body>
    <h1>Danh sách Khách Hàng</h1>
    <p>
        <a href="index.php?c=products">🏠 Trang chủ (Sản phẩm)</a> | 
        <a href="index.php?c=customers&a=create">➕ Thêm Khách Hàng Mới</a>
    </p>

    <table border="1" cellpadding="5" style="border-collapse: collapse; width: 100%;">
        <tr style="background-color: #f2f2f2;">
            <th>ID</th>
            <th>Họ và Tên</th>
            <th>Email</th>
            <th>Số điện thoại</th>
        </tr>
        <?php if (!empty($customers)): ?>
            <?php foreach ($customers as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['full_name']) ?></td>
                <td><?= htmlspecialchars($c['email']) ?></td>
                <td><?= htmlspecialchars($c['phone']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Chưa có khách hàng nào.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>