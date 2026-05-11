<?php
include 'ket_noi.php';
session_start();

if (isset($_POST['them_moi'])) {
    $ten = mysqli_real_escape_string($ket_noi, $_POST['ten_ncc']);
    $sdt = mysqli_real_escape_string($ket_noi, $_POST['sdt']);
    $email = mysqli_real_escape_string($ket_noi, $_POST['email']);
    $dia_chi = mysqli_real_escape_string($ket_noi, $_POST['dia_chi']);

    $sql = "INSERT INTO nha_cung_cap (ten_ncc, so_dien_thoai, email, dia_chi) 
            VALUES ('$ten', '$sdt', '$email', '$dia_chi')";

    if (mysqli_query($ket_noi, $sql)) {
        echo "<script>alert('Thêm nhà cung cấp thành công!'); window.location.href='quan_ly_nha_cung_cap.php';</script>";
    } else {
        echo "Lỗi: " . mysqli_error($ket_noi);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm nhà cung cấp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">THÊM NHÀ CUNG CẤP MỚI</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tên nhà cung cấp</label>
                                <input type="text" name="ten_ncc" class="form-control" placeholder="Ví dụ: Nông trại Xanh" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Số điện thoại</label>
                                <input type="text" name="sdt" class="form-control" placeholder="Nhập số điện thoại">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="email@vi-du.com">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Địa chỉ</label>
                                <textarea name="dia_chi" class="form-control" rows="3" placeholder="Địa chỉ nhà cung cấp"></textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="them_moi" class="btn btn-success w-100">Lưu lại</button>
                                <a href="quan_ly_nha_cung_cap.php" class="btn btn-secondary w-100">Hủy bỏ</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>