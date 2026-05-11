<?php
session_start();
include 'ket_noi.php';

// 1. Bảo mật
if (!isset($_SESSION['quyen_han']) || $_SESSION['quyen_han'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$thong_bao = "";
$loi = "";

// 2. Xử lý Thêm/Sửa/Xóa (Giữ nguyên logic PHP của bạn)
if (isset($_POST['them_dm'])) {
    $ten_dm = mysqli_real_escape_string($ket_noi, $_POST['ten_danh_muc']);
    if (!empty($ten_dm)) {
        $sql_them = "INSERT INTO danh_muc (ten_danh_muc) VALUES ('$ten_dm')";
        if (mysqli_query($ket_noi, $sql_them)) { $thong_bao = "Thêm thành công!"; }
    }
}

if (isset($_POST['sua_dm'])) {
    $id_sua = intval($_POST['id_danh_muc']);
    $ten_moi = mysqli_real_escape_string($ket_noi, $_POST['ten_moi']);
    if (!empty($ten_moi)) {
        mysqli_query($ket_noi, "UPDATE danh_muc SET ten_danh_muc = '$ten_moi' WHERE id = $id_sua");
        $thong_bao = "Cập nhật thành công!";
    }
}

if (isset($_GET['xoa'])) {
    $id_xoa = intval($_GET['xoa']);
    $check_sp = mysqli_query($ket_noi, "SELECT id FROM san_pham WHERE id_danh_muc = $id_xoa");
    if (mysqli_num_rows($check_sp) > 0) {
        $loi = "Không thể xóa danh mục đang có sản phẩm!";
    } else {
        mysqli_query($ket_noi, "DELETE FROM danh_muc WHERE id = $id_xoa");
        $thong_bao = "Đã xóa thành công!";
    }
}

$res = mysqli_query($ket_noi, "SELECT * FROM danh_muc ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý danh mục</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --farmi-green: #78b413; }
        .btn-farmi { background-color: var(--farmi-green); color: white; }
        .table thead { background-color: var(--farmi-green); color: white; }
        /* Ẩn mặc định các ô sửa */
        .edit-row { display: none; background-color: #fff9e6; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-success"><i class="bi bi-tags-fill"></i> QUẢN LÝ DANH MỤC</h3>
        <a href="admin_thong_ke.php" class="btn btn-outline-secondary btn-sm">Quay lại</a>
    </div>

    <?php if($thong_bao != "") echo "<div class='alert alert-success shadow-sm'>$thong_bao</div>"; ?>
    <?php if($loi != "") echo "<div class='alert alert-danger shadow-sm'>$loi</div>"; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm p-4 border-0">
                <h5 class="fw-bold mb-3">Thêm mới</h5>
                <form method="POST">
                    <input type="text" name="ten_danh_muc" class="form-control mb-3" placeholder="Tên danh mục..." required>
                    <button type="submit" name="them_dm" class="btn btn-farmi w-100 fw-bold shadow-sm">XÁC NHẬN</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <table class="table align-middle mb-0 text-center">
                    <thead>
                        <tr>
                            <th width="15%">ID</th>
                            <th class="text-start">TÊN DANH MỤC</th>
                            <th width="30%">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($res)): ?>
                        <tr id="display-<?php echo $row['id']; ?>">
                            <td>#<?php echo $row['id']; ?></td>
                            <td class="text-start fw-bold"><?php echo htmlspecialchars($row['ten_danh_muc']); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning rounded-pill px-3" onclick="showEdit(<?php echo $row['id']; ?>)">
                                    <i class="bi bi-pencil"></i> Sửa
                                </button>
                                <a href="?xoa=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Xóa?')">
                                    <i class="bi bi-trash"></i> Xóa
                                </a>
                            </td>
                        </tr>

                        <tr id="edit-<?php echo $row['id']; ?>" class="edit-row">
                            <form method="POST">
                                <td>#<?php echo $row['id']; ?></td>
                                <td class="text-start">
                                    <input type="hidden" name="id_danh_muc" value="<?php echo $row['id']; ?>">
                                    <input type="text" name="ten_moi" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row['ten_danh_muc']); ?>" required>
                                </td>
                                <td>
                                    <button type="submit" name="sua_dm" class="btn btn-sm btn-success rounded-pill px-3">
                                        <i class="bi bi-check-lg"></i> Lưu
                                    </button>
                                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" onclick="hideEdit(<?php echo $row['id']; ?>)">
                                        Hủy
                                    </button>
                                </td>
                            </form>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function showEdit(id) {
        // Ẩn dòng hiển thị, hiện dòng sửa
        document.getElementById('display-' + id).style.display = 'none';
        document.getElementById('edit-' + id).style.display = 'table-row';
    }

    function hideEdit(id) {
        // Hiện lại dòng hiển thị, ẩn dòng sửa
        document.getElementById('display-' + id).style.display = 'table-row';
        document.getElementById('edit-' + id).style.display = 'none';
    }
</script>

</body>
</html>