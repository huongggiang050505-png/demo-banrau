<?php
// 1. Bật hiển thị lỗi để kiểm tra
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'ket_noi.php';

// 2. Kiểm tra đăng nhập
if (!isset($_SESSION['id_nguoi_dung'])) {
    die("Bạn cần đăng nhập để xem trang này. <a href='dang_nhap.php'>Đăng nhập ngay</a>");
}

// 3. Lấy và kiểm tra ID đơn hàng
$id_don_hang = isset($_GET['id']) ? intval($_GET['id']) : 0;
$id_user = intval($_SESSION['id_nguoi_dung']);

if ($id_don_hang <= 0) {
    header("Location: lich_su_don_hang.php");
    exit();
}

// 4. Truy vấn thông tin đơn hàng
$sql_don_hang = "SELECT * FROM don_hang WHERE id = $id_don_hang AND user_id = $id_user";
$res_don_hang = mysqli_query($ket_noi, $sql_don_hang);
$don_hang = mysqli_fetch_assoc($res_don_hang);

if (!$don_hang) {
    die("<div style='text-align:center; padding:50px;'><h3>Đơn hàng không tồn tại.</h3><a href='lich_su_don_hang.php'>Quay lại</a></div>");
}

$trang_thai_raw = trim($don_hang['trang_thai']);

// 5. Truy vấn danh sách sản phẩm
$sql_chi_tiet = "SELECT ct.*, sp.ten_sp, sp.hinh_anh, sp.gia as gia_niem_yet
                 FROM chi_tiet_don_hang ct
                 JOIN san_pham sp ON ct.id_san_pham = sp.id
                 WHERE ct.id_don_hang = $id_don_hang";
$res_chi_tiet = mysqli_query($ket_noi, $sql_chi_tiet);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng #<?php echo $id_don_hang; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .badge-status { font-size: 0.85rem; padding: 0.6em 1.2em; border-radius: 50px; font-weight: 600; }
        .card { border-radius: 12px; border: none; }
        .order-header { background: white; padding: 20px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .text-success-custom { color: #78b413; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="order-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="fw-bold text-success-custom mb-1"><i class="bi bi-bag-check-fill me-2"></i>ĐƠN HÀNG #<?php echo $id_don_hang; ?></h3>
            <p class="text-muted small mb-0">Đặt lúc: <?php echo date('H:i - d/m/Y', strtotime($don_hang['ngay_dat'])); ?></p>
        </div>
        <div class="d-flex gap-2">
            <?php if ($trang_thai_raw === 'Chờ duyệt'): ?>
                <a href="sua_don_hang_user.php?id=<?php echo $id_don_hang; ?>" class="btn btn-warning btn-sm px-3">Sửa đơn</a>
                <a href="xuly_huy_don_user.php?id=<?php echo $id_don_hang; ?>" class="btn btn-outline-danger btn-sm px-3" onclick="return confirm('Hủy đơn hàng này?')">Hủy đơn</a>
            <?php endif; ?>
            <button onclick="window.print()" class="btn btn-dark btn-sm px-3">In đơn</button>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm p-4 mb-4">
                <h6 class="text-uppercase fw-bold text-muted small mb-3 border-bottom pb-2">Thông tin nhận hàng</h6>
                <p class="mb-1"><strong><?php echo htmlspecialchars($don_hang['ho_ten']); ?></strong></p>
                <p class="mb-1 small text-muted"><?php echo htmlspecialchars($don_hang['so_dien_thoai']); ?></p>
                <p class="mb-3 small text-muted"><?php echo htmlspecialchars($don_hang['dia_chi']); ?></p>
                
                <div class="pt-3 border-top">
                    <?php 
                    $status_map = [
                        'Chờ duyệt'  => ['text' => 'Đang chờ duyệt', 'class' => 'bg-warning text-dark'],
                        'Đang giao'  => ['text' => 'Đang giao hàng', 'class' => 'bg-info text-white'],
                        'Hoàn thành' => ['text' => 'Đã giao thành công', 'class' => 'bg-success text-white'],
                        'Hủy'        => ['text' => 'Đơn hàng đã hủy', 'class' => 'bg-danger text-white']
                    ];
                    $st = $status_map[$trang_thai_raw] ?? ['text' => $trang_thai_raw, 'class' => 'bg-secondary text-white'];
                    ?>
                    <span class="badge badge-status <?php echo $st['class']; ?> w-100 py-2"><?php echo $st['text']; ?></span>
                </div>
            </div>
            <a href="lich_su_don_hang.php" class="btn btn-outline-secondary w-100">Quay lại danh sách</a>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Sản phẩm</th>
                                <th class="text-center">SL</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-end pe-4">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $tong_tien_hang = 0;
                            while ($item = mysqli_fetch_assoc($res_chi_tiet)): 
                                $gia_ban = $item['gia'];
                                $thanh_tien = $gia_ban * $item['so_luong'];
                                $tong_tien_hang += $thanh_tien;
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="img/<?php echo $item['hinh_anh']; ?>" width="50" height="50" class="me-3 rounded shadow-sm">
                                        <span class="fw-bold small"><?php echo htmlspecialchars($item['ten_sp']); ?></span>
                                    </div>
                                </td>
                                <td class="text-center"><?php echo $item['so_luong']; ?></td>
                                <td class="text-end"><?php echo number_format($gia_ban, 0, ',', '.'); ?>đ</td>
                                <td class="text-end fw-bold text-danger pe-4"><?php echo number_format($thanh_tien, 0, ',', '.'); ?>đ</td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot class="table-light border-top">
    <?php 
    $tong_gia_niem_yet = 0; // Tổng tiền nếu không giảm giá
    $tong_thanh_toan = $don_hang['tong_tien']; // Số tiền thực tế trong DB
    
    // Quay lại đầu danh sách sản phẩm để tính tổng giá niêm yết
    mysqli_data_seek($res_chi_tiet, 0);
    while ($r = mysqli_fetch_assoc($res_chi_tiet)) {
        // Cộng dồn giá gốc của sản phẩm từ bảng san_pham
        $tong_gia_niem_yet += $r['gia_niem_yet'] * $r['so_luong'];
    }

    $tong_chiet_khau = $tong_gia_niem_yet - $tong_thanh_toan;
    ?>
    
    <tr>
        <td colspan="3" class="text-end py-1 text-muted">Tổng giá trị sản phẩm:</td>
        <td class="text-end pe-4 py-1">
            <?php echo number_format($tong_gia_niem_yet, 0, ',', '.'); ?>đ
        </td>
    </tr>

    <?php if ($tong_chiet_khau > 0): ?>
    <tr>
        <td colspan="3" class="text-end text-danger py-1">Chiết khấu / Giảm giá:</td>
        <td class="text-end text-danger pe-4 py-1">
            -<?php echo number_format($tong_chiet_khau, 0, ',', '.'); ?>đ
        </td>
    </tr>
    <?php endif; ?>

    <tr class="border-top">
        <td colspan="3" class="text-end fw-bold py-3">TỔNG THANH TOÁN:</td>
        <td class="text-end text-danger fw-bold h4 pe-4 py-3">
            <?php echo number_format($tong_thanh_toan, 0, ',', '.'); ?>đ
        </td>
    </tr>
</tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>