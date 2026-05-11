<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'ket_noi.php'; 

// 1. Kiểm tra quyền Admin
if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] !== 'admin') {
    echo "<h1>Lỗi: Bạn không có quyền Admin</h1>";
    exit();
}

$loi = "";

if (isset($_POST['them_sp'])) {
    $ten = mysqli_real_escape_string($ket_noi, $_POST['ten_sp']);
    $gia = intval($_POST['gia']); 
    $id_dm = intval($_POST['id_dm']); 
    $id_ncc = intval($_POST['id_ncc']); // THÊM MỚI: Lấy ID nhà cung cấp
    $so_luong = intval($_POST['so_luong']); 
    $mo_ta = mysqli_real_escape_string($ket_noi, $_POST['mo_ta']);
    
    // 2. Xử lý hình ảnh
    $hinh_anh = $_FILES['hinh_anh']['name'];
    $tmp_name = $_FILES['hinh_anh']['tmp_name'];
    
    if ($hinh_anh != "") {
        if (!file_exists('img')) { mkdir('img', 0777, true); }

        $ten_file_moi = time() . "_" . $hinh_anh;
        $duong_dan = "img/" . $ten_file_moi; 

        if (move_uploaded_file($tmp_name, $duong_dan)) {
            // 3. Cập nhật câu lệnh INSERT (Thêm cột id_ncc)
            $sql = "INSERT INTO san_pham (ten_sp, gia, hinh_anh, mo_ta, id_danh_muc, so_luong, id_ncc) 
                    VALUES ('$ten', '$gia', '$ten_file_moi', '$mo_ta', '$id_dm', '$so_luong', '$id_ncc')";
            
            if (mysqli_query($ket_noi, $sql)) {
                echo "<script>alert('Thêm thành công!'); window.location='admin_san_pham.php';</script>";
                exit();
            } else {
                $loi = "Lỗi SQL: " . mysqli_error($ket_noi);
            }
        } else {
            $loi = "Lỗi: Không thể lưu ảnh vào thư mục img/.";
        }
    } else {
        $loi = "Vui lòng chọn ảnh sản phẩm!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm - Farmi Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow mx-auto" style="max-width: 600px;">
            <div class="card-header bg-success text-white text-center">
                <h5 class="mb-0">THÊM RAU CỦ & NHÀ CUNG CẤP</h5>
            </div>
            <div class="card-body">
                <?php if($loi != "") echo "<div class='alert alert-danger'>$loi</div>"; ?>
                
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên rau củ:</label>
                        <input type="text" name="ten_sp" class="form-control" placeholder="Ví dụ: Cà rốt hữu cơ" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Giá bán (VNĐ):</label>
                            <input type="number" name="gia" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Số lượng nhập:</label>
                            <input type="number" name="so_luong" class="form-control" min="0" value="1" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Danh mục:</label>
                            <select name="id_dm" class="form-select">
                                <?php 
                                $res_dm = mysqli_query($ket_noi, "SELECT * FROM danh_muc");
                                while($dm = mysqli_fetch_assoc($res_dm)) {
                                    echo "<option value='{$dm['id']}'>{$dm['ten_danh_muc']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nhà cung cấp:</label>
                            <select name="id_ncc" class="form-select" required>
                                <option value="">-- Chọn nhà cung cấp --</option>
                                <?php 
                                $res_ncc = mysqli_query($ket_noi, "SELECT id, ten_ncc FROM nha_cung_cap");
                                while($ncc = mysqli_fetch_assoc($res_ncc)) {
                                    echo "<option value='{$ncc['id']}'>{$ncc['ten_ncc']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Hình ảnh:</label>
                        <input type="file" name="hinh_anh" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Mô tả chi tiết:</label>
                        <textarea name="mo_ta" class="form-control" rows="3" placeholder="Nhập nguồn gốc, đặc điểm..."></textarea>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="admin_san_pham.php" class="btn btn-secondary px-4">Hủy bỏ</a>
                        <button type="submit" name="them_sp" class="btn btn-success px-4 shadow-sm">Thêm sản phẩm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>