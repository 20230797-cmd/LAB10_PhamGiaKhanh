<!DOCTYPE html>
<html>
<head><title>Chi tiết Đơn hàng</title></head>
<body>
    <h1>Chi tiết Đơn hàng</h1>
    <a href="index.php?c=orders">⬅️ Quay lại danh sách đơn hàng</a>
    <hr>
    
    <h3>Danh sách sản phẩm đã mua:</h3>
    <table border="1" cellpadding="5" style="border-collapse: collapse; width: 80%;">
        <tr style="background-color: #e0e0e0;">
            <th>Tên Sản phẩm</th>
            <th>Mã SKU</th>
            <th>Giá lúc mua</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
        </tr>
        <?php 
        $grandTotal = 0;
        foreach ($orderDetails as $item): 
            $lineTotal = $item['price'] * $item['qty'];
            $grandTotal += $lineTotal;
        ?>
        <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= htmlspecialchars($item['sku']) ?></td>
            <td><?= number_format($item['price']) ?></td>
            <td align="center"><?= $item['qty'] ?></td>
            <td align="right"><?= number_format($lineTotal) ?> VND</td>
        </tr>
        <?php endforeach; ?>
        
        <tr>
            <td colspan="4" align="right"><strong>TỔNG CỘNG:</strong></td>
            <td align="right"><strong style="color: red; font-size: 1.2em;"><?= number_format($grandTotal) ?> VND</strong></td>
        </tr>
    </table>
</body>
</html>