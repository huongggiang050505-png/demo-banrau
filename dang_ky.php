<?php
include 'ket_noi.php';

$script_thong_bao = ""; // Dùng để chứa script SweetAlert

if (isset($_POST['nut_dang_ky'])) {
    $ho_ten = mysqli_real_escape_string($ket_noi, $_POST['ho_ten']);
    $email = mysqli_real_escape_string($ket_noi, $_POST['email']);
    $mat_khau = mysqli_real_escape_string($ket_noi, $_POST['mat_khau']); 
    $sdt = mysqli_real_escape_string($ket_noi, $_POST['sdt']);
    $dia_chi = mysqli_real_escape_string($ket_noi, $_POST['dia_chi']);

    // 1. Kiểm tra email đã tồn tại chưa
    $kiem_tra = "SELECT * FROM users WHERE email = '$email'";
    $ket_qua_kiem_tra = mysqli_query($ket_noi, $kiem_tra);

    if (mysqli_num_rows($ket_qua_kiem_tra) > 0) {
        $script_thong_bao = "
            Swal.fire({
                title: 'Lỗi!',
                text: 'Email này đã được sử dụng!',
                icon: 'error',
                confirmButtonColor: '#dc3545'
            });";
    } else {
        // 2. Chèn dữ liệu
        $truy_van = "INSERT INTO users (fullname, email, password, so_dien_thoai, dia_chi, quyen_han) 
                     VALUES ('$ho_ten', '$email', '$mat_khau', '$sdt', '$dia_chi', 'customer')";
        
        if (mysqli_query($ket_noi, $truy_van)) {
            $script_thong_bao = "
                Swal.fire({
                    title: 'THÀNH CÔNG!',
                    text: 'Tài khoản của bạn đã được tạo.',
                    icon: 'success',
                    confirmButtonText: 'Đăng nhập ngay',
                    confirmButtonColor: '#78b413'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'dang_nhap.php';
                    }
                });";
        } else {
            $script_thong_bao = "Swal.fire('Lỗi!', 'Không thể đăng ký lúc này.', 'error');";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký thành viên - Farmi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #d6e6bd 100%); display: flex; align-items: center; min-height: 100vh; }
        .card-reg { border-radius: 20px; border: none; width: 420px; margin: auto; background: #fff; }
        .btn-reg { background: #78b413; color: white; border: none; font-weight: bold; transition: 0.3s; }
        .btn-reg:hover { background: #5e8d0f; transform: translateY(-2px); color: white; }
        .form-control { border-radius: 8px; padding: 10px 15px; }
        .form-control:focus { border-color: #78b413; box-shadow: 0 0 0 0.25rem rgba(120, 180, 19, 0.1); }
    </style>
</head>
<body>
    <div class="card card-reg shadow-lg p-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #78b413;">TẠO TÀI KHOẢN</h2>
            <p class="text-muted small">Khám phá nguồn nông sản sạch cùng Farmi</p>
        </div>

        <form method="POST" autocomplete="off">
            <div class="mb-3">
                <input type="text" name="ho_ten" class="form-control" placeholder="Họ và tên" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email đăng nhập" required>
            </div>
            <div class="mb-3">
                <input type="password" name="mat_khau" class="form-control" placeholder="Mật khẩu" required>
            </div>
            <div class="mb-3">
                <input type="text" name="sdt" class="form-control" placeholder="Số điện thoại" required>
            </div>
            <div class="mb-4">
                <textarea name="dia_chi" class="form-control" placeholder="Địa chỉ giao hàng đầy đủ" rows="2" required></textarea>
            </div>
            
            <button type="submit" name="nut_dang_ky" class="btn btn-reg w-100 py-2 shadow-sm">ĐĂNG KÝ NGAY</button>
        </form>
        
        <div class="text-center mt-4 pt-2 border-top">
            <span class="small text-muted">Đã là thành viên?</span> 
            <a href="dang_nhap.php" class="small fw-bold text-decoration-none" style="color: #78b413;">Đăng nhập tại đây</a>
        </div>
        <div class="text-center mt-2">
            <a href="index.php" class="text-muted small text-decoration-none">← Quay lại cửa hàng</a>
        </div>
    </div>

    <script>
        <?php echo $script_thong_bao; ?>
    </script>
</body>
</html>