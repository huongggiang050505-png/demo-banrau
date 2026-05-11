<?php
session_start();
include 'ket_noi.php';
$sql = "SELECT sp.ten_sp, SUM(ct.so_luong) as tong_ban, sp.hinh_anh 
        FROM chi_tiet_don_hang ct 
        JOIN don_hang dh ON ct.id_don_hang = dh.id 
        JOIN san_pham sp ON ct.id_san_pham = sp.id 
        WHERE dh.trang_thai = 'Hoàn thành' 
        GROUP BY sp.id";
$res = mysqli_query($ket_noi, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm đã bán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 shadow-sm rounded">
        <h4 class="fw-bold text-primary mb-4">SẢN PHẨM ĐÃ BÁN (TỪ ĐƠN HOÀN THÀNH)</h4>
        <a href="admin_thong_ke.php" class="btn btn-secondary mb-3">Quay lại</a>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Số lượng đã bán</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><img src="img/<?php echo $row['hinh_anh']; ?>" width="50"></td>
                    <td><?php echo $row['ten_sp']; ?></td>
                    <td class="fw-bold text-primary"><?php echo $row['tong_ban']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>