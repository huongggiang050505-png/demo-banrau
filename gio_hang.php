<?php
session_start();
include 'ket_noi.php';

// --- HÀM HỖ TRỢ TÍNH GIÁ KHUYẾN MÃI ---
function lay_gia_khuyen_mai($id_sp, $gia_goc, $ket_noi) {
    $sql = "SELECT gia_tri_giam, don_vi FROM khuyen_mai 
            WHERE id_san_pham = $id_sp 
            AND NOW() BETWEEN ngay_bat_dau AND ngay_ket_thuc LIMIT 1";
    $res = mysqli_query($ket_noi, $sql);
    if ($km = mysqli_fetch_assoc($res)) {
        return ($km['don_vi'] == 'percent') 
            ? $gia_goc - ($gia_goc * $km['gia_tri_giam'] / 100) 
            : $gia_goc - $km['gia_tri_giam'];
    }
    return $gia_goc;
}

// 1. XỬ LÝ AJAX (Cập nhật số lượng & Kiểm tra kho)
if (isset($_POST['id_update']) && isset($_POST['sl_update'])) {
    $id = intval($_POST['id_update']);
    $sl = intval($_POST['sl_update']);
    
    // Lấy tồn kho thực tế từ DB
    $sql_check = "SELECT so_luong FROM san_pham WHERE id = $id";
    $res_check = mysqli_query($ket_noi, $sql_check);
    $row_check = mysqli_fetch_assoc($res_check);
    $ton_kho_that = $row_check['so_luong'];

    if ($sl <= 0) {
        unset($_SESSION['gio_hang'][$id]);
    } else {
        // GIỮ NGUYÊN XỬ LÝ: Chặn không cho vượt quá tồn kho
        if ($sl > $ton_kho_that) {
            $sl = $ton_kho_that;
        }
        $_SESSION['gio_hang'][$id] = $sl;
    }

    // Tính toán lại các con số để trả về cho giao diện
    $tong_cong = 0;
    $thanh_tien_moi = 0;
    
    if (!empty($_SESSION['gio_hang'])) {
        foreach ($_SESSION['gio_hang'] as $key => $value) {
            $sql_sp = "SELECT gia FROM san_pham WHERE id = $key";
            $res_sp = mysqli_query($ket_noi, $sql_sp);
            $sp = mysqli_fetch_assoc($res_sp);
            
            $gia_hien_tai = lay_gia_khuyen_mai($key, $sp['gia'], $ket_noi);
            $tt = $gia_hien_tai * $value;
            $tong_cong += $tt;
            if ($key == $id) $thanh_tien_moi = $tt;
        }
    }

    echo json_encode([
        'thanh_tien' => number_format($thanh_tien_moi, 0, ',', '.') . 'đ',
        'tong_cong' => number_format($tong_cong, 0, ',', '.') . 'đ',
        'so_luong_thuc' => $sl // Trả về để JS cập nhật lại ô nhập
    ]);
    exit;
}

