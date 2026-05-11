<?php
session_start();
include 'ket_noi.php';

// 1. Bảo mật: Chỉ admin mới được thực hiện xóa
if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 2. Kiểm tra ID cần xóa
if (isset($_GET['id'])) {
    $id_can_xoa = intval($_GET['id']);
    
    // Không cho phép Admin tự xóa chính tài khoản đang đăng nhập
    if (isset($_SESSION['id_nguoi_dung']) && $id_can_xoa == $_SESSION['id_nguoi_dung']) {
        $_SESSION['msg'] = "error|Bạn không thể tự xóa tài khoản của chính mình!";
    } else {
        // Thực hiện lệnh xóa tài khoản từ bảng 'users'
        $sql = "DELETE FROM users WHERE id = $id_can_xoa";
        
        if (mysqli_query($ket_noi, $sql)) {
            $_SESSION['msg'] = "success|Đã xóa tài khoản ID #$id_can_xoa thành công.";
        } else {
            // Nếu có lỗi (ví dụ: ràng buộc khóa ngoại với đơn hàng)
            $_SESSION['msg'] = "error|Lỗi: Không thể xóa tài khoản này (có thể do lịch sử đơn hàng).";
        }
    }
}

// 3. Quay lại trang quản lý tài khoản
header("Location: admin_tai_khoan.php");
exit();
?>