<?php

namespace MisaImport\Controllers;

use MisaImport\Core\Controller;
use MisaImport\Models\DanhMucHangModel;
use MisaImport\Models\KhachHangModel;
use PDOException;

class DanhMucController extends Controller
{
    public function hang(): void
    {
        $model = new DanhMucHangModel();
        $action = $_GET['action'] ?? '';
        $error = '';
        $success = $_GET['success'] ?? '';
        $search = trim($_GET['search'] ?? '');
        $editItem = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'add' || $action === 'edit')) {
            $data = $this->hangFormData();
            if ($data['ma_misa'] === '') {
                $error = 'Mã MISA không được trống';
            } else {
                try {
                    if ($action === 'add') {
                        $model->create(array_values($data));
                        $success = 'Thêm thành công';
                    } else {
                        $model->update((int) ($_POST['id'] ?? 0), array_values($data));
                        $success = 'Cập nhật thành công';
                    }
                    $this->redirect('danhmuc/hang', ['success' => $success]);
                    return;
                } catch (PDOException $e) {
                    $error = 'Lỗi database: ' . $e->getMessage();
                }
            }
        }

        if ($action === 'delete') {
            try {
                $model->delete((int) ($_GET['id'] ?? 0));
                $this->redirect('danhmuc/hang', ['success' => 'Đã xóa thành công']);
                return;
            } catch (PDOException) {
                $error = 'Không thể xóa do ràng buộc dữ liệu';
            }
        }

        if ($action === 'edit_form') {
            $editItem = $model->findById((int) ($_GET['id'] ?? 0));
        }

        $list = $model->all($search);

        $this->view('danhmuc/hang', compact('list', 'search', 'editItem', 'error', 'success'));
    }

    public function khachhang(): void
    {
        $model = new KhachHangModel();
        $action = $_GET['action'] ?? '';
        $error = '';
        $success = $_GET['success'] ?? '';
        $search = trim($_GET['search'] ?? '');
        $editItem = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'add' || $action === 'edit')) {
            $maKh = trim($_POST['ma_kh'] ?? '');
            $tenKh = trim($_POST['ten_kh'] ?? '');
            $diaChi = trim($_POST['dia_chi'] ?? '');
            $maSoThue = trim($_POST['ma_so_thue'] ?? '');
            $loai = trim($_POST['loai'] ?? 'to_chuc');

            if ($maKh === '') {
                $error = 'Mã khách hàng không được trống';
            } else {
                try {
                    if ($action === 'add') {
                        $model->create([$maKh, $tenKh, $diaChi, $maSoThue, $loai]);
                        $success = 'Thêm thành công';
                    } else {
                        $model->update($_POST['old_ma_kh'] ?? $maKh, [$maKh, $tenKh, $diaChi, $maSoThue, $loai]);
                        $success = 'Cập nhật thành công';
                    }
                    $this->redirect('danhmuc/khachhang', ['success' => $success]);
                    return;
                } catch (PDOException $e) {
                    $error = 'Lỗi database: ' . $e->getMessage();
                }
            }
        }

        if ($action === 'delete') {
            try {
                $model->delete($_GET['ma_kh'] ?? '');
                $this->redirect('danhmuc/khachhang', ['success' => 'Đã xóa thành công']);
                return;
            } catch (PDOException) {
                $error = 'Không thể xóa do ràng buộc dữ liệu';
            }
        }

        if ($action === 'edit_form') {
            $editItem = $model->findByCode($_GET['ma_kh'] ?? '');
        }

        $list = $model->all($search);

        $this->view('danhmuc/khachhang', compact('list', 'search', 'editItem', 'error', 'success'));
    }

    private function hangFormData(): array
    {
        return [
            'ma_misa' => trim($_POST['ma_misa'] ?? ''),
            'ten_hang' => trim($_POST['ten_hang'] ?? ''),
            'tinh_chat' => trim($_POST['tinh_chat'] ?? ''),
            'nhom_vt' => trim($_POST['nhom_vt'] ?? ''),
            'tk_kho' => trim($_POST['tk_kho'] ?? ''),
            'tk_doanh_thu' => trim($_POST['tk_doanh_thu'] ?? ''),
            'tk_chi_phi' => trim($_POST['tk_chi_phi'] ?? ''),
            'tk_chiet_khau' => trim($_POST['tk_chiet_khau'] ?? ''),
            'thue_suat_gtgt' => trim($_POST['thue_suat_gtgt'] ?? '0'),
        ];
    }
}
