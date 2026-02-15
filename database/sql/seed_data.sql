-- ============================================================
-- WEB BÁN HÀNG - DỮ LIỆU MẪU (BẢN GHI)
-- Chạy file này SAU KHI đã chạy create_database.sql
-- Trong phpMyAdmin: chọn database web_ban_hang rồi Import file này
-- ============================================================

SET NAMES utf8mb4;
USE `web_ban_hang`;

-- Mật khẩu tất cả user: password (bcrypt hash). role: admin, employee, customer. avatar: URL ảnh.
INSERT INTO `users` (`name`, `email`, `phone`, `address`, `role`, `avatar`, `password`, `created_at`, `updated_at`) VALUES
('Admin', 'admin@example.com', '0901234567', '123 Đường ABC, Quận 1, TP.HCM', 'admin', 'https://api.dicebear.com/7.x/avataaars/svg?seed=admin', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
('Nhân viên Demo', 'nhanvien@example.com', '0912345000', '456 Đường XYZ, Quận 3, TP.HCM', 'employee', 'https://api.dicebear.com/7.x/avataaars/svg?seed=nv', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
('Nguyễn Văn A', 'nguyenvana@example.com', '0912345678', '456 Đường XYZ, Quận 3, TP.HCM', 'customer', 'https://api.dicebear.com/7.x/avataaars/svg?seed=user1', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
('Trần Thị B', 'tranthib@example.com', '0987654321', '789 Đường DEF, Quận 7, TP.HCM', 'customer', 'https://api.dicebear.com/7.x/avataaars/svg?seed=user2', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
('Lê Văn C', 'levanc@example.com', '0978123456', '321 Đường GHI, Quận Bình Thạnh, TP.HCM', 'customer', 'https://api.dicebear.com/7.x/avataaars/svg?seed=user3', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
('Khách Demo', 'user@example.com', '0900000001', 'Demo address', 'customer', 'https://api.dicebear.com/7.x/avataaars/svg?seed=guest', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());

-- Danh mục (categories)
INSERT INTO `categories` (`name`, `slug`, `description`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('Điện thoại & Phụ kiện', 'dien-thoai-phu-kien', 'Điện thoại thông minh, tai nghe, sạc dự phòng, ốp lưng và phụ kiện chính hãng.', 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400', 1, 1, NOW(), NOW()),
('Laptop & Máy tính', 'laptop-may-tinh', 'Laptop, PC lắp ráp, màn hình, bàn phím, chuột và linh kiện máy tính.', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a3c8?w=400', 2, 1, NOW(), NOW()),
('Thời trang Nam', 'thoi-trang-nam', 'Áo thun, áo sơ mi, quần jean, quần âu, giày dép nam thời trang.', 'https://images.unsplash.com/photo-1617137968427-85924c800a22?w=400', 3, 1, NOW(), NOW()),
('Thời trang Nữ', 'thoi-trang-nu', 'Váy, áo nữ, túi xách, giày dép nữ, phụ kiện thời trang.', 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=400', 4, 1, NOW(), NOW()),
('Đồng hồ', 'dong-ho', 'Đồng hồ nam, nữ, thông minh, cao cấp chính hãng.', 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=400', 5, 1, NOW(), NOW()),
('Điện gia dụng', 'dien-gia-dung', 'Tủ lạnh, máy giặt, quạt, nồi cơm điện, thiết bị nhà bếp.', 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400', 6, 1, NOW(), NOW());

-- Sản phẩm (products) - category_id 1=Điện thoại, 2=Laptop, 3=Thời trang Nam, 4=Thời trang Nữ, 5=Đồng hồ, 6=Điện gia dụng
INSERT INTO `products` (`category_id`, `name`, `slug`, `sku`, `description`, `short_description`, `price`, `sale_price`, `stock`, `unit`, `thumbnail`, `is_featured`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'iPhone 15 Pro Max 256GB', 'iphone-15-pro-max-256gb', 'IP15PM256', 'iPhone 15 Pro Max với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch. Titan tự nhiên, bộ nhớ 256GB.', 'Flagship Apple, chip A17 Pro, camera 48MP.', 34990000.00, 32990000.00, 50, 'cái', 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=400', 1, 1, 0, NOW(), NOW()),
(1, 'Samsung Galaxy S24 Ultra', 'samsung-galaxy-s24-ultra', 'SGS24U', 'Galaxy S24 Ultra với bút S Pen, camera 200MP, màn hình Dynamic AMOLED 2X. AI tích hợp mạnh mẽ.', 'Flagship Samsung, S Pen, camera 200MP.', 30990000.00, 28990000.00, 35, 'cái', 'https://images.unsplash.com/photo-1610945265064-0e4e4ef2bc2d?w=400', 1, 1, 0, NOW(), NOW()),
(1, 'Tai nghe AirPods Pro 2', 'tai-nghe-airpods-pro-2', 'APP2', 'Tai nghe không dây chống ồn chủ động, chip H2, âm thanh không gian. Sạc MagSafe.', 'Chống ồn chủ động, chip H2.', 5990000.00, NULL, 100, 'cái', 'https://images.unsplash.com/photo-1600294037681-c80b4cb5b434?w=400', 0, 1, 0, NOW(), NOW()),
(1, 'Sạc dự phòng 20000mAh', 'sac-du-phong-20000mah', 'SDP20K', 'Sạc dự phòng dung lượng 20000mAh, 2 cổng USB, 1 cổng Type-C, hỗ trợ sạc nhanh 22.5W.', '20000mAh, sạc nhanh 22.5W.', 450000.00, 399000.00, 200, 'cái', 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=400', 0, 1, 0, NOW(), NOW()),
(2, 'MacBook Pro 14 inch M3 Pro', 'macbook-pro-14-m3-pro', 'MBP14M3', 'MacBook Pro 14 inch với chip M3 Pro, 18GB RAM, SSD 512GB. Màn hình Liquid Retina XDR.', 'Chip M3 Pro, 18GB RAM, 512GB SSD.', 52990000.00, 49990000.00, 20, 'cái', 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400', 1, 1, 0, NOW(), NOW()),
(2, 'Laptop Asus ROG Strix G16', 'laptop-asus-rog-strix-g16', 'ROGG16', 'Laptop gaming RTX 4060, CPU Intel Core i7-13650HX, RAM 16GB, màn hình 16 inch 165Hz.', 'Gaming RTX 4060, i7-13650HX.', 35990000.00, NULL, 15, 'cái', 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=400', 0, 1, 0, NOW(), NOW()),
(2, 'Chuột không dây Logitech MX Master 3S', 'chuot-logitech-mx-master-3s', 'MXM3S', 'Chuột không dây cao cấp cho văn phòng, 7 nút có thể lập trình, cuộn siêu mượt.', 'Chuột văn phòng cao cấp, 7 nút.', 2490000.00, 2190000.00, 80, 'cái', 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400', 0, 1, 0, NOW(), NOW()),
(3, 'Áo thun nam basic cotton', 'ao-thun-nam-basic-cotton', 'ATNBC', 'Áo thun nam chất liệu cotton 100%, form regular, nhiều màu. Size S, M, L, XL.', 'Cotton 100%, form regular.', 199000.00, 149000.00, 300, 'cái', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400', 1, 1, 0, NOW(), NOW()),
(3, 'Quần jean nam slim fit', 'quan-jean-nam-slim-fit', 'QJNSF', 'Quần jean nam form slim fit, vải denim co giãn. Size 28-34.', 'Slim fit, denim co giãn.', 449000.00, 399000.00, 120, 'cái', 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=400', 0, 1, 0, NOW(), NOW()),
(4, 'Váy midi nữ công sở', 'vay-midi-nu-cong-so', 'VMNCS', 'Váy midi dáng A, chất vải lụa mix polyester, phù hợp công sở. Size S, M, L.', 'Dáng A, vải lụa mix.', 389000.00, 329000.00, 90, 'cái', 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400', 1, 1, 0, NOW(), NOW()),
(4, 'Túi xách nữ da thật', 'tui-xach-nu-da-that', 'TXNDT', 'Túi xách nữ da thật, thiết kế tối giản, khóa kéo kim loại. Màu đen, nâu.', 'Da thật, thiết kế tối giản.', 899000.00, NULL, 45, 'cái', 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400', 0, 1, 0, NOW(), NOW()),
(5, 'Đồng hồ nam dây da', 'dong-ho-nam-day-da', 'DHNDD', 'Đồng hồ nam mặt tròn 40mm, dây da thật, máy quartz Nhật. Chống nước 3ATM.', 'Mặt 40mm, dây da, máy quartz.', 1290000.00, 999000.00, 60, 'cái', 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=400', 1, 1, 0, NOW(), NOW()),
(5, 'Apple Watch Series 9 GPS 41mm', 'apple-watch-series-9-gps-41mm', 'AWS941', 'Apple Watch S9, màn hình Retina, chip S9, đo nhịp tim, SpO2, theo dõi giấc ngủ.', 'Chip S9, đo SpO2, theo dõi giấc ngủ.', 9990000.00, 9490000.00, 25, 'cái', 'https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?w=400', 0, 1, 0, NOW(), NOW()),
(6, 'Nồi cơm điện 1.8L', 'noi-com-dien-1-8l', 'NCD18', 'Nồi cơm điện dung tích 1.8L, nắp rời, lòng nồi chống dính. Phù hợp 4-6 người.', '1.8L, nắp rời, chống dính.', 590000.00, 499000.00, 150, 'cái', 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=400', 0, 1, 0, NOW(), NOW()),
(6, 'Máy xay sinh tố đa năng', 'may-xay-sinh-to-da-nang', 'MXSTDN', 'Máy xay sinh tố công suất 400W, cối thủy tinh, 2 tốc độ. Xay trái cây, rau củ, đá.', '400W, cối thủy tinh, 2 tốc độ.', 450000.00, 399000.00, 100, 'cái', 'https://images.unsplash.com/photo-1570222094114-d054a817e56b?w=400', 0, 1, 0, NOW(), NOW());

-- Hình ảnh sản phẩm (product_images) - product_id 1-14
INSERT INTO `product_images` (`product_id`, `path`, `alt`, `sort_order`, `is_primary`, `created_at`, `updated_at`) VALUES
(1, 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=600', 'iPhone 15 Pro Max 256GB - Ảnh 1', 0, 1, NOW(), NOW()),
(1, 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=600', 'iPhone 15 Pro Max 256GB - Ảnh 2', 1, 0, NOW(), NOW()),
(2, 'https://images.unsplash.com/photo-1610945265064-0e4e4ef2bc2d?w=600', 'Samsung Galaxy S24 Ultra - Ảnh 1', 0, 1, NOW(), NOW()),
(2, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600', 'Samsung Galaxy S24 Ultra - Ảnh 2', 1, 0, NOW(), NOW()),
(3, 'https://images.unsplash.com/photo-1600294037681-c80b4cb5b434?w=600', 'Tai nghe AirPods Pro 2 - Ảnh 1', 0, 1, NOW(), NOW()),
(4, 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=600', 'Sạc dự phòng 20000mAh - Ảnh 1', 0, 1, NOW(), NOW()),
(5, 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600', 'MacBook Pro 14 inch M3 Pro - Ảnh 1', 0, 1, NOW(), NOW()),
(5, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a3c8?w=600', 'MacBook Pro 14 inch M3 Pro - Ảnh 2', 1, 0, NOW(), NOW()),
(6, 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=600', 'Laptop Asus ROG Strix G16 - Ảnh 1', 0, 1, NOW(), NOW()),
(7, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=600', 'Chuột Logitech MX Master 3S - Ảnh 1', 0, 1, NOW(), NOW()),
(8, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600', 'Áo thun nam basic cotton - Ảnh 1', 0, 1, NOW(), NOW()),
(9, 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=600', 'Quần jean nam slim fit - Ảnh 1', 0, 1, NOW(), NOW()),
(10, 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600', 'Váy midi nữ công sở - Ảnh 1', 0, 1, NOW(), NOW()),
(11, 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600', 'Túi xách nữ da thật - Ảnh 1', 0, 1, NOW(), NOW()),
(12, 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=600', 'Đồng hồ nam dây da - Ảnh 1', 0, 1, NOW(), NOW()),
(13, 'https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?w=600', 'Apple Watch Series 9 - Ảnh 1', 0, 1, NOW(), NOW()),
(13, 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=600', 'Nồi cơm điện 1.8L - Ảnh 1', 0, 1, NOW(), NOW()),
(14, 'https://images.unsplash.com/photo-1570222094114-d054a817e56b?w=600', 'Máy xay sinh tố đa năng - Ảnh 1', 0, 1, NOW(), NOW());

-- Bình luận mẫu (product_comments) - user_id 3,4,5 tương ứng nguyenvana, tranthib, levanc
INSERT INTO `product_comments` (`product_id`, `user_id`, `content`, `rating`, `created_at`, `updated_at`) VALUES
(1, 3, 'Điện thoại rất đẹp, pin trâu. Giao hàng nhanh.', 5, NOW(), NOW()),
(1, 4, 'Đã mua 2 lần, hài lòng.', 5, NOW(), NOW()),
(2, 3, 'S Pen tiện, camera chụp đẹp.', 4, NOW(), NOW()),
(5, 4, 'MacBook dùng mượt, màn hình sắc nét.', 5, NOW(), NOW()),
(5, 5, 'Giá hơi cao nhưng xứng đáng.', 4, NOW(), NOW()),
(8, 3, 'Áo cotton mềm, size vừa.', 5, NOW(), NOW()),
(10, 4, 'Váy đẹp, mặc đi làm rất hợp.', 5, NOW(), NOW());

-- Đơn hàng mẫu (orders) - user_id 3 và 4 (nguyenvana, tranthib)
INSERT INTO `orders` (`code`, `user_id`, `customer_name`, `customer_email`, `customer_phone`, `customer_address`, `note`, `subtotal`, `shipping_fee`, `total`, `status`, `payment_status`, `payment_method`, `created_at`, `updated_at`) VALUES
('DH202502150001', 3, 'Nguyễn Văn A', 'nguyenvana@example.com', '0912345678', '456 Đường XYZ, Quận 3, TP.HCM', 'Giao giờ hành chính', 65980000.00, 30000.00, 66010000.00, 'delivered', 'paid', 'cod', NOW(), NOW()),
('DH202502150002', 3, 'Nguyễn Văn A', 'nguyenvana@example.com', '0912345678', '456 Đường XYZ, Quận 3, TP.HCM', NULL, 7167000.00, 30000.00, 7197000.00, 'shipping', 'paid', 'bank_transfer', NOW(), NOW()),
('DH202502150003', 4, 'Trần Thị B', 'tranthib@example.com', '0987654321', '789 Đường DEF, Quận 7, TP.HCM', 'Gọi trước khi giao', 121970000.00, 30000.00, 122000000.00, 'pending', 'pending', 'cod', NOW(), NOW());

-- Chi tiết đơn hàng (order_items)
INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `product_sku`, `price`, `quantity`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 'iPhone 15 Pro Max 256GB', 'IP15PM256', 32990000.00, 1, 32990000.00, NOW(), NOW()),
(1, 2, 'Samsung Galaxy S24 Ultra', 'SGS24U', 28990000.00, 2, 57980000.00, NOW(), NOW()),
(2, 3, 'Tai nghe AirPods Pro 2', 'APP2', 5990000.00, 1, 5990000.00, NOW(), NOW()),
(2, 4, 'Sạc dự phòng 20000mAh', 'SDP20K', 399000.00, 3, 1197000.00, NOW(), NOW()),
(3, 5, 'MacBook Pro 14 inch M3 Pro', 'MBP14M3', 49990000.00, 1, 49990000.00, NOW(), NOW()),
(3, 6, 'Laptop Asus ROG Strix G16', 'ROGG16', 35990000.00, 2, 71980000.00, NOW(), NOW());
