<?php
session_start();
include 'ket_noi.php';

// 1. Bảo mật: Chỉ Admin mới được truy cập
if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 2. Lấy ID danh mục cần sửa
$id_sua = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 3. Truy vấn lấy thông tin cũ để hiển thị vào ô nhập liệu
$sql_cu = "SELECT * FROM danh_muc WHERE id = $id_sua";
$res_cu = mysqli_query($ket_noi, $sql_cu);
$dm_cu = mysqli_fetch_assoc($res_cu);

// Nếu không tìm thấy ID, quay lại trang danh sách
if (!$dm_cu) {
    header("Location: admin_danh_muc.php");
    exit();
}

$thong_bao = "";
$loi = "";

// 4. Xử lý khi người dùng nhấn nút "LƯU THAY ĐỔI"
if (isset($_POST['xac_nhan_sua'])) {
    $ten_moi = mysqli_real_escape_string($ket_noi, $_POST['ten_danh_muc_moi']);
    
    if (!empty($ten_moi)) {
        $sql_update = "UPDATE danh_muc SET ten_danh_muc = '$ten_moi' WHERE id = $id_sua";
        if (mysqli_query($ket_noi, $sql_update)) {
            // Thành công thì chuyển hướng về trang danh mục kèm thông báo
            header("Location: admin_danh_muc.php?msg=success");
            exit();
        } else {
            $loi = "Lỗi cập nhật: " . mysqli_error($ket_noi);
        }
    } else {
        $loi = "Tên danh mục không được để trống!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa danh mục #<?php echo $id_sua; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --farmi-green: #78b413; }
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; border: none; max-width: 500px; margin: 50px auto; }
        .btn-farmi { background-color: var(--farmi-green); color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="card shadow p-4">
        <h4 class="fw-bold text-success mb-4 text-center">
            <i class="bi bi-pencil-square"></i> CHỈNH SỬA DANH MỤC
        </h4>

        <?php if($loi != ""): ?>
            <div class="alert alert-danger"><?php echo $loi; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Mã danh mục:</label>
                <input type="text" class="form-control bg-light" value="#<?php echo $id_sua; ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tên danh mục hiện tại:</label>
                <input type="text" name="ten_danh_muc_moi" class="form-control" 
                       value="<?php echo htmlspecialchars($dm_cu['ten_danh_muc']); ?>" required autofocus>
            </div>

            <div class="d-flex gap-2">
                <a href="admin_danh_muc.php" class="btn btn-outline-secondary w-50">HỦY BỎ</a>
                <button type="submit" name="xac_nhan_sua" class="btn btn-farmi w-50 fw-bold">LƯU THAY ĐỔI</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>