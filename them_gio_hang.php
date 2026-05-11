<?php
session_start();
include 'ket_noi.php';

$id_sp = 0;
$so_luong_them = 1;

// 1. Nhận dữ liệu (Hỗ trợ cả từ trang chủ GET và trang chi tiết POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_sp'])) {
    $id_sp = intval($_POST['id_sp']);
    $so_luong_them = isset($_POST['so_luong']) ? intval($_POST['so_luong']) : 1;
} elseif (isset($_GET['id'])) {
    $id_sp = intval($_GET['id']);
    $so_luong_them = 1;
}

if ($id_sp > 0) {
    // 2. Kiểm tra tồn kho
    $sql_check = "SELECT ten_sp, so_luong FROM san_pham WHERE id = $id_sp";
    $res_check = mysqli_query($ket_noi, $sql_check);
    $sp_kho = mysqli_fetch_assoc($res_check);

    if ($sp_kho) {
        if (!isset($_SESSION['gio_hang'])) {
            $_SESSION['gio_hang'] = array();
        }

        $sl_trong_gio = isset($_SESSION['gio_hang'][$id_sp]) ? $_SESSION['gio_hang'][$id_sp] : 0;
        $tong_sl_moi = $sl_trong_gio + $so_luong_them;

        // 3. Check lỗi: Nếu vượt quá kho
        if ($tong_sl_moi > $sp_kho['so_luong']) {
            echo "<script>
                alert('Sản phẩm \"{$sp_kho['ten_sp']}\" chỉ còn {$sp_kho['so_luong']} sản phẩm. Bạn không thể thêm thêm!');
                window.location.href = '" . $_SERVER['HTTP_REFERER'] . "';
            </script>";
            exit();
        } else {
            // Hợp lệ: Lưu vào session
            $_SESSION['gio_hang'][$id_sp] = $tong_sl_moi;
            
            // 4. Quay lại trang trước đó kèm mã status=success
            $referer = $_SERVER['HTTP_REFERER'];
            $connector = (strpos($referer, '?') !== false) ? "&" : "?";
            header("Location: " . $referer . $connector . "status=success");
            exit();
        }
    }
}
header("Location: index.php");
exit();
?>