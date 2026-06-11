<?php

namespace MisaImport\Controllers;

use MisaImport\Core\Controller;
use MisaImport\Models\HoaDonModel;
use MisaImport\Models\HoaDonMuaHangModel;
use MisaImport\Models\ImportBatchModel;
use MisaImport\Services\BatchStatusService;
use MisaImport\Services\ChungTuTransformer;
use MisaImport\Services\ChungTuMuaHangTransformer;
use MisaImport\Services\ExcelExporter;
use RuntimeException;
use Throwable;

class ExportController extends Controller
{
    public function generate(): void
    {
        $batchId = $this->currentBatchId();
        if ($batchId === 0) {
            die('Lỗi: Chưa chọn lô dữ liệu. Vui lòng quay lại Dashboard.');
        }

        // Lấy thông tin batch để xác định loại (bán hàng / mua hàng)
        $batchModel = new ImportBatchModel();
        $batch = $batchModel->findById($batchId);
        if (!$batch) {
            die('Lô dữ liệu không tồn tại.');
        }

        $loai = $batch['loai'] ?? 'ban_hang';
        $exporter = new ExcelExporter();

        try {
            if ($loai === 'ban_hang') {
                // Xuất bán hàng (single sheet)
                $transformer = new ChungTuTransformer($this->pdo);
                $refData = $transformer->getStagingRows($batchId);
                if (empty($refData)) {
                    throw new RuntimeException('Không có dữ liệu chứng từ cho lô đã chọn. Vui lòng mở trang Kiểm tra & Xuất MISA trước.');
                }

                $excelOutput = $exporter->exportToString($refData);
                $filename = ExcelExporter::filename($batchId);
            } elseif ($loai === 'mua_hang') {
                // Xuất mua hàng (two sheets)
                $transformer = new ChungTuMuaHangTransformer($this->pdo);
                $refDataQuaKho = $transformer->getStagingRows($batchId, 'quakho');
                $refDataKhongQuaKho = $transformer->getStagingRows($batchId, 'khongquakho');

                if (empty($refDataQuaKho) && empty($refDataKhongQuaKho)) {
                    throw new RuntimeException('Không có dữ liệu chứng từ mua hàng cho lô đã chọn. Vui lòng mở trang Kiểm tra & Xuất MISA trước.');
                }

                $excelOutput = $exporter->exportMuaHangToString($refDataQuaKho, $refDataKhongQuaKho);
                $filename = 'MISA_MuaHang_Batch' . $batchId . '_' . date('YmdHis') . '.xlsx';
            } else {
                die('Loại batch không hợp lệ');
            }

            $this->pdo->beginTransaction();
            // Đánh dấu đã export tùy theo loại
            if ($loai === 'ban_hang') {
                (new HoaDonModel())->markExportedByBatch($batchId);
            } else {
                (new HoaDonMuaHangModel())->markExportedByBatch($batchId);
            }
            (new BatchStatusService($this->pdo))->markExported($batchId);

            if ($this->pdo->inTransaction()) {
                $this->pdo->commit();
            }

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            echo $excelOutput;
            exit;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            try {
                $batchModel->markError($batchId, $e->getMessage());
            } catch (Throwable) {
            }

            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            die('Lỗi khi xuất file: ' . $e->getMessage());
        }
    }
}