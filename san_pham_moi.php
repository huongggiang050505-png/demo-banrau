<?php
session_start();
include 'ket_noi.php';

// Thiết lập múi giờ và lấy ngày hiện tại
date_default_timezone_set('Asia/Ho_Chi_Minh');
$today = date('Y-m-d');

// Truy vấn lấy 12 sản phẩm mới nhất kèm thông tin khuyến mãi (nếu có)
// Lấy thêm cột so_luong để kiểm tra trạng thái tồn kho
$sql_new = "SELECT sp.*, km.gia_tri_giam, km.don_vi 
            FROM san_pham sp 
            LEFT JOIN khuyen_mai km ON sp.id = km.id_san_pham 
                 AND '$today' BETWEEN km.ngay_bat_dau AND km.ngay_ket_thuc
            ORDER BY sp.id DESC 
            LIMIT 12";

$res_new = mysqli_query($ket_noi, $sql_new);

include 'layouts/header.php'; 
?>

<style>
    /* Đồng bộ Style hệ thống */
    .badge-new { 
        position: absolute; 
        top: 15px; 
        left: 15px; 
        background: linear-gradient(45deg, #007bff, #00d2ff); 
        color: white; 
        padding: 5px 15px; 
        border-radius: 20px; 
        font-weight: bold; 
        font-size: 0.8rem;
        z-index: 5;
        box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);
    }
    .badge-sale-new {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #ff4757;
        color: white;
        padding: 2px 10px;
        border-radius: 10px;
        font-weight: bold;
        font-size: 0.75rem;
        z-index: 5;
    }
    .date-added {
        background: #f0f4f8;
        color: #546e7a;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        display: inline-block;
        font-weight: 600;
    }
    .old-price { text-decoration: line-through; color: #aaa; font-size: 0.85rem; margin-right: 5px; }
    .price-new { color: #e74c3c; font-weight: bold; font-size: 1.1rem; }
    
    /* Style cho nút Hết hàng */
    .btn-out-of-stock {
        background-color: #6c757d !important;
        color: white !important;
        border: none;
        opacity: 0.7;
        cursor: not-allowed;
    }
</style>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">✨ RAU CỦ QUẢ MỚI VỀ KHO</h2>
        <p class="text-muted">Cập nhật những nông sản tươi mới nhất vừa cập bến Farmi trong ngày</p>
        <div class="mx-auto" style="width: 80px; height: 4px; background: var(--mau-xanh); border-radius: 2px;"></div>
    </div>
    
    <div class="row g-4">
        <?php if (mysqli_num_rows($res_new) > 0): ?>
            <?php while ($sp = mysqli_fetch_assoc($res_new)): 
                // 1. Logic tính giá khuyến mãi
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

                // 2. Kiểm tra tồn kho (Giả sử cột là 'so_luong')
                $con_hang = (isset($sp['so_luong']) && $sp['so_luong'] > 0);
            ?>
                <div class="col-md-3">
                    <div class="product-card shadow-sm border-0 position-relative h-100 bg-white rounded-3 p-3">
                        <div class="badge-new shadow-sm">
                            <i class="bi bi-stars"></i> MỚI
                        </div>

                        <?php if($co_km && $con_hang): ?>
                            <div class="badge-sale-new">
                                -<?php echo ($sp['don_vi'] == 'percent') ? $sp['gia_tri_giam'].'%' : number_format($sp['gia_tri_giam']).'đ'; ?>
                            </div>
                        <?php endif; ?>
                        
                        <img src="img/<?php echo $sp['hinh_anh']; ?>" class="rounded w-100" style="height:200px; object-fit:cover;" alt="<?php echo $sp['ten_sp']; ?>">
                        
                        <div class="mt-3">
                            <h6 class="fw-bold text-dark text-truncate"><?php echo $sp['ten_sp']; ?></h6>
                            
                            <div class="mb-2">
                                <?php if($co_km): ?>
                                    <span class="old-price"><?php echo number_format($gia_goc, 0, ',', '.'); ?>đ</span>
                                    <span class="price-new"><?php echo number_format($gia_hien_tai, 0, ',', '.'); ?>đ</span>
                                <?php else: ?>
                                    <span class="price-new" style="color: var(--mau-xanh);"><?php echo number_format($gia_goc, 0, ',', '.'); ?>đ</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <span class="date-added">
                                    <i class="bi bi-clock-history me-1"></i> Vừa nhập kho
                                </span>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <?php if($con_hang): ?>
                                    <a href="them_gio_hang.php?id=<?php echo $sp['id']; ?>" class="btn-add flex-fill text-decoration-none text-center py-2">
                                        Thêm
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary flex-fill fw-bold py-2 btn-out-of-stock" disabled>Hết hàng</button>
                                <?php endif; ?>
                                
                                <a href="chi_tiet_san_pham.php?id=<?php echo $sp['id']; ?>" class="btn-detail flex-fill text-decoration-none text-center py-2 border rounded">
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
                    <i class="bi bi-emoji-smile fs-1 text-muted"></i>
                    <p class="mt-3 text-muted">Hôm nay chưa có hàng mới về. Bạn xem các sản phẩm khác nhé!</p>
                    <a href="index.php" class="btn btn-success mt-2">Quay lại cửa hàng</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>