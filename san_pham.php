<?php
session_start();
include 'ket_noi.php';

// 1. XỬ LÝ THÊM GIỎ HÀNG
if (isset($_POST['add_to_cart'])) {
    $id_sp = intval($_POST['id_sp']);
    $ten_sp_vừa_them = $_POST['ten_sp'];
    
    if (!isset($_SESSION['gio_hang'])) {
        $_SESSION['gio_hang'] = array();
    }

    if (isset($_SESSION['gio_hang'][$id_sp])) {
        $_SESSION['gio_hang'][$id_sp] += 1;
    } else {
        $_SESSION['gio_hang'][$id_sp] = 1;
    }
    
    $show_alert = true;
    $product_name = $ten_sp_vừa_them;
}

// 2. Lấy dữ liệu lọc và sắp xếp
$tu_khoa = isset($_GET['tu_khoa']) ? mysqli_real_escape_string($ket_noi, trim($_GET['tu_khoa'])) : "";
$id_dm = (isset($_GET['id_dm']) && is_numeric($_GET['id_dm'])) ? intval($_GET['id_dm']) : "";
$sort = isset($_GET['sort']) ? $_GET['sort'] : "newest";

// 3. Phân trang
$limit = 6; 
$page = (isset($_GET['page']) && is_numeric($_GET['page'])) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// 4. Xây dựng điều kiện WHERE
$where = " WHERE 1=1";
if ($id_dm !== "") {
    $where .= " AND sp.id_danh_muc = $id_dm";
}
if ($tu_khoa !== "") {
    $where .= " AND sp.ten_sp LIKE '%$tu_khoa%'";
}

// 5. Biểu thức tính giá hiện tại (Sau khi trừ KM)
$price_calc = "IF(km.id IS NOT NULL AND NOW() BETWEEN km.ngay_bat_dau AND km.ngay_ket_thuc, 
                  IF(km.don_vi = 'percent', sp.gia * (1 - km.gia_tri_giam/100), sp.gia - km.gia_tri_giam), 
                  sp.gia)";

// 6. Sắp xếp
$order_by = "sp.id DESC"; 
if ($sort == "price_asc") { $order_by = "$price_calc ASC"; } 
elseif ($sort == "price_desc") { $order_by = "$price_calc DESC"; }

// 7. Đếm tổng sản phẩm
$sql_total = "SELECT COUNT(*) as total FROM san_pham sp $where";
$res_total = mysqli_query($ket_noi, $sql_total);
$total_records = mysqli_fetch_assoc($res_total)['total'];
$total_pages = ceil($total_records / $limit);

include 'layouts/header.php'; 
?>

