<?php

namespace MisaImport\Models;

class DanhMucNhaCungCapModel extends BaseModel
{
    protected string $table = 'danh_muc_nha_cung_cap';

    public function upsertFromImport(string $maNcc, string $tenNcc, string $maSoThue): void
    {
        $sql = 'INSERT INTO ' . $this->table . ' (ma_ncc, ten_ncc, ma_so_thue) 
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE 
                ten_ncc = VALUES(ten_ncc), 
                ma_so_thue = VALUES(ma_so_thue)';
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$maNcc, $tenNcc, $maSoThue]);
    }

    public function getByCode(string $maNcc): ?array
    {
        $sql = 'SELECT * FROM ' . $this->table . ' WHERE ma_ncc = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$maNcc]);
        
        return $stmt->fetch() ?: null;
    }

    public function getAll(): array
    {
        $sql = 'SELECT * FROM ' . $this->table . ' ORDER BY ten_ncc ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
}