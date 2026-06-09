# Chung_tu_ban_hang Sheet Structure Analysis

## Excel File: Ban_hang_Import_Misa_2.0 (ok) T1.xlsx
Sheet Name: **Chung_tu_ban_hang**

---

## Complete Column Structure (Row 1 - Headers)

| Column | Header | Format Code | Data Type | Notes |
|--------|--------|-------------|-----------|-------|
| A | Hiển thị trên sổ | General | String | Display on ledger |
| B | Hình thức bán hàng | General | String | Sales method |
| C | Phương thức thanh toán | General | String | Payment method (Formula: =IF(Y2=1111,1,0)) |
| D | Kiêm phiếu xuất kho | General | String | Export voucher check |
| E | XK vào khu phi thuế quan và các TH được coi như XK | General | String | Export to tax-free zone |
| F | Lập kèm hóa đơn | General | String | Created with invoice |
| G | Đã lập hóa đơn | General | String | Invoice created |
| H | Ngày hạch toán (*) | m/d/yyyy | Date | Posting date - **Required** - Format: m/d/yyyy |
| I | Ngày chứng từ (*) | m/d/yyyy | Date | Document date - **Required** - Format: m/d/yyyy |
| J | Số chứng từ (*) | General | String | Document number - **Required** |
| K | Số phiếu xuất | General | String | Export voucher number |
| L | Lý do xuất | General | String | Export reason (Formula-based concatenation) |
| M | Số hóa đơn | General | String | Invoice number |
| N | Ngày hóa đơn | General | String | Invoice date |
| O | Mã khách hàng | General | String | Customer code |
| P | Tên khách hàng | General | String | Customer name |
| Q | Địa chỉ | General | String | Address |
| R | Mã số thuế | General | String | Tax number |
| S | Diễn giải | General | String | Description (Formula-based) |
| T | Nộp vào TK | General | String | Deposit account |
| U | NV bán hàng | General | String | Sales employee |
| V | Mã hàng (*) | General | String | Item code - **Required** (VLOOKUP formula) |
| W | Tên hàng | General | String | Item name |
| X | Hàng khuyến mại | General | String | Promotional item |
| Y | TK Tiền/Chi phí/Nợ (*) | General | Number | Account debit - **Required** (Formula: IF-based) |
| Z | TK Doanh thu/Có (*) | General | String | Account credit - **Required** |
| AA | ĐVT | General | String | Unit of measure |
| AB | Số lượng | General | Number | Quantity |
| AC | Đơn giá sau thuế | General | Number | Unit price after tax |
| AD | Đơn giá | General | Number | Unit price |
| AE | Thành tiền | General | Number | Line amount |
| AF | Tỷ lệ CK (%) | General | Number | Discount percentage |
| AG | Tiền chiết khấu | General | Number | Discount amount |
| AH | TK chiết khấu | General | String | Discount account |
| AI | Giá tính thuế XK | General | Number | Export tax calculation price |
| AJ | % thuế XK | General | Number | Export tax percentage |
| AK | Tiền thuế XK | General | Number | Export tax amount |
| AL | TK thuế XK | General | String | Export tax account |
| AM | % thuế GTGT | General | Number | VAT percentage |
| AN | Tỷ lệ tính thuế (Thuế suất KHAC) | General | Number | Tax rate (other) |
| AO | Tiền thuế GTGT | General | Number | VAT amount |
| AP | TK thuế GTGT | General | String | VAT account |
| AQ | HH không TH trên tờ khai thuế GTGT | General | String | Goods not on VAT return |
| AR | Kho | General | String | Warehouse |
| AS | TK giá vốn | General | String | Cost account |
| AT | TK Kho | General | String | Warehouse account |
| AU | Đơn giá vốn | General | Number | Unit cost price |
| AV | Tiền vốn | General | Number | Cost amount |
| AW | Hàng hóa giữ hộ/bán hộ | General | String | Consignment goods |

---

## Data Type Summary

### Text/String Fields (Type: s or General)
All header columns A-AW (except numeric ones)

### Date Fields (Type: d with m/d/yyyy format)
- H: Ngày hạch toán (Posting date)
- I: Ngày chứng từ (Document date)

### Number Fields
- AB: Số lượng (Quantity)
- AC: Đơn giá sau thuế (Unit price after tax)
- AD: Đơn giá (Unit price)
- AE: Thành tiền (Line amount)
- AF: Tỷ lệ CK (%) (Discount %)
- AG: Tiền chiết khấu (Discount amount)
- AI: Giá tính thuế XK (Export tax price)
- AJ: % thuế XK (Export tax %)
- AK: Tiền thuế XK (Export tax amount)
- AM: % thuế GTGT (VAT %)
- AN: Tỷ lệ tính thuế (Tax rate)
- AO: Tiền thuế GTGT (VAT amount)
- AU: Đơn giá vốn (Unit cost)
- AV: Tiền vốn (Cost amount)

### Formula Fields (Row 2 onward)
Many columns contain Excel formulas referencing other sheets (e.g., Vsign, Mabanhang):
- C2: =IF(Y2=1111,1,0)
- D2: =IF(AR2=0,0,1)
- H2: =IF(Vsign!F2="","",Vsign!F2)
- I2: =IF(Vsign!F2="","",Vsign!F2)
- M2: ="."&IF(Vsign!E2="","",Vsign!E2)
- N2: =IF(Vsign!F2="","",Vsign!F2)
- Y2: =IF((SUMIF(M:M,M2,AE:AE)+SUMIF(M:M,M2,AO:AO))>=5000000,131,1111)

