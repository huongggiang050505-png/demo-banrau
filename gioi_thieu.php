<?php
session_start();
include 'ket_noi.php';
include 'layouts/header.php';

// Lấy nội dung giới thiệu mới nhất
$sql = "SELECT * FROM gioi_thieu ORDER BY id DESC LIMIT 1";
$res = mysqli_query($ket_noi, $sql);
$data = mysqli_fetch_assoc($res);
?>

<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item active">Giới thiệu</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-md-10 bg-white p-5 shadow-sm rounded">
            <h1 class="fw-bold mb-4 text-dark"><?php echo $data['tieu_de'] ?? 'Giới thiệu'; ?></h1>
            <div class="lh-lg text-secondary" style="font-size: 1.1rem; text-align: justify;">
                <?php echo nl2br($data['noi_dung'] ?? 'Nội dung đang được cập nhật...'); ?>
            </div>
            <hr class="my-5">
            <p class="fst-italic text-success fw-bold">"Sống vui. Sống khoẻ. Nhẹ gánh âu lo!"</p>
        </div>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>