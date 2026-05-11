<?php
session_start();
include 'ket_noi.php';

// Kiểm tra quyền Admin
if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] !== 'admin') {
    die("Bạn không có quyền truy cập trang này.");
}

// Xử lý cập nhật nội dung
if (isset($_POST['btn_save'])) {
    $tieu_de = mysqli_real_escape_string($ket_noi, $_POST['tieu_de']);
    $noi_dung = mysqli_real_escape_string($ket_noi, $_POST['noi_dung']);
    
    // Cập nhật bản ghi đầu tiên (id=1)
    $sql_update = "UPDATE gioi_thieu SET tieu_de='$tieu_de', noi_dung='$noi_dung' WHERE id=1";
    if (mysqli_query($ket_noi, $sql_update)) {
        $msg = "Cập nhật thành công!";
    }
}

// Lấy dữ liệu hiện tại
$data = mysqli_fetch_assoc(mysqli_query($ket_noi, "SELECT * FROM gioi_thieu WHERE id=1"));
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý giới thiệu - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">CHỈNH SỬA TRANG GIỚI THIỆU</h5>
                <a href="admin_thong_ke.php" class="btn btn-sm btn-outline-light">Quay lại Dashboard</a>
            </div>
            <div class="card-body">
                <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
                
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="fw-bold">Tiêu đề chính:</label>
                        <input type="text" name="tieu_de" class="form-control" value="<?php echo $data['tieu_de']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="fw-bold">Nội dung chi tiết:</label>
                        <textarea name="noi_dung" class="form-control" rows="15" required><?php echo $data['noi_dung']; ?></textarea>
                        <small class="text-muted">Gợi ý: Bạn có thể nhập nội dung giống như trong hình ảnh bạn đã gửi.</small>
                    </div>

                    <button type="submit" name="btn_save" class="btn btn-success px-5">
                        <i class="bi bi-save"></i> Lưu thay đổi
                    </button>
                    <a href="gioi_thieu.php" target="_blank" class="btn btn-outline-primary">Xem thử trang khách</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>