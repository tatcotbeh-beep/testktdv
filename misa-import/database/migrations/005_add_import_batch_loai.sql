-- Migration 005: Thêm cột loai vào bảng import_batch
ALTER TABLE import_batch ADD COLUMN loai ENUM('ban_hang','mua_hang') DEFAULT 'ban_hang' AFTER so_dong_import;

-- Cập nhật index cho loai
CREATE INDEX idx_import_batch_loai ON import_batch(loai);