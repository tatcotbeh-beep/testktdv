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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { padding-top: 60px; background-color: #f8f9fc; }
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 270px;
            padding-top: 60px;
            background-color: #2c3e50;
            border-right: 1px solid #1a252f;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .sidebar-batch { flex-shrink: 0; }
        .sidebar-nav {
            flex: 1 1 0;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .sidebar-nav::-webkit-scrollbar { width: 5px; }
        .sidebar-nav::-webkit-scrollbar-track { background: #1a252f; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: #4a6278; border-radius: 3px; }
        .sidebar-nav::-webkit-scrollbar-thumb:hover { background: #5d7a94; }
        .main-content { margin-left: 270px; padding: 25px; background-color: #fff; min-height: 100vh; }
        .nav-link { color: #bdc3c7; padding: 0.65rem 1rem; border-left: 3px solid transparent; font-size: 0.9rem; }
        .nav-link:hover, .nav-link.active { color: #ffffff; background-color: #34495e; border-left-color: #3498db; }
        .nav-link i { margin-right: 8px; width: 18px; text-align: center; }
        .nav-section-label { color: #7f8c8d; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; padding: 0.5rem 1rem 0.3rem; text-transform: uppercase; }
        .nav-divider { border-top: 1px solid #3d5166; margin: 0.4rem 0; }
        .navbar-brand { font-weight: 700; font-size: 1.2rem; }
        .page-title { background: linear-gradient(90deg, #f8f9fa, #ffffff); padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem; border-left: 6px solid #3498db; }
        .card { border-radius: 10px; overflow: hidden; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: transform 0.2s; }
        .card:hover { transform: translateY(-3px); }
        .badge { font-weight: 500; }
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
    <?php
        $currentRoute = $_GET['route'] ?? '';
        function isActive(string $route): string {
            global $currentRoute;
            return ($currentRoute === $route) ? ' active' : '';
        }
    ?>
    <div class="sidebar">
        <div class="sidebar-batch">
            <?php if ($headerBatch): ?>
                <div class="p-3 border-bottom text-wrap" style="font-size: 0.82rem; background:#243342;">
                    <span class="d-block" style="color:#95a5a6;">Đang chọn lô:</span>
                    <strong class="text-success d-block mb-1 text-truncate" title="<?= htmlspecialchars($headerBatch['ten_file'] ?? '') ?>">
                        <?= htmlspecialchars($headerBatch['ten_file'] ?? 'Không rõ') ?>
                    </strong>
                    <a href="<?= url('dashboard', ['clear_batch' => 1]) ?>" class="btn btn-sm btn-outline-danger py-0 px-1" style="font-size: 0.72rem;">Hủy chọn</a>
                </div>
            <?php else: ?>
                <div class="p-3 border-bottom" style="font-size: 0.82rem; background:#243342;">
                    <i class="bi bi-exclamation-circle text-warning me-1"></i>
                    <span style="color:#e74c3c; font-weight:600;">Chưa chọn lô dữ liệu</span>
                </div>
            <?php endif; ?>
        </div>
        <div class="sidebar-nav">
            <ul class="nav flex-column pb-3">
                <li class="nav-item mt-1">
                    <a class="nav-link<?= isActive('dashboard') ?>" href="<?= url('dashboard') ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                <li class="nav-divider"></li>
                <li><div class="nav-section-label">Bán Hàng</div></li>
                <li class="nav-item">
                    <a class="nav-link<?= isActive('upload/import') ?>" href="<?= url('upload/import') ?>">
                        <i class="bi bi-cloud-upload"></i> Upload File Bán Hàng
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= isActive('hoadon/list') ?>" href="<?= url('hoadon/list') ?>">
                        <i class="bi bi-receipt"></i> Quản lý Hóa Đơn
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= isActive('hoadon/review') ?>" href="<?= url('hoadon/review') ?>">
                        <i class="bi bi-file-earmark-check"></i> Kiểm tra Hóa Đơn
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= isActive('export/generate') ?>" href="<?= url('export/generate') ?>">
                        <i class="bi bi-file-earmark-arrow-down"></i> Xuất File MISA
                    </a>
                </li>

                <li class="nav-divider"></li>
                <li><div class="nav-section-label">Mua Hàng</div></li>
                <li class="nav-item">
                    <a class="nav-link<?= isActive('upload/import-mua-hang') ?>" href="<?= url('upload/import-mua-hang') ?>">
                        <i class="bi bi-cloud-upload"></i> Upload File Mua Hàng
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= isActive('mua-hang/list') ?>" href="<?= url('mua-hang/list') ?>">
                        <i class="bi bi-cart4"></i> Lịch sử Mua Hàng
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= isActive('mua-hang/review') ?>" href="<?= url('mua-hang/review') ?>">
                        <i class="bi bi-file-earmark-check"></i> Kiểm tra Mua Hàng
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= isActive('mua-hang/export') ?>" href="<?= url('mua-hang/export') ?>">
                        <i class="bi bi-file-earmark-arrow-down"></i> Xuất MISA Mua Hàng
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= isActive('mua-hang/auto-map') ?>" href="<?= url('mua-hang/auto-map') ?>">
                        <i class="bi bi-magic"></i> Tự động Ánh Xạ
                    </a>
                </li>

                <li class="nav-divider"></li>
                <li><div class="nav-section-label">Thiết Lập</div></li>
                <li class="nav-item">
                    <a class="nav-link<?= isActive('mapping/list') ?>" href="<?= url('mapping/list') ?>">
                        <i class="bi bi-arrows-collapse-vertical"></i> Ánh Xạ Hàng Hóa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= isActive('danhmuc/hang') ?>" href="<?= url('danhmuc/hang') ?>">
                        <i class="bi bi-boxes"></i> Danh Mục Hàng Hóa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= isActive('danhmuc/khachhang') ?>" href="<?= url('danhmuc/khachhang') ?>">
                        <i class="bi bi-people"></i> Danh Mục Khách Hàng
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="main-content">
        <?= $content ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
