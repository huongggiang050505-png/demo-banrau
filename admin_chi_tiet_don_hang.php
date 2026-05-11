<?php
session_start();
include 'ket_noi.php';

// 1. Bảo mật: Chỉ Admin mới được truy cập
if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$id_don_hang = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_don_hang <= 0) {
    header("Location: admin_don_hang.php");
    exit();
}

// 3. LẤY THÔNG TIN ĐƠN HÀNG TRƯỚC
$sql_don_hang = "SELECT * FROM don_hang WHERE id = $id_don_hang";
$res_don_hang = mysqli_query($ket_noi, $sql_don_hang);
$don_hang = mysqli_fetch_assoc($res_don_hang);

if (!$don_hang) {
    header("Location: admin_don_hang.php");
    exit();
}

$status = trim($don_hang['trang_thai']); 

// 2. XỬ LÝ CẬP NHẬT TRẠNG THÁI & QUẢN LÝ KHO
if (isset($_POST['update_status_detail'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = mysqli_real_escape_string($ket_noi, $_POST['status_value']);
    
    // CHẶN LOGIC: Nếu đang Hoàn thành HOẶC đã Hủy thì không cho sửa bất cứ thứ gì
    if ($status == 'Hoàn thành' || $status == 'Hủy đơn' || $status == 'Đã hủy') {
        $_SESSION['msg'] = "danger|Đơn hàng đã đóng (Hoàn thành/Hủy), không thể thay đổi trạng thái!";
        header("Location: admin_chi_tiet_don_hang.php?id=$id_don_hang");
        exit();
    }

    // Bắt đầu Transaction
    mysqli_begin_transaction($ket_noi);
    try {
        $sql_update = "UPDATE don_hang SET trang_thai = '$new_status' WHERE id = $order_id";
        mysqli_query($ket_noi, $sql_update);

        // LOGIC TRỪ KHO: Chờ duyệt -> Đang giao
        if ($status == 'Chờ duyệt' && $new_status == 'Đang giao') {
            $sql_items = "SELECT id_san_pham, so_luong FROM chi_tiet_don_hang WHERE id_don_hang = $order_id";
            $res_items = mysqli_query($ket_noi, $sql_items);
            while ($item = mysqli_fetch_assoc($res_items)) {
                $id_sp = $item['id_san_pham'];
                $sl_mua = $item['so_luong'];
                mysqli_query($ket_noi, "UPDATE san_pham SET so_luong = so_luong - $sl_mua WHERE id = $id_sp");
            }
        }

        // LOGIC HOÀN KHO: Đang giao -> Hủy
        if ($status == 'Đang giao' && $new_status == 'Hủy đơn') {
            $sql_items = "SELECT id_san_pham, so_luong FROM chi_tiet_don_hang WHERE id_don_hang = $order_id";
            $res_items = mysqli_query($ket_noi, $sql_items);
            while ($item = mysqli_fetch_assoc($res_items)) {
                $id_sp = $item['id_san_pham'];
                $sl_mua = $item['so_luong'];
                mysqli_query($ket_noi, "UPDATE san_pham SET so_luong = so_luong + $sl_mua WHERE id = $id_sp");
            }
        }

        mysqli_commit($ket_noi);
        $_SESSION['msg'] = "success|Cập nhật thành công!";
    } catch (Exception $e) {
        mysqli_rollback($ket_noi);
        $_SESSION['msg'] = "danger|Lỗi: " . $e->getMessage();
    }
    header("Location: admin_chi_tiet_don_hang.php?id=$id_don_hang");
    exit();
}

// Lấy chi tiết mặt hàng
$sql_chi_tiet = "SELECT ct.*, sp.ten_sp, sp.hinh_anh FROM chi_tiet_don_hang ct 
                 JOIN san_pham sp ON ct.id_san_pham = sp.id WHERE ct.id_don_hang = $id_don_hang";
$res_chi_tiet = mysqli_query($ket_noi, $sql_chi_tiet);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng #<?php echo $id_don_hang; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --primary-green: #78b413; }
        body { background-color: #f4f7f6; }
        .card-header-custom { background-color: var(--primary-green); color: white; font-weight: bold; }
        .status-text { color: #d63384; font-size: 1.2rem; font-weight: bold; }
        .status-completed { color: #198754 !important; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between mb-4">
        <a href="admin_don_hang.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Quay lại</a>
        <button onclick="window.print()" class="btn btn-dark"><i class="bi bi-printer"></i> In hóa đơn</button>
    </div>

    <?php if (isset($_SESSION['msg'])): ?>
        <?php list($type, $text) = explode('|', $_SESSION['msg']); ?>
        <div class="alert alert-<?php echo $type; ?> alert-dismissible fade show shadow-sm">
            <?php echo $text; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php unset($_SESSION['msg']); endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header card-header-custom">TRẠNG THÁI ĐƠN HÀNG</div>
                <div class="card-body">
    <div class="text-center mb-3">
        <small class="text-muted d-block">TRẠNG THÁI HIỆN TẠI:</small>
        <span class="status-text <?php 
            if ($status == 'Hoàn thành') echo 'status-completed'; 
            if ($status == 'Hủy đơn' || $status == 'Đã hủy') echo 'text-secondary'; 
        ?>">
            <?php echo mb_strtoupper($status, 'UTF-8'); ?>
        </span>
    </div>

    <form action="" method="POST" class="border-top pt-3">
        <input type="hidden" name="order_id" value="<?php echo $id_don_hang; ?>">
        <div class="mb-3">
            <label class="form-label small fw-bold">Cập nhật trạng thái mới:</label>
            
            <?php if ($status == 'Hoàn thành' || $status == 'Hủy đơn' || $status == 'Đã hủy'): ?>
                <div class="alert alert-light border text-center small">
                    <i class="bi bi-lock-fill"></i> Đơn hàng này đã đóng và không thể chỉnh sửa.
                </div>
                <select class="form-select bg-light" disabled>
                    <option><?php echo $status; ?></option>
                </select>
            <?php else: ?>
                <select name="status_value" class="form-select border-primary fw-bold">
                    <?php
                    $list_status = ['Chờ duyệt', 'Đang giao', 'Hoàn thành', 'Hủy đơn'];
                    foreach ($list_status as $st) {
                        echo "<option value='$st' ".($status == $st ? 'selected' : '').">$st</option>";
                    }
                    ?>
                </select>
            <?php endif; ?>
        </div>

        <?php if ($status != 'Hoàn thành' && $status != 'Hủy đơn' && $status != 'Đã hủy'): ?>
            <button type="submit" name="update_status_detail" class="btn btn-success w-100 fw-bold shadow-sm">
                <i class="bi bi-check-circle me-1"></i> CẬP NHẬT TRẠNG THÁI
            </button>
        <?php else: ?>
            <button type="button" class="btn btn-secondary w-100 fw-bold" disabled>
                <i class="bi bi-lock-fill"></i> KHÔNG THỂ THAY ĐỔI
            </button>
        <?php endif; ?>
    </form>
</div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold d-flex justify-content-between">
                    <span>CHI TIẾT MẶT HÀNG</span>
                    <span class="badge bg-primary">Mã đơn: #<?php echo $id_don_hang; ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Sản phẩm</th>
                                <th class="text-center">SL</th>
                                <th class="text-end pe-3">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = mysqli_fetch_assoc($res_chi_tiet)): 
                                $subtotal = ($item['gia'] ?? 0) * $item['so_luong'];
                            ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center py-2">
                                        <img src="img/<?php echo $item['hinh_anh']; ?>" width="50" height="50" class="me-3 rounded border">
                                        <span class="fw-bold small"><?php echo htmlspecialchars($item['ten_sp']); ?></span>
                                    </div>
                                </td>
                                <td class="text-center fw-bold"><?php echo $item['so_luong']; ?></td>
                                <td class="text-end fw-bold text-danger pe-3"><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="2" class="text-end fw-bold py-3">TỔNG CỘNG:</td>
                                <td class="text-end text-danger fw-bold h5 pe-3 py-3">
                                    <?php echo number_format($don_hang['tong_tien'], 0, ',', '.'); ?>đ
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>