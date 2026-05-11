<?php
include 'ket_noi.php';
session_start();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Lấy dữ liệu cũ để hiển thị lên form
$sql_old = "SELECT * FROM nha_cung_cap WHERE id = $id";
$res_old = mysqli_query($ket_noi, $sql_old);
$ncc = mysqli_fetch_assoc($res_old);

if (!$ncc) {
    echo "<script>alert('Không tìm thấy nhà cung cấp!'); window.location.href='quan_ly_nha_cung_cap.php';</script>";
    exit();
}

if (isset($_POST['cap_nhat'])) {
    $ten = mysqli_real_escape_string($ket_noi, $_POST['ten_ncc']);
    $sdt = mysqli_real_escape_string($ket_noi, $_POST['sdt']);
    $email = mysqli_real_escape_string($ket_noi, $_POST['email']);
    $dia_chi = mysqli_real_escape_string($ket_noi, $_POST['dia_chi']);

    $sql_update = "UPDATE nha_cung_cap SET 
                    ten_ncc = '$ten', 
                    so_dien_thoai = '$sdt', 
                    email = '$email', 
                    dia_chi = '$dia_chi' 
                    WHERE id = $id";

    if (mysqli_query($ket_noi, $sql_update)) {
        echo "<script>alert('Cập nhật thành công!'); window.location.href='quan_ly_nha_cung_cap.php';</script>";
    } else {
        echo "Lỗi: " . mysqli_error($ket_noi);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa nhà cung cấp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">CHỈNH SỬA NHÀ CUNG CẤP #<?php echo $id; ?></h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tên nhà cung cấp</label>
                                <input type="text" name="ten_ncc" class="form-control" value="<?php echo htmlspecialchars($ncc['ten_ncc']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Số điện thoại</label>
                                <input type="text" name="sdt" class="form-control" value="<?php echo htmlspecialchars($ncc['so_dien_thoai']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($ncc['email']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Địa chỉ</label>
                                <textarea name="dia_chi" class="form-control" rows="3"><?php echo htmlspecialchars($ncc['dia_chi']); ?></textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="cap_nhat" class="btn btn-primary w-100">Cập nhật</button>
                                <a href="quan_ly_nha_cung_cap.php" class="btn btn-secondary w-100">Quay lại</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>