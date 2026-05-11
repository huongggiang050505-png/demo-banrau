<?php
session_start();
include 'ket_noi.php';

// 1. Bảo mật: Chỉ admin mới được vào
if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 2. Lấy danh sách đơn hàng mới nhất
$sql = "SELECT * FROM don_hang ORDER BY ngay_dat DESC";
$res = mysqli_query($ket_noi, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách đơn hàng - Farmi Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .table thead { background-color: #212529; color: white; }
        .card { border-radius: 15px; overflow: hidden; border: none; }
        /* Badge tùy chỉnh để giao diện mềm mại hơn */
        .badge-status { padding: 0.5em 1em; border-radius: 50px; font-weight: 600; font-size: 0.85rem; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-success fw-bold m-0"><i class="bi bi-receipt-cutoff"></i> DANH SÁCH ĐƠN HÀNG</h2>
            <p class="text-muted m-0 small">Xem thông tin và trạng thái xử lý đơn hàng</p>
        </div>
        <a href="admin_thong_ke.php" class="btn btn-outline-dark shadow-sm"><i class="bi bi-house"></i> Quay lại</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th> <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td class="ps-3 fw-bold">#<?php echo $row['id']; ?></td>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($row['ho_ten']); ?></div>
                            <small class="text-muted"><?php echo $row['so_dien_thoai']; ?></small>
                        </td>
                        <td><?php echo date("d/m/Y H:i", strtotime($row['ngay_dat'])); ?></td>
                        <td class="fw-bold text-danger"><?php echo number_format($row['tong_tien']); ?>₫</td>
                        <td>
                            <?php 
                                // Phân loại màu sắc theo trạng thái
                                switch($row['trang_thai']) {
                                    case 'Chờ duyệt':
                                        echo '<span class="badge bg-warning text-dark badge-status"><i class="bi bi-clock"></i> Chờ duyệt</span>';
                                        break;
                                    case 'Đang giao':
                                        echo '<span class="badge bg-info text-white badge-status"><i class="bi bi-truck"></i> Đang giao</span>';
                                        break;
                                    case 'Đã hoàn thành':
                                    case 'Hoàn thành':
                                        echo '<span class="badge bg-success badge-status"><i class="bi bi-check-circle"></i> Hoàn thành</span>';
                                        break;
                                    case 'Đã hủy':
                                    case 'Hủy đơn':
                                        echo '<span class="badge bg-danger badge-status"><i class="bi bi-x-circle"></i> Đã hủy</span>';
                                        break;
                                    default:
                                        echo '<span class="badge bg-secondary badge-status">'.$row['trang_thai'].'</span>';
                                }
                            ?>
                        </td>
                        <td class="text-center">
                            <a href="admin_chi_tiet_don_hang.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                                <i class="bi bi-eye"></i> Xem chi tiết
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>