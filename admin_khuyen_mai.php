<?php
session_start();
include 'ket_noi.php';

// Thiết lập múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Xử lý Xóa
if (isset($_GET['xoa_id'])) {
    $id = intval($_GET['xoa_id']);
    mysqli_query($ket_noi, "DELETE FROM khuyen_mai WHERE id = $id");
    header("Location: admin_khuyen_mai.php?msg=success");
    exit();
}

// Truy vấn danh sách (Sử dụng CURDATE() để lấy ngày hiện tại của hệ thống DB)
$sql = "SELECT km.*, sp.ten_sp 
        FROM khuyen_mai km 
        LEFT JOIN san_pham sp ON km.id_san_pham = sp.id 
        ORDER BY CASE 
            WHEN CURDATE() BETWEEN DATE(ngay_bat_dau) AND DATE(ngay_ket_thuc) THEN 1
            WHEN CURDATE() < DATE(ngay_bat_dau) THEN 2
            ELSE 3
        END ASC, ngay_bat_dau ASC";
$res = mysqli_query($ket_noi, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Khuyến mãi (Chỉ ngày)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .badge-status { padding: 0.5em 0.8em; }
        .promo-date { font-size: 0.9rem; font-weight: 500; }
        .btn-quay-lai {
    display: inline-block;
    padding: 8px 16px;
    background-color: #78b413; /* Màu xanh Farmi của bạn */
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: background 0.3s;
    margin-bottom: 15px;
    font-size: 14px;
    border: none;
}

.btn-quay-lai:hover {
    background-color: #5e8d0f;
    color: white;
    text-shadow: none;
}
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-calendar-event"></i> QUẢN LÝ KHUYẾN MÃI</h4>
        <a href="admin_khuyen_mai_them.php" class="btn btn-success">+ Thêm mới</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-3">Tên khuyến mãi</th>
                        <th>Áp dụng cho</th>
                        <th>Mức giảm</th>
                        <th>Thời gian áp dụng</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Lấy ngày hiện tại (định dạng Y-m-d để so sánh chuỗi ngày)
                    $today = date('Y-m-d');

                    while($row = mysqli_fetch_assoc($res)): 
                        // Chỉ lấy phần ngày từ dữ liệu Database (Y-m-d)
                        $ngay_bd = date('Y-m-d', strtotime($row['ngay_bat_dau']));
                        $ngay_kt = date('Y-m-d', strtotime($row['ngay_ket_thuc']));
                        
                        // Logic so sánh chỉ tính ngày
                        if ($today < $ngay_bd) {
                            $status = '<span class="badge badge-status bg-warning text-dark">Sắp diễn ra</span>';
                        } elseif ($today > $ngay_kt) {
                            $status = '<span class="badge badge-status bg-secondary">Hết hạn</span>';
                        } else {
                            $status = '<span class="badge badge-status bg-success">Đang chạy</span>';
                        }
                    ?>
                    <tr>
                        <td class="ps-3">
                            <strong><?php echo htmlspecialchars($row['ten_km']); ?></strong>
                            <div class="small text-muted"><?php echo ($row['loai_km'] == 'san_pham') ? 'Sản phẩm' : 'Đơn hàng'; ?></div>
                        </td>
                        <td><?php echo $row['ten_sp'] ?? 'Tất cả đơn hàng'; ?></td>
                        <td class="text-danger fw-bold">
                            -<?php echo number_format($row['gia_tri_giam']) . ($row['don_vi'] == 'percent' ? '%' : ' ₫'); ?>
                        </td>
                        <td class="promo-date">
                            Từ: <?php echo date("d/m/Y", strtotime($ngay_bd)); ?><br>
                            Đến: <?php echo date("d/m/Y", strtotime($ngay_kt)); ?>
                        </td>
                        <td class="text-center"><?php echo $status; ?></td>
                        <td class="text-center">
                            <a href="admin_khuyen_mai_sua.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Sửa</a>
                            <a href="?xoa_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa?')">Xóa</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <a href="admin_thong_ke.php" class="btn-quay-lai">
        <i class="fas fa-chevron-left"></i> Quay lại trang chủ
    </a>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>