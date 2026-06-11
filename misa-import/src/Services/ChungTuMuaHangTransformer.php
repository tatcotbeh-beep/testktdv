<?php

namespace MisaImport\Services;

use PDO;
use RuntimeException;

class ChungTuMuaHangTransformer
{
    private const CONG_NO_THRESHOLD = 20000000;

    public function __construct(private PDO $pdo)
    {
    }

    public function fetchMappedInvoices(int $batchId, string $loai = 'quakho'): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT hd.*, ax.ma_misa, dm.ten_hang AS ten_hang_misa, dm.tk_kho, 
                    dm.tk_doanh_thu, dm.tk_chi_phi, dm.don_gia_von, dm.tk_chiet_khau,
                    ncc.dia_chi AS dia_chi_ncc
             FROM hoa_don_mua_hang hd
             JOIN anh_xa_hang ax ON hd.ten_hang = ax.ten_hang_vsign
             JOIN danh_muc_hang dm ON ax.ma_misa = dm.ma_misa
             LEFT JOIN danh_muc_nha_cung_cap ncc ON hd.ma_ncc = ncc.ma_ncc
             WHERE (hd.trang_thai = \'da_anh_xa\' OR hd.trang_thai = \'da_xuat\')
               AND hd.import_batch_id = ?
               AND hd.loai = ?
             ORDER BY hd.so_hd ASC, hd.id ASC'
        );
        $stmt->execute([$batchId, $loai]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buildInvoiceTotals(array $invoices): array
    {
        $totals = [];
        foreach ($invoices as $row) {
            $soHd = $row['so_hd'];
            $totals[$soHd] = ($totals[$soHd] ?? 0) + ($row['thanh_tien'] + $row['tien_thue_gtgt'] - $row['tien_ck']);
        }

        return $totals;
    }

    public function transformInvoiceRow(array $inv, int $batchId, array $invoiceTotals, string $loai = 'quakho'): array
    {
        $soHd = $inv['so_hd'];
        $isOver20M = ($invoiceTotals[$soHd] ?? 0) >= self::CONG_NO_THRESHOLD;
        
        // Tài khoản khác nhau tùy loại mua hàng
        if ($loai === 'quakho') {
            $tkNo = '1561'; // Hàng tồn kho
            $tkCo = $isOver20M ? '331' : '1111'; // Phải trả NCC hoặc tiền mặt
        } else {
            $tkNo = '642'; // Chi phí dịch vụ
            $tkCo = $isOver20M ? '331' : '1111'; // Phải trả NCC hoặc tiền mặt
        }

        $donGia = (float) $inv['don_gia'];
        $thueSuatGtgt = (float) $inv['thue_suat_gtgt'];
        $soLuong = (float) $inv['so_luong'];
        $donGiaVon = (float) ($inv['don_gia_von'] ?? 0);
        $soChungTuNumeric = (int) preg_replace('/[^0-9]/', '', (string) $soHd);

        return [
            'import_batch_id' => $batchId,
            'hien_thi_tren_so' => 1,
            'hinh_thuc_mua_hang' => 0, // Mua hàng trong nước
            'phuong_thuc_thanh_toan' => $isOver20M ? 0 : 1, // 0: trả sau, 1: tiền mặt
            'kiem_phieu_nhap_kho' => $loai === 'quakho' ? 1 : 0,
            'nk_tu_khu_phi_thue_quan' => 0,
            'lap_kem_hoa_don' => 1,
            'da_lap_hoa_don' => 1,
            'ngay_hach_toan' => $inv['ngay_hd'],
            'ngay_chung_tu' => $inv['ngay_hd'],
            'so_chung_tu' => $soChungTuNumeric ?: 0,
            'so_phieu_nhap' => $loai === 'quakho' ? ($soChungTuNumeric ?: 0) : 0,
            'ly_do_nhap' => $loai === 'quakho' ? 'Nhập kho mua hàng theo HĐ ' . $soHd : 'Mua dịch vụ theo HĐ ' . $soHd,
            'so_hoa_don' => (float) preg_replace('/[^0-9.]/', '', (string) $soHd),
            'ngay_hoa_don' => $inv['ngay_hd'],
            'ma_nha_cung_cap' => $inv['ma_ncc'],
            'ten_nha_cung_cap' => $inv['ten_ncc'],
            'dia_chi' => $inv['dia_chi_ncc'] ?? '',
            'ma_so_thue' => $inv['ma_so_thue'],
            'dien_giai' => ($loai === 'quakho' ? 'Mua hàng nhập kho theo HĐ ' : 'Mua dịch vụ theo HĐ ') . $soHd,
            'rut_tu_tk' => $isOver20M ? '' : '1111',
            'nv_mua_hang' => '',
            'ma_hang' => $inv['ma_misa'],
            'ten_hang' => $inv['ten_hang_misa'] ?? $inv['ten_hang'],
            'hang_khuyen_mai' => 0,
            'tk_tien_chi_phi_no' => (int) $tkNo,
            'tk_doanh_thu_co' => (int) $tkCo,
            'dvt' => $inv['dvt'],
            'so_luong' => $soLuong,
            'don_gia_sau_thue' => $donGia * (1 + $thueSuatGtgt / 100),
            'don_gia' => $donGia,
            'thanh_tien' => (float) $inv['thanh_tien'],
            'ty_le_ck' => (float) $inv['ty_le_ck'],
            'tien_chiet_khau' => (float) $inv['tien_ck'],
            'tk_chiet_khau' => $inv['tk_chiet_khau'] ?? '',
            'gia_tinh_thue_xk' => 0.0,
            'pct_thue_xk' => 0.0,
            'tien_thue_xk' => 0.0,
            'tk_thue_xk' => '',
            'pct_thue_gtgt' => $thueSuatGtgt,
            'ty_le_tinh_thue_khac' => 0.0,
            'tien_thue_gtgt' => (float) $inv['tien_thue_gtgt'],
            'tk_thue_gtgt' => 33311,
            'hh_khong_th_tren_to_khai_gtgt' => 0,
            'kho' => $loai === 'quakho' ? (int) ($inv['tk_kho'] ?: '1561') : 0,
            'tk_gia_von' => (int) ($inv['tk_chi_phi'] ?: '632'),
            'tk_kho' => $loai === 'quakho' ? (int) ($inv['tk_kho'] ?: '1561') : 0,
            'don_gia_von' => $donGiaVon,
            'tien_von' => $soLuong * $donGiaVon,
            'hang_hoa_giu_ho_mua_ho' => 0,
            'loai' => $loai,
        ];
    }

    public function clearStagingForBatch(int $batchId, string $loai = 'quakho'): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM chung_tu_mua_hang WHERE import_batch_id = ? AND loai = ?');
        $stmt->execute([$batchId, $loai]);
    }