// 2. XỬ LÝ XÓA SẢN PHẨM
if (isset($_GET['xoa'])) {
    $id_xoa = intval($_GET['xoa']);
    unset($_SESSION['gio_hang'][$id_xoa]);
    header("Location: gio_hang.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - Farmi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        .khung-gio-hang { max-width: 950px; margin: 30px auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { color: #78b413; border-bottom: 2px solid #78b413; padding-bottom: 15px; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #f4f4f4; padding: 12px; text-align: left; color: #333; }
        td { padding: 15px 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .btn-quay-lai { display: inline-block; padding: 10px 20px; background-color: #78b413; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; transition: 0.3s; }
        .btn-quay-lai:hover { background-color: #5e8d0f; }
        .ton-kho-tag { font-size: 11px; color: #888; display: block; margin-top: 4px; }
        input[type="number"] { padding: 5px; border: 1px solid #ddd; border-radius: 4px; }
    </style>
</head>
<body>

<div class="khung-gio-hang">
    <h2><i class="bi bi-cart3"></i> GIỎ HÀNG CỦA BẠN</h2>
    
    <table>
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $tong_cong = 0;
            if (!empty($_SESSION['gio_hang'])) {
                foreach ($_SESSION['gio_hang'] as $id => $so_luong) {
                    $id = intval($id);
                    $sql = "SELECT * FROM san_pham WHERE id = $id";
                    $res = mysqli_query($ket_noi, $sql);
                    if ($sp = mysqli_fetch_assoc($res)) {
                        $ton_kho = $sp['so_luong'];
                        $gia_goc = $sp['gia'];
                        $gia_ban = lay_gia_khuyen_mai($id, $gia_goc, $ket_noi);
                        $thanh_tien = $gia_ban * $so_luong;
                        $tong_cong += $thanh_tien;
            ?>
            <tr id="row-<?php echo $id; ?>">
                <td>
                    <strong><?php echo $sp['ten_sp']; ?></strong>
                    <span class="ton-kho-tag">Kho còn: <?php echo $ton_kho; ?></span>
                </td>
                <td>
                    <?php if ($gia_ban < $gia_goc): ?>
                        <del style="color: #999; font-size: 0.85em;"><?php echo number_format($gia_goc, 0, ',', '.'); ?>đ</del><br>
                        <span style="color: #e74c3c; font-weight: bold;"><?php echo number_format($gia_ban, 0, ',', '.'); ?>đ</span>
                    <?php else: ?>
                        <?php echo number_format($gia_goc, 0, ',', '.'); ?>đ
                    <?php endif; ?>
                </td>
                <td>
                    <input type="number" 
                           class="ajax-update-sl" 
                           data-id="<?php echo $id; ?>" 
                           data-max="<?php echo $ton_kho; ?>"
                           value="<?php echo $so_luong; ?>" 
                           min="1" 
                           max="<?php echo $ton_kho; ?>"
                           style="width: 70px; text-align: center;">
                </td>
                <td style="font-weight: bold; color: #333;" class="thanh-tien-val">
                    <?php echo number_format($thanh_tien, 0, ',', '.'); ?>đ
                </td>
                <td>
                    <a href="gio_hang.php?xoa=<?php echo $id; ?>" 
                       onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')" 
                       style="color: #e74c3c; text-decoration: none;">
                       <i class="bi bi-trash"></i> Xóa
                    </a>
                </td>
            </tr>
            <?php
                    }
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center; padding: 40px; color: #888;'>Giỏ hàng của bạn đang trống!</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 2px solid #eee; padding-top: 20px;">
        <a href="index.php" class="btn-quay-lai">
            <i class="bi bi-arrow-left"></i> Tiếp tục mua hàng
        </a>
        
        <?php if ($tong_cong > 0): ?>
        <div style="text-align: right;">
            <p style="margin: 0; font-size: 16px;">Tổng thanh toán:</p>
            <h3 id="tong-cong-hien-thi" style="color: #78b413; margin: 5px 0 15px 0;">
                <?php echo number_format($tong_cong, 0, ',', '.'); ?>đ
            </h3>
            <a href="thanh_toan.php" style="background: #ff5722; color: white; padding: 12px 25px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;">
                Tiến hành thanh toán <i class="bi bi-chevron-right"></i>
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.ajax-update-sl').on('change keyup', function() {
        var input = $(this);
        var id_sp = input.data('id');
        var sl_moi = parseInt(input.val());
        var max_ton_kho = parseInt(input.data('max'));
        var current_row = input.closest('tr');

        // KIỂM TRA TẠI CLIENT: Nếu nhập quá số lượng tồn
        if (sl_moi > max_ton_kho) {
            Swal.fire({
                icon: 'warning',
                title: 'Số lượng không đủ',
                text: 'Xin lỗi, kho chỉ còn ' + max_ton_kho + ' sản phẩm.',
                confirmButtonColor: '#78b413'
            });
            sl_moi = max_ton_kho;
            input.val(max_ton_kho);
        }

        if (sl_moi > 0) {
            $.ajax({
                url: 'gio_hang.php',
                method: 'POST',
                data: {
                    id_update: id_sp,
                    sl_update: sl_moi
                },
                success: function(response) {
                    var data = JSON.parse(response);
                    // Cập nhật thành tiền từng dòng
                    current_row.find('.thanh-tien-val').text(data.thanh_tien);
                    // Cập nhật tổng cộng giỏ hàng
                    $('#tong-cong-hien-thi').text(data.tong_cong);
                    // Cập nhật lại giá trị ô input từ kết quả server (để đồng bộ)
                    input.val(data.so_luong_thuc);
                }
            });
        }
    });
});
</script>

</body>
</html>