<?php

namespace MisaImport\Controllers;

use MisaImport\Core\Controller;
use MisaImport\Services\ExcelImportService;

class UploadController extends Controller
{
    public function import(): void
    {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_FILES['excel_file']) && $_FILES['excel_file']['error'] === UPLOAD_ERR_OK) {
                $result = (new ExcelImportService($this->pdo))->importFromUpload(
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

        $this->view('upload/import', compact('error', 'success'));
    }
}
