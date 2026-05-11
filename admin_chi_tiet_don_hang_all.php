<?php
session_start();
include 'ket_noi.php';
$sql = "SELECT id, tong_tien, trang_thai FROM don_hang ORDER BY id DESC";
$res = mysqli_query($ket_noi, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tất cả đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 shadow-sm rounded">
        <h4 class="fw-bold text-info mb-4">DANH SÁCH TẤT CẢ ĐƠN HÀNG</h4>
        <a href="admin_thong_ke.php" class="btn btn-secondary mb-3">Quay lại</a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td class="fw-bold"><?php echo number_format($row['tong_tien']); ?> ₫</td>
                    <td><span class="badge bg-secondary"><?php echo $row['trang_thai']; ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>