<style>
    :root { 
        --mau-xanh-farmi: #80b435;
        --mau-xanh-dam: #6a962b;   
    }
    .category-link { display: block; padding: 12px 15px; border-radius: 10px; text-decoration: none; color: #444; transition: 0.3s; }
    .category-link:hover { background: #f9fbf4; color: var(--mau-xanh-farmi) !important; }
    .category-link.active { background: var(--mau-xanh-farmi); color: white !important; font-weight: bold; }
    
    /* STYLE CARD SẢN PHẨM */
    .product-card { position: relative; overflow: hidden; transition: 0.3s; }
    .product-card:hover { transform: translateY(-5px); }
    
    /* Làm mờ sản phẩm hết hàng */
    .out-of-stock {
        opacity: 0.6;
        filter: grayscale(0.5);
    }

    /* Nhãn giảm giá % */
    .discount-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #dc3545;
        color: white;
        padding: 4px 10px;
        font-weight: bold;
        border-radius: 5px;
        z-index: 5;
        font-size: 0.85rem;
    }

    .product-img-fixed { height: 200px; object-fit: contain; background: #fff; padding: 15px; }
    .old-price { text-decoration: line-through; color: #999; font-size: 0.85rem; }
    .new-price { color: var(--mau-xanh-farmi); font-weight: bold; font-size: 1.1rem; }
    .new-price.discounted { color: #dc3545; }

    .btn-farmi { background-color: var(--mau-xanh-farmi) !important; border-color: var(--mau-xanh-farmi) !important; color: white !important; font-weight: bold; }
    .btn-farmi:hover { background-color: var(--mau-xanh-dam) !important; }
    .btn-outline-farmi { border: 1px solid var(--mau-xanh-farmi) !important; color: var(--mau-xanh-farmi) !important; }
    
    .pagination .page-link { color: var(--mau-xanh-farmi); border-radius: 50% !important; margin: 0 5px; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd; }
    .pagination .page-item.active .page-link { background-color: var(--mau-xanh-farmi) !important; border-color: var(--mau-xanh-farmi) !important; color: white !important; }
</style>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm p-3 rounded-4">
                <h5 class="fw-bold pb-2 mb-3 border-bottom" style="color: var(--mau-xanh-dam);">DANH MỤC</h5>
                <ul class="list-unstyled">
                    <li><a href="san_pham.php" class="category-link <?php echo ($id_dm === "") ? 'active' : ''; ?>">Tất cả sản phẩm</a></li>
                    <?php
                    $dm_query = mysqli_query($ket_noi, "SELECT * FROM danh_muc");
                    while($row_dm = mysqli_fetch_assoc($dm_query)):
                    ?>
                    <li>
                        <a href="san_pham.php?id_dm=<?php echo $row_dm['id']; ?>&tu_khoa=<?php echo urlencode($tu_khoa); ?>&sort=<?php echo $sort; ?>" 
                           class="category-link <?php echo ($id_dm == $row_dm['id']) ? 'active' : ''; ?>">
                            <?php echo $row_dm['ten_danh_muc']; ?>
                        </a>
                    </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>

        <div class="col-md-9">
            <div class="bg-white p-3 rounded-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
                <h5 class="m-0 fw-bold">Sản phẩm hiện có</h5>
                <select class="form-select w-auto" onchange="location = this.value;">
                    <?php $url_part = "san_pham.php?id_dm=$id_dm&tu_khoa=".urlencode($tu_khoa); ?>
                    <option value="<?php echo $url_part; ?>&sort=newest" <?php echo ($sort == 'newest') ? 'selected' : ''; ?>>Mới nhất</option>
                    <option value="<?php echo $url_part; ?>&sort=price_asc" <?php echo ($sort == 'price_asc') ? 'selected' : ''; ?>>Giá: Thấp đến Cao</option>
                    <option value="<?php echo $url_part; ?>&sort=price_desc" <?php echo ($sort == 'price_desc') ? 'selected' : ''; ?>>Giá: Cao đến Thấp</option>
                </select>
            </div>

            <div class="row g-3">
                <?php
                $sql_main = "SELECT sp.*, km.gia_tri_giam, km.don_vi, 
                                    IF(km.id IS NOT NULL AND NOW() BETWEEN km.ngay_bat_dau AND km.ngay_ket_thuc, 1, 0) as dang_km,
                                    ($price_calc) AS gia_hien_tai
                             FROM san_pham sp LEFT JOIN khuyen_mai km ON sp.id = km.id_san_pham 
                             $where ORDER BY $order_by LIMIT $offset, $limit";
                $res_main = mysqli_query($ket_noi, $sql_main);

                while ($sp = mysqli_fetch_assoc($res_main)):
                    $gia_goc = $sp['gia'];
                    $gia_moi = $sp['gia_hien_tai'];
                    $is_discount = ($sp['dang_km'] == 1);
                    $is_out_of_stock = ($sp['so_luong'] <= 0);
                    
                    // Tính phần trăm giảm
                    $percent = 0;
                    if ($is_discount) {
                        if ($sp['don_vi'] == 'percent') {
                            $percent = $sp['gia_tri_giam'];
                        } else {
                            $percent = round(($sp['gia_tri_giam'] / $gia_goc) * 100);
                        }
                    }
                ?>
                <div class="col-md-4 mb-3">
                    <div class="card product-card h-100 border-0 shadow-sm p-2 rounded-4 <?php echo $is_out_of_stock ? 'out-of-stock' : ''; ?>">
                        
                        <?php if ($is_discount): ?>
                            <div class="discount-badge">-<?php echo $percent; ?>%</div>
                        <?php endif; ?>

                        <img src="img/<?php echo $sp['hinh_anh']; ?>" class="rounded-4 product-img-fixed">
                        
                        <div class="card-body text-center d-flex flex-column">
                            <h6 class="fw-bold text-truncate"><?php echo $sp['ten_sp']; ?></h6>
                            
                            <div class="mb-3">
                                <?php if($is_discount): ?>
                                    <span class="new-price discounted"><?php echo number_format($gia_moi, 0, ',', '.'); ?>đ</span>
                                    <br>
                                    <small class="old-price"><?php echo number_format($gia_goc, 0, ',', '.'); ?>đ</small>
                                <?php else: ?>
                                    <span class="new-price"><?php echo number_format($gia_goc, 0, ',', '.'); ?>đ</span>
                                    <div style="height: 19px;"></div> 
                                <?php endif; ?>
                            </div>

                            <div class="mt-auto d-flex gap-2">
                                <?php if(!$is_out_of_stock): ?>
                                    <form method="POST" action="" class="flex-fill">
                                        <input type="hidden" name="id_sp" value="<?php echo $sp['id']; ?>">
                                        <input type="hidden" name="ten_sp" value="<?php echo $sp['ten_sp']; ?>">
                                        <button type="submit" name="add_to_cart" class="btn btn-farmi btn-sm w-100 py-2 rounded-3">
                                            Thêm
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm flex-fill py-2 rounded-3" disabled>Hết hàng</button>
                                <?php endif; ?>
                                <a href="chi_tiet_san_pham.php?id=<?php echo $sp['id']; ?>" class="btn btn-outline-farmi btn-sm flex-fill py-2 rounded-3">Chi tiết</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

            <?php if($total_pages > 1): ?>
            <nav class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php for($i=1; $i<=$total_pages; $i++): ?>
                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                            <a class="page-link shadow-sm" href="san_pham.php?page=<?php echo $i; ?>&id_dm=<?php echo $id_dm; ?>&tu_khoa=<?php echo urlencode($tu_khoa); ?>&sort=<?php echo $sort; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if(isset($show_alert) && $show_alert): ?>
<script>
    Swal.fire({
        title: '<span style="color: #80b435; font-size: 1.5rem; font-weight: 800;">ĐÃ THÊM VÀO GIỎ!</span>',
        html: `
            <div class="my-4">
                <div style="width: 80px; height: 80px; background: #80b435; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                    <i class="bi bi-check-lg" style="font-size: 3rem; color: white;"></i>
                </div>
            </div>
            <p class="text-muted">Sản phẩm <b><?php echo $product_name; ?></b> đã sẵn sàng.</p>
        `,
        showCancelButton: true,
        confirmButtonColor: '#80b435',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Xem giỏ hàng',
        cancelButtonText: 'Mua tiếp',
        reverseButtons: true,
        customClass: {
            popup: 'rounded-5 p-4',
            confirmButton: 'rounded-3 px-4 py-2 fw-bold',
            cancelButton: 'rounded-3 px-4 py-2 fw-bold'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'gio_hang.php';
        }
    });
</script>
<?php endif; ?>

<?php include 'layouts/footer.php'; ?>