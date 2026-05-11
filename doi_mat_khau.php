<?php
session_start();
include 'ket_noi.php';

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['id_nguoi_dung'])) {
    header("Location: dang_nhap.php");
    exit();
}

$id = (int)$_SESSION['id_nguoi_dung'];

// 2. Xử lý đổi mật khẩu
if (isset($_POST['change_password'])) {
    $old_pass = mysqli_real_escape_string($ket_noi, $_POST['old_password']);
    $new_pass = mysqli_real_escape_string($ket_noi, $_POST['new_password']);
    $confirm_pass = mysqli_real_escape_string($ket_noi, $_POST['confirm_password']);

    // Truy vấn lấy mật khẩu hiện tại từ cột 'password'
    $query = mysqli_query($ket_noi, "SELECT password FROM users WHERE id = $id");
    $user = mysqli_fetch_assoc($query);

    if ($old_pass !== $user['password']) {
        echo "<script>alert('Mật khẩu cũ không chính xác!');</script>";
    } elseif ($new_pass !== $confirm_pass) {
        echo "<script>alert('Xác nhận mật khẩu mới không khớp!');</script>";
    } elseif (strlen($new_pass) < 3) { // Tùy chỉnh độ dài mật khẩu tối thiểu
        echo "<script>alert('Mật khẩu mới phải có ít nhất 3 ký tự!');</script>";
    } else {
        // Cập nhật mật khẩu mới vào database
        $sql_update = "UPDATE users SET password = '$new_pass' WHERE id = $id";
        if (mysqli_query($ket_noi, $sql_update)) {
            echo "<script>alert('Đổi mật khẩu thành công!'); window.location='ho_so.php';</script>";
        } else {
            echo "<script>alert('Có lỗi xảy ra, vui lòng thử lại.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đổi mật khẩu - Farmi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --mau-xanh-rau: #80b435; } /* Màu chuẩn từ header */
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .password-card {
            max-width: 450px;
            margin: 60px auto;
            background: #fff;
            padding: 35px;
            border-radius: 15px; /* Bo góc đồng bộ */
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        .header-title { color: var(--mau-xanh-rau); font-weight: bold; text-align: center; margin-bottom: 25px; }
        .form-label { font-weight: 600; font-size: 0.9rem; color: #555; }
        .form-control { border-radius: 10px; padding: 12px; }
        .form-control:focus { border-color: var(--mau-xanh-rau); box-shadow: 0 0 0 0.2rem rgba(128, 180, 53, 0.25); }
        .btn-submit { background-color: var(--mau-xanh-rau); color: white; font-weight: bold; border: none; border-radius: 10px; transition: 0.3s; }
        .btn-submit:hover { background-color: #6a962b; transform: translateY(-1px); }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #888; text-decoration: none; font-size: 0.9rem; }
        .back-link:hover { color: var(--mau-xanh-rau); }
    </style>
</head>
<body>

<div class="password-card">
    <h3 class="header-title"><i class="bi bi-shield-lock me-2"></i>ĐỔI MẬT KHẨU</h3>
    
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Mật khẩu hiện tại</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock"></i></span>
                <input type="password" name="old_password" class="form-control border-start-0" placeholder="Nhập mật khẩu cũ" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Mật khẩu mới</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-key"></i></span>
                <input type="password" name="new_password" class="form-control border-start-0" placeholder="Nhập mật khẩu mới" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Xác nhận mật khẩu mới</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-check-circle"></i></span>
                <input type="password" name="confirm_password" class="form-control border-start-0" placeholder="Nhập lại mật khẩu mới" required>
            </div>
        </div>

        <button type="submit" name="change_password" class="btn btn-submit w-100 py-2 shadow-sm">
            CẬP NHẬT MẬT KHẨU
        </button>

        <a href="ho_so.php" class="back-link">
            <i class="bi bi-arrow-left"></i> Quay lại hồ sơ
        </a>
    </form>
</div>

</body>
</html>