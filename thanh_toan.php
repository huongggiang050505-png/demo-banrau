<?php
session_start();
include 'ket_noi.php';
function lay_gia_khuyen_mai($id_sp, $gia_goc, $ket_noi) {
    $sql = "SELECT gia_tri_giam, don_vi FROM khuyen_mai 
            WHERE id_san_pham = $id_sp 
            AND NOW() BETWEEN ngay_bat_dau AND ngay_ket_thuc LIMIT 1";
    $res = mysqli_query($ket_noi, $sql);
    if ($km = mysqli_fetch_assoc($res)) {
        if ($km['don_vi'] == 'percent') {
            return $gia_goc - ($gia_goc * $km['gia_tri_giam'] / 100);
        } else {
            return $gia_goc - $km['gia_tri_giam'];
        }
    }
    return $gia_goc;
}

// 1. Kiểm tra đăng nhập và giỏ hàng
if (!isset($_SESSION['id_nguoi_dung'])) {
    header("Location: dang_nhap.php");
    exit();
}

if (!isset($_SESSION['gio_hang']) || empty($_SESSION['gio_hang'])) {
    echo "<script>alert('Giỏ hàng trống!'); window.location='index.php';</script>";
    exit();
}

// 2. Lấy thông tin mặc định của người dùng từ database
$user_id = $_SESSION['id_nguoi_dung'];
$user_query = mysqli_query($ket_noi, "SELECT * FROM users WHERE id = $user_id");
$user_data = mysqli_fetch_assoc($user_query);

$tong_tien = 0;
// 3. Tính toán lại tổng tiền dựa trên giỏ hàng hiện tại
foreach ($_SESSION['gio_hang'] as $id => $sl) {
    $id = intval($id);
    $sql = "SELECT gia FROM san_pham WHERE id = $id";
    $res = mysqli_query($ket_noi, $sql);
    if ($sp = mysqli_fetch_assoc($res)) {
        // SỬA TẠI ĐÂY: Lấy giá đã giảm
        $gia_ban = lay_gia_khuyen_mai($id, $sp['gia'], $ket_noi);
        $tong_tien += $gia_ban * $sl;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác nhận thanh toán - Farmi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .checkout-card { border-radius: 15px; border: none; }
        .btn-checkout { background-color: #78b413; border: none; font-weight: bold; }
        .btn-checkout:hover { background-color: #5e8d0f; }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card checkout-card shadow p-4">
                    <h3 class="text-success fw-bold text-center mb-4">🛒 XÁC NHẬN ĐẶT HÀNG</h3>
                    <hr>
                    
                    <form action="xu_ly_dat_hang.php" method="POST">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Họ tên người nhận:</label>
                                <input type="text" name="ho_ten" class="form-control" 
                                       value="<?php echo $user_data['fullname']; ?>" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Số điện thoại:</label>
                                <input type="text" name="sdt" class="form-control" 
                                       value="<?php echo $user_data['so_dien_thoai']; ?>" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Địa chỉ giao hàng:</label>
                                <textarea name="dia_chi" class="form-control" rows="3" 
                                          required><?php echo $user_data['dia_chi']; ?></textarea>
                                <small class="text-muted italic">* Vui lòng kiểm tra kỹ địa chỉ để rau củ luôn tươi mới khi đến nơi.</small>
                            </div>
                        </div>

                        <div class="card bg-light border-0 p-3 mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 mb-0">Tổng cộng thanh toán:</span>
                                <span class="h4 mb-0 text-danger fw-bold"><?php echo number_format($tong_tien); ?>đ</span>
                            </div>
                            <input type="hidden" name="tong_tien" value="<?php echo $tong_tien; ?>">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="xac_nhan" class="btn btn-checkout btn-lg text-white">
                                XÁC NHẬN & ĐẶT HÀNG NGAY
                            </button>
                            <a href="gio_hang.php" class="btn btn-outline-secondary">Quay lại giỏ hàng</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>