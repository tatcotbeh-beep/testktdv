ALTER TABLE import_batch
  ADD COLUMN exported_at TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời điểm xuất file Excel chứng từ bán hàng' AFTER trang_thai;
