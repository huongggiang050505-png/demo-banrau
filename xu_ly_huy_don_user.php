<?php
session_start();
include 'ket_noi.php';

if (!isset($_SESSION['id_nguoi_dung'])) {
    header("Location: dang_nhap.php");
    exit();
}

$id_don = isset($_GET['id']) ? intval($_GET['id']) : 0;
$id_user = $_SESSION['id_nguoi_dung'];

// 1. Kiểm tra đơn hàng thuộc User và đang ở trạng thái chờ
$sql_check = "SELECT trang_thai FROM don_hang WHERE id = $id_don AND user_id = '$id_user'";
$res_check = mysqli_query($ket_noi, $sql_check);
$don_hang = mysqli_fetch_assoc($res_check);

if (!$don_hang) {
    echo "<script>alert('Lỗi: Không tìm thấy đơn hàng!'); window.location.href='lich_su_don_hang.php';</script>";
    exit();
}

$trang_thai = trim($don_hang['trang_thai']);
// Khớp với giá trị Enum trong database của bạn
if ($trang_thai == 'Chờ duyệt' || $trang_thai == 'cho_duyet') {
    
    mysqli_begin_transaction($ket_noi);

    try {
        // Bước A: Hoàn trả số lượng sản phẩm vào kho
        $sql_items = "SELECT id_san_pham, so_luong FROM chi_tiet_don_hang WHERE id_don_hang = $id_don";
        $res_items = mysqli_query($ket_noi, $sql_items);
        
        while ($item = mysqli_fetch_assoc($res_items)) {
            $id_sp = $item['id_san_pham'];
            $qty = $item['so_luong'];
            mysqli_query($ket_noi, "UPDATE san_pham SET so_luong = so_luong + $qty WHERE id = $id_sp");
        }

        // Bước B: Cập nhật trạng thái thành 'Đã hủy'
        mysqli_query($ket_noi, "UPDATE don_hang SET trang_thai = 'Đã hủy' WHERE id = $id_don");

        mysqli_commit($ket_noi);
        echo "<script>alert('Thành công: Đơn hàng #$id_don đã được hủy!'); window.location.href='lich_su_don_hang.php';</script>";

    } catch (Exception $e) {
        mysqli_rollback($ket_noi);
        echo "<script>alert('Lỗi hệ thống!'); window.location.href='lich_su_don_hang.php';</script>";
    }
} else {
    echo "<script>alert('Không thể hủy đơn hàng này.'); window.location.href='lich_su_don_hang.php';</script>";
}
?>