<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmi - Nông Sản Sạch</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        /* --- 1. CẤU HÌNH CHUNG --- */
        :root { --mau-xanh: #78b413; --mau-xanh-dam: #5e8d0f; }
        
        /* QUAN TRỌNG: Thêm overflow-x hidden để banner full màn hình không gây thanh cuộn ngang */
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background-color: #f8f9fa; 
            margin: 0; padding: 0;
            overflow-x: hidden; 
        }
        
        /* --- 2. CSS HEADER & MENU --- */
        .header-main { 
            background: #fff; padding: 20px 0; border-bottom: 1px solid #eee; 
            position: relative; z-index: 1050; 
        }
        .dropdown-menu { 
            z-index: 1060 !important; border: none; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.15); 
            border-radius: 8px; margin-top: 10px; 
        }
        .dropdown-toggle { cursor: pointer; }

        .search-box .form-control { border: 2px solid var(--mau-xanh); border-radius: 25px 0 0 25px; }
        .search-box .btn { border-radius: 0 25px 25px 0; background: var(--mau-xanh); color: white; border: 2px solid var(--mau-xanh); }

        .navigation-bar { 
            background: var(--mau-xanh); position: sticky; top: 0; z-index: 1000; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
        }
        .nav-link-custom { 
            color: white !important; font-weight: 600; padding: 12px 20px !important; 
            text-transform: uppercase; transition: 0.3s; text-decoration: none; display: inline-block;
        }
        .nav-link-custom:hover, .nav-link-custom.active { background: var(--mau-xanh-dam); }
        #cart-badge { font-size: 0.75rem; border: 2px solid white; min-width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; }

        /* --- 3. CSS BANNER (ĐÃ SỬA ĐỂ RỘNG TOÀN MÀN HÌNH) --- */
        .banner-section { 
            /* Kỹ thuật phá vỡ khung container để full màn hình */
            width: 100vw; 
            position: relative;
            left: 50%;
            right: 50%;
            margin-left: -50vw;
            margin-right: -50vw;
            
            padding: 0; 
            overflow: hidden; 
        }
        
        .banner-overlay { 
            width: 100%; height: 450px; 
            background-size: cover; background-position: center; 
            position: relative; display: flex; align-items: center;
            border-radius: 0 !important; /* Bỏ bo góc để đẹp hơn khi full width */
        }
        .banner-overlay::before { content: ""; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.2); }
        .banner-content { position: relative; z-index: 2; color: white; text-shadow: 0 2px 4px rgba(0,0,0,0.3); padding-left: 10%; }

        /* --- 4. CSS SẢN PHẨM --- */
        .product-card { 
            border: none; transition: 0.3s; text-align: center; padding: 15px; 
            border-radius: 12px; background: #fff; height: 100%; 
            display: flex; flex-direction: column; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }
        .product-card:hover { box-shadow: 0 10px 25px rgba(0,0,0,0.1); transform: translateY(-5px); }
        .product-card img { 
            width: 100%; height: 200px; object-fit: cover; 
            border-radius: 8px; margin-bottom: 15px;
        }
        
        .product-actions { display: flex; gap: 10px; margin-top: auto; }
        
        .btn-add { 
            background: var(--mau-xanh); color: white !important; border: none; 
            padding: 8px 15px; border-radius: 6px; font-weight: bold; 
            text-decoration: none !important; flex: 1; transition: 0.3s;
        }
        .btn-add:hover { background: var(--mau-xanh-dam); }

        .btn-detail { 
            background: #fff; color: #0d6efd !important; border: 1px solid #0d6efd; 
            padding: 8px 15px; border-radius: 6px; font-weight: 600; 
            text-decoration: none !important; flex: 1; transition: 0.3s;
            display: inline-block;
        }
        .btn-detail:hover { background: #0d6efd; color: #fff !important; }
    </style>
</head>
<body>

    <header class="header-main">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="index.php"><img src="img/logo.jpg" alt="Logo" width="130"></a>
            
            <form action="san_pham.php" method="GET" class="search-box d-flex w-50 mx-4">
                <input type="text" name="tu_khoa" class="form-control shadow-none" placeholder="Tìm sản phẩm sạch..." value="<?php echo $_GET['tu_khoa'] ?? ''; ?>">
                <button class="btn" type="submit"><i class="bi bi-search"></i></button>
            </form>
            
            <div class="d-flex align-items-center">
                <?php if(isset($_SESSION['id_nguoi_dung'])): ?>
                    <div class="dropdown me-3">
    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle fw-bold py-2" 
       id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
       
       <?php if (isset($_SESSION['quyen_han']) && $_SESSION['quyen_han'] == 'admin'): ?>
           <i class="bi bi-shield-check fs-5 me-2 text-danger"></i>
           <span class="text-danger">QT: <?php echo htmlspecialchars($_SESSION['nguoi_dung']); ?></span>
       <?php else: ?>
           <i class="bi bi-person-circle fs-5 me-2 text-success"></i>
           <span>Chào, <?php echo htmlspecialchars($_SESSION['nguoi_dung']); ?></span>
       <?php endif; ?>
    </a>
    
    <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="userDropdown">
        
        <?php if (isset($_SESSION['quyen_han']) && $_SESSION['quyen_han'] == 'admin'): ?>
            <li>
                <a class="dropdown-item py-2 fw-bold text-primary bg-light" href="admin_thong_ke.php">
                    <i class="bi bi-speedometer2 me-2"></i> Quản lý hệ thống
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
        <?php endif; ?>
        <li><a class="dropdown-item py-2" href="ho_so.php"><i class="bi bi-person me-2"></i>Hồ sơ cá nhân</a></li>
        <li><a class="dropdown-item py-2" href="lich_su_don_hang.php"><i class="bi bi-clock-history me-2"></i>Lịch sử đơn hàng</a></li>
        
        <li><hr class="dropdown-divider"></li>
        <li>
            <a class="dropdown-item text-danger py-2 btn-logout-confirm" href="dang_xuat.php">
                <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
            </a>
        </li>
    </ul>
</div>
                <?php else: ?>
                    <div class="me-3">
                        <a href="dang_nhap.php" class="text-dark text-decoration-none fw-bold">Đăng nhập</a>
                        <span class="text-muted mx-2">|</span>
                        <a href="dang_ky.php" class="text-dark text-decoration-none fw-bold">Đăng ký</a>
                    </div>
                <?php endif; ?>
                
                <a href="gio_hang.php" class="btn btn-outline-success position-relative fw-bold">
                    <i class="bi bi-cart3 fs-5"></i>
                    <?php
                    $cart_count = $tong_sl_gio ?? 0;
                    if ($cart_count > 0): ?>
                    <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?php echo $cart_count; ?>
                    </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </header>

    <nav class="navigation-bar">
    <div class="container d-flex">
        <a href="index.php" class="nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Trang Chủ</a>
        <a href="san_pham.php" class="nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'san_pham.php' ? 'active' : ''; ?>">Sản Phẩm</a>
        <a href="moi_nhap.php" class="nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'moi_nhap.php' ? 'active' : ''; ?>">✨ Mới Về</a>
        <a href="ban_chay.php" class="nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'ban_chay.php' ? 'active' : ''; ?>">🔥 Bán Chạy</a>
        
        <a href="khuyen_mai.php" class="nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'khuyen_mai.php' ? 'active' : ''; ?>">
            🎁 Khuyến Mãi
        </a>
        <a href="gioi_thieu.php" class="nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'gioi_thieu.php' ? 'active' : ''; ?>">Giới Thiệu</a>
        
        
        <?php if (isset($_SESSION['quyen_han']) && $_SESSION['quyen_han'] == 'admin'): ?>
            <a href="admin_lien_he.php" class="nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'admin_lien_he.php' ? 'active' : ''; ?>">
                <i class="bi bi-envelope-paper"></i> Quản lý Liên Hệ
            </a>
        <?php else: ?>
            <a href="lien_he.php" class="nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'lien_he.php' ? 'active' : ''; ?>">
                Liên Hệ
            </a>
        <?php endif; ?>
    </div>
</nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
$(document).ready(function() {
    // --- 1. Xử lý Thêm vào giỏ hàng bằng Ajax ---
    $(document).on('click', '.btn-add', function(e) {
        e.preventDefault();
        var href = $(this).attr('href');
        var productName = $(this).closest('.product-card').find('h6').text() || "Sản phẩm";
        
        $.ajax({
            url: href,
            type: 'GET',
            success: function(response) {
                Swal.fire({
                    title: '<h3 style="color: #78b413; font-weight: bold;">ĐÃ THÊM!</h3>',
                    text: `Sản phẩm ${productName} đã có trong giỏ hàng.`,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#78b413',
                    confirmButtonText: 'Xem giỏ hàng',
                    cancelButtonText: 'Tiếp tục',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) window.location.href = 'gio_hang.php';
                });
                
                // Cập nhật số lượng trên icon giỏ hàng
                var badge = $('#cart-badge');
                if (badge.length > 0) {
                    var currentCount = parseInt(badge.text()) || 0;
                    badge.text(currentCount + 1);
                } else {
                    $('.btn-outline-success').append(
                        '<span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">1</span>'
                    );
                }
            }
        });
    });

    // --- 2. Xử lý Xác nhận Đăng xuất ---
    $(document).on('click', '.btn-logout-confirm', function(e) {
        e.preventDefault(); // Dừng việc chuyển trang ngay lập tức
        
        const logoutUrl = $(this).attr('href'); 

        Swal.fire({
            title: 'Xác nhận đăng xuất?',
            text: "Bạn sẽ cần đăng nhập lại để tiếp tục mua sắm!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#78b413', 
            cancelButtonColor: '#d33',
            confirmButtonText: 'Đồng ý, đăng xuất!',
            cancelButtonText: 'Ở lại',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Chỉ chuyển đi khi bấm nút Đồng ý
                window.location.href = logoutUrl;
            }
        });
    });

    // --- 3. Debug kiểm tra Dropdown ---
    $('.dropdown-toggle').on('click', function() {
        console.log('User menu clicked');
    });
});
</script>
</body>
</html>