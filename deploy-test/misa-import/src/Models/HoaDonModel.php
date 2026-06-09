<?php

namespace MisaImport\Models;

class HoaDonModel extends BaseModel
{
    public function countAll(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM hoa_don')->fetchColumn();
    }

    public function countByStatus(): array
    {
        $counts = ['chua_xu_ly' => 0, 'da_anh_xa' => 0, 'da_xuat' => 0];
        $stmt = $this->pdo->query('SELECT trang_thai, COUNT(*) AS cnt FROM hoa_don GROUP BY trang_thai');
        while ($row = $stmt->fetch()) {
            $counts[$row['trang_thai']] = (int) $row['cnt'];
        }

        return $counts;
    }

    public function autoMapByBatch(int $batchId): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE hoa_don hd
             JOIN anh_xa_hang ax ON hd.ten_hang = ax.ten_hang_vsign
             SET hd.trang_thai = 'da_anh_xa'
             WHERE hd.trang_thai = 'chua_xu_ly' AND hd.import_batch_id = ?"
        );
        $stmt->execute([$batchId]);
    }

    public function searchByBatch(int $batchId, string $search = '', string $status = ''): array
    {
        $where = ['import_batch_id = ?'];
        $params = [$batchId];

        if ($search !== '') {
            $where[] = '(so_hd LIKE ? OR ten_hang LIKE ? OR ma_kh LIKE ?)';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        if ($status !== '') {
            $where[] = 'trang_thai = ?';
            $params[] = $status;
        }

        $sql = 'SELECT * FROM hoa_don WHERE ' . implode(' AND ', $where) . ' ORDER BY so_hd DESC, id ASC LIMIT 500';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function countByBatchGroupStatus(int $batchId): array
    {
        $counts = ['chua_xu_ly' => 0, 'da_anh_xa' => 0, 'da_xuat' => 0];
        $stmt = $this->pdo->prepare('SELECT trang_thai, COUNT(*) AS cnt FROM hoa_don WHERE import_batch_id = ? GROUP BY trang_thai');
        $stmt->execute([$batchId]);
        while ($row = $stmt->fetch()) {
            $counts[$row['trang_thai']] = (int) $row['cnt'];
        }

        return $counts;
    }

    public function markExportedByBatch(int $batchId): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE hoa_don SET trang_thai = 'da_xuat' WHERE trang_thai = 'da_anh_xa' AND import_batch_id = ?"
        );
        $stmt->execute([$batchId]);
    }

    public function insertRow(array $data): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO hoa_don (import_batch_id, so_hd, ngay_hd, ma_kh, ten_kh, ma_so_thue, ma_hang_vsign, ten_hang, dvt,
             so_luong, don_gia, thanh_tien, ty_le_ck, tien_ck, thue_suat_gtgt, tien_thue_gtgt, trang_thai)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'chua_xu_ly')"
        );
        $stmt->execute($data);
    }
}
