<?php
session_start();
include 'ket_noi.php';

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['id_nguoi_dung'])) {
    header("Location: dang_nhap.php");
    exit();
}

$id_user = $_SESSION['id_nguoi_dung']; 

// 2. TÍNH SỐ LƯỢNG GIỎ HÀNG
$tong_sl_gio = 0;
if (isset($_SESSION['gio_hang'])) {
    foreach ($_SESSION['gio_hang'] as $sl) {
        $tong_sl_gio += $sl;
    }
}

// 3. TRUY VẤN ĐƠN HÀNG
$sql = "SELECT * FROM don_hang WHERE user_id = '$id_user' ORDER BY ngay_dat DESC";
$res = mysqli_query($ket_noi, $sql);

if (!$res) {
    die("Lỗi truy vấn: " . mysqli_error($ket_noi));
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử mua hàng - Farmi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root { --mau-xanh: #78b413; --mau-xanh-dam: #5e8d0f; }
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        
        /* CSS CHO TRANG LỊCH SỬ */
        .order-card { border: none; border-radius: 12px; border-left: 6px solid #ccc; transition: 0.3s; background: #fff; }
        .border-cho-duyet { border-left-color: #ffc107; } 
        .border-da-giao { border-left-color: #198754; }   
        .border-da-huy { border-left-color: #dc3545; }    
        .order-card:hover { transform: translateY(-3px); box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .badge-status { padding: 8px 16px; border-radius: 50px; font-weight: 500; min-width: 120px; display: inline-block; }
        
        .btn-outline-success { color: var(--mau-xanh); border-color: var(--mau-xanh); }
        .btn-outline-success:hover { background-color: var(--mau-xanh); color: white; }
    </style>
</head>
<body>

    <div class="container py-5 min-vh-100">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold text-success mb-0"><i class="bi bi-bag-check"></i> LỊCH SỬ ĐƠN HÀNG</h2>
                <p class="text-muted small">Chào, <?php echo htmlspecialchars($_SESSION['nguoi_dung']); ?>! Bạn đang có <?php echo mysqli_num_rows($res); ?> đơn hàng.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="gio_hang.php" class="btn btn-outline-success position-relative rounded-pill px-4">
                    <i class="bi bi-cart3 me-1"></i> Giỏ hàng
                    <?php if ($tong_sl_gio > 0): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?php echo $tong_sl_gio; ?>
                    </span>
                    <?php endif; ?>
                </a>
                <a href="index.php" class="btn btn-outline-dark rounded-pill px-4">
                    <i class="bi bi-arrow-left"></i> Về cửa hàng
                </a>
            </div>
        </div>

        <?php if (mysqli_num_rows($res) > 0): ?>
            <div class="row">
                <?php while ($row = mysqli_fetch_assoc($res)): 
                    $trang_thai_raw = trim($row['trang_thai']);
                    
                    $status_map = [
                        'Chờ duyệt' => ['class' => 'bg-warning text-dark', 'border' => 'border-cho-duyet', 'icon' => 'bi-hourglass-split', 'label' => 'Chờ duyệt'],
                        'cho_duyet' => ['class' => 'bg-warning text-dark', 'border' => 'border-cho-duyet', 'icon' => 'bi-hourglass-split', 'label' => 'Chờ duyệt'],
                        'Đã giao'   => ['class' => 'bg-success text-white', 'border' => 'border-da-giao', 'icon' => 'bi-check2-all', 'label' => 'Đã giao'],
                        'Hoàn thành'=> ['class' => 'bg-success text-white', 'border' => 'border-da-giao', 'icon' => 'bi-check2-all', 'label' => 'Hoàn thành'],
                        'Đã hủy'    => ['class' => 'bg-danger text-white', 'border' => 'border-da-huy', 'icon' => 'bi-x-circle', 'label' => 'Đã hủy'],
                        'da_huy'    => ['class' => 'bg-danger text-white', 'border' => 'border-da-huy', 'icon' => 'bi-x-circle', 'label' => 'Đã hủy']
                    ];

                    $current = $status_map[$trang_thai_raw] ?? ['class' => 'bg-secondary text-white', 'border' => '', 'icon' => 'bi-info-circle', 'label' => $trang_thai_raw];
                    $can_edit = ($trang_thai_raw == 'Chờ duyệt' || $trang_thai_raw == 'cho_duyet');
                ?>
                <div class="col-12 mb-4">
                    <div class="card order-card shadow-sm p-4 <?php echo $current['border']; ?>">
                        <div class="row align-items-center text-center text-md-start">
                            <div class="col-md-2 border-end border-md-end-0">
                                <span class="text-muted small text-uppercase">Mã đơn</span>
                                <div class="fw-bold h4 text-dark mb-0">#<?php echo $row['id']; ?></div>
                                <small class="text-muted fw-bold"><?php echo date('d/m/Y H:i', strtotime($row['ngay_dat'])); ?></small>
                            </div>

                            <div class="col-md-4 px-4 my-3 my-md-0">
                                <div class="fw-bold h6 mb-1 text-dark">
                                    <i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($row['ho_ten']); ?>
                                </div>
                                <div class="small text-muted mb-1"><i class="bi bi-telephone me-1"></i> <?php echo htmlspecialchars($row['so_dien_thoai']); ?></div>
                                <div class="small text-muted text-truncate"><i class="bi bi-geo-alt me-1"></i> <?php echo htmlspecialchars($row['dia_chi']); ?></div>
                            </div>

                            <div class="col-md-3">
                                <div class="text-danger fw-bold fs-5 mb-2"><?php echo number_format($row['tong_tien'], 0, ',', '.'); ?> ₫</div>
                                <span class="badge badge-status <?php echo $current['class']; ?>">
                                    <i class="bi <?php echo $current['icon']; ?> me-1"></i> 
                                    <?php echo $current['label']; ?>
                                </span>
                            </div>

                            <div class="col-md-3 text-md-end mt-3 mt-md-0 d-grid gap-2">
                                <a href="chi_tiet_don_hang.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-eye"></i> Xem chi tiết
                                </a>
                                
                                <?php if ($can_edit): ?>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <a href="sua_don_hang_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning w-100 rounded-pill">
                                                <i class="bi bi-pencil"></i> Sửa
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <a href="#" onclick="huyDonHang(<?php echo $row['id']; ?>)" class="btn btn-sm btn-danger w-100 rounded-pill">
                                                <i class="bi bi-trash"></i> Hủy
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5 bg-white rounded-3 shadow-sm border">
                <i class="bi bi-cart-x display-1 text-muted"></i>
                <h4 class="mt-3 fw-bold">Chưa có đơn hàng nào</h4>
                <p class="text-muted">Có vẻ như bạn chưa thực hiện đơn hàng nào trên Farmi.</p>
                <a href="index.php" class="btn btn-success rounded-pill px-5 mt-2 shadow-sm">MUA SẮM NGAY</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function huyDonHang(id) {
            Swal.fire({
                title: 'Xác nhận hủy?',
                text: "Bạn có chắc muốn hủy đơn hàng #" + id + "?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Có, hủy ngay!',
                cancelButtonText: 'Không'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "xu_ly_huy_don_user.php?id=" + id;
                }
            })
        }
    </script>
</body>
</html>