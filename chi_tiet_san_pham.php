<?php
session_start();
include 'ket_noi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 1. TRUY VẤN SẢN PHẨM VÀ KHUYẾN MÃI
$sql = "SELECT sp.*, km.gia_tri_giam, km.don_vi, km.ngay_bat_dau, km.ngay_ket_thuc 
        FROM san_pham sp 
        LEFT JOIN khuyen_mai km ON sp.id = km.id_san_pham 
        WHERE sp.id = $id";
$result = mysqli_query($ket_noi, $sql);
$sp = mysqli_fetch_assoc($result);

if (!$sp) {
    header("Location: index.php");
    exit();
}

// 2. TRUY VẤN TỔNG SỐ LƯỢNG ĐÃ BÁN
// Tính tổng từ bảng chi_tiet_don_hang
$sql_da_ban = "SELECT SUM(so_luong) as tong_da_ban FROM chi_tiet_don_hang WHERE id_san_pham = $id";
$res_da_ban = mysqli_query($ket_noi, $sql_da_ban);
$row_da_ban = mysqli_fetch_assoc($res_da_ban);
$da_ban = $row_da_ban['tong_da_ban'] ? $row_da_ban['tong_da_ban'] : 0;

// 3. LOGIC TÍNH GIÁ HIỆN TẠI
$now = date('Y-m-d H:i:s');
$gia_hien_tai = $sp['gia'];
$co_km = false;

if ($sp['gia_tri_giam'] && $now >= $sp['ngay_bat_dau'] && $now <= $sp['ngay_ket_thuc']) {
    $co_km = true;
    if ($sp['don_vi'] == 'percent') {
        $gia_hien_tai = $sp['gia'] * (1 - $sp['gia_tri_giam'] / 100);
    } else {
        $gia_hien_tai = $sp['gia'] - $sp['gia_tri_giam'];
    }
}

include 'layouts/header.php'; 
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root { --mau-xanh-farmi: #80b435; }
    .product-img-container {
        background: #fff; border-radius: 15px; display: flex;
        align-items: center; justify-content: center;
        overflow: hidden; min-height: 400px;
    }
    .product-img-main { max-width: 100%; max-height: 100%; object-fit: contain; transition: 0.3s; }
    .product-img-main:hover { transform: scale(1.05); }
    .breadcrumb-item a { color: var(--mau-xanh-farmi); text-decoration: none; }
    
    .price-text { color: var(--mau-xanh-farmi); font-size: 2.5rem; font-weight: 800; }
    .price-old { text-decoration: line-through; color: #999; font-size: 1.2rem; margin-left: 15px; }
    
    .btn-add-cart { 
        background-color: var(--mau-xanh-farmi); 
        color: white; border: none; padding: 15px; 
        border-radius: 10px; font-weight: bold; width: 100%;
        transition: 0.3s;
    }
    .btn-add-cart:hover { background-color: #6a962b; transform: translateY(-2px); }
    
    .info-badge {
        background-color: #f8f9fa; color: #444;
        padding: 6px 15px; border-radius: 20px;
        font-size: 0.9rem; display: inline-block;
        border: 1px solid #eee;
    }
    .stock-green { background-color: #e8f5e9; color: #2e7d32; border-color: #c8e6c9; }
</style>

<div class="container my-5">
    <div class="row g-4 bg-white p-4 rounded-4 shadow-sm">
        <div class="col-md-6">
            <div class="product-img-container border">
                <?php 
                $duong_dan_anh = "img/" . $sp['hinh_anh'];
                if (!empty($sp['hinh_anh']) && file_exists($duong_dan_anh)) {
                    echo '<img src="'.$duong_dan_anh.'" class="product-img-main" alt="'.$sp['ten_sp'].'">';
                } else {
                    echo '<img src="img/no-image.png" class="product-img-main" alt="No image">';
                }
                ?>
            </div>
        </div>

        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                    <li class="breadcrumb-item active"><?php echo $sp['ten_sp']; ?></li>
                </ol>
            </nav>

            <h1 class="display-5 fw-bold mb-3"><?php echo $sp['ten_sp']; ?></h1>
            
            <div class="mb-4 d-flex flex-wrap gap-2 align-items-center">
                <span class="info-badge stock-green">
                    <i class="bi bi-check2-circle"></i> Còn hàng (<?php echo $sp['so_luong']; ?>)
                </span>
                
                <span class="info-badge">
                    <i class="bi bi-cart-check"></i> Đã bán: <b><?php echo $da_ban; ?></b>
                </span>

                <span class="info-badge">Mã: #SP-<?php echo $sp['id']; ?></span>
            </div>

            <div class="mb-4 d-flex align-items-baseline">
                <span class="price-text"><?php echo number_format($gia_hien_tai, 0, ',', '.'); ?>đ</span>
                <?php if($co_km): ?>
                    <span class="price-old"><?php echo number_format($sp['gia'], 0, ',', '.'); ?>đ</span>
                <?php endif; ?>
            </div>

            <div class="description-box p-3 bg-light rounded-3 mb-4">
                <h6 class="fw-bold"><i class="bi bi-info-circle me-2"></i>Mô tả sản phẩm:</h6>
                <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($sp['mo_ta'])); ?></p>
            </div>

            <form action="them_gio_hang.php" method="POST">
                <input type="hidden" name="id_sp" value="<?php echo $sp['id']; ?>">
                
                <div class="d-flex align-items-center mb-4">
                    <label class="me-3 fw-bold">Số lượng mua:</label>
                    <input type="number" name="so_luong" value="1" min="1" max="<?php echo $sp['so_luong']; ?>" 
                           class="form-control" style="width: 90px; border-radius: 8px; text-align: center;">
                </div>

                <?php if($sp['so_luong'] > 0): ?>
                    <button type="submit" class="btn-add-cart py-3 shadow-sm">
                        <i class="bi bi-cart-plus me-2"></i> THÊM VÀO GIỎ HÀNG
                    </button>
                <?php else: ?>
                    <button type="button" class="btn btn-secondary w-100 py-3 rounded-3" disabled>HẾT HÀNG</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
<script>
    Swal.fire({
        title: 'Thành công!',
        text: 'Đã thêm "<?php echo $sp['ten_sp']; ?>" vào giỏ hàng.',
        icon: 'success',
        showCancelButton: true,
        confirmButtonColor: '#80b435',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Xem giỏ hàng',
        cancelButtonText: 'Ở lại trang này',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'gio_hang.php';
        }
    });

    const url = new URL(window.location);
    url.searchParams.delete('status');
    window.history.replaceState({}, document.title, url);
</script>
<?php endif; ?>

<?php include 'layouts/footer.php'; ?>