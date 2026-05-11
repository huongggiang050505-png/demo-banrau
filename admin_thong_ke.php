<?php

session_start();

error_reporting(E_ALL);

ini_set('display_errors', 1);

include 'ket_noi.php';



// 1. Kiểm tra quyền Admin

if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] !== 'admin') {

    die("Lỗi: Bạn chưa đăng nhập quyền Admin. <a href='dang_nhap.php'>Đăng nhập tại đây</a>");

}



// 2. Lấy dữ liệu thống kê từ Database

// Doanh thu

$sql_doanh_thu = "SELECT SUM(tong_tien) as tong FROM don_hang WHERE trang_thai = 'Hoàn thành'";

$res_doanh_thu = mysqli_query($ket_noi, $sql_doanh_thu);

$row_doanh_thu = mysqli_fetch_assoc($res_doanh_thu);

$tong_doanh_thu = $row_doanh_thu['tong'] ?? 0;



// Sản phẩm đã bán

$sql_da_ban = "SELECT SUM(ct.so_luong) as total_sp 

               FROM chi_tiet_don_hang ct 

               JOIN don_hang dh ON ct.id_don_hang = dh.id 

               WHERE dh.trang_thai = 'Hoàn thành'";

$res_da_ban = mysqli_query($ket_noi, $sql_da_ban);

$row_da_ban = mysqli_fetch_assoc($res_da_ban);

$tong_sp_da_ban = $row_da_ban['total_sp'] ?? 0;



// Đơn hàng

$sql_don_hang = "SELECT COUNT(id) as so_luong FROM don_hang";

$res_don_hang = mysqli_query($ket_noi, $sql_don_hang);

$row_don_hang = mysqli_fetch_assoc($res_don_hang);

$tong_don_hang = $row_don_hang['so_luong'] ?? 0;



// Sản phẩm kho

$sql_sp = "SELECT COUNT(id) as so_luong FROM san_pham";

$res_sp = mysqli_query($ket_noi, $sql_sp);

$row_sp = mysqli_fetch_assoc($res_sp);

$tong_san_pham = $row_sp['so_luong'] ?? 0;



// 5 Đơn mới

$sql_moi = "SELECT * FROM don_hang ORDER BY ngay_dat DESC LIMIT 5";

$res_moi = mysqli_query($ket_noi, $sql_moi);

?>



<!DOCTYPE html>

<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Thống kê hệ thống - Farmi Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>

        .card-stat { border: none; border-radius: 15px; transition: 0.3s; position: relative; overflow: hidden; }

        .card-stat:hover { transform: translateY(-5px); }

        .bg-gradient-green { background: linear-gradient(45deg, #78b413, #a2d149); color: white; }

        .bg-gradient-blue { background: linear-gradient(45deg, #2193b0, #6dd5ed); color: white; }

        .bg-gradient-orange { background: linear-gradient(45deg, #f12711, #f5af19); color: white; }

        .bg-gradient-purple { background: linear-gradient(45deg, #6f42c1, #a18cd1); color: white; }

        .card-stat i { position: absolute; right: 10px; bottom: 10px; font-size: 3rem; opacity: 0.3; }

        .btn-purple { background-color: #6f42c1; border-color: #6f42c1; color: white; }

        .btn-purple:hover { background-color: #5a32a3; color: white; }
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
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold text-dark"><i class="bi bi-speedometer2"></i> BẢNG ĐIỀU KHIỂN</h2>
        
        <div class="btn-group shadow-sm">
            <a href="index.php" class="btn btn-success" style="background-color: #78b413; border-color: #78b413;">
                <i class="bi bi-house-door"></i> Trang chủ
            </a>
            <a href="admin_gioi_thieu.php" class="btn btn-purple">Giới thiệu</a>
            <a href="admin_danh_muc.php" class="btn btn-purple">Danh mục</a>
            <a href="admin_san_pham.php" class="btn btn-success">Sản phẩm</a>
            <a href="admin_khuyen_mai.php" class="btn btn-danger text-white">
                <i class="bi bi-gift"></i> Khuyến mãi
            </a>
            <a href="quan_ly_nha_cung_cap.php" class="btn btn-purple">Nhà cung cấp</a>
            <a href="admin_don_hang.php" class="btn btn-primary">Đơn hàng</a>
            <a href="admin_tai_khoan.php" class="btn btn-warning text-dark fw-bold">Tài khoản</a>
        </div>
    </div>



    <div class="row g-4 mb-5">
    <div class="col-md-3">
        <a href="admin_chi_tiet_doanh_thu.php" class="text-decoration-none h-100">
            <div class="card card-stat bg-gradient-green shadow p-4 h-100">
                <h5>Tổng doanh thu</h5>
                <h3 class="fw-bold mb-0"><?php echo number_format($tong_doanh_thu); ?> ₫</h3>
                <i class="bi bi-cash-stack"></i>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="admin_chi_tiet_sp_da_ban.php" class="text-decoration-none h-100">
            <div class="card card-stat bg-gradient-purple shadow p-4 h-100">
                <h5>Sản phẩm đã bán</h5>
                <h3 class="fw-bold mb-0"><?php echo number_format($tong_sp_da_ban); ?></h3>
                <i class="bi bi-bag-check"></i>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="admin_chi_tiet_don_hang_all.php" class="text-decoration-none h-100">
            <div class="card card-stat bg-gradient-blue shadow p-4 h-100">
                <h5>Số đơn hàng</h5>
                <h3 class="fw-bold mb-0"><?php echo $tong_don_hang; ?></h3>
                <i class="bi bi-cart-check"></i>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="admin_chi_tiet_loai_sp.php" class="text-decoration-none h-100">
            <div class="card card-stat bg-gradient-orange shadow p-4 h-100">
                <h5>Loại sản phẩm</h5>
                <h3 class="fw-bold mb-0"><?php echo $tong_san_pham; ?></h3>
                <i class="bi bi-box-seam"></i>
            </div>
        </a>
    </div>
</div>



    <div class="card border-0 shadow-sm p-4">

        <h5 class="fw-bold mb-4">Đơn hàng mới nhận</h5>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>Mã đơn</th>

                        <th>Khách hàng</th>

                        <th>Tổng tiền</th>

                        <th>Trạng thái</th>

                        <th>Ngày đặt</th>

                    </tr>

                </thead>

                <tbody>

                    <?php while($don = mysqli_fetch_assoc($res_moi)): ?>

                    <tr>

                        <td>#<?php echo $don['id']; ?></td>

                        <td><strong><?php echo htmlspecialchars($don['ho_ten']); ?></strong></td>

                        <td class="text-danger fw-bold"><?php echo number_format($don['tong_tien']); ?> ₫</td>

                        <td>

                            <?php 

                                $badge_class = "bg-secondary";

                                if($don['trang_thai'] == 'Hoàn thành') $badge_class = "bg-success";

                                elseif($don['trang_thai'] == 'Đang giao') $badge_class = "bg-info";

                                elseif($don['trang_thai'] == 'Hủy') $badge_class = "bg-danger";

                            ?>

                            <span class="badge <?php echo $badge_class; ?>"><?php echo $don['trang_thai']; ?></span>

                        </td>

                        <td><?php echo date("d/m/Y", strtotime($don['ngay_dat'])); ?></td>

                    </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>