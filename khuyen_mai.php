<?php
session_start();
include 'ket_noi.php';

// Tính tổng giỏ hàng cho Header (nếu cần)
$tong_sl_gio = 0;
if (isset($_SESSION['gio_hang'])) {
    foreach ($_SESSION['gio_hang'] as $sl) { $tong_sl_gio += $sl; }
}

include 'layouts/header.php'; 
?>

<style>
    .promo-badge-large {
        position: absolute;
        top: 15px; left: 15px;
        background: #ffc107;
        color: #000;
        padding: 5px 12px;
        border-radius: 8px;
        font-weight: bold;
        z-index: 5;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .old-price { text-decoration: line-through; color: #6c757d; font-size: 0.95rem; margin-right: 8px; }
    .new-price { color: #dc3545; font-weight: bold; font-size: 1.3rem; }
    .countdown-box {
        background: #fff0f0;
        border: 1px solid #ffcccc;
        border-radius: 8px;
        padding: 10px;
        margin-top: 15px;
        color: #d63384;
    }
    .timer-val { font-weight: 800; font-size: 1.1rem; }

    /* Style bổ sung cho trạng thái hết hàng */
    .out-of-stock {
        opacity: 0.6;
        filter: grayscale(0.5);
    }
    .btn-out-of-stock {
        background-color: #6c757d !important;
        color: white !important;
        cursor: not-allowed;
        border: none;
    }
</style>

<div class="container mt-5 mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-uppercase" style="color: #78b413;">🎁 Ưu Đãi Đang Diễn Ra</h2>
        <p class="text-muted">Đừng bỏ lỡ cơ hội sở hữu nông sản sạch với giá cực hời!</p>
        <hr class="mx-auto" style="width: 100px; height: 4px; background: #78b413;">
    </div>

    <div class="row g-4">
        <?php
        // Truy vấn danh sách sản phẩm đang có khuyến mãi (Lấy thêm cột so_luong)
        $sql = "SELECT sp.*, km.gia_tri_giam, km.don_vi, km.ngay_ket_thuc 
                FROM san_pham sp 
                JOIN khuyen_mai km ON sp.id = km.id_san_pham 
                WHERE km.trang_thai = 1 AND km.ngay_ket_thuc >= NOW() 
                ORDER BY km.ngay_ket_thuc ASC";
        $result = mysqli_query($ket_noi, $sql);

        if (mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)): 
                // Tính toán giá sau giảm
                $gia_giam = $row['gia'];
                if ($row['don_vi'] == 'vnd') {
                    $gia_giam = $row['gia'] - $row['gia_tri_giam'];
                } else {
                    $gia_giam = $row['gia'] - ($row['gia'] * ($row['gia_tri_giam'] / 100));
                }

                // Kiểm tra trạng thái hết hàng
                $is_out_of_stock = ($row['so_luong'] <= 0);
        ?>
            <div class="col-md-3">
                <div class="product-card shadow-sm position-relative <?php echo $is_out_of_stock ? 'out-of-stock' : ''; ?>">
                    <div class="promo-badge-large">
                        -<?php echo number_format($row['gia_tri_giam'], 0); ?><?php echo ($row['don_vi'] == 'vnd') ? 'đ' : '%'; ?>
                    </div>
                    
                    <img src="img/<?php echo $row['hinh_anh']; ?>" alt="<?php echo $row['ten_sp']; ?>">
                    
                    <h6 class="fw-bold text-truncate mt-2"><?php echo $row['ten_sp']; ?></h6>
                    
                    <div class="price-box my-2">
                        <span class="old-price"><?php echo number_format($row['gia'], 0, ',', '.'); ?>đ</span><br>
                        <span class="new-price"><?php echo number_format($gia_giam, 0, ',', '.'); ?>đ</span>
                    </div>

                    <div class="countdown-box text-center" data-time="<?php echo $row['ngay_ket_thuc']; ?>">
                        <small class="d-block mb-1 text-dark fw-bold">Kết thúc sau:</small>
                        <div class="timer-val">00:00:00:00</div>
                    </div>

                    <div class="product-actions mt-3">
                        <?php if (!$is_out_of_stock): ?>
                            <a href="them_gio_hang.php?id=<?php echo $row['id']; ?>" class="btn-add">MUA NGAY</a>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100 fw-bold py-2 btn-out-of-stock" disabled>HẾT HÀNG</button>
                        <?php endif; ?>
                        
                        <a href="chi_tiet_san_pham.php?id=<?php echo $row['id']; ?>" class="btn-detail text-center">CHI TIẾT</a>
                    </div>
                </div>
            </div>
        <?php endwhile; else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-gift fs-1 text-muted"></i>
                <h4 class="text-muted mt-3">Hiện tại chưa có chương trình khuyến mãi nào!</h4>
                <a href="san_pham.php" class="btn btn-success mt-3">Tiếp tục mua sắm</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    function startCountdown() {
        const boxes = document.querySelectorAll('.countdown-box');
        
        boxes.forEach(box => {
            const endTime = new Date(box.getAttribute('data-time')).getTime();
            const timerDisplay = box.querySelector('.timer-val');

            const x = setInterval(function() {
                const now = new Date().getTime();
                const distance = endTime - now;

                if (distance < 0) {
                    clearInterval(x);
                    timerDisplay.innerHTML = "ĐÃ KẾT THÚC";
                    box.style.background = "#eee";
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                let timeStr = "";
                if (days > 0) timeStr += days + "n ";
                timeStr += hours.toString().padStart(2, '0') + ":" + 
                           minutes.toString().padStart(2, '0') + ":" + 
                           seconds.toString().padStart(2, '0');

                timerDisplay.innerHTML = timeStr;
            }, 1000);
        });
    }

    $(document).ready(function() {
        startCountdown();
    });
</script>

<?php include 'layouts/footer.php'; ?>