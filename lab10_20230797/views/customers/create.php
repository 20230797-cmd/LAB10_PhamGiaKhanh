<!DOCTYPE html>
<html>
<head><title>Thêm Khách Hàng</title></head>
<body>
    <h1>Thêm Khách Hàng Mới</h1>
    <a href="index.php?c=customers">Quay lại danh sách</a>
    <hr>
    
    <form action="index.php?c=customers&a=store" method="POST">
        <label>Họ và Tên:</label><br>
        <input type="text" name="full_name" required placeholder="Nhập tên khách..."><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" placeholder="example@email.com"><br><br>

        <label>Số điện thoại (Bắt buộc):</label><br>
        <input type="text" name="phone" required placeholder="09xxxx..."><br><br>

        <button type="submit">Lưu thông tin</button>
    </form>
</body>
</html>