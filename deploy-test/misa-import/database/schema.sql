-- MISA Import Tool — Schema đầy đủ (nguồn duy nhất)
-- Cài mới: mysql -u root < database/schema.sql

-- CREATE DATABASE IF NOT EXISTS testktdv CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE testktdv;

CREATE TABLE IF NOT EXISTS danh_muc_hang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ma_misa VARCHAR(50) UNIQUE NOT NULL,
  ten_hang VARCHAR(255),
  tinh_chat VARCHAR(50) DEFAULT 'Vật tư hàng hóa',
  nhom_vt VARCHAR(20),
  tk_kho VARCHAR(10) DEFAULT '1561',
  tk_doanh_thu VARCHAR(10) DEFAULT '5111',
  tk_chi_phi VARCHAR(10) DEFAULT '632',
  tk_chiet_khau VARCHAR(10),
  thue_suat_gtgt DECIMAL(5,2) DEFAULT 10,
  don_gia_von DECIMAL(18,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS anh_xa_hang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ten_hang_vsign VARCHAR(255) NOT NULL,
  ma_misa VARCHAR(50) NOT NULL,
  dvt VARCHAR(20),
  FOREIGN KEY (ma_misa) REFERENCES danh_muc_hang(ma_misa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS import_batch (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ten_file VARCHAR(255),
  thang INT,
  nam INT,
  so_dong_import INT,
  trang_thai ENUM('dang_xu_ly','thanh_cong','loi') DEFAULT 'dang_xu_ly',
  exported_at TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời điểm xuất file Excel chứng từ bán hàng',
  ghi_chu TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hoa_don (
  id INT AUTO_INCREMENT PRIMARY KEY,
  import_batch_id INT,
  so_hd VARCHAR(50),
  ngay_hd DATE,
  ma_kh VARCHAR(50),
  ten_kh VARCHAR(255),
  ma_so_thue VARCHAR(20),
  ma_hang_vsign VARCHAR(100),
  ten_hang VARCHAR(255),
  dvt VARCHAR(20),
  so_luong DECIMAL(15,3),
  don_gia DECIMAL(18,2),
  thanh_tien DECIMAL(18,2),
  ty_le_ck DECIMAL(5,2) DEFAULT 0,
  tien_ck DECIMAL(18,2) DEFAULT 0,
  thue_suat_gtgt DECIMAL(5,2),
  tien_thue_gtgt DECIMAL(18,2),
  trang_thai ENUM('chua_xu_ly','da_anh_xa','da_xuat') DEFAULT 'chua_xu_ly',
  FOREIGN KEY (import_batch_id) REFERENCES import_batch(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS khach_hang (
  ma_kh VARCHAR(50) PRIMARY KEY,
  ten_kh VARCHAR(255),
  dia_chi TEXT,
  ma_so_thue VARCHAR(20),
  loai ENUM('to_chuc','ca_nhan') DEFAULT 'to_chuc'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS chung_tu_ban_hang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  import_batch_id INT NULL,
  hien_thi_tren_so BIT NULL,
  hinh_thuc_ban_hang TINYINT NULL,
  phuong_thuc_thanh_toan TINYINT NULL,
  kiem_phieu_xuat_kho TINYINT NULL,
  xk_vao_khu_phi_thue_quan BIT NULL,
  lap_kem_hoa_don TINYINT NULL,
  da_lap_hoa_don TINYINT NULL,
  ngay_hach_toan DATE NULL,
  ngay_chung_tu DATE NULL,
  so_chung_tu INT NULL,
  so_phieu_xuat INT NULL,
  ly_do_xuat VARCHAR(500) NULL,
  so_hoa_don DECIMAL(18,2) NULL,
  ngay_hoa_don DATE NULL,
  ma_khach_hang VARCHAR(50) NULL,
  ten_khach_hang VARCHAR(255) NULL,
  dia_chi VARCHAR(500) NULL,
  ma_so_thue VARCHAR(50) NULL,
  dien_giai VARCHAR(500) NULL,
  nop_vao_tk VARCHAR(50) NULL,
  nv_ban_hang VARCHAR(100) NULL,
  ma_hang VARCHAR(50) NULL,
  ten_hang VARCHAR(255) NULL,
  hang_khuyen_mai BIT NULL,
  tk_tien_chi_phi_no INT NULL,
  tk_doanh_thu_co INT NULL,
  dvt VARCHAR(50) NULL,
  so_luong DECIMAL(18,3) NULL,
  don_gia_sau_thue DECIMAL(18,2) NULL,
  don_gia DECIMAL(18,2) NULL,
  thanh_tien DECIMAL(18,2) NULL,
  ty_le_ck DECIMAL(5,2) NULL,
  tien_chiet_khau DECIMAL(18,2) NULL,
  tk_chiet_khau VARCHAR(50) NULL,
  gia_tinh_thue_xk DECIMAL(18,2) NULL,
  pct_thue_xk DECIMAL(5,2) NULL,
  tien_thue_xk DECIMAL(18,2) NULL,
  tk_thue_xk VARCHAR(50) NULL,
  pct_thue_gtgt DECIMAL(5,2) NULL,
  ty_le_tinh_thue_khac DECIMAL(5,2) NULL,
  tien_thue_gtgt DECIMAL(18,2) NULL,
  tk_thue_gtgt INT NULL,
  hh_khong_th_tren_to_khai_gtgt BIT NULL,
  kho INT NULL,
  tk_gia_von INT NULL,
  tk_kho INT NULL,
  don_gia_von DECIMAL(18,2) NULL,
  tien_von DECIMAL(18,2) NULL,
  hang_hoa_giu_ho_ban_ho BIT NULL,
  FOREIGN KEY (import_batch_id) REFERENCES import_batch(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS schema_migrations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  migration VARCHAR(255) NOT NULL UNIQUE,
  applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
