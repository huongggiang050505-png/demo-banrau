<?php
session_start();
include 'ket_noi.php';

// Thiết lập múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

if (!isset($_GET['id'])) { header("Location: admin_khuyen_mai.php"); exit(); }
$id = intval($_GET['id']);

// Lấy thông tin cũ
$res_km = mysqli_query($ket_noi, "SELECT * FROM khuyen_mai WHERE id = $id");
$km = mysqli_fetch_assoc($res_km);

if (!$km) { header("Location: admin_khuyen_mai.php"); exit(); }

if(isset($_POST['sua_km'])){
    $ten_km = mysqli_real_escape_string($ket_noi, $_POST['ten_km']);
    $loai_km = $_POST['loai_km'];
    $id_sp = ($loai_km == 'san_pham') ? $_POST['id_san_pham'] : "NULL";
    $gia_tri = $_POST['gia_tri_giam'];
    $don_vi = $_POST['don_vi'];
    
    // Nhận dữ liệu chỉ bao gồm Ngày (YYYY-MM-DD)
    $bd = $_POST['ngay_bat_dau']; 
    $kt = $_POST['ngay_ket_thuc'];

    $sql = "UPDATE khuyen_mai SET 
            ten_km='$ten_km', 
            loai_km='$loai_km', 
            id_san_pham=$id_sp, 
            gia_tri_giam='$gia_tri', 
            don_vi='$don_vi', 
            ngay_bat_dau='$bd', 
            ngay_ket_thuc='$kt' 
            WHERE id = $id";
    
    if(mysqli_query($ket_noi, $sql)){
        echo "<script>alert('Cập nhật thành công!'); window.location='admin_khuyen_mai.php';</script>";
    } else {
        echo "Lỗi: " . mysqli_error($ket_noi);
    }
}

$ds_sp = mysqli_query($ket_noi, "SELECT id, ten_sp FROM san_pham");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Khuyến Mãi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light p-5">
    <div class="container card p-4 shadow-sm" style="max-width: 700px; border-radius: 15px;">
        <h4 class="mb-4 text-primary fw-bold text-uppercase"><i class="bi bi-pencil-square"></i> Chỉnh sửa khuyến mãi</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Tên chương trình:</label>
                <input type="text" name="ten_km" class="form-control" value="<?php echo htmlspecialchars($km['ten_km']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Loại khuyến mãi:</label>
                <select name="loai_km" id="loai_km" class="form-select" onchange="toggleSP()">
                    <option value="don_hang" <?php if($km['loai_km'] == 'don_hang') echo 'selected'; ?>>Giảm trên tổng đơn hàng</option>
                    <option value="san_pham" <?php if($km['loai_km'] == 'san_pham') echo 'selected'; ?>>Giảm theo từng sản phẩm</option>
                </select>
            </div>

            <div id="select_sp" class="mb-3" style="display: <?php echo ($km['loai_km'] == 'san_pham') ? 'block' : 'none'; ?>;">
                <label class="form-label fw-bold">Chọn sản phẩm:</label>
                <select name="id_san_pham" class="form-select">
                    <?php while($sp = mysqli_fetch_assoc($ds_sp)): ?>
                        <option value="<?php echo $sp['id']; ?>" <?php if($km['id_san_pham'] == $sp['id']) echo 'selected'; ?>>
                            <?php echo $sp['ten_sp']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="row mb-3">
                <div class="col-8">
                    <label class="form-label fw-bold">Giá trị giảm:</label>
                    <input type="number" name="gia_tri_giam" class="form-control" value="<?php echo $km['gia_tri_giam']; ?>" required>
                </div>
                <div class="col-4">
                    <label class="form-label fw-bold">Đơn vị:</label>
                    <select name="don_vi" class="form-select">
                        <option value="vnd" <?php if($km['don_vi'] == 'vnd') echo 'selected'; ?>>VNĐ</option>
                        <option value="percent" <?php if($km['don_vi'] == 'percent') echo 'selected'; ?>>%</option>
                    </select>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-6">
                    <label class="form-label fw-bold text-success"><i class="bi bi-calendar-date"></i> Ngày bắt đầu:</label>
                    <input type="date" name="ngay_bat_dau" class="form-control" value="<?php echo date('Y-m-d', strtotime($km['ngay_bat_dau'])); ?>" required>
                </div>
                <div class="col-6">
                    <label class="form-label fw-bold text-danger"><i class="bi bi-calendar-date"></i> Ngày kết thúc:</label>
                    <input type="date" name="ngay_ket_thuc" class="form-control" value="<?php echo date('Y-m-d', strtotime($km['ngay_ket_thuc'])); ?>" required>
                </div>
            </div>

            <button type="submit" name="sua_km" class="btn btn-primary w-100 shadow-sm py-2 fw-bold">LƯU THAY ĐỔI</button>
            <a href="admin_khuyen_mai.php" class="btn btn-link w-100 mt-2 text-decoration-none text-muted">Hủy và quay lại</a>
        </form>
    </div>

    <script>
        function toggleSP() {
            var loai = document.getElementById("loai_km").value;
            document.getElementById("select_sp").style.display = (loai == 'san_pham') ? 'block' : 'none';
        }
    </script>
</body>
</html>