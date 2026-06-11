<?php

namespace MisaImport\Services;

use DateTime;
use MisaImport\Models\DanhMucHangModel;
use MisaImport\Models\HoaDonMuaHangModel;
use MisaImport\Models\ImportBatchModel;
use MisaImport\Models\AnhXaModel;
use MisaImport\Models\DanhMucNhaCungCapModel;
use PDO;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Throwable;

class ExcelImportServiceMuaHang
{
    public function __construct(private PDO $pdo)
    {
    }

    public function importFromUpload(string $tmpName, string $fileName): array
    {
        ini_set('max_execution_time', '600');
        ini_set('memory_limit', '512M');

        $batchId = null;

        try {
            $reader = IOFactory::createReaderForFile($tmpName);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($tmpName);

            $this->pdo->beginTransaction();
            $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 0');

            $this->importMaMisaSheet($spreadsheet);
            $this->importMappingSheet($spreadsheet);

            $sheetVsign = $spreadsheet->getSheetByName('Vsign_MuaHang') ?? $spreadsheet->getSheet(0);
            $rows = $sheetVsign->toArray(null, false, false, true);

            $batchModel = new ImportBatchModel();
            $batchId = $batchModel->create($fileName, count($rows) - 1, 'mua_hang');

            $imported = $this->importVsignRows($rows, $batchId);

            (new HoaDonMuaHangModel())->autoMapByBatch($batchId);
            $batchModel->markProcessing($batchId);

            $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
            $this->pdo->commit();

            return ['success' => true, 'message' => "Đã import thành công {$imported} dòng hóa đơn mua hàng.", 'batch_id' => $batchId];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
                $this->pdo->rollBack();
            }

            if ($batchId) {
                try {
                    (new ImportBatchModel())->markError($batchId, $e->getMessage());
                } catch (Throwable) {
                }
            }

            return ['success' => false, 'message' => 'Lỗi parse Excel mua hàng: ' . $e->getMessage()];
        }
    }

    private function importMaMisaSheet($spreadsheet): void
    {
        $sheet = $spreadsheet->getSheetByName('MaMISA');
        if (!$sheet) {
            return;
        }

        $rows = $sheet->toArray(null, false, false, true);
        $model = new DanhMucHangModel();

        foreach ($rows as $index => $row) {
            if ($index === 1) {
                continue;
            }
            $maMisa = trim($row['A'] ?? '');
            if ($maMisa === '') {
                continue;
            }
            $model->importRow([
                $maMisa,
                trim($row['B'] ?? ''),
                trim($row['C'] ?? 'Vật tư hàng hóa'),
                trim($row['D'] ?? ''),
                trim($row['E'] ?? '1561'),
                trim($row['F'] ?? '5111'),
                trim($row['G'] ?? '632'),
                trim($row['H'] ?? ''),
                trim($row['I'] ?? '10'),
            ]);
        }
    }

    private function importMappingSheet($spreadsheet): void
    {
        $sheet = $spreadsheet->getSheetByName('Mabanhang');
        if (!$sheet) {
            return;
        }

        $rows = $sheet->toArray(null, false, false, true);
        $model = new AnhXaModel();

        foreach ($rows as $index => $row) {
            if ($index === 1) {
                continue;
            }
            $tenVsign = trim($row['A'] ?? '');
            $maMisa = trim($row['B'] ?? '');
            $dvt = trim($row['C'] ?? '');
            if ($tenVsign === '' || $maMisa === '') {
                continue;
            }
            $model->upsertFromImport($tenVsign, $maMisa, $dvt);
        }
    }

    private function importVsignRows(array $rows, int $batchId): int
    {
        $hoaDonModel = new HoaDonMuaHangModel();
        $nccModel = new DanhMucNhaCungCapModel();
        $colMap = $this->buildColumnMap($rows[1] ?? []);
        $imported = 0;

        foreach ($rows as $index => $row) {
            if ($index === 1) {
                continue;
            }

            $soHd = trim($row[$colMap['so_hd']] ?? '');
            if ($soHd === '') {
                continue;
            }

            $ngayHd = $this->parseDate($row[$colMap['ngay_hd']] ?? null);
            $maNcc = trim($row[$colMap['ma_ncc']] ?? '');
            $tenNcc = trim($row[$colMap['ten_ncc']] ?? '');
            $maSoThue = trim($row[$colMap['ma_so_thue']] ?? '');
            $maHang = trim($row[$colMap['ma_hang']] ?? '');
            $tenHang = trim($row[$colMap['ten_hang']] ?? '');
            $dvt = trim($row[$colMap['dvt']] ?? '');
            $soLuong = (float) str_replace(',', '', $row[$colMap['so_luong']] ?? '0');
            $donGia = (float) str_replace(',', '', $row[$colMap['don_gia']] ?? '0');
            $thanhTien = (float) str_replace(',', '', $row[$colMap['thanh_tien']] ?? '0');
            $tyLeCk = (float) str_replace(',', '', $row[$colMap['ty_le_ck']] ?? '0');
            $tienCk = (float) str_replace(',', '', $row[$colMap['tien_ck']] ?? '0');
            $thueSuat = trim($row[$colMap['thue_suat']] ?? '0');
            $thueSuatNum = (float) str_replace('%', '', $thueSuat);
            $tienThue = (float) str_replace(',', '', $row[$colMap['tien_thue']] ?? '0');
            $loai = $this->normalizeLoai(trim($row[$colMap['loai']] ?? ''));

            if ($maNcc && $tenNcc) {
                $nccModel->upsertFromImport($maNcc, $tenNcc, $maSoThue);
            }

            $hoaDonModel->insertRow([
                $batchId, $soHd, $ngayHd, $maNcc, $tenNcc, $maSoThue,
                $maHang, $tenHang, $dvt, $soLuong, $donGia, $thanhTien,
                $tyLeCk, $tienCk, $thueSuatNum, $tienThue, $loai
            ]);
            $imported++;
        }

        return $imported;
    }

    private function buildColumnMap(array $header): array
    {
        $colMap = array_fill_keys(
            ['so_hd', 'ngay_hd', 'ma_ncc', 'ten_ncc', 'ma_so_thue', 'ma_hang', 'ten_hang', 'dvt', 'so_luong', 'don_gia', 'thanh_tien', 'ty_le_ck', 'tien_ck', 'thue_suat', 'tien_thue', 'loai'],
            null
        );

        foreach ($header as $col => $val) {
            $val = mb_strtolower(trim($val ?? ''), 'UTF-8');
            if (str_contains($val, 'số hóa đơn') || str_contains($val, 'so hd')) {
                $colMap['so_hd'] = $col;
            } elseif (str_contains($val, 'ngày') || str_contains($val, 'ngay hd')) {
                $colMap['ngay_hd'] = $col;
            } elseif (str_contains($val, 'mã nhà cung cấp') || str_contains($val, 'ma ncc') || str_contains($val, 'mã ncc')) {
                $colMap['ma_ncc'] = $col;
            } elseif (str_contains($val, 'tên nhà cung cấp') || str_contains($val, 'ten ncc')) {
                $colMap['ten_ncc'] = $col;
            } elseif (str_contains($val, 'mã số thuế') || str_contains($val, 'mst')) {
                $colMap['ma_so_thue'] = $col;
            } elseif (str_contains($val, 'mã hàng') || str_contains($val, 'mã vt')) {
                $colMap['ma_hang'] = $col;
            } elseif (str_contains($val, 'tên hàng') || str_contains($val, 'tên vt')) {
                $colMap['ten_hang'] = $col;
            } elseif (str_contains($val, 'đvt') || str_contains($val, 'đơn vị tính')) {
                $colMap['dvt'] = $col;
            } elseif (str_contains($val, 'số lượng') || str_contains($val, 'so luong')) {
                $colMap['so_luong'] = $col;
            } elseif (str_contains($val, 'đơn giá') || str_contains($val, 'don gia')) {
                $colMap['don_gia'] = $col;
            } elseif (str_contains($val, 'thành tiền') || str_contains($val, 'thanh tien')) {
                $colMap['thanh_tien'] = $col;
            } elseif (str_contains($val, 'tỷ lệ ck') || str_contains($val, '% ck')) {
                $colMap['ty_le_ck'] = $col;
            } elseif (str_contains($val, 'tiền ck') || str_contains($val, 'tien ck')) {
                $colMap['tien_ck'] = $col;
            } elseif (str_contains($val, 'thuế suất') || str_contains($val, '% thuế')) {
                $colMap['thue_suat'] = $col;
            } elseif (str_contains($val, 'tiền thuế') || str_contains($val, 'tien thue')) {
                $colMap['tien_thue'] = $col;
            } elseif (str_contains($val, 'loại') || str_contains($val, 'qua kho') || str_contains($val, 'không qua kho')) {
                $colMap['loai'] = $col;
            }
        }

        $defaults = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P'];
        $keys = array_keys($colMap);
        foreach ($keys as $i => $key) {
            if (!$colMap[$key]) {
                $colMap[$key] = $defaults[$i];
            }
        }

        return $colMap;
    }

    private function normalizeLoai(string $raw): string
    {
        $val = mb_strtolower(trim($raw), 'UTF-8');
        // Remove spaces, dashes, underscores for flexible matching
        $normalized = str_replace([' ', '-', '_'], '', $val);

        if ($normalized === '' || $normalized === 'quakho' || $normalized === 'quakhô') {
            return 'quakho';
        }
        if (str_contains($normalized, 'khongquakho') || str_contains($normalized, 'khôngquakho')
            || str_contains($normalized, 'koquakho') || str_contains($val, 'không qua kho')
            || str_contains($val, 'ko qua kho') || $normalized === 'khongquakho') {
            return 'khongquakho';
        }

        return 'quakho'; // Default
    }

    private function parseDate(mixed $raw): ?string
    {
        if ($raw === null || $raw === '') {
            return null;
        }
        if (is_numeric($raw)) {
            return Date::excelToDateTimeObject($raw)->format('Y-m-d');
        }
        $dateObj = DateTime::createFromFormat('d/m/Y', (string) $raw);

        return $dateObj ? $dateObj->format('Y-m-d') : (string) $raw;
    }
}