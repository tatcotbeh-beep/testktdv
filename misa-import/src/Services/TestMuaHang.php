<?php

require_once __DIR__ . '/../../config/bootstrap.php';

use MisaImport\Models\ImportBatchModel;
use MisaImport\Services\ChungTuMuaHangTransformer;

echo "=== Test Mua Hàng Transformer ===\n";

$pdo = $GLOBALS['pdo'];
$transformer = new ChungTuMuaHangTransformer($pdo);

// Tạo batch test mua hàng
$batchModel = new ImportBatchModel();
$batchId = $batchModel->create('test_mua_hang.xlsx', 5, 'mua_hang');
echo "Batch ID created: $batchId\n";

// Giả sử có dữ liệu trong hoa_don_mua_hang (cần import từ file Excel trước)
// Test populate staging
try {
    $rowsQuaKho = $transformer->populateStaging($batchId, 'quakho');
    $rowsKhongQuaKho = $transformer->populateStaging($batchId, 'khongquakho');
    
    echo "Rows qua kho: " . count($rowsQuaKho) . "\n";
    echo "Rows không qua kho: " . count($rowsKhongQuaKho) . "\n";
    
    // Kiểm tra cấu trúc row
    if (!empty($rowsQuaKho)) {
        echo "\nSample row qua kho:\n";
        print_r($rowsQuaKho[0]);
    }
    
    if (!empty($rowsKhongQuaKho)) {
        echo "\nSample row không qua kho:\n";
        print_r($rowsKhongQuaKho[0]);
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test getStagingRows
$stagingBoth = $transformer->getStagingRowsBothTypes($batchId);
echo "\nTotal staging rows: " . count($stagingBoth) . "\n";

echo "\n=== Test hoàn thành ===\n";