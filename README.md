# Web bán hàng (Laravel + Blade + Tailwind + Session Auth)

Dự án web bán hàng sử dụng **Laravel 12**, **Blade**, **Tailwind CSS**, xác thực **Session**, và cơ sở dữ liệu MySQL/SQLite.

## Yêu cầu

- PHP 8.2+
- Composer
- Node.js & npm (để build Tailwind/Vite)
- MySQL 8+ hoặc SQLite

## Cài đặt

### 1. Cài đặt dependency PHP

```bash
composer install
```

### 2. Cấu hình môi trường

```bash
cp .env.example .env
php artisan key:generate
```

Chỉnh file `.env`:

- **MySQL:** Đặt `DB_CONNECTION=mysql`, `DB_DATABASE=web_ban_hang`, `DB_USERNAME`, `DB_PASSWORD`.
- **SQLite:** Giữ `DB_CONNECTION=sqlite` (mặc định), không cần tạo file DB (Laravel tạo khi migrate).
- Session: Mặc định `SESSION_DRIVER=database` (dùng bảng `sessions`).

### 3. Tạo cơ sở dữ liệu (MySQL)

Nếu dùng MySQL, có thể tạo database và toàn bộ bảng bằng file SQL:

```bash
mysql -u root -p < database/sql/create_database.sql
```

Hoặc tạo database thủ công rồi chạy migration:

```bash
php artisan migrate
```

### 4. Chạy migration (nếu không dùng file SQL)

```bash
php artisan migrate
```

### 5. Seed dữ liệu mẫu

Tự động thêm danh mục, sản phẩm (có hình ảnh), user, đơn hàng mẫu:

```bash
php artisan db:seed
```

Hoặc migrate + seed một lần:

```bash
php artisan migrate --seed
```

### 6. Frontend (Tailwind / Vite)

```bash
npm install
npm run build
```

Chạy dev (vừa build vừa xem thay đổi):

```bash
npm run dev
```

### 7. Chạy ứng dụng

```bash
php artisan serve
```

Truy cập: http://localhost:8000

## Tài khoản mẫu (sau khi seed)

| Email | Mật khẩu |
|-------|----------|
| admin@example.com | password |
| user@example.com | password |
| nguyenvana@example.com | password |

## Cấu trúc chính

- **Auth:** Đăng nhập / Đăng ký / Đăng xuất (session).
- **Trang chủ:** Danh mục, sản phẩm nổi bật, sản phẩm mới.
- **Sản phẩm:** Danh sách, theo danh mục, chi tiết (có ảnh).
- **Giỏ hàng:** Lưu trong session, thêm / sửa / xóa.
- **Thanh toán:** Form thông tin giao hàng, tạo đơn hàng.
- **Đơn hàng:** Xem danh sách (khi đăng nhập), xem chi tiết đơn.

## File SQL

- `database/sql/create_database.sql`: Tạo database MySQL `web_ban_hang` và toàn bộ bảng (users, sessions, categories, products, product_images, orders, order_items, cache, jobs, ...). Dùng khi muốn khởi tạo DB thuần bằng SQL.

## Công nghệ

- Laravel 12
- Blade
- Tailwind CSS 4 (Vite)
- Session driver: database
- Hình ảnh sản phẩm: URL (Unsplash) trong seed; có thể đổi sang upload file sau.
