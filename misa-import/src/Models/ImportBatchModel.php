<?php

namespace MisaImport\Models;

class ImportBatchModel extends BaseModel
{
    public function findRecent(int $limit = 10): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM import_batch ORDER BY id DESC LIMIT ?');
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM import_batch WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function create(string $fileName, int $rowCount, string $loai = 'ban_hang'): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO import_batch (ten_file, thang, nam, so_dong_import, loai, trang_thai) VALUES (?, ?, ?, ?, ?, 'dang_xu_ly')"
        );
        $stmt->execute([$fileName, date('m'), date('Y'), $rowCount, $loai]);

        return (int) $this->pdo->lastInsertId();
    }

    public function markProcessing(int $id): void
    {
        $stmt = $this->pdo->prepare("UPDATE import_batch SET trang_thai = 'dang_xu_ly', exported_at = NULL WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function markError(int $id, string $message): void
    {
        $stmt = $this->pdo->prepare("UPDATE import_batch SET trang_thai = 'loi', ghi_chu = ? WHERE id = ?");
        $stmt->execute([$message, $id]);
    }

    public function markExported(int $id): void
    {
        $stmt = $this->pdo->prepare("UPDATE import_batch SET trang_thai = 'thanh_cong', exported_at = NOW() WHERE id = ?");
        $stmt->execute([$id]);
    }
}
