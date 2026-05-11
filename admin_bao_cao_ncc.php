<?php
session_start();
include 'ket_noi.php';

// 1. Bảo mật: Chỉ admin mới được vào
if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 2. Truy vấn thống kê doanh thu theo từng NCC
// Lấy: Tên NCC, Tổng số lượng đã bán, Tổng doanh thu
$sql = "SELECT 
            ncc.ten_ncc, 
            ncc.so_dien_thoai,
            COUNT(DISTINCT sp.id) as so_mat_hang,
            IFNULL(SUM(ct.so_luong), 0) as tong_sl_ban,
            IFNULL(SUM(ct.so_luong * ct.gia), 0) as tong_doanh_thu
        FROM nha_cung_cap ncc
        LEFT JOIN san_pham sp ON ncc.id = sp.id_ncc
        LEFT JOIN chi_tiet_don_hang ct ON sp.id = ct.id_san_pham
        GROUP BY ncc.id
        ORDER BY tong_doanh_thu DESC";

$res = mysqli_query($ket_noi, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo cáo Nhà cung cấp - Farmi Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --farmi-green: #78b413; }
        .bg-farmi { background-color: var(--farmi-green) !important; }
        .text-farmi { color: var(--farmi-green) !important; }
        .card-stat { border-left: 5px solid var(--farmi-green); }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-farmi mb-0">
            <i class="bi bi-graph-up-arrow"></i> HIỆU QUẢ KINH DOANH THEO NCC
        </h3>
        <a href="quan_ly_nha_cung_cap.php" class="btn btn-outline-secondary shadow-sm">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-farmi text-white">
                                <tr>
                                    <th class="ps-4 py-3">Nhà cung cấp</th>
                                    <th>Số mặt hàng</th>
                                    <th class="text-center">Số lượng đã bán</th>
                                    <th class="text-end">Doanh thu mang lại</th>
                                    <th class="text-center pe-4">Hiệu suất</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $tong_cong_doanh_thu = 0;
                                while($row = mysqli_fetch_assoc($res)): 
                                    $tong_cong_doanh_thu += $row['tong_doanh_thu'];
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?php echo $row['ten_ncc']; ?></div>
                                        <small class="text-muted"><?php echo $row['so_dien_thoai']; ?></small>
                                    </td>
                                    <td><span class="badge bg-light text-dark border"><?php echo $row['so_mat_hang']; ?> loại rau</span></td>
                                    <td class="text-center fw-bold"><?php echo number_format($row['tong_sl_ban']); ?></td>
                                    <td class="text-end text-danger fw-bold">
                                        <?php echo number_format($row['tong_doanh_thu'], 0, ',', '.'); ?>đ
                                    </td>
                                    <td class="text-center pe-4">
                                        <?php if($row['tong_sl_ban'] > 50): ?>
                                            <span class="badge bg-success">Bán chạy</span>
                                        <?php elseif($row['tong_sl_ban'] > 0): ?>
                                            <span class="badge bg-warning text-dark">Ổn định</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Chưa có đơn</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold py-3">TỔNG DOANH THU TOÀN HỆ THỐNG:</td>
                                    <td class="text-end text-danger fw-bold py-3 fs-5">
                                        <?php echo number_format($tong_cong_doanh_thu, 0, ',', '.'); ?>đ
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>