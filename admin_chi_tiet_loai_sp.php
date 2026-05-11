<?php
session_start();
include 'ket_noi.php';

// Lấy thêm cột so_luong để kiểm tra trạng thái
$sql = "SELECT ten_sp, gia, so_luong FROM san_pham"; 
$res = mysqli_query($ket_noi, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 shadow-sm rounded">
        <h4 class="fw-bold text-warning mb-4"><i class="bi bi-box-seam"></i> DANH SÁCH TẤT CẢ SẢN PHẨM</h4>
        
        <div class="d-flex justify-content-between mb-3">
            <a href="admin_thong_ke.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Quay lại
            </a>
        </div>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tên sản phẩm</th>
                    <th class="text-end">Giá bán</th>
                    <th class="text-center">Số lượng kho</th>
                    <th class="text-center">Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td class="fw-bold"><?php echo $row['ten_sp']; ?></td>
                    <td class="text-end text-danger"><?php echo number_format($row['gia']); ?> ₫</td>
                    <td class="text-center"><?php echo $row['so_luong']; ?></td>
                    <td class="text-center">
                        <?php if($row['so_luong'] > 0): ?>
                            <span class="badge bg-success">Đang bán</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Đã hết hàng</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>