<?php
include '../ket_noi.php';
session_start();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $sql_delete = "DELETE FROM nha_cung_cap WHERE id = $id";
    if (mysqli_query($ket_noi, $sql_delete)) {
        echo "<script>alert('Đã xóa nhà cung cấp!'); window.location.href='quan_ly_nha_cung_cap.php';</script>";
    } else {
        echo "Lỗi khi xóa: " . mysqli_error($ket_noi);
    }
} else {
    header("Location: quan_ly_nha_cung_cap.php");
}
?>