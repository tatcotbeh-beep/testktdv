# MISA Import Tool

Công cụ web chuyển đổi dữ liệu hóa đơn **Vsign** sang file Excel **chứng từ bán hàng MISA** (49 cột chuẩn).

## Yêu cầu

- PHP >= 8.0 (ext: `pdo_mysql`, `mbstring`, `json`, `gd`, `zip`, `xml`)
- MySQL / MariaDB
- [Composer](https://getcomposer.org/)
- XAMPP hoặc Apache + PHP

## Cài đặt nhanh (XAMPP)

### 1. Clone / copy project

Đặt thư mục vào `C:\xampp\htdocs\testktdv` (hoặc tương đương).

### 2. Cài dependencies

```bash
cd misa-import
composer install
```

### 3. Tạo database

**Cài mới** (khuyến nghị):

```bash
mysql -u root -p < database/schema.sql
```

**Nâng cấp từ DB cũ** (đã có bảng từ phiên bản trước):

```bash
php database/migrate.php
```

Migration tự chạy khi truy cập ứng dụng lần đầu sau khi cập nhật code.

### 4. Cấu hình

Sửa kết nối DB trong `misa-import/config/db.php` nếu cần:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'testktdv');
```

Đổi mật khẩu đăng nhập trong `misa-import/config/auth.php` (mặc định `admin` / `admin123`).

### 5. Truy cập

Mở trình duyệt:

```
http://localhost/testktdv/misa-import/
```

## Quy trình sử dụng

1. **Upload** file Excel gồm sheet `Vsign`, `Mabanhang`, `MaMISA`
2. **Ánh xạ** tên hàng Vsign → mã MISA (tự động hoặc thủ công)
3. **Kiểm tra** logic TK 131/1111 (ngưỡng 20 triệu VND/hóa đơn)
4. **Xuất** file Excel chứng từ bán hàng MISA

## Cấu trúc dự án

```
testktdv/
├── README.md
├── misa-import/
│   ├── composer.json
│   ├── config/           # DB, auth, bootstrap
│   ├── database/
│   │   ├── schema.sql    # Schema đầy đủ (nguồn duy nhất)
│   │   ├── migrate.php   # CLI chạy migration
│   │   └── migrations/   # Migration tăng dần
│   ├── src/
│   │   ├── Database/
│   │   │   └── Migrator.php
│   │   └── Service/
│   │       ├── ChungTuTransformer.php
│   │       └── ExcelExporter.php
│   ├── upload/           # Import Excel
│   ├── hoadon/           # Quản lý & review
│   ├── export/           # Xuất MISA
│   └── mapping/          # Ánh xạ hàng hóa
```

## Database

| File | Mục đích |
|------|----------|
| `database/schema.sql` | Schema đầy đủ cho cài mới |
| `database/migrations/*.sql` | Nâng cấp DB đã tồn tại |
| `database/migrate.php` | Chạy migration thủ công |

Bảng chính: `import_batch`, `hoa_don`, `danh_muc_hang`, `anh_xa_hang`, `khach_hang`, `chung_tu_ban_hang`.

## Trạng thái lô import (`import_batch`)

| Trạng thái | Ý nghĩa |
|------------|---------|
| `dang_xu_ly` | Đã import, chưa xuất Excel |
| `thanh_cong` | Đã xuất Excel ít nhất một lần |
| `loi` | Import hoặc xuất bị lỗi |

## Phát triển

```bash
cd misa-import
composer dump-autoload
php database/migrate.php
```

## Bảo mật

- Đổi mật khẩu mặc định trước khi triển khai
- Chỉ dùng trong mạng nội bộ hoặc bảo vệ bằng HTTPS + firewall
- Có thể ghi đè credential qua biến môi trường `MISA_AUTH_USER`, `MISA_AUTH_PASS`
