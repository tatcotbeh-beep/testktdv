<?php

namespace MisaImport\Controllers;

use MisaImport\Core\Controller;
use MisaImport\Models\AnhXaModel;
use MisaImport\Models\DanhMucHangModel;
use MisaImport\Models\HoaDonModel;
use MisaImport\Models\ImportBatchModel;
use MisaImport\Models\KhachHangModel;
use MisaImport\Services\BatchStatusService;

class DashboardController extends Controller
{
    public function index(): void
    {
        (new BatchStatusService($this->pdo))->sync();

        if (isset($_GET['select_batch'])) {
            $this->setCurrentBatchId((int) $_GET['select_batch']);
            $this->redirect('hoadon/list');
            return;
        }

        if (isset($_GET['clear_batch'])) {
            $this->clearCurrentBatchId();
            $this->redirect('dashboard');
            return;
        }

        $batchModel = new ImportBatchModel();
        $selectedBatch = null;
        $batchId = $this->currentBatchId();
        if ($batchId > 0) {
            $selectedBatch = $batchModel->findById($batchId);
        }

        $this->view('dashboard/index', [
            'cntHang' => (new DanhMucHangModel())->countAll(),
            'cntKhach' => (new KhachHangModel())->countAll(),
            'cntAnhXa' => (new AnhXaModel())->countAll(),
            'cntHoaDon' => (new HoaDonModel())->countAll(),
            'statusCounts' => (new HoaDonModel())->countByStatus(),
            'batches' => $batchModel->findRecent(10),
            'selectedBatch' => $selectedBatch,
        ]);
    }
}
