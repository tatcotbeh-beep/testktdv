<?php

namespace MisaImport\Controllers;

use MisaImport\Core\Controller;
use MisaImport\Models\AnhXaModel;
use MisaImport\Models\DanhMucHangModel;
use PDOException;

class MappingController extends Controller
{
    public function list(): void
    {
        $model = new AnhXaModel();
        $success = $_GET['success'] ?? '';
        $error = $_GET['error'] ?? '';

        if (isset($_GET['action']) && $_GET['action'] === 'delete') {
            $id = (int) ($_GET['id'] ?? 0);
            try {
                $model->delete($id);
                $this->redirect('mapping/list', ['success' => 'Đã xóa ánh xạ thành công']);
                return;
            } catch (PDOException $e) {
                $error = 'Lỗi khi xóa: ' . $e->getMessage();
            }
        }

        $search = $_GET['search'] ?? '';
        $list = $model->allWithMisaName($search);

        $this->view('mapping/list', compact('list', 'search', 'success', 'error'));
    }

    public function edit(): void
    {
        $model = new AnhXaModel();
        $id = (int) ($_GET['id'] ?? 0);
        $error = '';
        $hangList = (new DanhMucHangModel())->codesAndNames();
        $mapping = $id > 0 ? $model->findById($id) : null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tenHangVsign = trim($_POST['ten_hang_vsign'] ?? '');
            $maMisa = trim($_POST['ma_misa'] ?? '');
            $dvt = trim($_POST['dvt'] ?? '');

            if ($tenHangVsign === '' || $maMisa === '') {
                $error = 'Tên hàng Vsign và Mã MISA không được trống';
            } else {
                try {
                    if ($id > 0) {
                        $model->update($id, $tenHangVsign, $maMisa, $dvt);
                        $msg = 'Cập nhật thành công';
                    } else {
                        $model->create($tenHangVsign, $maMisa, $dvt);
                        $msg = 'Thêm thành công';
                    }
                    $this->redirect('mapping/list', ['success' => $msg]);
                    return;
                } catch (PDOException $e) {
                    $error = 'Lỗi database: ' . $e->getMessage();
                }
            }
        }

        $prefillTenHang = $_GET['ten_hang_vsign'] ?? '';
        $prefillDvt = $_GET['dvt'] ?? '';

        $this->view('mapping/edit', compact('mapping', 'id', 'error', 'hangList', 'prefillTenHang', 'prefillDvt'));
    }
}
