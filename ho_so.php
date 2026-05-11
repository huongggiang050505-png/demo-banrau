<?php
session_start();
include 'ket_noi.php';

if (!isset($_SESSION['id_nguoi_dung'])) {
    header("Location: dang_nhap.php");
    exit();
}

$id = (int)$_SESSION['id_nguoi_dung'];

// Truy vấn thông tin - Đã xác nhận cột 'fullname' và 'so_dien_thoai'
$query = mysqli_query($ket_noi, "SELECT * FROM users WHERE id = $id");
$user = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $fullname = mysqli_real_escape_string($ket_noi, trim($_POST['fullname']));
    $sdt = mysqli_real_escape_string($ket_noi, trim($_POST['so_dien_thoai']));
    $dia_chi = mysqli_real_escape_string($ket_noi, trim($_POST['dia_chi']));
    
    // Câu lệnh UPDATE sử dụng đúng tên cột theo database
    $sql_update = "UPDATE users SET fullname='$fullname', so_dien_thoai='$sdt', dia_chi='$dia_chi' WHERE id=$id";
    
    if(mysqli_query($ket_noi, $sql_update)){
        $_SESSION['nguoi_dung'] = $fullname;
        echo "<script>alert('Cập nhật thành công!'); window.location='ho_so.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hồ sơ người dùng - Farmi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --mau-xanh-rau: #80b435; } /* Màu chuẩn header */
        body { background-color: #f4f7f6; }
        .profile-card {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 35px;
            border-radius: 15px; /* Bo góc đồng bộ sản phẩm */
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }
        .form-label { font-weight: 600; font-size: 0.9rem; color: #555; }
        .form-control:focus { border-color: var(--mau-xanh-rau); box-shadow: 0 0 0 0.2rem rgba(128, 180, 53, 0.2); }
        .btn-update { background-color: var(--mau-xanh-rau); color: white; font-weight: bold; border-radius: 8px; }
        .btn-update:hover { background-color: #6a962b; color: white; }
        .btn-doi-mk { border-color: #dee2e6; color: #666; font-weight: 500; border-radius: 8px; }
        .btn-doi-mk:hover { background-color: #f8f9fa; color: #333; }
        .header-title { color: var(--mau-xanh-rau); font-weight: bold; text-align: center; margin-bottom: 25px; }
    </style>
</head>
<body>

<div class="profile-card">
    <h2 class="header-title">THÔNG TIN TÀI KHOẢN</h2>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullname" class="form-control" 
                   value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email (Đăng nhập)</label>
            <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="so_dien_thoai" class="form-control" 
                   value="<?php echo htmlspecialchars($user['so_dien_thoai'] ?? ''); ?>">
        </div>

        <div class="mb-4">
            <label class="form-label">Địa chỉ</label>
            <textarea name="dia_chi" class="form-control" rows="2"><?php echo htmlspecialchars($user['dia_chi'] ?? ''); ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-update w-100 py-2 shadow-sm">
            <i class="bi bi-check2-circle me-1"></i> Lưu thông tin
        </button>

        <a href="doi_mat_khau.php" class="btn btn-outline-secondary w-100 mt-2 py-2 btn-doi-mk">
            <i class="bi bi-key me-1"></i> Đổi mật khẩu
        </a>

        <div class="text-center mt-4">
            <a href="index.php" class="text-decoration-none" style="color: var(--mau-xanh-rau);">
                <i class="bi bi-house-door"></i> Quay lại trang chủ
            </a>
        </div>
    </form>
</div>

</body>
</html>