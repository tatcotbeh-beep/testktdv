<?php

namespace MisaImport\Models;

class DanhMucHangModel extends BaseModel
{
    public function countAll(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM danh_muc_hang')->fetchColumn();
    }

    public function all(string $search = ''): array
    {
        if ($search !== '') {
            $stmt = $this->pdo->prepare('SELECT * FROM danh_muc_hang WHERE ma_misa LIKE ? OR ten_hang LIKE ? ORDER BY id DESC');
            $stmt->execute(["%{$search}%", "%{$search}%"]);
        } else {
            $stmt = $this->pdo->query('SELECT * FROM danh_muc_hang ORDER BY id DESC');
        }

        return $stmt->fetchAll();
    }

    public function codesAndNames(): array
    {
        return $this->pdo->query('SELECT ma_misa, ten_hang FROM danh_muc_hang ORDER BY ma_misa ASC')->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM danh_muc_hang WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO danh_muc_hang (ma_misa, ten_hang, tinh_chat, nhom_vt, tk_kho, tk_doanh_thu, tk_chi_phi, tk_chiet_khau, thue_suat_gtgt)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute($data);
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE danh_muc_hang SET ma_misa = ?, ten_hang = ?, tinh_chat = ?, nhom_vt = ?, tk_kho = ?, tk_doanh_thu = ?, tk_chi_phi = ?, tk_chiet_khau = ?, thue_suat_gtgt = ? WHERE id = ?'
        );
        $data[] = $id;
        $stmt->execute($data);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM danh_muc_hang WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function importRow(array $data): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT IGNORE INTO danh_muc_hang (ma_misa, ten_hang, tinh_chat, nhom_vt, tk_kho, tk_doanh_thu, tk_chi_phi, tk_chiet_khau, thue_suat_gtgt) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute($data);
    }
}
