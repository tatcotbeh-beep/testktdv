<?php

namespace MisaImport\Controllers;

use MisaImport\Core\Controller;
use MisaImport\Models\HoaDonModel;
use MisaImport\Models\ImportBatchModel;

class HoaDonController extends Controller
{
    public function list(): void
    {
        if (isset($_GET['import_batch_id']) && $_GET['import_batch_id'] !== '') {
            $this->setCurrentBatchId((int) $_GET['import_batch_id']);
        }

        $batchId = $this->currentBatchId();
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $hoaDonModel = new HoaDonModel();
        $batchInfo = null;
        $list = [];
        $counts = ['chua_xu_ly' => 0, 'da_anh_xa' => 0, 'da_xuat' => 0];

        if ($batchId > 0) {
            $hoaDonModel->autoMapByBatch($batchId);
            $list = $hoaDonModel->searchByBatch($batchId, $search, $status);
            $counts = $hoaDonModel->countByBatchGroupStatus($batchId);
            $batchInfo = (new ImportBatchModel())->findById($batchId);
        }

        $this->view('hoadon/list', compact('list', 'batchInfo', 'counts', 'search', 'status', 'batchId'));
    }
}
