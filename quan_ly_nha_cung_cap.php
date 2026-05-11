<?php
include 'ket_noi.php'; 
session_start();

// Truy vấn lấy danh sách nhà cung cấp
$sql = "SELECT * FROM nha_cung_cap";
$result = mysqli_query($ket_noi, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý nhà cung cấp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-uppercase text-success">Danh sách nhà cung cấp</h2>
            <div class="d-flex gap-2">
                <a href="admin_bao_cao_ncc.php" class="btn btn-outline-primary shadow-sm">
                    <i class="bi bi-file-earmark-bar-graph"></i> Xem báo cáo
                </a>
                <a href="them_ncc.php" class="btn btn-success shadow-sm">
                    <i class="bi bi-plus-circle"></i> Thêm mới
                </a>
            </div>
        </div>

        <div class="card shadow-sm border-0 overflow-hidden">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">ID</th>
                        <th class="text-start">Tên nhà cung cấp</th>
                        <th>Gmail</th> 
                        <th>Số điện thoại</th>
                        <th>Địa chỉ</th>
                        <th width="15%">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td class="fw-bold text-start"><?php echo htmlspecialchars($row['ten_ncc']); ?></td>
                        <td class="text-primary"><?php echo htmlspecialchars($row['email'] ?? 'Chưa cập nhật'); ?></td> 
                        <td><?php echo htmlspecialchars($row['so_dien_thoai']); ?></td>
                        <td><?php echo htmlspecialchars($row['dia_chi']); ?></td>
                        <td>
                            <div class="btn-group">
                                <a href="sua_ncc.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="xoa_ncc.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa nhà cung cấp này?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <a href="admin_thong_ke.php" class="btn btn-secondary px-4">
                <i class="bi bi-arrow-left"></i> Quay lại bảng điều khiển
            </a>
        </div>
    </div>
</body>
</html>