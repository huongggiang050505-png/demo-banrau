<?php
session_start();
include 'ket_noi.php';

// Thiết lập múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

if(isset($_POST['them_km'])){
    // Bảo mật dữ liệu nhập vào
    $ten_km = mysqli_real_escape_string($ket_noi, $_POST['ten_km']);
    $loai_km = $_POST['loai_km'];
    $id_sp = ($loai_km == 'san_pham') ? intval($_POST['id_san_pham']) : 'NULL';
    $gia_tri = floatval($_POST['gia_tri_giam']);
    $don_vi = $_POST['don_vi'];
    
    // Nhận dữ liệu ngày (Y-m-d) từ input type="date"
    $bd = $_POST['ngay_bat_dau'];
    $kt = $_POST['ngay_ket_thuc'];

    $sql = "INSERT INTO khuyen_mai (ten_km, loai_km, id_san_pham, gia_tri_giam, don_vi, ngay_bat_dau, ngay_ket_thuc) 
            VALUES ('$ten_km', '$loai_km', $id_sp, $gia_tri, '$don_vi', '$bd', '$kt')";
    
    if(mysqli_query($ket_noi, $sql)){
        header("Location: admin_khuyen_mai.php?msg=added");
        exit();
    } else {
        $error = "Lỗi: " . mysqli_error($ket_noi);
    }
}

$ds_sp = mysqli_query($ket_noi, "SELECT id, ten_sp FROM san_pham ORDER BY ten_sp ASC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Khuyến Mãi - Admin Farmi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; }
        .btn-success { background-color: #78b413; border: none; }
        .btn-success:hover { background-color: #5e8d0f; }
        .btn-quay-lai {
            display: inline-block;
            width: 100%;
            padding: 10px;
            background-color: #f1f1f1;
            color: #666;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
            transition: 0.3s;
        }
        .btn-quay-lai:hover { background-color: #e2e2e2; color: #333; }
        label { font-weight: 600; margin-bottom: 5px; color: #444; }
    </style>
</head>
<body class="p-3 p-md-5">

    <div class="container card p-4 shadow-sm" style="max-width: 600px;">
        <h4 class="mb-4 text-center text-success fw-bold text-uppercase">Tạo Chương Trình Khuyến Mãi</h4>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="ten_km">Tên chương trình:</label>
                <input type="text" name="ten_km" id="ten_km" class="form-control" placeholder="Ví dụ: Giảm giá Tết Nguyên Đán" required>
            </div>

            <div class="mb-3">
                <label for="loai_km">Loại khuyến mãi:</label>
                <select name="loai_km" id="loai_km" class="form-select" onchange="toggleSP()">
                    <option value="don_hang">Giảm trên tổng đơn hàng</option>
                    <option value="san_pham">Giảm theo từng sản phẩm</option>
                </select>
            </div>

            <div id="select_sp" class="mb-3" style="display:none;">
                <label for="id_san_pham">Chọn sản phẩm áp dụng:</label>
                <select name="id_san_pham" id="id_san_pham" class="form-select">
                    <option value="">-- Chọn sản phẩm --</option>
                    <?php while($sp = mysqli_fetch_assoc($ds_sp)): ?>
                        <option value="<?php echo $sp['id']; ?>"><?php echo $sp['ten_sp']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="row mb-3">
                <div class="col-8">
                    <label for="gia_tri_giam">Giá trị giảm:</label>
                    <input type="number" name="gia_tri_giam" id="gia_tri_giam" class="form-control" min="0" step="0.01" required>
                </div>
                <div class="col-4">
                    <label for="don_vi">Đơn vị:</label>
                    <select name="don_vi" id="don_vi" class="form-select">
                        <option value="vnd">VNĐ</option>
                        <option value="percent">%</option>
                    </select>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-6">
                    <label for="ngay_bat_dau">Ngày bắt đầu:</label>
                    <input type="date" name="ngay_bat_dau" id="ngay_bat_dau" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-6">
                    <label for="ngay_ket_thuc">Ngày kết thúc:</label>
                    <input type="date" name="ngay_ket_thuc" id="ngay_ket_thuc" class="form-control" required>
                </div>
            </div>

            <button type="submit" name="them_km" class="btn btn-success w-100 py-2 shadow-sm">
                <i class="bi bi-save"></i> Lưu khuyến mãi
            </button>
            
            <a href="admin_khuyen_mai.php" class="btn-quay-lai">
                <i class="bi bi-arrow-left"></i> Quay lại danh sách
            </a>
        </form>
    </div>

    <script>
        function toggleSP() {
            var loai = document.getElementById("loai_km").value;
            var selectSP = document.getElementById("select_sp");
            var inputSP = document.getElementById("id_san_pham");
            
            if (loai === 'san_pham') {
                selectSP.style.display = 'block';
                inputSP.setAttribute('required', 'required');
            } else {
                selectSP.style.display = 'none';
                inputSP.removeAttribute('required');
            }
        }
    </script>

</body>
</html>