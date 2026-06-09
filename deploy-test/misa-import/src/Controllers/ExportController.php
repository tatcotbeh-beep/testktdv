<?php

namespace MisaImport\Controllers;

use MisaImport\Core\Controller;
use MisaImport\Models\HoaDonModel;
use MisaImport\Models\ImportBatchModel;
use MisaImport\Services\BatchStatusService;
use MisaImport\Services\ChungTuTransformer;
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

        $transformer = new ChungTuTransformer($this->pdo);
        $exporter = new ExcelExporter();

        try {
            $refData = $transformer->getStagingRows($batchId);
            if (empty($refData)) {
                throw new RuntimeException('Không có dữ liệu chứng từ cho lô đã chọn. Vui lòng mở trang Kiểm tra & Xuất MISA trước.');
            }

            $excelOutput = $exporter->exportToString($refData);

            $this->pdo->beginTransaction();
            (new HoaDonModel())->markExportedByBatch($batchId);
            (new BatchStatusService($this->pdo))->markExported($batchId);

            if ($this->pdo->inTransaction()) {
                $this->pdo->commit();
            }

            $filename = ExcelExporter::filename($batchId);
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
                (new ImportBatchModel())->markError($batchId, $e->getMessage());
            } catch (Throwable) {
            }

            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            die('Lỗi khi xuất file: ' . $e->getMessage());
        }
    }
}
