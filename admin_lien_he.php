<?php
session_start();
include 'ket_noi.php';
include 'layouts/header.php';

// Kiểm tra quyền Admin
if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] != 'admin') {
    header("Location: index.php");
    exit();
}

// Xử lý Xóa tin nhắn
if (isset($_GET['id_xoa'])) {
    $id = intval($_GET['id_xoa']);
    mysqli_query($ket_noi, "DELETE FROM lien_he WHERE id = $id");
    header("Location: admin_lien_he.php");
    exit();
}

// Xử lý Đánh dấu đã đọc/xử lý
if (isset($_GET['id_xuly'])) {
    $id = intval($_GET['id_xuly']);
    mysqli_query($ket_noi, "UPDATE lien_he SET trang_thai = 'Đã xử lý' WHERE id = $id");
    header("Location: admin_lien_he.php");
    exit();
}

// Lấy danh sách tin nhắn
$result = mysqli_query($ket_noi, "SELECT * FROM lien_he ORDER BY ngay_gui DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tin nhắn khách hàng - Farmi Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --mau-chinh: #78b413; }
        .sidebar-admin { background: #fff; border-right: 1px solid #eee; min-height: 100vh; }
        .msg-card { border-left: 5px solid #ccc; transition: 0.3s; }
        .msg-card.unread { border-left-color: var(--mau-chinh); background-color: #f8fff0; }
        .btn-check-done { color: var(--mau-chinh); border-color: var(--mau-chinh); }
        .btn-check-done:hover { background: var(--mau-chinh); color: #fff; }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 bg-white py-3 border-bottom mb-4 shadow-sm">
                <div class="container d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-dark fw-bold"><i class="bi bi-chat-dots-fill text-success"></i> TIN NHẮN KHÁCH HÀNG</h4>
                </div>
            </div>

            <div class="container">
                <div class="row">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): 
                            $is_unread = ($row['trang_thai'] == 'Chưa xử lý');
                        ?>
                        <div class="col-12 mb-3">
                            <div class="card msg-card shadow-sm <?php echo $is_unread ? 'unread' : ''; ?>">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-3">
                                            <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($row['ho_ten']); ?></h6>
                                            <p class="mb-0 small text-muted"><i class="bi bi-telephone"></i> <?php echo $row['so_dien_thoai']; ?></p>
                                            <p class="mb-0 small">
                                                <a href="mailto:<?php echo $row['email']; ?>?subject=Phản hồi từ Farmi&body=Chào <?php echo htmlspecialchars($row['ho_ten']); ?>, chúng tôi đã nhận được nội dung: '<?php echo htmlspecialchars($row['noi_dung']); ?>'..." 
                                                   class="text-success text-decoration-none fw-bold">
                                                   <i class="bi bi-envelope-at-fill"></i> Phản hồi: <?php echo $row['email']; ?>
                                                </a>
                                            </p>
                                        </div>
                                        <div class="col-md-6 border-start border-end">
                                            <p class="mb-1 fw-bold small text-success">Nội dung yêu cầu:</p>
                                            <p class="mb-0 text-dark"><?php echo nl2br(htmlspecialchars($row['noi_dung'])); ?></p>
                                            <small class="text-muted mt-2 d-block small">Gửi lúc: <?php echo date('d/m/Y H:i', strtotime($row['ngay_gui'])); ?></small>
                                        </div>
                                        <div class="col-md-3 text-end">
                                            <?php if ($is_unread): ?>
                                                <a href="admin_lien_he.php?id_xuly=<?php echo $row['id']; ?>" class="btn btn-sm btn-check-done mb-2 w-100">
                                                    <i class="bi bi-check2-circle"></i> Đánh dấu đã xử lý
                                                </a>
                                            <?php else: ?>
                                                <span class="badge bg-success mb-2 d-block py-2"><i class="bi bi-check-all"></i> Đã xử lý xong</span>
                                            <?php endif; ?>
                                            
                                            <a href="admin_lien_he.php?id_xoa=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger w-100"
                                               onclick="return confirm('Xóa vĩnh viễn tin nhắn này?')">
                                                <i class="bi bi-trash"></i> Xóa tin
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">Hiện chưa có tin nhắn nào từ khách hàng.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php include 'layouts/footer.php'; ?>