    public function clearAllStaging(): void
    {
        $this->pdo->exec('TRUNCATE TABLE chung_tu_mua_hang');
    }

    public function populateStaging(int $batchId, string $loai = 'quakho'): array
    {
        $invoices = $this->fetchMappedInvoices($batchId, $loai);
        if (empty($invoices)) {
            return [];
        }

        $invoiceTotals = $this->buildInvoiceTotals($invoices);
        $this->clearStagingForBatch($batchId, $loai);

        $sql = 'INSERT INTO chung_tu_mua_hang (
            import_batch_id, hien_thi_tren_so, hinh_thuc_mua_hang, phuong_thuc_thanh_toan, kiem_phieu_nhap_kho,
            nk_tu_khu_phi_thue_quan, lap_kem_hoa_don, da_lap_hoa_don, ngay_hach_toan, ngay_chung_tu,
            so_chung_tu, so_phieu_nhap, ly_do_nhap, so_hoa_don, ngay_hoa_don,
            ma_nha_cung_cap, ten_nha_cung_cap, dia_chi, ma_so_thue, dien_giai,
            rut_tu_tk, nv_mua_hang, ma_hang, ten_hang, hang_khuyen_mai,
            tk_tien_chi_phi_no, tk_doanh_thu_co, dvt, so_luong, don_gia_sau_thue,
            don_gia, thanh_tien, ty_le_ck, tien_chiet_khau, tk_chiet_khau,
            gia_tinh_thue_xk, pct_thue_xk, tien_thue_xk, tk_thue_xk, pct_thue_gtgt,
            ty_le_tinh_thue_khac, tien_thue_gtgt, tk_thue_gtgt, hh_khong_th_tren_to_khai_gtgt, kho,
            tk_gia_von, tk_kho, don_gia_von, tien_von, hang_hoa_giu_ho_mua_ho, loai
        ) VALUES (
            ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?,
            ?
        )';

