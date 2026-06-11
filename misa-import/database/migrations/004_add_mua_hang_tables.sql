-- Migration 004: Thêm tables cho chức năng mua hàng
-- Tạo bảng danh mục nhà cung cấp
CREATE TABLE IF NOT EXISTS danh_muc_nha_cung_cap (
  ma_ncc VARCHAR(50) PRIMARY KEY,
  ten_ncc VARCHAR(255) NOT NULL,
  dia_chi TEXT,
  ma_so_thue VARCHAR(20),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tạo bảng hóa đơn mua hàng (tách biệt với bán hàng)
CREATE TABLE IF NOT EXISTS hoa_don_mua_hang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  import_batch_id INT,
  so_hd VARCHAR(50),
  ngay_hd DATE,
  ma_ncc VARCHAR(50),
  ten_ncc VARCHAR(255),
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
  loai ENUM('quakho','khongquakho') DEFAULT 'quakho',
  FOREIGN KEY (import_batch_id) REFERENCES import_batch(id),
  FOREIGN KEY (ma_ncc) REFERENCES danh_muc_nha_cung_cap(ma_ncc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tạo bảng chứng từ mua hàng (tương tự chung_tu_ban_hang)
CREATE TABLE IF NOT EXISTS chung_tu_mua_hang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  import_batch_id INT NULL,
  hien_thi_tren_so BIT NULL,
  hinh_thuc_mua_hang TINYINT NULL,
  phuong_thuc_thanh_toan TINYINT NULL,
  kiem_phieu_nhap_kho TINYINT NULL,
  nk_tu_khu_phi_thue_quan BIT NULL,
  lap_kem_hoa_don TINYINT NULL,
  da_lap_hoa_don TINYINT NULL,
  ngay_hach_toan DATE NULL,
  ngay_chung_tu DATE NULL,
  so_chung_tu INT NULL,
  so_phieu_nhap INT NULL,
  ly_do_nhap VARCHAR(500) NULL,
  so_hoa_don DECIMAL(18,2) NULL,
  ngay_hoa_don DATE NULL,
  ma_nha_cung_cap VARCHAR(50) NULL,
  ten_nha_cung_cap VARCHAR(255) NULL,
  dia_chi VARCHAR(500) NULL,
  ma_so_thue VARCHAR(50) NULL,
  dien_giai VARCHAR(500) NULL,
  rut_tu_tk VARCHAR(50) NULL,
  nv_mua_hang VARCHAR(100) NULL,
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
  hang_hoa_giu_ho_mua_ho BIT NULL,
  loai ENUM('quakho','khongquakho') DEFAULT 'quakho',
  FOREIGN KEY (import_batch_id) REFERENCES import_batch(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Thêm index cho hiệu năng
CREATE INDEX idx_hoa_don_mua_hang_batch ON hoa_don_mua_hang(import_batch_id);
CREATE INDEX idx_hoa_don_mua_hang_ncc ON hoa_don_mua_hang(ma_ncc);
CREATE INDEX idx_chung_tu_mua_hang_batch ON chung_tu_mua_hang(import_batch_id);
CREATE INDEX idx_chung_tu_mua_hang_loai ON chung_tu_mua_hang(loai);