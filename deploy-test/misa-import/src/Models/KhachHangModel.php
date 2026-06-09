<?php

namespace MisaImport\Models;

class KhachHangModel extends BaseModel
{
    public function countAll(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM khach_hang')->fetchColumn();
    }

    public function all(string $search = ''): array
    {
        if ($search !== '') {
            $stmt = $this->pdo->prepare(
                'SELECT * FROM khach_hang WHERE ma_kh LIKE ? OR ten_kh LIKE ? OR ma_so_thue LIKE ? ORDER BY ma_kh ASC'
            );
            $stmt->execute(["%{$search}%", "%{$search}%", "%{$search}%"]);
        } else {
            $stmt = $this->pdo->query('SELECT * FROM khach_hang ORDER BY ma_kh ASC');
        }

        return $stmt->fetchAll();
    }

    public function findByCode(string $maKh): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM khach_hang WHERE ma_kh = ?');
        $stmt->execute([$maKh]);

        return $stmt->fetch() ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO khach_hang (ma_kh, ten_kh, dia_chi, ma_so_thue, loai) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute($data);
    }

    public function update(string $oldMaKh, array $data): void
    {
        $stmt = $this->pdo->prepare('UPDATE khach_hang SET ma_kh = ?, ten_kh = ?, dia_chi = ?, ma_so_thue = ?, loai = ? WHERE ma_kh = ?');
        $data[] = $oldMaKh;
        $stmt->execute($data);
    }

    public function delete(string $maKh): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM khach_hang WHERE ma_kh = ?');
        $stmt->execute([$maKh]);
    }

    public function upsertFromImport(string $maKh, string $tenKh, string $mst): void
    {
        $stmt = $this->pdo->prepare('INSERT IGNORE INTO khach_hang (ma_kh, ten_kh, ma_so_thue) VALUES (?, ?, ?)');
        $stmt->execute([$maKh, $tenKh, $mst]);
    }
}
