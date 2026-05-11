<?php
session_start();
include 'ket_noi.php';

// 1. Bảo mật: Chỉ người đã đăng nhập mới được vào
if (!isset($_SESSION['id_nguoi_dung'])) {
    header("Location: dang_nhap.php");
    exit();
}

$id_user = $_SESSION['id_nguoi_dung'];

// 2. Xử lý cập nhật thông tin
if (isset($_POST['cap_nhat'])) {
    $fullname = mysqli_real_escape_string($ket_noi, $_POST['fullname']);
    $sdt = mysqli_real_escape_string($ket_noi, $_POST['so_dien_thoai']);
    $dia_chi = mysqli_real_escape_string($ket_noi, $_POST['dia_chi']);
    $mat_khau_moi = $_POST['mat_khau_moi'];

    // Cập nhật thông tin cơ bản
    $sql_update = "UPDATE users SET fullname = '$fullname', so_dien_thoai = '$sdt', dia_chi = '$dia_chi' WHERE id = $id_user";
    
    if (mysqli_query($ket_noi, $sql_update)) {
        $_SESSION['msg'] = "success|Cập nhật thông tin thành công!";
        
        // Nếu có nhập mật khẩu mới thì cập nhật luôn mật khẩu
        if (!empty($mat_khau_moi)) {
            $mk_ma_hoa = md5($mat_khau_moi);
            mysqli_query($ket_noi, "UPDATE users SET password = '$mk_ma_hoa' WHERE id = $id_user");
            $_SESSION['msg'] = "success|Đã cập nhật thông tin và mật khẩu mới!";
        }
    } else {
        $_SESSION['msg'] = "error|Lỗi hệ thống, không thể cập nhật.";
    }
    header("Location: admin_thong_tin.php");
    exit();
}

// 3. Lấy dữ liệu hiện tại của User
$res = mysqli_query($ket_noi, "SELECT * FROM users WHERE id = $id_user");
$user = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hồ sơ cá nhân - Farmi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --mau-xanh: #78b413; }
        .btn-farmi { background-color: var(--mau-xanh); color: white; border: none; }
        .btn-farmi:hover { background-color: #5e8d0f; color: white; }
        .text-farmi { color: var(--mau-xanh); }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold text-farmi m-0"><i class="bi bi-person-circle"></i> HỒ SƠ CỦA BẠN</h3>
                <a href="admin_thong_ke.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Quay lại</a>
            </div>

            <?php if (isset($_SESSION['msg'])): list($type, $text) = explode('|', $_SESSION['msg']); ?>
                <div class="alert alert-<?php echo ($type == 'success' ? 'success' : 'danger'); ?> alert-dismissible fade show shadow-sm">
                    <?php echo $text; ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['msg']); ?>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email (Tài khoản)</label>
                            <input type="text" class="form-control bg-light" value="<?php echo $user['email']; ?>" disabled>
                            <small class="text-muted italic">* Email không thể thay đổi</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Họ và tên</label>
                            <input type="text" name="fullname" class="form-control" value="<?php echo $user['fullname']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Số điện thoại</label>
                            <input type="text" name="so_dien_thoai" class="form-control" value="<?php echo $user['so_dien_thoai']; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Địa chỉ nhận hàng</label>
                            <textarea name="dia_chi" class="form-control" rows="2"><?php echo $user['dia_chi']; ?></textarea>
                        </div>

                        <hr class="my-4">
                        <h5 class="text-danger fw-bold mb-3"><i class="bi bi-shield-lock"></i> Đổi mật khẩu (Nếu cần)</h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mật khẩu mới</label>
                            <input type="password" name="mat_khau_moi" class="form-control" placeholder="Để trống nếu không muốn đổi">
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" name="cap_nhat" class="btn btn-farmi py-2 fw-bold">
                                <i class="bi bi-save"></i> LƯU THAY ĐỔI
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>