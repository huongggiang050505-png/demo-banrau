<?php
session_start();
include 'ket_noi.php';

if (isset($_POST['gui_lien_he'])) {
    // 1. Lấy dữ liệu và bảo mật (XSS/SQL Injection)
    $ho_ten = mysqli_real_escape_string($ket_noi, $_POST['ho_ten']);
    $email = mysqli_real_escape_string($ket_noi, $_POST['email']);
    $sdt = mysqli_real_escape_string($ket_noi, $_POST['so_dien_thoai']);
    $noi_dung = mysqli_real_escape_string($ket_noi, $_POST['noi_dung']);

    // 2. Kiểm tra dữ liệu bắt buộc
    if (!empty($ho_ten) && !empty($noi_dung)) {
        // Mặc định trạng thái tin nhắn là 'Chưa xử lý' cho Admin
        $sql = "INSERT INTO lien_he (ho_ten, email, so_dien_thoai, noi_dung, trang_thai) 
                VALUES ('$ho_ten', '$email', '$sdt', '$noi_dung', 'Chưa xử lý')";
        
        if (mysqli_query($ket_noi, $sql)) {
            // Chuyển hướng về trang lien_he.php kèm tham số msg=success để hiển thị thông báo cảm ơn
            header("Location:index.php");
            exit();
        } else {
            // Hiển thị lỗi hệ thống nếu có
            echo "Lỗi hệ thống: " . mysqli_error($ket_noi);
        }
    } else {
        // Quay lại trang trước nếu thiếu dữ liệu
        header("Location: lien_he.php?msg=error");
        exit();
    }
} else {
    // Nếu truy cập trực tiếp file này mà không qua Form POST
    header("Location: lien_he.php");
    exit();
}
?>