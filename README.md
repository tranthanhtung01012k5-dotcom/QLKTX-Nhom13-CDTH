# Quản lý Ký túc xá (QLKTX)

QLKTX là ứng dụng web hỗ trợ quản lý hoạt động của ký túc xá và cung cấp cổng tự phục vụ cho sinh viên. Ứng dụng được xây dựng bằng Laravel, giao diện dùng Blade, dữ liệu lưu trong MySQL/MariaDB.

## Mục lục

- [Chức năng](#chức-năng)
- [Công nghệ](#công-nghệ)
- [Cấu trúc dự án](#cấu-trúc-dự-án)
- [Cài đặt trên Windows](#cài-đặt-trên-windows)
- [Khởi tạo cơ sở dữ liệu](#khởi-tạo-cơ-sở-dữ-liệu)
- [Đăng nhập và phân quyền](#đăng-nhập-và-phân-quyền)
- [Chạy ứng dụng](#chạy-ứng-dụng)
- [Các lệnh thường dùng](#các-lệnh-thường-dùng)
- [Xử lý lỗi thường gặp](#xử-lý-lỗi-thường-gặp)

## Chức năng

### Cổng quản lý

- **Tài khoản:** tạo tài khoản cho hồ sơ sinh viên hoặc quản lý, khóa/mở khóa, khôi phục tài khoản đã xóa mềm và đổi thông tin đăng nhập.
- **Phân quyền:** tài khoản quản trị `TK_QL01` cấp quyền xem, thêm, sửa/duyệt và xóa theo module cho các quản lý khác.
- **Sinh viên:** tra cứu và quản lý hồ sơ, thông tin liên hệ, phòng ở và trạng thái lưu trú.
- **Cơ sở vật chất:** quản lý tòa nhà, tầng, phòng và tài sản.
- **Đăng ký lưu trú:** tạo đợt đăng ký, xem hồ sơ sinh viên gửi lên, duyệt hoặc từ chối hồ sơ.
- **Chỗ ở:** xử lý hợp đồng, yêu cầu rời ký túc xá, yêu cầu gia hạn và yêu cầu chuyển phòng.
- **Điện nước và hóa đơn:** ghi chỉ số theo phòng, lập hóa đơn, xem chứng từ và xác nhận hoặc từ chối báo cáo thanh toán.
- **Sự cố:** tiếp nhận báo cáo, theo dõi trạng thái và lịch sử xử lý; xem ảnh đính kèm khi có.
- **Kỷ luật:** quản lý vi phạm, khoản phạt và các yêu cầu thanh toán sinh viên gửi.
- **Thông báo:** tạo và gửi thông báo; theo dõi thông báo của quản lý và trạng thái đã đọc.
- **Báo cáo:** xem báo cáo và xuất dữ liệu theo các định dạng được cung cấp trong ứng dụng.

### Cổng sinh viên

- Xem trang tổng quan, hồ sơ cá nhân và thông tin phòng/hợp đồng.
- Gửi đơn đăng ký lưu trú theo đợt đang mở.
- Gửi yêu cầu rời ký túc xá, gia hạn hợp đồng hoặc chuyển phòng và theo dõi kết quả.
- Báo cáo sự cố, bổ sung hoặc cập nhật nội dung báo cáo khi trạng thái cho phép.
- Xem hóa đơn, gửi thông tin/chứng từ thanh toán và theo dõi xác nhận.
- Xem các vi phạm, gửi thông tin thanh toán tiền phạt và theo dõi trạng thái.
- Nhận thông báo, đánh dấu thông báo đã đọc và cập nhật thông tin/mật khẩu.

## Công nghệ

- PHP `^8.3`
- Laravel `^13.17`
- MySQL hoặc MariaDB
- Composer
- Node.js và npm
- Vite và Tailwind CSS cho tài nguyên giao diện

Phiên bản thư viện PHP được khai báo trong `composer.json`; phiên bản thư viện giao diện được khai báo trong `package.json`.

## Cấu trúc dự án

```text
app/
  Http/Controllers/       Bộ điều khiển cho quản lý, sinh viên và đăng nhập
  Http/Middleware/        Xác thực vai trò và quyền truy cập
  Http/Requests/          Kiểm tra dữ liệu đầu vào
  Models/                 Mô hình dữ liệu Eloquent
  Notifications/          Thông báo ứng dụng
bootstrap/                Khởi tạo ứng dụng và đăng ký middleware
 database/
  migrations/             Các thay đổi schema bổ sung
  seeders/                Seeder Laravel
resources/views/          Giao diện Blade
routes/web.php             Các tuyến web
storage/                   Log, cache và tệp tải lên
QLKTX_mysql.sql             Schema nền và dữ liệu mẫu của dự án
```

## Cài đặt trên Windows

Các lệnh dưới đây chạy trong PowerShell. Trước tiên mở terminal tại thư mục dự án:

```powershell
Set-Location 'C:\Users\Asus\Documents\GitHub\QLKTX-Nhom13-CDTH'
```

### 1. Cài thư viện PHP

```powershell
composer install
```

### 2. Tạo cấu hình môi trường

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Mở `.env` và cấu hình tên ứng dụng, địa chỉ local và kết nối cơ sở dữ liệu. Ví dụ:

```dotenv
APP_NAME="Quan ly Ky tuc xa"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=qlktx
DB_USERNAME=root
DB_PASSWORD=
```

Tên người dùng và mật khẩu database cần khớp với cấu hình MySQL trên máy của bạn. Không đưa `.env` chứa thông tin thật lên Git.

### 3. Cài tài nguyên giao diện

```powershell
npm install
npm run build
```

Khi phát triển giao diện, chạy Vite ở một terminal riêng:

```powershell
npm run dev
```

## Khởi tạo cơ sở dữ liệu

Tệp `QLKTX_mysql.sql` chứa schema nền của hệ thống và dữ liệu mẫu. Các migration trong `database/migrations` bổ sung những bảng/cột phục vụ các luồng mở rộng.

1. Khởi động MySQL/MariaDB.
2. Tạo database rỗng tên `qlktx`, dùng charset `utf8mb4` và collation `utf8mb4_unicode_ci` nếu công cụ có tùy chọn.
3. Mở phpMyAdmin, chọn database vừa tạo, vào **Import**, chọn `QLKTX_mysql.sql` trong thư mục dự án và nhập tệp.
4. Sau khi nhập schema nền thành công, quay lại terminal tại thư mục dự án và chạy:

```powershell
php artisan migrate
```

Không chạy `php artisan migrate:fresh` trên database đang có dữ liệu: lệnh này xóa các bảng được quản lý bởi migration. Không nhập SQL lặp lại vào database đang dùng.

`DatabaseSeeder` mặc định không tạo dữ liệu mẫu QLKTX. Dùng dữ liệu trong `QLKTX_mysql.sql` để khởi tạo các hồ sơ và tài khoản mẫu.

## Đăng nhập và phân quyền

Bảng `tai_khoan` lưu thông tin đăng nhập. Vai trò được lưu ở `vai_tro`:

- `1`: quản lý.
- `2`: sinh viên.

Trong dữ liệu mẫu của tệp SQL, tài khoản quản trị là `admin_ktx` với mã `TK_QL01`. Mật khẩu mẫu được ghi chú trong tệp SQL là `123456`. Chỉ dùng thông tin này ở môi trường phát triển; hãy đổi mật khẩu trước khi dùng chung hoặc triển khai.

`TK_QL01` có quyền quản lý tài khoản và cấp quyền module. Các quản lý khác bị giới hạn theo quyền được cấp. Middleware kiểm tra trạng thái tài khoản, vai trò và quyền trên các tuyến quản lý/sinh viên.

## Chạy ứng dụng

Sau khi cài thư viện, cấu hình database, nhập SQL và chạy migration:

```powershell
php artisan serve
```

Mở địa chỉ được Artisan hiển thị, thường là `http://127.0.0.1:8000`. Nhấn `Ctrl+C` trong terminal để dừng máy chủ.

Để hiển thị tệp sự cố được lưu trên public disk, tạo symbolic link một lần:

```powershell
php artisan storage:link
```

## Các lệnh thường dùng

```powershell
# Xem danh sách tuyến
php artisan route:list

# Xem migration nào đã chạy
php artisan migrate:status

# Xóa cache cấu hình và tuyến sau khi thay đổi cấu hình
php artisan optimize:clear

# Xóa cache view Blade
php artisan view:clear

# Biên dịch lại giao diện cho môi trường triển khai
npm run build
```

## Xử lý lỗi thường gặp

### `Could not open input file: artisan`

Terminal chưa ở thư mục gốc Laravel. Chạy `Set-Location` tới thư mục có `artisan`, rồi chạy lại lệnh.

### Không kết nối được database

- Kiểm tra MySQL đang chạy.
- Kiểm tra `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` và `DB_PASSWORD` trong `.env`.
- Đảm bảo đã tạo database và nhập `QLKTX_mysql.sql` trước khi chạy các migration của dự án.
- Sau khi đổi `.env`, chạy `php artisan optimize:clear`.

### Báo thiếu bảng hoặc cột

Kiểm tra database đã nhập schema nền từ `QLKTX_mysql.sql` chưa, sau đó xem trạng thái migration bằng `php artisan migrate:status`. Tránh nhập lại SQL hoặc chạy `migrate:fresh` trên database có dữ liệu cần giữ.

### Giao diện không cập nhật hoặc báo thiếu Vite manifest

Chạy `npm install` rồi `npm run build`. Trong lúc phát triển, có thể chạy `npm run dev` ở terminal riêng.

### Tệp đính kèm không mở được

Kiểm tra tệp còn tồn tại trong `storage`, sau đó chạy `php artisan storage:link` nếu luồng sử dụng public disk. Một số chứng từ được lưu private và chỉ mở qua tuyến có xác thực.

## Ghi chú bảo mật

- Không chia sẻ hoặc commit `.env`, mật khẩu database hay khóa ứng dụng.
- Đổi mật khẩu tài khoản mẫu trước khi triển khai.
- Dùng `APP_DEBUG=false` trong môi trường triển khai.
- Tạo bản sao lưu database trước khi chạy migration trên dữ liệu thật.