<?php
session_start();
include 'ket_noi.php';
include 'layouts/header.php';

// 1. Nếu là Admin, tự động chuyển hướng sang trang quản lý liên hệ dành cho admin
if (isset($_SESSION['quyen_han']) && $_SESSION['quyen_han'] == 'admin') {
    header("Location: admin/admin_lien_he.php");
    exit();
}

// 2. Tự động lấy thông tin từ Session (nếu khách đã đăng nhập)
// Sử dụng toán tử ?? để tránh lỗi nếu biến không tồn tại
$ho_ten_mac_dinh = $_SESSION['nguoi_dung'] ?? $_SESSION['ho_ten'] ?? "";
$email_mac_dinh  = $_SESSION['email'] ?? "";
// Kiểm tra cả 2 trường hợp tên biến số điện thoại thường dùng
$sdt_mac_dinh    = $_SESSION['so_dien_thoai'] ?? $_SESSION['sdt'] ?? "";

// 3. Tính tổng số lượng trong giỏ hàng để hiển thị icon
$tong_sl_gio = 0;
if (isset($_SESSION['gio_hang'])) {
    foreach ($_SESSION['gio_hang'] as $sl) {
        $tong_sl_gio += $sl;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ - Farmi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --mau-xanh: #78b413; --mau-xanh-dam: #5e8d0f; }
        body { font-family: 'Segoe UI', sans-serif; }
        .header-top { background-color: #ffffff; padding: 15px 0; border-bottom: 1px solid #eee; }
        
        /* Form Styling */
        .contact-section { padding: 40px 0; }
        .contact-title { font-weight: bold; margin-bottom: 25px; color: #333; }
        .form-control { border-radius: 8px; padding: 12px; border: 1px solid #ddd; margin-bottom: 5px; }
        .form-control:focus { border-color: var(--mau-xanh); box-shadow: 0 0 0 0.25 margin-left: rgba(120, 180, 19, 0.25); }
        
        .btn-send { 
            background-color: var(--mau-xanh); color: white; border: none; 
            padding: 12px; border-radius: 8px; font-weight: bold; 
            transition: 0.3s; width: 100%; text-transform: uppercase;
        }
        .btn-send:hover { background-color: var(--mau-xanh-dam); transform: translateY(-2px); }
        
        /* Info Sidebar */
        .contact-info-card { background: #fff; border-radius: 12px; }
        .contact-info-item { display: flex; align-items: flex-start; margin-bottom: 25px; }
        .contact-icon { 
            width: 45px; height: 45px; background-color: #f0f9e8; color: var(--mau-xanh); 
            border-radius: 50%; display: flex; align-items: center; justify-content: center; 
            font-size: 20px; margin-right: 15px; flex-shrink: 0; 
        }
        .info-content h6 { font-weight: bold; margin-bottom: 3px; color: #222; }
        .info-content p { color: #666; margin-bottom: 0; font-size: 0.95rem; }
        
        .breadcrumb-item a { color: var(--mau-xanh); text-decoration: none; }
    </style>
</head>
<body class="bg-light">

    <div class="container mt-4">

        <div class="row contact-section">
            <div class="col-md-7 mb-4">
                <div class="bg-white p-4 p-lg-5 rounded-4 shadow-sm">
                    <h4 class="contact-title"><i class="bi bi-envelope-paper me-2 text-success"></i>Gửi tin nhắn cho Farmi</h4>
                    
                    <form action="xu_ly_lien_he.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="small fw-bold mb-1">Họ tên của bạn*</label>
                                <input type="text" name="ho_ten" class="form-control" 
                                       value="<?php echo htmlspecialchars($ho_ten_mac_dinh); ?>" required placeholder="Nguyễn Văn A">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small fw-bold mb-1">Địa chỉ Email*</label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($email_mac_dinh); ?>" required placeholder="email@gmail.com">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="small fw-bold mb-1">Số điện thoại</label>
                            <input type="tel" name="so_dien_thoai" class="form-control" 
                                   value="<?php echo htmlspecialchars($sdt_mac_dinh); ?>" placeholder="Ví dụ: 0912xxxxxx">
                        </div>

                        <div class="mb-4">
                            <label class="small fw-bold mb-1">Nội dung tin nhắn*</label>
                            <textarea name="noi_dung" class="form-control" rows="5" placeholder="Bạn cần chúng tôi giúp đỡ điều gì?" required></textarea>
                        </div>

                        <button type="submit" name="gui_lien_he" class="btn-send">
                            <i class="bi bi-send-fill me-2"></i>Gửi yêu cầu ngay
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-5">
                <div class="contact-info-card p-4 p-lg-5 shadow-sm bg-white rounded-4 h-100">
                    <h4 class="contact-title">Thông tin hỗ trợ</h4>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <div class="info-content">
                            <h6>Địa chỉ trụ sở</h6>
                            <p>54 Triều Khúc, Tân Triều, Thanh Trì, Hà Nội</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="bi bi-telephone-fill"></i></div>
                        <div class="info-content">
                            <h6>Hotline đặt hàng</h6>
                            <p class="text-success fw-bold fs-5">035 226 7034</p>
                            <p class="small text-muted">Hỗ trợ 24/7 các ngày trong tuần</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="bi bi-envelope-at-fill"></i></div>
                        <div class="info-content">
                            <h6>Email phản hồi</h6>
                            <p>support.farmi@gmail.com</p>
                        </div>
                    </div>

                    <hr class="my-4 opacity-50">
                    
                    <div class="social-links mt-4">
                        <h6>Kết nối với chúng tôi:</h6>
                        <div class="d-flex gap-2 mt-2">
                            <a href="https://www.facebook.com/" class="btn btn-outline-primary btn-sm rounded-circle"><i class="bi bi-facebook"></i></a>
                            <a href="https://www.youtube.com/" class="btn btn-outline-danger btn-sm rounded-circle"><i class="bi bi-youtube"></i></a>
                            <a href="http://zalo.com/" class="btn btn-outline-info btn-sm rounded-circle"><i class="bi bi-zalo"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-5 py-4 bg-white border-top text-center text-muted">
        <div class="container">
            <p class="mb-0">© 2026 <strong>Farmi</strong>. Nông sản sạch cho gia đình Việt.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'layouts/footer.php'; ?>