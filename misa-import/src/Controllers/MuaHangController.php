<?php

namespace MisaImport\Controllers;

use MisaImport\Core\Controller;
use MisaImport\Models\HoaDonMuaHangModel;
use MisaImport\Models\ImportBatchModel;
use MisaImport\Services\ChungTuMuaHangTransformer;
use MisaImport\Services\ExcelExporter;
use MisaImport\Services\ExcelImportServiceMuaHang;

class MuaHangController extends Controller
{
    public function import(): void
    {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_FILES['excel_file']) && $_FILES['excel_file']['error'] === UPLOAD_ERR_OK) {
                $result = (new ExcelImportServiceMuaHang($this->pdo))->importFromUpload(
                    $_FILES['excel_file']['tmp_name'],
                    $_FILES['excel_file']['name']
                );
                if ($result['success']) {
                    $success = $result['message'];
                } else {
                    $error = $result['message'];
                }
            } else {
                $error = 'Vui lòng chọn file Excel hợp lệ.';
            }
        }

        $this->view('upload/import-mua-hang', compact('error', 'success'));
    }

    public function review(): void
    {
        $batchId = (int) ($_GET['batch_id'] ?? $_GET['import_batch_id'] ?? $this->currentBatchId());
        if ($batchId <= 0) {
            $this->redirect('mua-hang/list');
            return;
        }

        $this->setCurrentBatchId($batchId);

        $transformer = new ChungTuMuaHangTransformer($this->pdo);
        $rowsQuaKho = $transformer->populateStaging($batchId, 'quakho');
        $rowsKhongQuaKho = $transformer->populateStaging($batchId, 'khongquakho');
        $batchInfo = (new ImportBatchModel())->findById($batchId);

        $totalsQuaKho = $transformer->buildDisplayTotals($rowsQuaKho);
        $totalsKhongQuaKho = $transformer->buildDisplayTotals($rowsKhongQuaKho);

        $this->view('mua-hang/review', [
            'batch_id' => $batchId,
            'batchInfo' => $batchInfo,
            'rows_qua_kho' => $rowsQuaKho,
            'rows_khong_qua_kho' => $rowsKhongQuaKho,
            'totals_qua_kho' => $totalsQuaKho,
            'totals_khong_qua_kho' => $totalsKhongQuaKho,
        ]);
    }

    public function export(): void
    {
        $batchId = (int) ($_GET['batch_id'] ?? $_GET['import_batch_id'] ?? $this->currentBatchId());
        if ($batchId <= 0) {
            $this->redirect('mua-hang/list');
            return;
        }

        $transformer = new ChungTuMuaHangTransformer($this->pdo);
        
        // Lấy dữ liệu từ bảng chung_tu_mua_hang
        $rowsQuaKho = $transformer->getStagingRows($batchId, 'quakho');
        $rowsKhongQuaKho = $transformer->getStagingRows($batchId, 'khongquakho');

        if (empty($rowsQuaKho) && empty($rowsKhongQuaKho)) {
            $_SESSION['error'] = 'Không có dữ liệu mua hàng đã ánh xạ để xuất.';
            $this->redirect('mua-hang/review', ['batch_id' => $batchId]);
            return;
        }

        // Đánh dấu hóa đơn mua hàng đã xuất
        $model = new HoaDonMuaHangModel();
        $model->markExportedByBatch($batchId);

        $exporter = new ExcelExporter();
        $fileContent = $exporter->exportMuaHangToString($rowsQuaKho, $rowsKhongQuaKho);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="MISA_MuaHang_Export_' . $batchId . '_' . date('YmdHis') . '.xlsx"');
        header('Content-Length: ' . strlen($fileContent));
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');

        echo $fileContent;
        exit;
    }

    public function autoMap(): void
    {
        $batchId = (int) ($_GET['batch_id'] ?? $_GET['import_batch_id'] ?? $this->currentBatchId());
        if ($batchId <= 0) {
            $this->redirect('mua-hang/list');
            return;
        }

        $model = new HoaDonMuaHangModel();
        $count = $model->autoMapByBatch($batchId);

        if ($count > 0) {
            $_SESSION['success'] = "Đã tự động ánh xạ {$count} hóa đơn mua hàng.";
        } else {
            $_SESSION['info'] = 'Không có hóa đơn mua hàng nào được ánh xạ tự động.';
        }

        $this->redirect('mua-hang/review', ['batch_id' => $batchId]);
        return;
    }

    public function listBatches(): void
    {
        $sql = 'SELECT b.*, 
                       COUNT(hdm.id) as total_invoices,
                       SUM(CASE WHEN hdm.trang_thai = \'da_anh_xa\' THEN 1 ELSE 0 END) as mapped_count
                FROM import_batch b
                LEFT JOIN hoa_don_mua_hang hdm ON b.id = hdm.import_batch_id
                WHERE b.loai = \'mua_hang\'
                GROUP BY b.id
                ORDER BY b.created_at DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $batches = $stmt->fetchAll();

        $this->view('mua-hang/list', ['batches' => $batches]);
    }
}