        $stmtInsert = $this->pdo->prepare($sql);
        $this->pdo->beginTransaction();

        try {
            foreach ($invoices as $inv) {
                $row = $this->transformInvoiceRow($inv, $batchId, $invoiceTotals, $loai);
                $stmtInsert->execute([
                    $row['import_batch_id'], $row['hien_thi_tren_so'], $row['hinh_thuc_mua_hang'],
                    $row['phuong_thuc_thanh_toan'], $row['kiem_phieu_nhap_kho'], $row['nk_tu_khu_phi_thue_quan'],
                    $row['lap_kem_hoa_don'], $row['da_lap_hoa_don'], $row['ngay_hach_toan'], $row['ngay_chung_tu'],
                    $row['so_chung_tu'], $row['so_phieu_nhap'], $row['ly_do_nhap'], $row['so_hoa_don'], $row['ngay_hoa_don'],
                    $row['ma_nha_cung_cap'], $row['ten_nha_cung_cap'], $row['dia_chi'], $row['ma_so_thue'], $row['dien_giai'],
                    $row['rut_tu_tk'], $row['nv_mua_hang'], $row['ma_hang'], $row['ten_hang'], $row['hang_khuyen_mai'],
                    $row['tk_tien_chi_phi_no'], $row['tk_doanh_thu_co'], $row['dvt'], $row['so_luong'], $row['don_gia_sau_thue'],
                    $row['don_gia'], $row['thanh_tien'], $row['ty_le_ck'], $row['tien_chiet_khau'], $row['tk_chiet_khau'],
                    $row['gia_tinh_thue_xk'], $row['pct_thue_xk'], $row['tien_thue_xk'], $row['tk_thue_xk'], $row['pct_thue_gtgt'],
                    $row['ty_le_tinh_thue_khac'], $row['tien_thue_gtgt'], $row['tk_thue_gtgt'], $row['hh_khong_th_tren_to_khai_gtgt'], $row['kho'],
                    $row['tk_gia_von'], $row['tk_kho'], $row['don_gia_von'], $row['tien_von'], $row['hang_hoa_giu_ho_mua_ho'], $row['loai'],
                ]);
            }
            if ($this->pdo->inTransaction()) {
                $this->pdo->commit();
            }
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw new RuntimeException($e->getMessage(), 0, $e);
        }

        return $this->getStagingRows($batchId, $loai);
    }

    public function getStagingRows(int $batchId, string $loai = 'quakho'): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM chung_tu_mua_hang WHERE import_batch_id = ? AND loai = ? ORDER BY so_hoa_don ASC, id ASC');
        $stmt->execute([$batchId, $loai]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStagingRowsBothTypes(int $batchId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM chung_tu_mua_hang WHERE import_batch_id = ? ORDER BY loai ASC, so_hoa_don ASC, id ASC');
        $stmt->execute([$batchId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buildDisplayTotals(array $rows): array
    {
        $totals = [];
        foreach ($rows as $row) {
            $soHd = (string) (float) $row['so_hoa_don'];
            $totals[$soHd] = ($totals[$soHd] ?? 0) + ($row['thanh_tien'] + $row['tien_thue_gtgt'] - $row['tien_chiet_khau']);
        }

        return $totals;
    }
}