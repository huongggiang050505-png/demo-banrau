<?php
session_start();
include 'ket_noi.php';

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['id_nguoi_dung'])) {
    header("Location: dang_nhap.php");
    exit();
}

$id_don = intval($_GET['id']);
$id_user = $_SESSION['id_nguoi_dung'];

// 2. Kiểm tra quyền sở hữu và trạng thái đơn (Chỉ cho sửa khi 'Chờ duyệt')
$sql = "SELECT * FROM don_hang WHERE id = $id_don AND user_id = '$id_user' AND (trang_thai = 'Chờ duyệt' OR trang_thai = 'cho_duyet')";
$res = mysqli_query($ket_noi, $sql);
$don_hang = mysqli_fetch_assoc($res);

if (!$don_hang) { 
    die("<div class='container mt-5 alert alert-danger'>Không tìm thấy đơn hàng hoặc đơn đã được duyệt/giao, không thể chỉnh sửa.</div>"); 
}

// 3. XỬ LÝ LƯU TẤT CẢ THAY ĐỔI
if (isset($_POST['btn_save_all'])) {
    $ho_ten = mysqli_real_escape_string($ket_noi, $_POST['ho_ten']);
    $sdt = mysqli_real_escape_string($ket_noi, $_POST['sdt']);
    $dia_chi = mysqli_real_escape_string($ket_noi, $_POST['dia_chi']);

    // Cập nhật thông tin nhận hàng
    mysqli_query($ket_noi, "UPDATE don_hang SET ho_ten='$ho_ten', so_dien_thoai='$sdt', dia_chi='$dia_chi' WHERE id = $id_don");

    // Cập nhật số lượng từng sản phẩm
    if (isset($_POST['qty'])) {
        foreach ($_POST['qty'] as $id_ct => $soluong) {
            $id_ct = intval($id_ct);
            $soluong = max(1, intval($soluong));
            mysqli_query($ket_noi, "UPDATE chi_tiet_don_hang SET so_luong = $soluong WHERE id = $id_ct AND id_don_hang = $id_don");
        }
    }

    // Tính toán lại tổng tiền đơn hàng
    mysqli_query($ket_noi, "UPDATE don_hang SET tong_tien = (SELECT COALESCE(SUM(so_luong * gia), 0) FROM chi_tiet_don_hang WHERE id_don_hang = $id_don) WHERE id = $id_don");

    echo "<script>alert('Đã lưu tất cả thay đổi!'); window.location.href='lich_su_don_hang.php';</script>";
}

// 4. XỬ LÝ THÊM MÓN MỚI (Từ Modal)
if (isset($_POST['btn_add_product'])) {
    $id_sp = intval($_POST['id_sp']);
    $sl_them = intval($_POST['sl_them']);
    
    // Lấy giá sản phẩm hiện tại
    $sp_query = mysqli_query($ket_noi, "SELECT gia FROM san_pham WHERE id = $id_sp");
    $sp_data = mysqli_fetch_assoc($sp_query);
    $gia_hien_tai = $sp_data['gia'];

    // Kiểm tra xem sản phẩm đã có trong đơn hàng chưa
    $check_exist = mysqli_query($ket_noi, "SELECT id FROM chi_tiet_don_hang WHERE id_don_hang = $id_don AND id_san_pham = $id_sp");
    if (mysqli_num_rows($check_exist) > 0) {
        mysqli_query($ket_noi, "UPDATE chi_tiet_don_hang SET so_luong = so_luong + $sl_them WHERE id_don_hang = $id_don AND id_san_pham = $id_sp");
    } else {
        mysqli_query($ket_noi, "INSERT INTO chi_tiet_don_hang (id_don_hang, id_san_pham, so_luong, gia) VALUES ($id_don, $id_sp, $sl_them, $gia_hien_tai)");
    }
    
    // Cập nhật lại tổng tiền đơn hàng
    mysqli_query($ket_noi, "UPDATE don_hang SET tong_tien = (SELECT COALESCE(SUM(so_luong * gia), 0) FROM chi_tiet_don_hang WHERE id_don_hang = $id_don) WHERE id = $id_don");
    header("Location: sua_don_hang_user.php?id=$id_don");
    exit();
}

