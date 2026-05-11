<?php
session_start();
include 'ket_noi.php';

// Kiểm tra nếu người dùng nhấn nút thêm từ Modal
if (isset($_POST['btn_add_sp'])) {
    $id_don = intval($_POST['id_don']);
    $id_sp = intval($_POST['id_san_pham']);
    $sl_them = intval($_POST['sl_them']);

    if ($id_sp <= 0 || $sl_them <= 0) {
        die("Dữ liệu không hợp lệ.");
    }

    // 1. Lấy thông tin giá bán và tên sản phẩm từ bảng san_pham
    // Lưu ý: Đổi 'gia' thành tên cột giá trong DB của bạn (vd: gia_ban, gia_sp)
    $sql_sp = "SELECT gia FROM san_pham WHERE id = $id_sp";
    $res_sp = mysqli_query($ket_noi, $sql_sp);
    $sp = mysqli_fetch_assoc($res_sp);

    if (!$sp) {
        die("Sản phẩm không tồn tại.");
    }

    $gia = $sp['gia'];

    // 2. Kiểm tra xem sản phẩm này đã có trong chi tiết đơn hàng này chưa
    $sql_check = "SELECT id, so_luong FROM chi_tiet_don_hang 
                  WHERE id_don_hang = $id_don AND id_san_pham = $id_sp";
    $res_check = mysqli_query($ket_noi, $sql_check);

    if (mysqli_num_rows($res_check) > 0) {
        // Nếu đã có -> Cập nhật cộng dồn số lượng
        $row_check = mysqli_fetch_assoc($res_check);
        $id_ct_cu = $row_check['id'];
        $sl_moi = $row_check['so_luong'] + $sl_them;

        $sql_update_qty = "UPDATE chi_tiet_don_hang SET so_luong = $sl_moi 
                           WHERE id = $id_ct_cu";
        mysqli_query($ket_noi, $sql_update_qty);
    } else {
        // Nếu chưa có -> Thêm dòng mới vào chi tiết đơn hàng
        $sql_insert = "INSERT INTO chi_tiet_don_hang (id_don_hang, id_san_pham, so_luong, gia) 
                       VALUES ($id_don, $id_sp, $sl_them, $gia)";
        mysqli_query($ket_noi, $sql_insert);
    }

    // 3. Cập nhật lại TỔNG TIỀN (tong_tien) trong bảng don_hang
    $sql_update_total = "UPDATE don_hang SET tong_tien = (
        SELECT SUM(so_luong * gia) 
        FROM chi_tiet_don_hang 
        WHERE id_don_hang = $id_don
    ) WHERE id = $id_don";
    
    mysqli_query($ket_noi, $sql_update_total);

    // 4. Quay lại trang sửa đơn hàng với thông báo thành công
    echo "<script>
            alert('Đã thêm sản phẩm vào đơn hàng!');
            window.location.href = 'sua_don_hang_user.php?id=$id_don';
          </script>";
    exit();
} else {
    // Nếu truy cập trực tiếp file này mà không qua form
    header("Location: lich_su_don_hang.php");
    exit();
}
?>