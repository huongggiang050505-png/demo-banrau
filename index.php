<?php
session_start();
include 'ket_noi.php';

// Tính tổng giỏ hàng cho Header
$tong_sl_gio = 0;
if (isset($_SESSION['gio_hang'])) {
    foreach ($_SESSION['gio_hang'] as $sl) { $tong_sl_gio += $sl; }
}

include 'layouts/header.php'; 
?>

<div class="container mt-4">
    <div id="bannerFarmi" class="carousel slide shadow-sm mb-5" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#bannerFarmi" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#bannerFarmi" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#bannerFarmi" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner rounded-4">
            <div class="carousel-item active" data-bs-interval="3000">
                <div class="banner-overlay d-flex align-items-center" style="background-image: url('img/banner1.jpg');">
                    <div class="container banner-content ms-md-5">
                        <h1 class="display-4 fw-bold">Nông Sản Sạch Farmi</h1>
                        <p class="fs-5">Tươi ngon từ nông trại đến bàn ăn gia đình.</p>
                        <a href="san_pham.php" class="btn btn-success btn-lg px-4 fw-bold shadow">MUA NGAY</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item" data-bs-interval="3000">
                <div class="banner-overlay d-flex align-items-center" style="background-image: url('img/banner2.jpg');">
                    <div class="container banner-content ms-md-5">
                        <h1 class="display-4 fw-bold">Ưu Đãi Hữu Cơ</h1>
                        <p class="fs-5">Giảm giá 20% cho các đơn hàng rau xanh tuần này.</p>
                        <a href="khuyen_mai.php" class="btn btn-warning btn-lg px-4 fw-bold text-white shadow">XEM CHI TIẾT</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item" data-bs-interval="3000">
                <div class="banner-overlay d-flex align-items-center" style="background-image: url('img/banner3.jpg');">
                    <div class="container banner-content ms-md-5">
                        <h1 class="display-4 fw-bold">Giao Hàng Siêu Tốc</h1>
                        <p class="fs-5">Miễn phí vận chuyển cho đơn hàng từ 500k trong nội thành.</p>
                        <a href="san_pham.php" class="btn btn-info btn-lg px-4 fw-bold text-white shadow">TÌM HIỂU THÊM</a>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerFarmi" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerFarmi" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <h3 class="fw-bold text-dark border-start border-5 border-success ps-3 mb-4">SẢN PHẨM MỚI NHẤT</h3>

<div class="row g-4">
    <?php
    // Thiết lập ngày hiện tại để kiểm tra thời hạn khuyến mãi
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    $today = date('Y-m-d');

    // SQL lấy sản phẩm và thông tin khuyến mãi (nếu có và còn hạn)
    // Đảm bảo bảng san_pham của bạn có cột 'so_luong'
    $sql = "SELECT sp.*, km.gia_tri_giam, km.don_vi 
            FROM san_pham sp 
            LEFT JOIN khuyen_mai km ON sp.id = km.id_san_pham 
                 AND '$today' BETWEEN km.ngay_bat_dau AND km.ngay_ket_thuc
            ORDER BY sp.id DESC 
            LIMIT 8";
            
    $res = mysqli_query($ket_noi, $sql);
    
    while ($sp = mysqli_fetch_assoc($res)): 
        // 1. Logic tính giá
        $gia_goc = $sp['gia'];
        $gia_hien_tai = $gia_goc;
        $co_km = false;

        if (!empty($sp['gia_tri_giam'])) {
            $co_km = true;
            if ($sp['don_vi'] == 'percent') {
                $gia_hien_tai = $gia_goc - ($gia_goc * $sp['gia_tri_giam'] / 100);
            } else {
                $gia_hien_tai = $gia_goc - $sp['gia_tri_giam'];
            }
        }

        // 2. Kiểm tra trạng thái kho hàng
        $het_hang = ($sp['so_luong'] <= 0);
    ?>
        <div class="col-md-3">
            <div class="product-card shadow-sm p-3 bg-white rounded h-100 <?php echo $het_hang ? 'opacity-75' : ''; ?>">
                <div class="position-relative">
                    <img src="img/<?php echo $sp['hinh_anh']; ?>" class="w-100 rounded" style="height:200px; object-fit:cover;" alt="<?php echo $sp['ten_sp']; ?>">
                    
                    <?php if($co_km && !$het_hang): ?>
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2 shadow-sm">
                            -<?php echo ($sp['don_vi'] == 'percent') ? $sp['gia_tri_giam'].'%' : number_format($sp['gia_tri_giam']).'đ'; ?>
                        </span>
                    <?php endif; ?>

                    <?php if($het_hang): ?>
                        <div class="position-absolute top-50 start-50 translate-middle w-100 text-center">
                            <span class="badge bg-dark px-3 py-2 fs-6 opacity-100 shadow">HẾT HÀNG</span>
                        </div>
                    <?php endif; ?>
                </div>

                <h6 class="fw-bold mt-3 text-truncate"><?php echo $sp['ten_sp']; ?></h6>
                
                <div class="mb-3">
                    <?php if($co_km): ?>
                        <span class="text-muted text-decoration-line-through small me-2"><?php echo number_format($gia_goc, 0, ',', '.'); ?>đ</span>
                        <span class="text-danger fw-bold fs-5"><?php echo number_format($gia_hien_tai, 0, ',', '.'); ?>đ</span>
                    <?php else: ?>
                        <span class="text-success fw-bold fs-5"><?php echo number_format($gia_goc, 0, ',', '.'); ?>đ</span>
                    <?php endif; ?>
                </div>

                <div class="d-flex gap-2">
                    <?php if(!$het_hang): ?>
                        <a href="them_gio_hang.php?id=<?php echo $sp['id']; ?>" class="btn-add flex-fill text-center text-decoration-none py-2 bg-success text-white rounded">Thêm</a>
                    <?php else: ?>
                        <button class="btn btn-secondary flex-fill py-2 rounded" disabled>Tạm hết</button>
                    <?php endif; ?>
                    
                    <a href="chi_tiet_san_pham.php?id=<?php echo $sp['id']; ?>" class="btn-detail flex-fill text-center text-decoration-none py-2 border border-success text-success rounded">Chi tiết</a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>
</div>

<?php include 'layouts/footer.php'; ?>