// 5. Xử lý Xóa sản phẩm
if (isset($_GET['action']) && $_GET['action'] == 'xoa_sp') {
    $id_ct = intval($_GET['id_ct']);
    mysqli_query($ket_noi, "DELETE FROM chi_tiet_don_hang WHERE id = $id_ct AND id_don_hang = $id_don");
    mysqli_query($ket_noi, "UPDATE don_hang SET tong_tien = (SELECT COALESCE(SUM(so_luong * gia), 0) FROM chi_tiet_don_hang WHERE id_don_hang = $id_don) WHERE id = $id_don");
    header("Location: sua_don_hang_user.php?id=$id_don");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chỉnh sửa đơn hàng #<?php echo $id_don; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <form method="POST">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-success">CHỈNH SỬA ĐƠN #<?php echo $id_don; ?></h3>
            <div>
                <a href="lich_su_don_hang.php" class="btn btn-outline-secondary me-2 shadow-sm">Quay lại</a>
                <button type="submit" name="btn_save_all" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-check-all"></i> LƯU THAY ĐỔI
                </button>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow-sm border-0">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Thông tin nhận hàng</h5>
                    <div class="mb-3">
                        <label class="small fw-bold">Họ tên</label>
                        <input type="text" name="ho_ten" class="form-control" value="<?php echo htmlspecialchars($don_hang['ho_ten']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Số điện thoại</label>
                        <input type="text" name="sdt" class="form-control" value="<?php echo htmlspecialchars($don_hang['so_dien_thoai']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Địa chỉ</label>
                        <textarea name="dia_chi" class="form-control" rows="4" required><?php echo htmlspecialchars($don_hang['dia_chi']); ?></textarea>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card p-4 shadow-sm border-0">
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <h5 class="fw-bold">Sản phẩm trong đơn</h5>
                        <button type="button" class="btn btn-sm btn-success rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addProModal">
                            <i class="bi bi-plus"></i> Thêm món mới
                        </button>
                    </div>
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Tên sản phẩm</th>
                                <th width="120" class="text-center">Số lượng</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-end">Thành tiền</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql_ct = "SELECT ct.*, sp.ten_sp FROM chi_tiet_don_hang ct 
                                       JOIN san_pham sp ON ct.id_san_pham = sp.id WHERE ct.id_don_hang = $id_don";
                            $res_ct = mysqli_query($ket_noi, $sql_ct);
                            if(mysqli_num_rows($res_ct) == 0):
                                echo "<tr><td colspan='5' class='text-center text-muted'>Đơn hàng trống. Hãy thêm sản phẩm!</td></tr>";
                            endif;
                            while ($item = mysqli_fetch_assoc($res_ct)):
                                $thanh_tien = $item['so_luong'] * $item['gia'];
                            ?>
                            <tr class="product-row">
                                <td><?php echo $item['ten_sp']; ?></td>
                                <td>
                                    <input type="number" name="qty[<?php echo $item['id']; ?>]" 
                                           class="form-control form-control-sm text-center qty-input" 
                                           value="<?php echo $item['so_luong']; ?>" min="1" 
                                           data-price="<?php echo $item['gia']; ?>">
                                </td>
                                <td class="text-end"><?php echo number_format($item['gia']); ?>đ</td>
                                <td class="text-end fw-bold text-danger total-item">
                                    <?php echo number_format($thanh_tien); ?>đ
                                </td>
                                <td class="text-end">
                                    <a href="sua_don_hang_user.php?id=<?php echo $id_don; ?>&action=xoa_sp&id_ct=<?php echo $item['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Xóa sản phẩm này?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="addProModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Thêm sản phẩm vào đơn</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="small fw-bold">Chọn sản phẩm</label>
            <select name="id_sp" class="form-select" required>
                <option value="">-- Chọn sản phẩm --</option>
                <?php
                $sp_list = mysqli_query($ket_noi, "SELECT id, ten_sp, gia FROM san_pham ORDER BY ten_sp ASC");
                while($sp = mysqli_fetch_assoc($sp_list)){
                    echo "<option value='{$sp['id']}'>{$sp['ten_sp']} - ".number_format($sp['gia'])."đ</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="small fw-bold">Số lượng</label>
            <input type="number" name="sl_them" class="form-control" value="1" min="1" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <button type="submit" name="btn_add_product" class="btn btn-success px-4">Thêm ngay</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// XỬ LÝ TỰ ĐỘNG CẬP NHẬT THÀNH TIỀN KHI TĂNG SỐ LƯỢNG TRÊN GIAO DIỆN
document.querySelectorAll('.qty-input').forEach(input => {
    input.addEventListener('change', function() {
        let qty = parseInt(this.value);
        const price = parseFloat(this.getAttribute('data-price'));
        const row = this.closest('.product-row');
        const totalDisplay = row.querySelector('.total-item');
        
        if (isNaN(qty) || qty < 1) {
            qty = 1;
            this.value = 1;
        }

        const newTotal = qty * price;
        totalDisplay.innerText = new Intl.NumberFormat('vi-VN').format(newTotal) + 'đ';
    });
});
</script>
</body>
</html>