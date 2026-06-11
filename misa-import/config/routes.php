<?php

use MisaImport\Controllers\AuthController;
use MisaImport\Controllers\DashboardController;
use MisaImport\Controllers\DanhMucController;
use MisaImport\Controllers\ExportController;
use MisaImport\Controllers\HoaDonController;
use MisaImport\Controllers\MappingController;
use MisaImport\Controllers\ReviewController;
use MisaImport\Controllers\UploadController;
use MisaImport\Controllers\MuaHangController;

return [
    'public' => ['login', 'logout'],

    'dashboard' => [DashboardController::class, 'index'],
    'login' => [AuthController::class, 'login'],
    'logout' => [AuthController::class, 'logout'],

    'upload/import' => [UploadController::class, 'import'],
    'upload/import-mua-hang' => [MuaHangController::class, 'import'],

    'hoadon/list' => [HoaDonController::class, 'list'],
    'hoadon/review' => [ReviewController::class, 'index'],

    'mua-hang/list' => [MuaHangController::class, 'listBatches'],
    'mua-hang/review' => [MuaHangController::class, 'review'],
    'mua-hang/export' => [MuaHangController::class, 'export'],
    'mua-hang/auto-map' => [MuaHangController::class, 'autoMap'],

    'export/generate' => [ExportController::class, 'generate'],

    'mapping/list' => [MappingController::class, 'list'],
    'mapping/edit' => [MappingController::class, 'edit'],

    'danhmuc/hang' => [DanhMucController::class, 'hang'],
    'danhmuc/khachhang' => [DanhMucController::class, 'khachhang'],
];
