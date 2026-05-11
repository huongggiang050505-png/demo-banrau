<?php
session_start();
include 'ket_noi.php';

// 1. Nếu đã đăng nhập rồi thì chuyển về trang chủ luôn
if (isset($_SESSION['id_nguoi_dung'])) {
    header("Location: index.php");
    exit();
}

$loi = "";

if (isset($_POST['dang_nhap'])) {
    $email = mysqli_real_escape_string($ket_noi, $_POST['email']);
    $password = mysqli_real_escape_string($ket_noi, $_POST['password']);

    // 2. Truy vấn kiểm tra tài khoản (Khớp với cấu trúc bảng users mới)
    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $res = mysqli_query($ket_noi, $sql);

    if (mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_assoc($res);
        
        // 3. Lưu thông tin quan trọng vào Session
        $_SESSION['id_nguoi_dung'] = $user['id'];
        $_SESSION['nguoi_dung']    = $user['fullname'];
        $_SESSION['quyen_han']     = $user['quyen_han']; // Nhận giá trị 'admin' hoặc 'customer'
        header("Location: index.php");
        
    } else {
        $loi = "Email hoặc mật khẩu không chính xác!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Farmi Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); 
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card { 
            max-width: 400px; 
            width: 100%;
            margin: auto; 
            border: none; 
            border-radius: 20px; 
            overflow: hidden;
        }
        .card-header-green {
            background-color: #78b413;
            color: white;
            text-align: center;
            padding: 2rem 1rem;
        }
        .btn-success { 
            background-color: #78b413; 
            border: none; 
            transition: 0.3s;
        }
        .btn-success:hover { 
            background-color: #5e8d0f; 
            transform: translateY(-2px);
        }
        .form-control:focus {
            border-color: #78b413;
            box-shadow: 0 0 0 0.25rem rgba(120, 180, 19, 0.25);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card login-card shadow-lg">
            <div class="card-header-green">
                <h3 class="fw-bold mb-0">FARMI LOGIN</h3>
                <small>Hệ thống cung cấp rau củ sạch</small>
            </div>
            <div class="card-body p-4 p-md-5 bg-white">
                
                <?php if ($loi != ""): ?>
                    <div class="alert alert-danger py-2 small text-center">
                        <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $loi; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email:</label>
                        <div class="input-group">
                            <input type="email" name="email" class="form-control" 
                                   placeholder="admin@gmail.com" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Mật khẩu:</label>
                        <input type="password" name="password" class="form-control" 
                               placeholder="******" required>
                    </div>
                    <button type="submit" name="dang_nhap" class="btn btn-success w-100 py-2 fw-bold shadow-sm">
                        ĐĂNG NHẬP NGAY
                    </button>
                </form>

                <div class="text-center mt-4 border-top pt-3">
                    <span class="small text-muted">Bạn là thành viên mới?</span> <br>
                    <a href="dang_ky.php" class="small text-success text-decoration-none fw-bold">Tạo tài khoản tại đây</a>
                </div>
                
                <div class="text-center mt-2">
                    <a href="index.php" class="text-muted small text-decoration-none">← Quay lại cửa hàng</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>