<?php
session_start();
include 'ket_noi.php';

// 1. Bảo mật: Chỉ admin mới được vào
if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 2. Lấy thông tin sản phẩm cần sửa
if (!isset($_GET['id'])) {
    header("Location: admin_san_pham.php");
    exit();
}

$id = intval($_GET['id']);
$sql_old = "SELECT * FROM san_pham WHERE id = $id";
$res_old = mysqli_query($ket_noi, $sql_old);
$sp = mysqli_fetch_assoc($res_old);

if (!$sp) {
    die("Sản phẩm không tồn tại!");
}

// 3. Xử lý khi người dùng nhấn nút "Lưu thay đổi"
if (isset($_POST['cap_nhat'])) {
    $ten_sp = mysqli_real_escape_string($ket_noi, $_POST['ten_sp']);
    $id_dm = intval($_POST['id_dm']);
    $id_ncc = intval($_POST['id_ncc']); // Lấy ID nhà cung cấp mới từ form
    $gia = floatval($_POST['gia']);
    $so_luong = intval($_POST['so_luong']); 
    $mo_ta = mysqli_real_escape_string($ket_noi, $_POST['mo_ta']);
    
    $hinh_anh = $sp['hinh_anh']; 

    // Xử lý upload ảnh mới (nếu có)
    if (isset($_FILES['anh_moi']) && $_FILES['anh_moi']['error'] == 0) {
        $duoi_file = pathinfo($_FILES['anh_moi']['name'], PATHINFO_EXTENSION);
        $ten_file_moi = time() . "." . $duoi_file;
        if (move_uploaded_file($_FILES['anh_moi']['tmp_name'], "img/" . $ten_file_moi)) {
            $hinh_anh = $ten_file_moi;
        }
    }

    // CẬP NHẬT SQL: Đảm bảo có cột id_ncc trong bảng san_pham
    $sql_update = "UPDATE san_pham SET 
                    ten_sp = '$ten_sp', 
                    id_danh_muc = $id_dm, 
                    id_ncc = $id_ncc, 
                    gia = $gia, 
                    so_luong = $so_luong,
                    mo_ta = '$mo_ta', 
                    hinh_anh = '$hinh_anh' 
                   WHERE id = $id";

    if (mysqli_query($ket_noi, $sql_update)) {
        // Sử dụng JavaScript để thông báo thành công
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>
                window.onload = function() {
                    Swal.fire({
                        title: 'Thành công!',
                        text: 'Sản phẩm đã được cập nhật.',
                        icon: 'success',
                        confirmButtonColor: '#198754'
                    }).then(() => {
                        window.location.href = 'admin_san_pham.php';
                    });
                }
              </script>";
    } else {
        echo "<div class='alert alert-danger'>Lỗi cập nhật: " . mysqli_error($ket_noi) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm - Farmi Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .img-preview { max-width: 150px; border-radius: 8px; border: 2px solid #ddd; }
        .card { border-radius: 15px; overflow: hidden; }
        .bg-soft-success { background-color: #e8f5e9; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="text-success mb-0 fw-bold"><i class="bi bi-pencil-square"></i> CHỈNH SỬA SẢN PHẨM</h5>
                    <span class="badge bg-soft-success text-success p-2">Mã sản phẩm: #<?php echo $id; ?></span>
                </div>
                
                <div class="card-body p-4">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Tên rau củ</label>
                                    <input type="text" name="ten_sp" class="form-control" value="<?php echo htmlspecialchars($sp['ten_sp']); ?>" required>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Danh mục</label>
                                        <select name="id_dm" class="form-select" required>
                                            <?php
                                            $res_dm = mysqli_query($ket_noi, "SELECT * FROM danh_muc");
                                            while($dm = mysqli_fetch_assoc($res_dm)) {
                                                $selected = ($dm['id'] == $sp['id_danh_muc']) ? "selected" : "";
                                                echo "<option value='{$dm['id']}' $selected>{$dm['ten_danh_muc']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Nhà cung cấp</label>
                                        <select name="id_ncc" class="form-select" required>
                                            <option value="">-- Chọn nhà cung cấp --</option>
                                            <?php
                                            $res_ncc = mysqli_query($ket_noi, "SELECT * FROM nha_cung_cap");
                                            while($ncc = mysqli_fetch_assoc($res_ncc)) {
                                                // So sánh ID ncc trong bảng san_pham với bảng nha_cung_cap để giữ đúng giá trị cũ
                                                $selected = ($ncc['id'] == $sp['id_ncc']) ? "selected" : "";
                                                echo "<option value='{$ncc['id']}' $selected>{$ncc['ten_ncc']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Giá bán (₫)</label>
                                        <input type="number" name="gia" class="form-control" value="<?php echo $sp['gia']; ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Số lượng kho</label>
                                        <input type="number" name="so_luong" class="form-control" value="<?php echo $sp['so_luong']; ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4 text-center border-start">
                                <label class="form-label fw-bold d-block mb-3">Ảnh hiện tại</label>
                                <img src="img/<?php echo $sp['hinh_anh']; ?>" id="preview" class="img-preview shadow-sm mb-3" onerror="this.src='img/no-image.png'">
                                <div class="px-2">
                                    <input type="file" name="anh_moi" class="form-control form-control-sm" onchange="previewImage(this)">
                                    <small class="text-muted mt-2 d-block">Để trống nếu không muốn đổi ảnh</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label fw-bold">Mô tả chi tiết</label>
                            <textarea name="mo_ta" class="form-control" rows="4"><?php echo htmlspecialchars($sp['mo_ta']); ?></textarea>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                            <a href="admin_san_pham.php" class="btn btn-light border px-4 me-2">Quay lại</a>
                            <button type="submit" name="cap_nhat" class="btn btn-success px-5 fw-bold">
                                <i class="bi bi-check-circle"></i> Cập nhật ngay
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Hàm xem trước ảnh khi chọn file mới
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) { 
                document.getElementById('preview').src = e.target.result; 
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

</body>
</html>