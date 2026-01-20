<!DOCTYPE html>
<html>
<head><title>Lịch sử Đơn hàng</title></head>
<body>
    <h1>Lịch sử Đơn hàng</h1>
    <p>
        <a href="index.php?c=products">🏠 Trang chủ</a> | 
        <a href="index.php?c=orders&a=create">➕ Tạo Đơn Hàng Mới</a>
    </p>
    
    <table border="1" cellpadding="5" style="border-collapse: collapse; width: 100%;">
        <tr style="background-color: #f2f2f2;">
            <th>Mã Đơn (#ID)</th>
            <th>Khách hàng</th>
            <th>Ngày đặt</th>
            <th>Tổng tiền</th>
            <th>Hành động</th>
        </tr>
        <?php if (!empty($orders)): ?>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?= $o['id'] ?></td>
                <td>
                    <?= htmlspecialchars($o['full_name']) ?><br>
                    <small>(<?= htmlspecialchars($o['email'] ?? 'No email') ?>)</small>
                </td>
                <td><?= $o['order_date'] ?></td>
                <td><strong style="color: red;"><?= number_format($o['total']) ?> VND</strong></td>
                <td>
                    <a href="index.php?c=orders&a=show&id=<?= $o['id'] ?>">🔍 Xem chi tiết</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" align="center">Chưa có đơn hàng nào.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>