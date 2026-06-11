<?php

namespace MisaImport\Services;

use DateTime;
use Exception;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelExporter
{
    public static function headers(): array
    {
        return [
            'Hiển thị trên sổ', 'Hình thức bán hàng', 'Phương thức thanh toán', 'Kiêm phiếu xuất kho',
            'XK vào khu phi thuế quan và các TH được coi như XK', 'Lập kèm hóa đơn', 'Đã lập hóa đơn',
            'Ngày hạch toán (*)', 'Ngày chứng từ (*)', 'Số chứng từ (*)', 'Số phiếu xuất', 'Lý do xuất',
            'Số hóa đơn', 'Ngày hóa đơn', 'Mã khách hàng', 'Tên khách hàng', 'Địa chỉ', 'Mã số thuế',
            'Diễn giải', 'Nộp vào TK', 'NV bán hàng', 'Mã hàng (*)', 'Tên hàng', 'Hàng khuyến mại',
            'TK Tiền/Chi phí/Nợ (*)', 'TK Doanh thu/Có (*)', 'ĐVT', 'Số lượng', 'Đơn giá sau thuế',
            'Đơn giá', 'Thành tiền', 'Tỷ lệ CK (%)', 'Tiền chiết khấu', 'TK chiết khấu', 'Giá tính thuế XK',
            '% thuế XK', 'Tiền thuế XK', 'TK thuế XK', '% thuế GTGT', 'Tỷ lệ tính thuế (Thuế suất KHAC)',
            'Tiền thuế GTGT', 'TK thuế GTGT', 'HH không TH trên tờ khai thuế GTGT', 'Kho', 'TK giá vốn',
            'TK Kho', 'Đơn giá vốn', 'Tiền vốn', 'Hàng hóa giữ hộ/bán hộ',
        ];
    }

    public static function headersMuaHang(): array
    {
        return [
            'Hiển thị trên sổ', 'Hình thức mua hàng', 'Phương thức thanh toán', 'Kiêm phiếu nhập kho',
            'NK từ khu phi thuế quan và các TH được coi như NK', 'Lập kèm hóa đơn', 'Đã lập hóa đơn',
            'Ngày hạch toán (*)', 'Ngày chứng từ (*)', 'Số chứng từ (*)', 'Số phiếu nhập', 'Lý do nhập',
            'Số hóa đơn', 'Ngày hóa đơn', 'Mã nhà cung cấp', 'Tên nhà cung cấp', 'Địa chỉ', 'Mã số thuế',
            'Diễn giải', 'Rút từ TK', 'NV mua hàng', 'Mã hàng (*)', 'Tên hàng', 'Hàng khuyến mại',
            'TK Tiền/Chi phí/Nợ (*)', 'TK Doanh thu/Có (*)', 'ĐVT', 'Số lượng', 'Đơn giá sau thuế',
            'Đơn giá', 'Thành tiền', 'Tỷ lệ CK (%)', 'Tiền chiết khấu', 'TK chiết khấu', 'Giá tính thuế XK',
            '% thuế XK', 'Tiền thuế XK', 'TK thuế XK', '% thuế GTGT', 'Tỷ lệ tính thuế (Thuế suất KHAC)',
            'Tiền thuế GTGT', 'TK thuế GTGT', 'HH không TH trên tờ khai thuế GTGT', 'Kho', 'TK giá vốn',
            'TK Kho', 'Đơn giá vốn', 'Tiền vốn', 'Hàng hóa giữ hộ/mua hộ',
        ];
    }

    public static function formatBool(mixed $val, string $trueStr = 'Có', string $falseStr = 'Không'): string
    {
        if (is_null($val)) {
            return $falseStr;
        }
        if (is_string($val) && strlen($val) === 1) {
            return ord($val) ? $trueStr : $falseStr;
        }

        return (int) $val ? $trueStr : $falseStr;
    }

    public static function filename(int $batchId): string
    {
        return 'MISA_Export_Batch' . $batchId . '_' . date('YmdHis') . '.xlsx';
    }

    public function exportToString(array $rows): string
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setCreator('MISA Import Tool')->setTitle('Export MISA');
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Chứng từ bán hàng');
        $sheet->fromArray([self::headers()], null, 'A1');

        $rowIdx = 2;
        foreach ($rows as $row) {
            $this->writeRow($sheet, $rowIdx, $row);
            $rowIdx++;
        }

        ob_start();
        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);
        $writer->save('php://output');

        return (string) ob_get_clean();
    }

    private function writeRow(Worksheet $sheet, int $rowIdx, array $row): void
    {
        $sheet->setCellValue("A$rowIdx", self::formatBool($row['hien_thi_tren_so']));
        $sheet->setCellValue("B$rowIdx", 'Bán hàng trong nước');
        $sheet->setCellValue("C$rowIdx", $row['phuong_thuc_thanh_toan']);
        $sheet->setCellValue("D$rowIdx", self::formatBool($row['kiem_phieu_xuat_kho']));
        $sheet->setCellValue("E$rowIdx", self::formatBool($row['xk_vao_khu_phi_thue_quan']));
        $sheet->setCellValue("F$rowIdx", self::formatBool($row['lap_kem_hoa_don']));
        $sheet->setCellValue("G$rowIdx", self::formatBool($row['da_lap_hoa_don']));
        $this->setExcelDate($sheet, "H$rowIdx", $row['ngay_hach_toan']);
        $this->setExcelDate($sheet, "I$rowIdx", $row['ngay_chung_tu']);
        $sheet->setCellValue("J$rowIdx", $row['so_chung_tu']);
        $sheet->setCellValue("K$rowIdx", $row['so_phieu_xuat']);
        $sheet->setCellValue("L$rowIdx", $row['ly_do_xuat']);
        $sheet->setCellValue("M$rowIdx", $row['so_hoa_don']);
        $this->setExcelDate($sheet, "N$rowIdx", $row['ngay_hoa_don']);
        $sheet->setCellValue("O$rowIdx", $row['ma_khach_hang']);
        $sheet->setCellValue("P$rowIdx", $row['ten_khach_hang']);
        $sheet->setCellValue("Q$rowIdx", $row['dia_chi']);
        $sheet->setCellValue("R$rowIdx", $row['ma_so_thue']);
        $sheet->setCellValue("S$rowIdx", $row['dien_giai']);
        $sheet->setCellValue("T$rowIdx", $row['nop_vao_tk']);
        $sheet->setCellValue("U$rowIdx", $row['nv_ban_hang']);
        $sheet->setCellValue("V$rowIdx", $row['ma_hang']);
        $sheet->setCellValue("W$rowIdx", $row['ten_hang']);
        $sheet->setCellValue("X$rowIdx", self::formatBool($row['hang_khuyen_mai']));
        $sheet->setCellValue("Y$rowIdx", $row['tk_tien_chi_phi_no']);
        $sheet->setCellValue("Z$rowIdx", $row['tk_doanh_thu_co']);
        $sheet->setCellValue("AA$rowIdx", $row['dvt']);
        $sheet->setCellValue("AB$rowIdx", $row['so_luong']);
        $sheet->setCellValue("AC$rowIdx", $row['don_gia_sau_thue']);
        $sheet->setCellValue("AD$rowIdx", $row['don_gia']);
        $sheet->setCellValue("AE$rowIdx", $row['thanh_tien']);
        $sheet->setCellValue("AF$rowIdx", $row['ty_le_ck']);
        $sheet->setCellValue("AG$rowIdx", $row['tien_chiet_khau']);
        $sheet->setCellValue("AH$rowIdx", $row['tk_chiet_khau']);
        $sheet->setCellValue("AI$rowIdx", $row['gia_tinh_thue_xk']);
        $sheet->setCellValue("AJ$rowIdx", $row['pct_thue_xk']);
        $sheet->setCellValue("AK$rowIdx", $row['tien_thue_xk']);
        $sheet->setCellValue("AL$rowIdx", $row['tk_thue_xk']);
        $sheet->setCellValue("AM$rowIdx", $row['pct_thue_gtgt']);
        $sheet->setCellValue("AN$rowIdx", $row['ty_le_tinh_thue_khac']);
        $sheet->setCellValue("AO$rowIdx", $row['tien_thue_gtgt']);
        $sheet->setCellValue("AP$rowIdx", $row['tk_thue_gtgt']);
        $sheet->setCellValue("AQ$rowIdx", self::formatBool($row['hh_khong_th_tren_to_khai_gtgt']));
        $sheet->setCellValue("AR$rowIdx", $row['kho']);
        $sheet->setCellValue("AS$rowIdx", $row['tk_gia_von']);
        $sheet->setCellValue("AT$rowIdx", $row['tk_kho']);
        $sheet->setCellValue("AU$rowIdx", $row['don_gia_von']);
        $sheet->setCellValue("AV$rowIdx", $row['tien_von']);
        $sheet->setCellValue("AW$rowIdx", self::formatBool($row['hang_hoa_giu_ho_ban_ho']));

        foreach (['AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AI', 'AJ', 'AK', 'AM', 'AN', 'AO', 'AU', 'AV'] as $col) {
            $sheet->getStyle("$col$rowIdx")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
        }
    }

    private function setExcelDate(Worksheet $sheet, string $cell, mixed $dateValue): void
    {
        if (empty($dateValue)) {
            return;
        }
        try {
            $dt = new DateTime((string) $dateValue);
            $sheet->setCellValue($cell, Date::PHPToExcel($dt));
            $sheet->getStyle($cell)->getNumberFormat()->setFormatCode('m/d/yyyy');
        } catch (Exception $e) {
            $sheet->setCellValue($cell, $dateValue);
        }
    }

    public function exportMuaHangToString(array $rowsQuaKho, array $rowsKhongQuaKho): string
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setCreator('MISA Import Tool')->setTitle('Export MISA Mua Hàng');

        // Sheet 1: chungtu_muahang_quakho
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('chungtu_muahang_quakho');
        $sheet1->fromArray([self::headersMuaHang()], null, 'A1');
        $rowIdx = 2;
        foreach ($rowsQuaKho as $row) {
            $this->writeRowMuaHang($sheet1, $rowIdx, $row, 'quakho');
            $rowIdx++;
        }

        // Sheet 2: chungtu_muahang_khongquakho
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('chungtu_muahang_khongquakho');
        $sheet2->fromArray([self::headersMuaHang()], null, 'A1');
        $rowIdx = 2;
        foreach ($rowsKhongQuaKho as $row) {
            $this->writeRowMuaHang($sheet2, $rowIdx, $row, 'khongquakho');
            $rowIdx++;
        }

        // Quay lại sheet đầu tiên
        $spreadsheet->setActiveSheetIndex(0);

        ob_start();
        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);
        $writer->save('php://output');

        return (string) ob_get_clean();
    }

    private function writeRowMuaHang(Worksheet $sheet, int $rowIdx, array $row, string $loai): void
    {
        $sheet->setCellValue("A$rowIdx", self::formatBool($row['hien_thi_tren_so']));
        $sheet->setCellValue("B$rowIdx", 'Mua hàng trong nước');
        $sheet->setCellValue("C$rowIdx", $row['phuong_thuc_thanh_toan']);
        $sheet->setCellValue("D$rowIdx", self::formatBool($row['kiem_phieu_nhap_kho']));
        $sheet->setCellValue("E$rowIdx", self::formatBool($row['nk_tu_khu_phi_thue_quan']));
        $sheet->setCellValue("F$rowIdx", self::formatBool($row['lap_kem_hoa_don']));
        $sheet->setCellValue("G$rowIdx", self::formatBool($row['da_lap_hoa_don']));
        $this->setExcelDate($sheet, "H$rowIdx", $row['ngay_hach_toan']);
        $this->setExcelDate($sheet, "I$rowIdx", $row['ngay_chung_tu']);
        $sheet->setCellValue("J$rowIdx", $row['so_chung_tu']);
        $sheet->setCellValue("K$rowIdx", $row['so_phieu_nhap']);
        $sheet->setCellValue("L$rowIdx", $row['ly_do_nhap']);
        $sheet->setCellValue("M$rowIdx", $row['so_hoa_don']);
        $this->setExcelDate($sheet, "N$rowIdx", $row['ngay_hoa_don']);
        $sheet->setCellValue("O$rowIdx", $row['ma_nha_cung_cap']);
        $sheet->setCellValue("P$rowIdx", $row['ten_nha_cung_cap']);
        $sheet->setCellValue("Q$rowIdx", $row['dia_chi']);
        $sheet->setCellValue("R$rowIdx", $row['ma_so_thue']);
        $sheet->setCellValue("S$rowIdx", $row['dien_giai']);
        $sheet->setCellValue("T$rowIdx", $row['rut_tu_tk']);
        $sheet->setCellValue("U$rowIdx", $row['nv_mua_hang']);
        $sheet->setCellValue("V$rowIdx", $row['ma_hang']);
        $sheet->setCellValue("W$rowIdx", $row['ten_hang']);
        $sheet->setCellValue("X$rowIdx", self::formatBool($row['hang_khuyen_mai']));
        $sheet->setCellValue("Y$rowIdx", $row['tk_tien_chi_phi_no']);
        $sheet->setCellValue("Z$rowIdx", $row['tk_doanh_thu_co']);
        $sheet->setCellValue("AA$rowIdx", $row['dvt']);
        $sheet->setCellValue("AB$rowIdx", $row['so_luong']);
        $sheet->setCellValue("AC$rowIdx", $row['don_gia_sau_thue']);
        $sheet->setCellValue("AD$rowIdx", $row['don_gia']);
        $sheet->setCellValue("AE$rowIdx", $row['thanh_tien']);
        $sheet->setCellValue("AF$rowIdx", $row['ty_le_ck']);
        $sheet->setCellValue("AG$rowIdx", $row['tien_chiet_khau']);
        $sheet->setCellValue("AH$rowIdx", $row['tk_chiet_khau']);
        $sheet->setCellValue("AI$rowIdx", $row['gia_tinh_thue_xk']);
        $sheet->setCellValue("AJ$rowIdx", $row['pct_thue_xk']);
        $sheet->setCellValue("AK$rowIdx", $row['tien_thue_xk']);
        $sheet->setCellValue("AL$rowIdx", $row['tk_thue_xk']);
        $sheet->setCellValue("AM$rowIdx", $row['pct_thue_gtgt']);
        $sheet->setCellValue("AN$rowIdx", $row['ty_le_tinh_thue_khac']);
        $sheet->setCellValue("AO$rowIdx", $row['tien_thue_gtgt']);
        $sheet->setCellValue("AP$rowIdx", $row['tk_thue_gtgt']);
        $sheet->setCellValue("AQ$rowIdx", self::formatBool($row['hh_khong_th_tren_to_khai_gtgt']));
        $sheet->setCellValue("AR$rowIdx", $row['kho']);
        $sheet->setCellValue("AS$rowIdx", $row['tk_gia_von']);
        $sheet->setCellValue("AT$rowIdx", $row['tk_kho']);
        $sheet->setCellValue("AU$rowIdx", $row['don_gia_von']);
        $sheet->setCellValue("AV$rowIdx", $row['tien_von']);
        $sheet->setCellValue("AW$rowIdx", self::formatBool($row['hang_hoa_giu_ho_mua_ho']));

        foreach (['AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AI', 'AJ', 'AK', 'AM', 'AN', 'AO', 'AU', 'AV'] as $col) {
            $sheet->getStyle("$col$rowIdx")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
        }
    }
}
