<style>
        /* Tùy chỉnh Footer Nền Xanh Tự Nhiên */
        .footer-natural {
            background-color: #2d4a22; /* Xanh lá đậm tự nhiên */
            background-image: url('https://www.transparenttextures.com/patterns/leaf.png'); /* Họa tiết lá chìm */
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        /* Hiệu ứng lượn sóng phía trên footer (tạo sự mềm mại) */
        .footer-wave {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            line-height: 0;
            transform: rotate(180deg);
        }

        .footer-wave svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 50px;
        }

        .footer-wave .shape-fill {
            fill: #f8f9fa; /* Màu này phải trùng với màu nền của trang (bg-light) */
        }

        .footer-natural a {
            color: #b5d99c;
            transition: 0.3s;
            text-decoration: none;
        }

        .footer-natural a:hover {
            color: #ffffff;
            padding-left: 5px;
        }

        .footer-natural .social-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 10px;
            font-size: 1.2rem;
            color: white !important;
        }

        .footer-natural .social-icon:hover {
            background: var(--mau-xanh);
            transform: translateY(-3px);
        }

        .footer-bottom {
            background: rgba(0,0,0,0.2);
            padding: 15px 0;
            margin-top: 40px;
        }
    </style>

    <footer class="footer-natural pt-5 mt-5">
        

        <div class="container pt-5">
            <div class="row g-4">
                <div class="col-md-4">
                    <img src="img/logo.jpg" alt="Logo" width="140" class="mb-3 bg-white p-2 rounded">
                    <p class="small opacity-75 mt-3">
                        Farmi tự hào mang đến nguồn cảm hứng cho bữa ăn ngon với 100% rau củ hữu cơ, 
                        được chăm sóc tỉ mỉ tại các nông trại sạch tiêu chuẩn VietGAP. 
                        Sức khỏe của bạn là niềm hạnh phúc của chúng tôi.
                    </p>
                    <div class="mt-4">
                        <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <div class="col-md-2 ps-md-5">
                    <h5 class="fw-bold mb-4" style="color: #78b413;">KHÁM PHÁ</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php">Trang chủ</a></li>
                        <li class="mb-2"><a href="san_pham.php">Sản phẩm</a></li>
                        <li class="mb-2"><a href="ban_chay.php">Bán chạy</a></li>
                        <li class="mb-2"><a href="#">Về Farmi</a></li>
                    </ul>
                </div>

                <div class="col-md-3">
                    <h5 class="fw-bold mb-4" style="color: #78b413;">DỊCH VỤ</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">Chính sách giao hàng</a></li>
                        <li class="mb-2"><a href="#">Đổi trả sản phẩm</a></li>
                        <li class="mb-2"><a href="lien_he.php">Liên hệ hỗ trợ</a></li>
                        <li class="mb-2"><a href="#">Câu hỏi thường gặp</a></li>
                    </ul>
                </div>

                <div class="col-md-3">
                    <h5 class="fw-bold mb-4" style="color: #78b413;">KẾT NỐI</h5>
                    <p class="small mb-2"><i class="bi bi-geo-alt-fill me-2 text-success"></i> Hà Nội, Việt Nam</p>
                    <p class="small mb-2"><i class="bi bi-telephone-fill me-2 text-success"></i> 035 226 7034</p>
                    <p class="small mb-2"><i class="bi bi-envelope-fill me-2 text-success"></i> hotro@farmi.vn</p>
                    
                </div>
            </div>
        </div>

        <div class="footer-bottom text-center">
            <div class="container">
                <p class="small mb-0 opacity-50">© 2026 <b>FARMI - RAU CỦ HỮU CƠ</b>. Thiết kế bởi Gemini Farm.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>