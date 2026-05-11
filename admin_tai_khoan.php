<?php
session_start();
include 'ket_noi.php';

// 1. Kiểm tra quyền Admin
if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 2. Lấy từ khóa tìm kiếm
$tu_khoa = isset($_GET['search']) ? mysqli_real_escape_string($ket_noi, $_GET['search']) : "";

// --- PHẦN XỬ LÝ LOGIC (PHẢI ĐẶT TRƯỚC KHI SELECT DANH SÁCH) ---

// 3. XỬ LÝ ĐỔI QUYỀN
if (isset($_GET['action']) && $_GET['action'] == 'doi_quyen' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Kiểm tra không cho tự hạ quyền mình
    if (isset($_SESSION['id_nguoi_dung']) && $_SESSION['id_nguoi_dung'] == $id) {
        $_SESSION['msg'] = "danger|Bạn không thể tự hạ quyền của chính mình!";
    } else {
        // Lấy quyền hiện tại từ DB
        $res_check = mysqli_query($ket_noi, "SELECT quyen_han FROM users WHERE id = $id");
        $user_current = mysqli_fetch_assoc($res_check);
        
        if ($user_current) {
            $quyen_moi = ($user_current['quyen_han'] == 'admin') ? 'customer' : 'admin';
            
            // Cập nhật vào DB
            $update = mysqli_query($ket_noi, "UPDATE users SET quyen_han = '$quyen_moi' WHERE id = $id");
            
            if ($update) {
                $_SESSION['msg'] = "success|Cập nhật thành công ID #$id sang " . strtoupper($quyen_moi);
            } else {
                $_SESSION['msg'] = "danger|Lỗi hệ thống không thể cập nhật!";
            }
        }
    }
    // Chuyển hướng để xóa các tham số action trên URL, giúp trang sạch và cập nhật dữ liệu mới
    header("Location: admin_tai_khoan.php?search=" . urlencode($tu_khoa));
    exit();
}

// 4. Xử lý Reset mật khẩu
if (isset($_GET['reset_id'])) {
    $id = intval($_GET['reset_id']);
    $mk_mac_dinh = ('123456'); 
    mysqli_query($ket_noi, "UPDATE users SET password = '$mk_mac_dinh' WHERE id = $id");
    $_SESSION['msg'] = "success|Đã reset mật khẩu cho ID #$id";
    header("Location: admin_tai_khoan.php?search=" . urlencode($tu_khoa));
    exit();
}

// --- PHẦN TRUY VẤN DỮ LIỆU ĐỂ HIỂN THỊ ---

$sql = "SELECT id, fullname, email, quyen_han FROM users WHERE 1=1";
if ($tu_khoa != "") {
    $sql .= " AND (fullname LIKE '%$tu_khoa%' OR email LIKE '%$tu_khoa%')";
}
$sql .= " ORDER BY id DESC";
$res = mysqli_query($ket_noi, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý tài khoản - Farmi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --mau-xanh: #78b413; }
        .table-farmi thead { background-color: var(--mau-xanh); color: white; }
        .btn-farmi { background-color: var(--mau-xanh); color: white; border: none; }
        .badge-admin { background: #ff4d4d; color: white; padding: 5px 10px; border-radius: 4px; }
        .badge-user { background: #17a2b8; color: white; padding: 5px 10px; border-radius: 4px; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0" style="color: var(--mau-xanh);">QUẢN LÝ TÀI KHOẢN</h3>
        <form method="GET" class="d-flex flex-grow-1 mx-4">
            <input type="text" name="search" class="form-control" placeholder="Tìm tên hoặc email..." value="<?php echo htmlspecialchars($tu_khoa); ?>">
            <button type="submit" class="btn btn-farmi ms-2">Tìm</button>
        </form>
        <a href="admin_thong_ke.php" class="btn btn-outline-secondary">Quay lại</a>
    </div>

    <?php if (isset($_SESSION['msg'])): list($type, $text) = explode('|', $_SESSION['msg']); ?>
        <div class="alert alert-<?php echo $type; ?> alert-dismissible fade show">
            <strong>Thông báo:</strong> <?php echo $text; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle text-center">
                <thead class="table-farmi">
                    <tr>
                        <th class="py-3">ID</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Quyền hạn</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($res) > 0): ?>
                        <?php while($user = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td>#<?php echo $user['id']; ?></td>
                            <td><?php echo $user['fullname']; ?></td>
                            <td><?php echo $user['email']; ?></td>
                            <td>
                                <?php if($user['quyen_han'] == 'admin'): ?>
                                    <span class="badge-admin">Admin</span>
                                <?php else: ?>
                                    <span class="badge-user">User</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="admin_tai_khoan.php?action=doi_quyen&id=<?php echo $user['id']; ?>&search=<?php echo $tu_khoa; ?>" 
                                       class="btn btn-sm btn-outline-primary" 
                                       onclick="return confirm('Bạn có chắc chắn muốn thay đổi quyền của tài khoản này?')">
                                        <i class="bi bi-person-badge"></i> Đổi quyền
                                    </a>
                                    <a href="admin_tai_khoan.php?reset_id=<?php echo $user['id']; ?>&search=<?php echo $tu_khoa; ?>" 
                                       class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-key"></i> Reset Pass
                                    </a>

                                    <a href="admin_xoa_users.php?id=<?php echo $user['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger <?php echo ($user['id'] == $_SESSION['id_nguoi_dung']) ? 'disabled' : ''; ?>"
                                       onclick="return confirm('Xác nhận xóa tài khoản?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-5 text-center">
                                <i class="bi bi-search" style="font-size: 2rem; color: #ccc;"></i>
                                <p class="mt-2 text-muted">Không tìm thấy tài khoản nào khớp với từ khóa "<strong><?php echo htmlspecialchars($tu_khoa); ?></strong>"</p>
                                <a href="admin_tai_khoan.php" class="btn btn-sm btn-link">Xem tất cả tài khoản</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>