---

## Export Requirements for generate.php

### Column Mapping from Database to Excel
The export should populate columns based on this mapping:

| Excel Column | Source from DB | PHP Variable | Notes |
|--------------|-----------------|--------------|-------|
| A | (auto-fill) | hien_thi_tren_so | Default: 'Cả hai' |
| B | (auto-fill) | hinh_thuc_ban_hang | Default: 'Bán hàng trong nước' |
| C | (formula) | phuong_thuc_thanh_toan | Formula ref or pre-calc value |
| D | (formula) | kiem_phieu_xuat_kho | Default: 'Có' |
| E | (default) | xk_khu_phi_thue_quan | Default: 'Không' |
| F | (formula) | lap_kem_hoa_don | Default: 'Có' |
| G | (formula) | da_lap_hoa_don | Default: 'Có' |
| H | hoa_don.ngay_hd | ngay_hach_toan | **Date format m/d/yyyy** |
| I | hoa_don.ngay_hd | ngay_chung_tu | **Date format m/d/yyyy** |
| J | hoa_don.so_hd | so_chung_tu | **Required** |
| K | Generated | so_phieu_xuat | Format: 'PX-' + so_hd |
| L | Generated | ly_do_xuat | Formula or pre-generated text |
| M | hoa_don.so_hd | so_hoa_don | **Required** |
| N | hoa_don.ngay_hd | ngay_hoa_don | Date or formatted string |
| O | hoa_don.ma_kh | ma_khach_hang | Customer code |
| P | hoa_don.ten_kh | ten_khach_hang | Customer name |
| Q | khach_hang.dia_chi | dia_chi | Address |
| R | hoa_don.ma_so_thue | ma_so_thue | Tax ID |
| S | Generated | dien_giai | Formula or pre-generated text |
| T | (conditional) | nop_vao_tk | Based on 20M logic (empty or '1111') |
| U | (empty) | nv_ban_hang | Sales employee (empty by default) |
| V | danh_muc_hang.ma_misa | ma_hang | **Required** - MISA code |
| W | danh_muc_hang.ten_hang | ten_hang | Item name |
| X | (default) | hang_khuyen_mai | Default: 'Không' |
| Y | Calculated | tk_no | **Required** - Account debit (131 or 1111 based on amount) |
| Z | danh_muc_hang.tk_doanh_thu | tk_co | **Required** - Account credit (default: '5111') |
| AA | hoa_don.dvt | dvt | Unit of measure |
| AB | hoa_don.so_luong | so_luong | **Number type** |
| AC | Calculated | don_gia_sau_thue | Formula: don_gia * (1 + thue_suat_gtgt/100) |
| AD | hoa_don.don_gia | don_gia | **Number type** |
| AE | hoa_don.thanh_tien | thanh_tien | **Number type** |
| AF | hoa_don.ty_le_ck | ty_le_ck | **Number type** (percentage) |
| AG | hoa_don.tien_ck | tien_chiet_khau | **Number type** |
| AH | danh_muc_hang.tk_chiet_khau | tk_chiet_khau | Account code or empty |
| AI | (default 0) | gia_tinh_thue_xk | **Number type** - Default: 0 |
| AJ | (default 0) | thue_suat_xk | **Number type** - Default: 0 |
| AK | (default 0) | tien_thue_xk | **Number type** - Default: 0 |
| AL | (empty) | tk_thue_xk | Empty by default |
| AM | hoa_don.thue_suat_gtgt | thue_suat_gtgt | **Number type** (VAT %) |
| AN | (default 0) | ty_le_tinh_thue_khac | **Number type** - Default: 0 |
| AO | hoa_don.tien_thue_gtgt | tien_thue_gtgt | **Number type** |
| AP | (default) | tk_thue_gtgt | Default: '33311' |
| AQ | (default) | hh_khong_th_tren_to_khai | Default: 'Không' |
| AR | danh_muc_hang.tk_kho | kho | Warehouse (default: '1561') |
| AS | danh_muc_hang.tk_chi_phi | tk_gia_von | Default: '632' |
| AT | danh_muc_hang.tk_kho | tk_kho | Default: '1561' |
| AU | danh_muc_hang.don_gia_von | don_gia_von | **Number type** - Cost price |
| AV | Calculated | tien_von | Formula: so_luong * don_gia_von |
| AW | (default) | hang_hoa_giu_ho | Default: 'Không' |

---

## Key Formatting Rules for Excel Export

1. **Date Format**: Columns H, I should be formatted as `m/d/yyyy` (MMM/DD/YYYY)
2. **Number Format**: All numeric columns (AB, AC, AD, AE, AF, AG, AI, AJ, AK, AM, AN, AO, AU, AV) should be formatted as numbers (not strings)
3. **Text Format**: All string columns should be text type
4. **Empty Cells**: Leave empty if no data (don't write 0 or empty string unless needed)
5. **Required Fields**: Marked with (*) in headers - H, I, J, V, Y, Z
6. **Formula References**: Some columns contain formulas in source data; when exporting from DB, calculate values and write as numbers (not formulas)

---

## Current Export Status (from generate.php)

The project already exports to DB table `chung_tu_ban_hang_misa` with 50 columns.
When exporting to Excel, ensure:
- All 50 fields map correctly to columns A-AW
- Date fields are formatted with date number format code
- Number columns are not text
- Header row (Row 1) is preserved with Vietnamese labels