# Hướng dẫn tạo database và thêm dữ liệu bằng phpMyAdmin

## Bước 1: Mở phpMyAdmin

- Chạy XAMPP/WAMP/Laragon (bật **Apache** và **MySQL**).
- Mở trình duyệt, truy cập: **http://localhost/phpmyadmin**

---

## Bước 2: Tạo database và cấu trúc bảng

### Cách 1: Import file SQL (nhanh nhất)

1. Trong phpMyAdmin, bấm tab **Import** (Nhập).
2. Bấm **Chọn tệp** → chọn file:
   ```
   database/sql/create_database.sql
   ```
   (nằm trong thư mục dự án **web bán hàng**).
3. Ở cuối trang giữ **Bộ ký tự của tập tin**: `utf8mb4`.
4. Bấm **Thực hiện** (Go).

File này sẽ:

- Tạo database **web_ban_hang**
- Tạo đủ bảng: `users`, `sessions`, `categories`, `products`, `product_images`, `orders`, `order_items`, `cache`, `jobs`, ...

Sau khi chạy xong, bên trái sẽ thấy database **web_ban_hang** và các bảng (đang trống).

### Cách 2: Tạo database thủ công rồi import

1. Bấm tab **Databases** (Cơ sở dữ liệu).
2. **Tạo cơ sở dữ liệu**: tên `web_ban_hang`, Collation chọn `utf8mb4_unicode_ci` → **Tạo**.
3. Bấm vào tên **web_ban_hang** bên trái để chọn database này.
4. Vào tab **Import** → Chọn file **create_database.sql** (chỉ import file này một lần).
5. Bấm **Thực hiện**.

**Lưu ý:** Nếu dùng cách 2, file `create_database.sql` có lệnh `CREATE DATABASE` và `USE web_ban_hang`. Nếu báo lỗi “database đã tồn tại”, có thể sửa file xóa dòng `CREATE DATABASE` và `USE web_ban_hang` rồi chọn sẵn database **web_ban_hang** trước khi Import.

---

## Bước 3: Thêm dữ liệu mẫu (bản ghi)

1. Chọn database **web_ban_hang** (bấm vào tên bên trái).
2. Vào tab **Import** (Nhập).
3. **Chọn tệp** → chọn file:
   ```
   database/sql/seed_data.sql
   ```
4. Bộ ký tự: **utf8mb4**.
5. Bấm **Thực hiện**.

File **seed_data.sql** sẽ chèn sẵn:

- **users:** 5 tài khoản (mật khẩu đều là `password`)
- **categories:** 6 danh mục
- **products:** 14 sản phẩm (có ảnh, giá, mô tả)
- **product_images:** ảnh cho từng sản phẩm
- **orders:** 3 đơn hàng mẫu
- **order_items:** chi tiết từng đơn

Sau bước này, trong phpMyAdmin bạn sẽ thấy đầy đủ bản ghi trong các bảng.

---

## Bước 4: Cấu hình Laravel dùng MySQL

Mở file **.env** trong thư mục dự án và sửa:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_ban_hang
DB_USERNAME=root
DB_PASSWORD=
```

- XAMPP/WAMP: thường `DB_USERNAME=root`, `DB_PASSWORD=` (để trống).
- Nếu bạn đặt mật khẩu cho MySQL thì điền vào `DB_PASSWORD`.

Lưu file rồi chạy web:

```bash
php artisan serve
```

Mở http://localhost:8000 và đăng nhập bằng:

- Email: **user@example.com** hoặc **admin@example.com**
- Mật khẩu: **password**

---

## Tóm tắt thứ tự thao tác trong phpMyAdmin

| Bước | Thao tác | File |
|------|----------|------|
| 1 | Import để tạo database + bảng | `database/sql/create_database.sql` |
| 2 | Import để thêm dữ liệu mẫu | `database/sql/seed_data.sql` |

Nếu đã tạo database **web_ban_hang** trước (bằng tay hoặc bằng Laravel), chỉ cần import **create_database.sql** một lần để tạo bảng, sau đó import **seed_data.sql** để thêm bản ghi.

---

## Nếu muốn “thêm dữ liệu” bằng Laravel thay vì phpMyAdmin

1. Đã tạo database **web_ban_hang** và các bảng (bằng **create_database.sql** trong phpMyAdmin).
2. Đã cấu hình đúng **.env** (MySQL, `DB_DATABASE=web_ban_hang`).

Chạy lệnh:

```bash
php artisan db:seed
```

Laravel sẽ chạy các Seeder và thêm đủ users, categories, products, ảnh, đơn hàng mẫu (giống nội dung trong **seed_data.sql**).
