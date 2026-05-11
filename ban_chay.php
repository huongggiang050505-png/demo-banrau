<?php
session_start();
include 'ket_noi.php';

// Thiết lập múi giờ và ngày hiện tại
date_default_timezone_set('Asia/Ho_Chi_Minh');
$today = date('Y-m-d');

// Tính tổng giỏ hàng cho Header
$tong_sl_gio = 0;
if (isset($_SESSION['gio_hang'])) {
    foreach ($_SESSION['gio_hang'] as $sl) { $tong_sl_gio += $sl; }
}

// Truy vấn lấy Top sản phẩm bán chạy nhất kèm thông tin khuyến mãi
$sql_top = "SELECT sp.*, km.gia_tri_giam, km.don_vi, SUM(ct.so_luong) as tong_da_ban 
            FROM san_pham sp 
            JOIN chi_tiet_don_hang ct ON sp.id = ct.id_san_pham 
            LEFT JOIN khuyen_mai km ON sp.id = km.id_san_pham 
                 AND '$today' BETWEEN km.ngay_bat_dau AND km.ngay_ket_thuc
            GROUP BY sp.id 
            ORDER BY tong_da_ban DESC 
            LIMIT 12";

$res_top = mysqli_query($ket_noi, $sql_top);

include 'layouts/header.php'; 
?>

<style>
    :root { --mau-xanh: #78b413; --mau-do: #ff4757; }
    .badge-hot { 
        position: absolute; 
        top: 15px; 
        left: 15px; 
        background: linear-gradient(45deg, #ff416c, #ff4b2b); 
        color: white; 
        padding: 5px 15px; 
        border-radius: 20px; 
        font-weight: bold; 
        font-size: 0.8rem;
        z-index: 5;
        box-shadow: 0 4px 10px rgba(255, 65, 108, 0.4);
    }
    .badge-sale {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--mau-do);
        color: white;
        padding: 2px 10px;
        border-radius: 10px;
        font-weight: bold;
        font-size: 0.75rem;
        z-index: 5;
    }
    .sold-count {
        background: #f1f8e9;
        color: #2d4a22;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.85rem;
        display: inline-block;
        font-weight: 600;
    }
    .old-price { text-decoration: line-through; color: #aaa; font-size: 0.85rem; margin-right: 5px; }
    .price-new { color: var(--mau-do); font-weight: bold; font-size: 1.1rem; }
    
    /* Style cho sản phẩm hết hàng */
    .out-of-stock { opacity: 0.6; filter: grayscale(0.5); }
    .btn-secondary:disabled {
        background-color: #6c757d !important;
        border: none;
        opacity: 0.8;
        cursor: not-allowed;
    }
    .product-card {
        border-radius: 12px;
        padding: 15px;
        background: #fff;
        transition: 0.3s;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    .product-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
    }
</style>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">🔥 TOP SẢN PHẨM BÁN CHẠY NHẤT</h2>
        <p class="text-muted">Những sản phẩm tươi ngon được khách hàng tin dùng nhất tại Farmi</p>
        <div class="mx-auto" style="width: 80px; height: 4px; background: var(--mau-xanh); border-radius: 2px;"></div>
    </div>
    
    <div class="row g-4">
        <?php if (mysqli_num_rows($res_top) > 0): ?>
            <?php while ($sp = mysqli_fetch_assoc($res_top)): 
                // Logic tính giá khuyến mãi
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
                
                $is_out_of_stock = ($sp['so_luong'] <= 0);
            ?>
                <div class="col-md-3">
                    <div class="product-card shadow-sm border-0 position-relative h-100 d-flex flex-column <?php echo $is_out_of_stock ? 'out-of-stock' : ''; ?>">
                        <div class="badge-hot shadow-sm">
                            <i class="bi bi-fire"></i> HOT
                        </div>

                        <?php if($co_km): ?>
                            <div class="badge-sale">
                                -<?php echo ($sp['don_vi'] == 'percent') ? $sp['gia_tri_giam'].'%' : number_format($sp['gia_tri_giam']).'đ'; ?>
                            </div>
                        <?php endif; ?>
                        
                        <img src="img/<?php echo $sp['hinh_anh']; ?>" alt="<?php echo $sp['ten_sp']; ?>">
                        
                        <div class="mt-3 d-flex flex-column flex-grow-1">
                            <h6 class="fw-bold text-dark text-truncate"><?php echo $sp['ten_sp']; ?></h6>
                            
                            <div class="mb-2">
                                <?php if($co_km): ?>
                                    <span class="old-price"><?php echo number_format($gia_goc, 0, ',', '.'); ?>đ</span>
                                    <span class="price-new"><?php echo number_format($gia_hien_tai, 0, ',', '.'); ?>đ</span>
                                <?php else: ?>
                                    <p class="text-success fw-bold mb-0" style="font-size: 1.1rem;"><?php echo number_format($gia_goc, 0, ',', '.'); ?>đ</p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <span class="sold-count">
                                    <i class="bi bi-cart-check-fill me-1"></i> Đã bán: <?php echo $sp['tong_da_ban']; ?>
                                </span>
                            </div>
                            
                            <div class="d-flex gap-2 mt-auto">
                                <?php if(!$is_out_of_stock): ?>
                                    <a href="them_gio_hang.php?id=<?php echo $sp['id']; ?>" class="btn-add flex-fill text-decoration-none text-center py-2">
                                        Thêm
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary flex-fill fw-bold py-2" disabled>Hết hàng</button>
                                <?php endif; ?>

                                <a href="chi_tiet_san_pham.php?id=<?php echo $sp['id']; ?>" class="btn-detail flex-fill text-decoration-none text-center py-2 border border-primary text-primary rounded">
                                    Chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="p-5 bg-white rounded shadow-sm">
                    <i class="bi bi-box-seam fs-1 text-muted"></i>
                    <p class="mt-3 text-muted">Chưa có dữ liệu bán hàng. Hãy quay lại sau nhé!</p>
                    <a href="san_pham.php" class="btn btn-success mt-2">Xem tất cả sản phẩm</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>