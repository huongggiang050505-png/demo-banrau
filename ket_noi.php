<?php
$ten_may_chu = "localhost";
$tai_khoan_db = "root";
$mat_khau_db = "123456";
$ten_co_so_du_lieu = "raucu";

$ket_noi = mysqli_connect($ten_may_chu, $tai_khoan_db, $mat_khau_db, $ten_co_so_du_lieu);

if (!$ket_noi) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
mysqli_set_charset($ket_noi, "utf8");
?>