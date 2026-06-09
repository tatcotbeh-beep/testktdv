<?php

namespace MisaImport\Models;

class AnhXaModel extends BaseModel
{
    public function countAll(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM anh_xa_hang')->fetchColumn();
    }

    public function allWithMisaName(string $search = ''): array
    {
        if ($search !== '') {
            $stmt = $this->pdo->prepare(
                'SELECT a.*, h.ten_hang AS ten_hang_misa FROM anh_xa_hang a
                 LEFT JOIN danh_muc_hang h ON a.ma_misa = h.ma_misa
                 WHERE a.ten_hang_vsign LIKE ? OR a.ma_misa LIKE ?
                 ORDER BY a.id DESC'
            );
            $stmt->execute(["%{$search}%", "%{$search}%"]);
        } else {
            $stmt = $this->pdo->query(
                'SELECT a.*, h.ten_hang AS ten_hang_misa FROM anh_xa_hang a
                 LEFT JOIN danh_muc_hang h ON a.ma_misa = h.ma_misa
                 ORDER BY a.id DESC'
            );
        }

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM anh_xa_hang WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function create(string $tenVsign, string $maMisa, string $dvt): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO anh_xa_hang (ten_hang_vsign, ma_misa, dvt) VALUES (?, ?, ?)');
        $stmt->execute([$tenVsign, $maMisa, $dvt]);
    }

    public function update(int $id, string $tenVsign, string $maMisa, string $dvt): void
    {
        $stmt = $this->pdo->prepare('UPDATE anh_xa_hang SET ten_hang_vsign = ?, ma_misa = ?, dvt = ? WHERE id = ?');
        $stmt->execute([$tenVsign, $maMisa, $dvt, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM anh_xa_hang WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function upsertFromImport(string $tenVsign, string $maMisa, string $dvt): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO anh_xa_hang (ten_hang_vsign, ma_misa, dvt) SELECT ?, ?, ? WHERE NOT EXISTS (SELECT 1 FROM anh_xa_hang WHERE ten_hang_vsign = ?)'
        );
        $stmt->execute([$tenVsign, $maMisa, $dvt, $tenVsign]);
    }
}
