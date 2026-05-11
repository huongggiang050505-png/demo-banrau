<?php
session_start();
include 'ket_noi.php';

// --- HÀM HỖ TRỢ TÍNH GIÁ KHUYẾN MÃI (Giống file giỏ hàng) ---
function lay_gia_khuyen_mai($id_sp, $gia_goc, $ket_noi) {
    $sql = "SELECT gia_tri_giam, don_vi FROM khuyen_mai 
            WHERE id_san_pham = $id_sp 
            AND NOW() BETWEEN ngay_bat_dau AND ngay_ket_thuc LIMIT 1";
    $res = mysqli_query($ket_noi, $sql);
    if ($km = mysqli_fetch_assoc($res)) {
        if ($km['don_vi'] == 'percent') {
            return $gia_goc - ($gia_goc * $km['gia_tri_giam'] / 100);
        } else {
            return $gia_goc - $km['gia_tri_giam'];
        }
    }
    return $gia_goc;
}

if (isset($_POST['xac_nhan'])) {
    if (!isset($_SESSION['id_nguoi_dung'])) {
        echo "<script>alert('Vui lòng đăng nhập để đặt hàng!'); window.location.href='dang_nhap.php';</script>";
        exit();
    }

    $user_id = $_SESSION['id_nguoi_dung']; 
    $ho_ten = mysqli_real_escape_string($ket_noi, $_POST['ho_ten']);
    $sdt = mysqli_real_escape_string($ket_noi, $_POST['sdt']);
    $email = isset($_POST['email']) ? mysqli_real_escape_string($ket_noi, $_POST['email']) : '';
    $dia_chi = mysqli_real_escape_string($ket_noi, $_POST['dia_chi']);
    
    $tong_tien_tam_tinh = 0;
    $loi_kho = [];
    $danh_sach_mua = []; // Lưu lại thông tin đã tính toán để chèn vào chi tiết đơn

    // 1. Kiểm tra kho và tính tổng tiền sản phẩm (đã trừ KM sản phẩm)
    foreach ($_SESSION['gio_hang'] as $id_sp => $sl) {
        $id_sp = intval($id_sp);
        $sql_check = "SELECT ten_sp, gia, so_luong FROM san_pham WHERE id = $id_sp";
        $res_check = mysqli_query($ket_noi, $sql_check);
        $sp_kho = mysqli_fetch_assoc($res_check);

        if ($sp_kho['so_luong'] < $sl) {
            $loi_kho[] = "Sản phẩm '{$sp_kho['ten_sp']}' không đủ hàng (Hiện còn: {$sp_kho['so_luong']}).";
        }

        // Tính giá bán thực tế (đã trừ khuyến mãi sản phẩm)
        $gia_ban_thuc_te = lay_gia_khuyen_mai($id_sp, $sp_kho['gia'], $ket_noi);
        $thanh_tien = $gia_ban_thuc_te * $sl;
        $tong_tien_tam_tinh += $thanh_tien;

        // Lưu vào mảng tạm để dùng sau khi insert đơn hàng thành công
        $danh_sach_mua[] = [
            'id' => $id_sp,
            'sl' => $sl,
            'gia' => $gia_ban_thuc_te
        ];
    }

    if (!empty($loi_kho)) {
        echo "<script>alert('".implode("\\n", $loi_kho)."'); window.history.back();</script>";
        exit();
    }

    // 2. Tính khuyến mãi trên Tổng Đơn Hàng (nếu có)
    $giam_gia_bill = 0;
    $sql_km_bill = "SELECT gia_tri_giam, don_vi FROM khuyen_mai WHERE loai_km = 'don_hang' AND NOW() BETWEEN ngay_bat_dau AND ngay_ket_thuc LIMIT 1";
    $res_km_bill = mysqli_query($ket_noi, $sql_km_bill);
    if ($km_b = mysqli_fetch_assoc($res_km_bill)) {
        if ($km_b['don_vi'] == 'percent') {
            $giam_gia_bill = ($tong_tien_tam_tinh * $km_b['gia_tri_giam'] / 100);
        } else {
            $giam_gia_bill = $km_b['gia_tri_giam'];
        }
    }

    $tong_tien_cuoi_cung = $tong_tien_tam_tinh - $giam_gia_bill;
    if($tong_tien_cuoi_cung < 0) $tong_tien_cuoi_cung = 0; // Tránh tiền âm

    $ngay_dat = date('Y-m-d H:i:s');
    $trang_thai = 'Chờ duyệt'; 

    // 3. Lưu đơn hàng
    $sql_don_hang = "INSERT INTO don_hang (user_id, ho_ten, so_dien_thoai, email, dia_chi, tong_tien, ngay_dat, trang_thai) 
                     VALUES ('$user_id', '$ho_ten', '$sdt', '$email', '$dia_chi', '$tong_tien_cuoi_cung', '$ngay_dat', '$trang_thai')";

    if (mysqli_query($ket_noi, $sql_don_hang)) {
        $id_don_hang = mysqli_insert_id($ket_noi);

        // 4. Lưu chi tiết đơn hàng & Cập nhật kho
        foreach ($danh_sach_mua as $item) {
            $id_sp = $item['id'];
            $sl = $item['sl'];
            $gia_da_giam = $item['gia'];

            // Lưu giá đã giảm vào chi tiết đơn hàng
            $sql_ct = "INSERT INTO chi_tiet_don_hang (id_don_hang, id_san_pham, so_luong, gia) 
                       VALUES ($id_don_hang, $id_sp, $sl, $gia_da_giam)";
            mysqli_query($ket_noi, $sql_ct);

            // Cập nhật lại kho sản phẩm
            mysqli_query($ket_noi, "UPDATE san_pham SET so_luong = so_luong - $sl WHERE id = $id_sp");
        }

        unset($_SESSION['gio_hang']);
        echo "<script>alert('Đặt hàng thành công! Tổng tiền thanh toán: ".number_format($tong_tien_cuoi_cung)."đ'); window.location.href = 'index.php';</script>";
    } else {
        echo "Lỗi hệ thống: " . mysqli_error($ket_noi);
    }
}
?>