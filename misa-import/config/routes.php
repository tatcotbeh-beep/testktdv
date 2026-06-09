<?php

use MisaImport\Controllers\AuthController;
use MisaImport\Controllers\DashboardController;
use MisaImport\Controllers\DanhMucController;
use MisaImport\Controllers\ExportController;
use MisaImport\Controllers\HoaDonController;
use MisaImport\Controllers\MappingController;
use MisaImport\Controllers\ReviewController;
use MisaImport\Controllers\UploadController;

return [
    'public' => ['login', 'logout'],

    'dashboard' => [DashboardController::class, 'index'],
    'login' => [AuthController::class, 'login'],
    'logout' => [AuthController::class, 'logout'],

    'upload/import' => [UploadController::class, 'import'],

    'hoadon/list' => [HoaDonController::class, 'list'],
    'hoadon/review' => [ReviewController::class, 'index'],

    'export/generate' => [ExportController::class, 'generate'],

    'mapping/list' => [MappingController::class, 'list'],
    'mapping/edit' => [MappingController::class, 'edit'],

    'danhmuc/hang' => [DanhMucController::class, 'hang'],
    'danhmuc/khachhang' => [DanhMucController::class, 'khachhang'],
];
