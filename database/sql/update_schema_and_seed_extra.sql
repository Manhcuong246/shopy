-- ============================================================
-- THÊM BẢN GHI: bảng bình luận, avatar/role user, bình luận mẫu
-- Chạy sau create_database.sql và seed_data.sql
-- (Cột role, avatar: dùng Laravel migration hoặc thêm thủ công vào users)
-- ============================================================

SET NAMES utf8mb4;
USE `web_ban_hang`;

-- Bảng bình luận sản phẩm
CREATE TABLE IF NOT EXISTS `product_comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `content` text NOT NULL,
  `rating` tinyint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_comments_product_id_created_at_index` (`product_id`,`created_at`),
  CONSTRAINT `product_comments_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cập nhật avatar và role cho user (theo email)
UPDATE `users` SET `role` = 'admin', `avatar` = 'https://api.dicebear.com/7.x/avataaars/svg?seed=admin' WHERE `email` = 'admin@example.com';
UPDATE `users` SET `role` = 'employee', `avatar` = 'https://api.dicebear.com/7.x/avataaars/svg?seed=nhanvien' WHERE `email` = 'nhanvien@example.com';
UPDATE `users` SET `role` = 'customer', `avatar` = 'https://api.dicebear.com/7.x/avataaars/svg?seed=user1' WHERE `email` = 'nguyenvana@example.com';
UPDATE `users` SET `role` = 'customer', `avatar` = 'https://api.dicebear.com/7.x/avataaars/svg?seed=user2' WHERE `email` = 'tranthib@example.com';
UPDATE `users` SET `role` = 'customer', `avatar` = 'https://api.dicebear.com/7.x/avataaars/svg?seed=user3' WHERE `email` = 'user@example.com';

-- Bình luận mẫu (product_id, user_id - cần có ít nhất user 2,3,4 và product 1,2,5)
INSERT IGNORE INTO `product_comments` (`product_id`, `user_id`, `content`, `rating`, `created_at`, `updated_at`) VALUES
(1, 2, 'Điện thoại rất đẹp, pin trâu. Giao hàng nhanh.', 5, NOW(), NOW()),
(1, 3, 'Đã mua 2 lần, hài lòng.', 5, NOW(), NOW()),
(2, 2, 'S Pen tiện, camera chụp đẹp.', 4, NOW(), NOW()),
(5, 3, 'MacBook dùng mượt, màn hình sắc nét.', 5, NOW(), NOW()),
(5, 4, 'Giá hơi cao nhưng xứng đáng.', 4, NOW(), NOW()),
(8, 2, 'Áo cotton mềm, size vừa.', 5, NOW(), NOW()),
(10, 3, 'Váy đẹp, mặc đi làm rất hợp.', 5, NOW(), NOW());
