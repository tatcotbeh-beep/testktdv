<?php

use MisaImport\Models\ImportBatchModel;

$headerBatch = null;
if (!empty($_SESSION['current_batch_id'])) {
    $headerBatch = (new ImportBatchModel())->findById((int) $_SESSION['current_batch_id']);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MISA Import Tool</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 60px; }
        .sidebar { height: 100vh; position: fixed; top: 0; left: 0; width: 250px; padding-top: 60px; background-color: #f8f9fa; border-right: 1px solid #dee2e6; }
        .main-content { margin-left: 250px; padding: 20px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= url('dashboard') ?>">MISA Import Tool</a>
            <?php if (!empty($_SESSION['auth_user'])): ?>
                <div class="d-flex align-items-center text-white-50 small">
                    <span class="me-3"><?= htmlspecialchars($_SESSION['auth_user']) ?></span>
                    <a href="<?= url('logout') ?>" class="btn btn-sm btn-outline-light">Đăng xuất</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>
    <div class="sidebar">
        <?php if ($headerBatch): ?>
            <div class="p-3 bg-light border-bottom mb-2 text-wrap" style="font-size: 0.85rem;">
                <span class="text-muted d-block">Đang chọn lô:</span>
                <strong class="text-success d-block mb-1 text-truncate" title="<?= htmlspecialchars($headerBatch['ten_file'] ?? '') ?>">
                    <?= htmlspecialchars($headerBatch['ten_file'] ?? 'Không rõ') ?>
                </strong>
                <a href="<?= url('dashboard', ['clear_batch' => 1]) ?>" class="btn btn-sm btn-outline-danger py-0 px-1" style="font-size: 0.75rem;">Hủy chọn</a>
            </div>
        <?php else: ?>
            <div class="p-3 bg-light border-bottom mb-2" style="font-size: 0.85rem;">
                <span class="text-danger fw-bold">Chưa chọn lô dữ liệu</span>
            </div>
        <?php endif; ?>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="<?= url('dashboard') ?>">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= url('upload/import') ?>">Upload File</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= url('hoadon/list') ?>">Quản lý Hóa Đơn</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= url('hoadon/review') ?>">Kiểm tra & Xuất MISA</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= url('mapping/list') ?>">Ánh xạ hàng hóa</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= url('danhmuc/hang') ?>">Danh mục Hàng Hóa MISA</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= url('danhmuc/khachhang') ?>">Danh mục Khách Hàng</a></li>
        </ul>
    </div>
    <div class="main-content">
        <?= $content ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
