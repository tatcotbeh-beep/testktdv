<?php

namespace MisaImport\Models;

use MisaImport\Database\Connection;
use PDO;

class HoaDonMuaHangModel extends BaseModel
{
    protected string $table = 'hoa_don_mua_hang';

    public function insertRow(array $data): int
    {
        $sql = 'INSERT INTO ' . $this->table . ' (
            import_batch_id, so_hd, ngay_hd, ma_ncc, ten_ncc, ma_so_thue,
            ma_hang_vsign, ten_hang, dvt, so_luong, don_gia, thanh_tien,
            ty_le_ck, tien_ck, thue_suat_gtgt, tien_thue_gtgt, loai
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);

        return (int) $this->pdo->lastInsertId();
    }

    public function markExportedByBatch(int $batchId): int
    {
        $sql = 'UPDATE ' . $this->table . ' SET trang_thai = ? WHERE import_batch_id = ? AND trang_thai = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['da_xuat', $batchId, 'da_anh_xa']);

        return $stmt->rowCount();
    }

    public function fetchByBatch(int $batchId): array
    {
        $sql = 'SELECT * FROM ' . $this->table . ' WHERE import_batch_id = ? ORDER BY so_hd ASC, id ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$batchId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function autoMapByBatch(int $batchId): int
    {
        // Logic ánh xạ tự động tương tự HoaDonModel
        $sql = 'UPDATE ' . $this->table . ' hd
                JOIN anh_xa_hang ax ON hd.ten_hang = ax.ten_hang_vsign
                SET hd.trang_thai = ?
                WHERE hd.import_batch_id = ? AND hd.trang_thai = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['da_anh_xa', $batchId, 'chua_xu_ly']);

        return $stmt->rowCount();
    }

    public function getMappedInvoices(int $batchId): array
    {
        $sql = 'SELECT hd.*, ax.ma_misa, dm.ten_hang AS ten_hang_misa, dm.tk_kho, 
                       dm.tk_doanh_thu, dm.tk_chi_phi, dm.don_gia_von, dm.tk_chiet_khau,
                       ncc.dia_chi AS dia_chi_ncc
                FROM ' . $this->table . ' hd
                JOIN anh_xa_hang ax ON hd.ten_hang = ax.ten_hang_vsign
                JOIN danh_muc_hang dm ON ax.ma_misa = dm.ma_misa
                LEFT JOIN danh_muc_nha_cung_cap ncc ON hd.ma_ncc = ncc.ma_ncc
                WHERE (hd.trang_thai = \'da_anh_xa\' OR hd.trang_thai = \'da_xuat\')
                  AND hd.import_batch_id = ?
                ORDER BY hd.so_hd ASC, hd.id ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$batchId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}