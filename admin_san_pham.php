<?php
session_start();
include 'ket_noi.php'; // Đảm bảo dùng cổng 3306

// 1. Bảo mật: Chỉ admin mới được vào
if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 2. Xử lý xóa sản phẩm (nếu có yêu cầu)
if (isset($_GET['xoa'])) {
    $id_xoa = intval($_GET['xoa']);
    $sql_xoa = "DELETE FROM san_pham WHERE id = $id_xoa";
    if (mysqli_query($ket_noi, $sql_xoa)) {
        echo "<script>alert('Xóa sản phẩm thành công!'); window.location.href='admin_san_pham.php';</script>";
    }
}

// 3. Truy vấn dữ liệu: Kết hợp 4 bảng để lấy đầy đủ thông tin
// LEFT JOIN nha_cung_cap để lấy tên NCC và tránh lỗi Warning khi cột id_ncc trống
$sql = "SELECT sp.*, 
               dm.ten_danh_muc, 
               ncc.ten_ncc, 
               IFNULL(SUM(ct.so_luong), 0) as tong_da_ban
        FROM san_pham sp 
        LEFT JOIN danh_muc dm ON sp.id_danh_muc = dm.id 
        LEFT JOIN nha_cung_cap ncc ON sp.id_ncc = ncc.id 
        LEFT JOIN chi_tiet_don_hang ct ON sp.id = ct.id_san_pham
        GROUP BY sp.id
        ORDER BY sp.id DESC";

$res = mysqli_query($ket_noi, $sql);

if (!$res) {
    die("Lỗi truy vấn: " . mysqli_error($ket_noi));
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê kho hàng - Farmi Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --mau-xanh: #78b413; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .product-img { width: 55px; height: 55px; object-fit: cover; border-radius: 8px; border: 1px solid #eee; }
        .table-farmi thead { background-color: var(--mau-xanh) !important; color: white !important; }
        .table-v-align td { vertical-align: middle; }
        .btn-farmi { background-color: var(--mau-xanh); color: white; border: none; }
        .btn-farmi:hover { background-color: #5e8d0f; color: white; }
        .badge-ton { min-width: 45px; padding: 6px; }
        .card { border-radius: 12px; overflow: hidden; }
        .badge-ncc { background-color: #e3f2fd; color: #0d47a1; border: 1px solid #bbdefb; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0" style="color: var(--mau-xanh);">
            <i class="bi bi-box-seam-fill"></i> THỐNG KÊ KHO HÀNG
        </h3>
        <div>
            <a href="admin_thong_ke.php" class="btn btn-outline-secondary me-2 shadow-sm">
                <i class="bi bi-house-door"></i> Quay lại bảng điều khiển
            </a>
            <a href="admin_them_sp.php" class="btn btn-farmi shadow-sm">
                <i class="bi bi-plus-circle"></i> Nhập hàng mới
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-farmi table-v-align mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3">Sản phẩm</th>
                            <th class="py-3">Danh mục</th>
                            <th class="py-3">Nhà cung cấp</th> <th class="py-3">Giá bán</th>
                            <th class="py-3 text-center">Còn lại</th>
                            <th class="py-3 text-center">Đã bán</th>
                            <th class="py-3 text-center">Trạng thái</th>
                            <th class="py-3 text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="img/<?php echo $row['hinh_anh']; ?>" class="product-img me-3" onerror="this.src='img/no-image.png'">
                                    <div>
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['ten_sp']); ?></div>
                                        <small class="text-muted">ID: #<?php echo $row['id']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?php echo $row['ten_danh_muc'] ?? 'N/A'; ?></span></td>
                            
                            <td>
                                <span class="badge badge-ncc">
                                    <i class="bi bi-truck me-1"></i>
                                    <?php echo !empty($row['ten_ncc']) ? htmlspecialchars($row['ten_ncc']) : 'Chưa xác định'; ?>
                                </span>
                            </td>

                            <td class="fw-bold text-danger"><?php echo number_format($row['gia'], 0, ',', '.'); ?>đ</td>
                            
                            <td class="text-center">
                                <span class="badge <?php echo ($row['so_luong'] <= 10) ? 'bg-danger' : 'bg-secondary'; ?> badge-ton">
                                    <?php echo $row['so_luong']; ?>
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="fw-bold text-primary">
                                    <i class="bi bi-cart-check"></i> <?php echo $row['tong_da_ban']; ?>
                                </span>
                            </td>

                            <td class="text-center">
                                <?php if($row['so_luong'] <= 0): ?>
                                    <span class="text-danger small fw-bold"><i class="bi bi-x-circle"></i> Hết hàng</span>
                                <?php else: ?>
                                    <span class="text-success small fw-bold"><i class="bi bi-check2-circle"></i> Đang bán</span>
                                <?php endif; ?>
                            </td>

                            <td class="text-center pe-3">
                                <div class="btn-group">
                                    <a href="admin_sua_sp.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning" title="Sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="admin_san_pham.php?xoa=<?php echo $row['id']; ?>" 
                                       onclick="return confirm('Bạn chắc chắn muốn xóa sản phẩm này?')" 
                                       class="btn btn-sm btn-outline-danger" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>