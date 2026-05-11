<?php
session_start();
include 'ket_noi.php';

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['id_nguoi_dung'])) {
    header("Location: dang_nhap.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_don_hang = intval($_GET['id']);
    $id_user = $_SESSION['id_nguoi_dung'];

    // 2. Kiểm tra xem đơn hàng có đúng của User này và đang ở trạng thái Chờ duyệt không
    $check_sql = "SELECT * FROM don_hang WHERE id = $id_don_hang AND user_id = '$id_user' AND trang_thai = 'Chờ duyệt'";
    $check_res = mysqli_query($ket_noi, $check_sql);

    if (mysqli_num_rows($check_res) > 0) {
        // 3. Cập nhật trạng thái thành 'Đã hủy'
        $sql_huy = "UPDATE don_hang SET trang_thai = 'Đã hủy' WHERE id = $id_don_hang";
        
        if (mysqli_query($ket_noi, $sql_huy)) {
            echo "<script>alert('Hủy đơn hàng thành công!'); window.location='lich_su_don_hang.php';</script>";
        } else {
            echo "Lỗi: " . mysqli_error($ket_noi);
        }
    } else {
        echo "<script>alert('Không thể hủy đơn hàng này (Đơn đã được duyệt hoặc không tồn tại)!'); window.location='lich_su_don_hang.php';</script>";
    }
} else {
    header("Location: lich_su_don_hang.php");
}
?>