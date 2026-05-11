<?php
session_start();
include 'ket_noi.php';
$sql = "SELECT * FROM don_hang WHERE trang_thai = 'Hoàn thành' ORDER BY ngay_dat DESC";
$res = mysqli_query($ket_noi, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết doanh thu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 shadow-sm rounded">
        <h4 class="fw-bold text-success mb-4">DANH SÁCH ĐƠN HÀNG HOÀN THÀNH (DOANH THU)</h4>
        <a href="admin_thong_ke.php" class="btn btn-secondary mb-3">Quay lại</a>
        <table class="table table-bordered">
            <thead class="table-success">
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Tổng tiền</th>
                    <th>Ngày hoàn thành</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo $row['ho_ten']; ?></td>
                    <td class="text-danger fw-bold"><?php echo number_format($row['tong_tien']); ?> ₫</td>
                    <td><?php echo date("d/m/Y", strtotime($row['ngay_dat'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>