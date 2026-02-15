# Đẩy code lên GitHub (Manhcuong246/web-ban-hang)

**Mở Terminal trong Cursor** (Terminal → New Terminal) — terminal sẽ mở đúng trong thư mục project.

Chạy lần lượt các lệnh sau:

```bash
# 1. Khởi tạo git (nếu chưa có)
git init

# 2. Thêm remote
git remote add origin https://github.com/Manhcuong246/web-ban-hang.git

# 3. Thêm tất cả file (đã có .gitignore loại .env, vendor, node_modules...)
git add .

# 4. Commit
git commit -m "Initial commit: Laravel Shopy - web bán hàng"

# 5. Đặt nhánh main và đẩy lên
git branch -M main
git push -u origin main
```

**Lưu ý:**
- Nếu đã có `git init` rồi thì bỏ qua bước 1.
- Nếu đã có remote `origin` rồi, dùng: `git remote set-url origin https://github.com/Manhcuong246/web-ban-hang.git`
- Lần đầu push cần đăng nhập GitHub (hoặc dùng Personal Access Token thay mật khẩu).
