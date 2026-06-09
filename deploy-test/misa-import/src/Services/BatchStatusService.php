<?php

namespace MisaImport\Services;

use MisaImport\Models\ImportBatchModel;
use PDO;

class BatchStatusService
{
    public function __construct(private PDO $pdo)
    {
    }

    public function sync(?int $batchId = null): void
    {
        $sql = "UPDATE import_batch ib
                SET trang_thai = CASE
                    WHEN ib.trang_thai = 'loi' THEN 'loi'
                    WHEN ib.exported_at IS NOT NULL THEN 'thanh_cong'
                    WHEN EXISTS (
                        SELECT 1 FROM hoa_don hd
                        WHERE hd.import_batch_id = ib.id AND hd.trang_thai = 'da_xuat'
                        LIMIT 1
                    ) THEN 'thanh_cong'
                    ELSE 'dang_xu_ly'
                END
                WHERE 1=1";

        if ($batchId !== null) {
            $sql .= ' AND ib.id = ?';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$batchId]);
            return;
        }

        $this->pdo->exec($sql);
    }

    public function markExported(int $batchId): void
    {
        (new ImportBatchModel())->markExported($batchId);
    }
}
