-- SimOra (VENDORA) Multi-Vendor E-Commerce Marketplace
-- Database: vendora_db
-- Engine: InnoDB / utf8mb4

CREATE DATABASE IF NOT EXISTS `vendora_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `vendora_db`;

SET FOREIGN_KEY_CHECKS = 0;

-- 1. users
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `role` ENUM('customer','seller','admin') NOT NULL DEFAULT 'customer',
  `status` ENUM('active','pending','suspended','rejected') NOT NULL DEFAULT 'active',
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `last_login_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_email` (`email`),
  KEY `idx_users_role_status` (`role`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. seller_profiles
DROP TABLE IF EXISTS `seller_profiles`;
CREATE TABLE `seller_profiles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `store_name` VARCHAR(150) NOT NULL,
  `store_slug` VARCHAR(160) NOT NULL,
  `owner_name` VARCHAR(120) NOT NULL,
  `business_email` VARCHAR(160) NOT NULL,
  `business_phone` VARCHAR(30) NOT NULL,
  `business_address` TEXT NOT NULL,
  `store_description` TEXT DEFAULT NULL,
  `store_logo` VARCHAR(255) DEFAULT NULL,
  `store_banner` VARCHAR(255) DEFAULT NULL,
  `business_document` VARCHAR(255) DEFAULT NULL,
  `bank_name` VARCHAR(120) DEFAULT NULL,
  `bank_account_name` VARCHAR(120) DEFAULT NULL,
  `bank_account_number` VARCHAR(80) DEFAULT NULL,
  `bank_routing_code` VARCHAR(40) DEFAULT NULL,
  `store_policies` TEXT DEFAULT NULL,
  `commission_rate` DECIMAL(5,2) DEFAULT NULL COMMENT 'Overrides global commission if set',
  `approval_status` ENUM('pending','approved','rejected','suspended') NOT NULL DEFAULT 'pending',
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `rating_avg` DECIMAL(3,2) NOT NULL DEFAULT 0.00,
  `total_sales` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_seller_user` (`user_id`),
  UNIQUE KEY `uk_seller_slug` (`store_slug`),
  KEY `idx_seller_approval` (`approval_status`, `is_visible`),
  CONSTRAINT `fk_seller_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. categories
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` BIGINT UNSIGNED DEFAULT NULL,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(140) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `icon` VARCHAR(80) DEFAULT 'fa-tag',
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_categories_slug` (`slug`),
  KEY `idx_categories_parent` (`parent_id`),
  CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. products
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `seller_id` BIGINT UNSIGNED NOT NULL,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `sku` VARCHAR(80) NOT NULL,
  `brand` VARCHAR(100) DEFAULT 'SimOra Studio',
  `short_description` VARCHAR(320) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `specifications` JSON DEFAULT NULL,
  `regular_price` DECIMAL(12,2) NOT NULL,
  `sale_price` DECIMAL(12,2) DEFAULT NULL,
  `stock_qty` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','draft','pending','rejected','out_of_stock') NOT NULL DEFAULT 'active',
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_trending` TINYINT(1) NOT NULL DEFAULT 0,
  `is_new_arrival` TINYINT(1) NOT NULL DEFAULT 1,
  `rating_avg` DECIMAL(3,2) NOT NULL DEFAULT 0.00,
  `rating_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `sales_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_products_slug` (`slug`),
  UNIQUE KEY `uk_products_sku` (`sku`),
  KEY `idx_products_seller` (`seller_id`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_status_featured` (`status`, `is_featured`, `is_trending`),
  FULLTEXT KEY `ft_products_search` (`name`, `brand`, `short_description`),
  CONSTRAINT `fk_products_seller` FOREIGN KEY (`seller_id`) REFERENCES `seller_profiles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. product_images
DROP TABLE IF EXISTS `product_images`;
CREATE TABLE `product_images` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_product_images_product` (`product_id`),
  CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. product_variants
DROP TABLE IF EXISTS `product_variants`;
CREATE TABLE `product_variants` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `variant_name` VARCHAR(100) NOT NULL,
  `color_hex` VARCHAR(20) DEFAULT NULL,
  `size_label` VARCHAR(40) DEFAULT NULL,
  `price_adjustment` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `stock_qty` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_variants_product` (`product_id`),
  CONSTRAINT `fk_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. carts
DROP TABLE IF EXISTS `carts`;
CREATE TABLE `carts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `session_id` VARCHAR(128) DEFAULT NULL,
  `coupon_code` VARCHAR(50) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_carts_user` (`user_id`),
  KEY `idx_carts_session` (`session_id`),
  CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. cart_items
DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE `cart_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cart_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `variant_id` BIGINT UNSIGNED DEFAULT NULL,
  `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` DECIMAL(12,2) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_cart_items_cart` (`cart_id`),
  CONSTRAINT `fk_cart_items_cart` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. wishlists
DROP TABLE IF EXISTS `wishlists`;
CREATE TABLE `wishlists` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_wishlists_user` (`user_id`),
  CONSTRAINT `fk_wishlists_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. wishlist_items
DROP TABLE IF EXISTS `wishlist_items`;
CREATE TABLE `wishlist_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `wishlist_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_wishlist_product` (`wishlist_id`, `product_id`),
  CONSTRAINT `fk_wishlist_items_wishlist` FOREIGN KEY (`wishlist_id`) REFERENCES `wishlists` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlist_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. addresses
DROP TABLE IF EXISTS `addresses`;
CREATE TABLE `addresses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `label` VARCHAR(60) NOT NULL DEFAULT 'Home',
  `full_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `address_line1` VARCHAR(255) NOT NULL,
  `address_line2` VARCHAR(255) DEFAULT NULL,
  `city` VARCHAR(100) NOT NULL,
  `state` VARCHAR(100) NOT NULL,
  `postal_code` VARCHAR(30) NOT NULL,
  `country` VARCHAR(100) NOT NULL DEFAULT 'United States',
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_addresses_user` (`user_id`),
  CONSTRAINT `fk_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. orders (Parent Order)
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number` VARCHAR(40) NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `subtotal` DECIMAL(12,2) NOT NULL,
  `discount_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `shipping_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `tax_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` DECIMAL(12,2) NOT NULL,
  `coupon_code` VARCHAR(50) DEFAULT NULL,
  `payment_method` ENUM('cod','mock_gateway') NOT NULL DEFAULT 'cod',
  `payment_status` ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `order_status` ENUM('pending','confirmed','processing','shipped','delivered','cancelled','return_requested','returned','refunded') NOT NULL DEFAULT 'pending',
  `shipping_address` JSON NOT NULL,
  `billing_address` JSON NOT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_orders_number` (`order_number`),
  KEY `idx_orders_user` (`user_id`),
  KEY `idx_orders_status` (`order_status`, `payment_status`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. seller_orders (Per-Seller Suborder)
DROP TABLE IF EXISTS `seller_orders`;
CREATE TABLE `seller_orders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `seller_id` BIGINT UNSIGNED NOT NULL,
  `suborder_number` VARCHAR(45) NOT NULL,
  `subtotal` DECIMAL(12,2) NOT NULL,
  `commission_rate` DECIMAL(5,2) NOT NULL,
  `commission_amount` DECIMAL(12,2) NOT NULL,
  `seller_earning` DECIMAL(12,2) NOT NULL,
  `status` ENUM('pending','confirmed','processing','shipped','delivered','cancelled','return_requested','returned','refunded') NOT NULL DEFAULT 'pending',
  `tracking_number` VARCHAR(100) DEFAULT NULL,
  `shipping_carrier` VARCHAR(100) DEFAULT NULL,
  `shipped_at` TIMESTAMP NULL DEFAULT NULL,
  `delivered_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_seller_orders_num` (`suborder_number`),
  KEY `idx_seller_orders_order` (`order_id`),
  KEY `idx_seller_orders_seller` (`seller_id`),
  CONSTRAINT `fk_seller_orders_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_seller_orders_seller` FOREIGN KEY (`seller_id`) REFERENCES `seller_profiles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. order_items
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `seller_order_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `variant_id` BIGINT UNSIGNED DEFAULT NULL,
  `product_name` VARCHAR(200) NOT NULL,
  `variant_label` VARCHAR(120) DEFAULT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `unit_price` DECIMAL(12,2) NOT NULL,
  `total_price` DECIMAL(12,2) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_so` (`seller_order_id`),
  CONSTRAINT `fk_order_items_so` FOREIGN KEY (`seller_order_id`) REFERENCES `seller_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. payments
DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `gateway` VARCHAR(60) NOT NULL,
  `transaction_ref` VARCHAR(120) DEFAULT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `currency` VARCHAR(10) NOT NULL DEFAULT 'USD',
  `status` ENUM('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  `payload` JSON DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_payments_order` (`order_id`),
  CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. transactions
DROP TABLE IF EXISTS `transactions`;
CREATE TABLE `transactions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `seller_id` BIGINT UNSIGNED DEFAULT NULL,
  `order_id` BIGINT UNSIGNED DEFAULT NULL,
  `type` ENUM('order_payment','commission','seller_earning','payout','refund') NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `reference_code` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_transactions_seller` (`seller_id`),
  KEY `idx_transactions_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. reviews
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL,
  `title` VARCHAR(160) DEFAULT NULL,
  `comment` TEXT DEFAULT NULL,
  `is_verified_purchase` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('approved','pending','hidden') NOT NULL DEFAULT 'approved',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_reviews_product` (`product_id`),
  CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. coupons
DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(50) NOT NULL,
  `discount_type` ENUM('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `discount_value` DECIMAL(10,2) NOT NULL,
  `min_order_value` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `max_uses` INT UNSIGNED DEFAULT NULL,
  `used_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_coupons_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 19. coupon_usage
DROP TABLE IF EXISTS `coupon_usage`;
CREATE TABLE `coupon_usage` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `coupon_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `discount_amount` DECIMAL(12,2) NOT NULL,
  `used_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_cu_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cu_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cu_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 20. commissions
DROP TABLE IF EXISTS `commissions`;
CREATE TABLE `commissions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `seller_order_id` BIGINT UNSIGNED NOT NULL,
  `seller_id` BIGINT UNSIGNED NOT NULL,
  `order_amount` DECIMAL(12,2) NOT NULL,
  `commission_rate` DECIMAL(5,2) NOT NULL,
  `commission_amount` DECIMAL(12,2) NOT NULL,
  `status` ENUM('pending','settled','refunded') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_comm_so` FOREIGN KEY (`seller_order_id`) REFERENCES `seller_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_comm_seller` FOREIGN KEY (`seller_id`) REFERENCES `seller_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 21. seller_payouts
DROP TABLE IF EXISTS `seller_payouts`;
CREATE TABLE `seller_payouts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `seller_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `status` ENUM('pending','approved','rejected','paid') NOT NULL DEFAULT 'pending',
  `payout_method` VARCHAR(80) NOT NULL DEFAULT 'Bank Transfer',
  `reference_note` VARCHAR(255) DEFAULT NULL,
  `processed_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_payouts_seller` (`seller_id`),
  CONSTRAINT `fk_payouts_seller` FOREIGN KEY (`seller_id`) REFERENCES `seller_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 22. notifications
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `message` TEXT NOT NULL,
  `link` VARCHAR(255) DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notif_user` (`user_id`, `is_read`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 23. return_requests
DROP TABLE IF EXISTS `return_requests`;
CREATE TABLE `return_requests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `seller_order_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `reason` TEXT NOT NULL,
  `status` ENUM('pending','approved','rejected','completed') NOT NULL DEFAULT 'pending',
  `admin_note` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_ret_so` FOREIGN KEY (`seller_order_id`) REFERENCES `seller_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ret_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 24. product_attributes
DROP TABLE IF EXISTS `product_attributes`;
CREATE TABLE `product_attributes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_attr_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 25. product_attribute_values
DROP TABLE IF EXISTS `product_attribute_values`;
CREATE TABLE `product_attribute_values` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `attribute_id` BIGINT UNSIGNED NOT NULL,
  `value` VARCHAR(80) NOT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_pav_attr` FOREIGN KEY (`attribute_id`) REFERENCES `product_attributes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 26. settings
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 27. activity_logs
DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `action` VARCHAR(120) NOT NULL,
  `entity_type` VARCHAR(80) DEFAULT NULL,
  `entity_id` BIGINT UNSIGNED DEFAULT NULL,
  `details` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_logs_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 28. password_resets
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(160) NOT NULL,
  `token` VARCHAR(128) NOT NULL,
  `expires_at` TIMESTAMP NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pr_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 29. email_verifications
DROP TABLE IF EXISTS `email_verifications`;
CREATE TABLE `email_verifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `token` VARCHAR(128) NOT NULL,
  `expires_at` TIMESTAMP NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_ev_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ==========================================
-- SEED DATA (Password for all demo accounts: Password@123)
-- ==========================================
INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `role`, `status`, `email_verified_at`) VALUES
(1, 'SimOra Super Admin', 'admin@simora.com', '$2y$12$bKVbnCyMuYrib/VJa5P02OcChGvIcbzFeYfhFa3Vc8EyRX/m2yFLC', '+1-555-0100', 'admin', 'active', NOW()),
(2, 'Elena Vance', 'elena@simora.com', '$2y$12$bKVbnCyMuYrib/VJa5P02OcChGvIcbzFeYfhFa3Vc8EyRX/m2yFLC', '+1-555-0101', 'seller', 'active', NOW()),
(3, 'Marcus Thorne', 'marcus@simora.com', '$2y$12$bKVbnCyMuYrib/VJa5P02OcChGvIcbzFeYfhFa3Vc8EyRX/m2yFLC', '+1-555-0102', 'seller', 'active', NOW()),
(4, 'Aria Chen', 'aria@simora.com', '$2y$12$bKVbnCyMuYrib/VJa5P02OcChGvIcbzFeYfhFa3Vc8EyRX/m2yFLC', '+1-555-0103', 'seller', 'pending', NOW()),
(5, 'Sophia Miller', 'customer@simora.com', '$2y$12$bKVbnCyMuYrib/VJa5P02OcChGvIcbzFeYfhFa3Vc8EyRX/m2yFLC', '+1-555-0104', 'customer', 'active', NOW()),
(6, 'Liam Carter', 'liam@simora.com', '$2y$12$bKVbnCyMuYrib/VJa5P02OcChGvIcbzFeYfhFa3Vc8EyRX/m2yFLC', '+1-555-0105', 'customer', 'active', NOW());

INSERT INTO `seller_profiles` (`id`, `user_id`, `store_name`, `store_slug`, `owner_name`, `business_email`, `business_phone`, `business_address`, `store_description`, `approval_status`, `is_visible`, `rating_avg`, `total_sales`) VALUES
(1, 2, 'Atelier Vance', 'atelier-vance', 'Elena Vance', 'elena@simora.com', '+1-555-0101', '450 Mercer St, New York, NY', 'Contemporary luxury tailoring and everyday essentials.', 'approved', 1, 4.90, 12450.00),
(2, 3, 'Thorne & Co.', 'thorne-co', 'Marcus Thorne', 'marcus@simora.com', '+1-555-0102', '820 Melrose Ave, Los Angeles, CA', 'Minimalist footwear, leather goods, and modern menswear.', 'approved', 1, 4.80, 9820.00),
(3, 4, 'Aria Studio', 'aria-studio', 'Aria Chen', 'aria@simora.com', '+1-555-0103', '120 Newbury St, Boston, MA', 'Handcrafted accessories and silk scarves.', 'pending', 0, 0.00, 0.00);

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `icon`, `sort_order`) VALUES
(1, NULL, 'New Arrivals', 'new-arrivals', 'fa-star', 1),
(2, NULL, 'Women', 'women', 'fa-person-dress', 2),
(3, NULL, 'Men', 'men', 'fa-shirt', 3),
(4, NULL, 'Dresses', 'dresses', 'fa-vest', 4),
(5, NULL, 'Tops', 'tops', 'fa-tshirt', 5),
(6, NULL, 'Bottoms', 'bottoms', 'fa-socks', 6),
(7, NULL, 'Outerwear', 'outerwear', 'fa-coat-arms', 7),
(8, NULL, 'Accessories', 'accessories', 'fa-bag-shopping', 8),
(9, NULL, 'Shoes', 'shoes', 'fa-shoe-prints', 9),
(10, NULL, 'Sale', 'sale', 'fa-tag', 10);

INSERT INTO `products` (`id`, `seller_id`, `category_id`, `name`, `slug`, `sku`, `brand`, `short_description`, `description`, `regular_price`, `sale_price`, `stock_qty`, `status`, `is_featured`, `is_trending`, `is_new_arrival`, `rating_avg`, `rating_count`, `sales_count`) VALUES
(1, 1, 7, 'Oversized Lavender Blazer', 'oversized-lavender-blazer', 'SIM-BLZ-001', 'Atelier Vance', 'Relaxed fit blazer in premium fabric. Perfect for layering and versatile looks.', 'Crafted from breathable Italian wool-blend twill with structured shoulders and horn buttons.', 119.00, 89.00, 35, 'active', 1, 1, 1, 4.90, 24, 142),
(2, 2, 3, 'Cotton Polo Shirt', 'cotton-polo-shirt', 'SIM-PLO-002', 'Thorne & Co.', 'Breathable cotton polo with a tailored fit. Classic style for every occasion.', '100% organic pique cotton with ribbed collar and mother-of-pearl buttons.', 65.00, 49.00, 50, 'active', 1, 1, 1, 4.80, 18, 98),
(3, 1, 4, 'Floral Wrap Dress', 'floral-wrap-dress', 'SIM-DRS-003', 'Atelier Vance', 'Elegant wrap dress with floral print. Lightweight & feminine.', 'Flowing midi silhouette with adjustable waist tie and flutter sleeves.', 95.00, 79.00, 28, 'active', 1, 1, 1, 4.90, 31, 115),
(4, 2, 9, 'Minimal Leather Sneakers', 'minimal-leather-sneakers', 'SIM-SNK-004', 'Thorne & Co.', 'Clean, comfortable sneakers for your everyday hustle. Step in style.', 'Full-grain calfskin upper with cushioned OrthoLite insole and stitched rubber cupsole.', 89.00, 69.00, 42, 'active', 1, 1, 1, 4.70, 42, 210),
(5, 1, 5, 'Silk Blend Camisole', 'silk-blend-camisole', 'SIM-TOP-005', 'Atelier Vance', 'Lustrous silk-satin camisole with delicate adjustable straps.', 'Effortless day-to-night layering piece.', 58.00, NULL, 40, 'active', 1, 0, 1, 4.60, 12, 64),
(6, 2, 6, 'Tailored Pleated Trousers', 'tailored-pleated-trousers', 'SIM-BTM-006', 'Thorne & Co.', 'High-waisted relaxed trousers with crisp front pleats.', 'Soft drape suiting fabric with concealed hook-and-bar closure.', 110.00, 89.00, 30, 'active', 1, 1, 0, 4.80, 19, 87),
(7, 1, 8, 'Structured Leather Tote', 'structured-leather-tote', 'SIM-ACC-007', 'Atelier Vance', 'Spacious everyday tote with padded laptop sleeve.', 'Pebbled vegan leather with gold-tone hardware.', 145.00, 119.00, 22, 'active', 1, 1, 1, 4.90, 27, 130),
(8, 2, 7, 'Merino Wool Overcoat', 'merino-wool-overcoat', 'SIM-OUT-008', 'Thorne & Co.', 'Double-breasted overcoat in brushed merino wool.', 'Timeless winter staple with satin lining.', 260.00, 210.00, 15, 'active', 1, 0, 1, 4.90, 14, 53),
(9, 1, 2, 'Cashmere Ribbed Cardigan', 'cashmere-ribbed-cardigan', 'SIM-WMN-009', 'Atelier Vance', 'Ultra-soft Mongolian cashmere cardigan in soft lilac.', 'Relaxed fit with tortoiseshell buttons.', 165.00, 139.00, 20, 'active', 0, 1, 1, 4.80, 22, 76),
(10, 2, 3, 'Linen Relaxed Shirt', 'linen-relaxed-shirt', 'SIM-MEN-010', 'Thorne & Co.', 'Lightweight European flax linen button-down.', 'Pre-washed for immediate softness.', 78.00, NULL, 45, 'active', 0, 1, 1, 4.70, 16, 82),
(11, 1, 4, 'Satin Slip Midi Dress', 'satin-slip-midi-dress', 'SIM-DRS-011', 'Atelier Vance', 'Bias-cut satin slip dress with cowl neckline.', 'Graceful movement for evening occasions.', 135.00, 109.00, 18, 'active', 1, 1, 0, 4.85, 29, 94),
(12, 2, 9, 'Suede Chelsea Boots', 'suede-chelsea-boots', 'SIM-SHS-012', 'Thorne & Co.', 'Water-resistant Italian suede Chelsea boots.', 'Goodyear-welted sole for lasting durability.', 185.00, 149.00, 25, 'active', 0, 1, 0, 4.80, 33, 108),
(13, 1, 8, 'Pearl Drop Earrings', 'pearl-drop-earrings', 'SIM-ACC-013', 'Atelier Vance', 'Freshwater baroque pearl earrings in 18k gold vermeil.', 'Lightweight and hypoallergenic.', 68.00, 54.00, 60, 'active', 0, 0, 1, 4.90, 15, 71),
(14, 2, 6, 'Selvedge Slim Jeans', 'selvedge-slim-jeans', 'SIM-BTM-014', 'Thorne & Co.', '12oz Japanese selvedge denim with 2% stretch.', 'Modern slim-tapered fit.', 128.00, NULL, 38, 'active', 0, 1, 0, 4.75, 21, 89),
(15, 1, 5, 'Poplin Puff-Sleeve Blouse', 'poplin-puff-sleeve-blouse', 'SIM-TOP-015', 'Atelier Vance', 'Crisp cotton poplin blouse with sculptural sleeves.', 'Pairs effortlessly with denim or tailoring.', 84.00, 68.00, 32, 'active', 0, 0, 1, 4.65, 11, 45),
(16, 2, 8, 'Minimalist Chronograph Watch', 'minimalist-chronograph-watch', 'SIM-ACC-016', 'Thorne & Co.', 'Sapphire crystal dress watch with Italian leather strap.', '5ATM water resistance.', 220.00, 179.00, 19, 'active', 1, 1, 1, 4.90, 38, 120),
(17, 1, 7, 'Belted Trench Coat', 'belted-trench-coat', 'SIM-OUT-017', 'Atelier Vance', 'Classic water-repellent cotton gabardine trench.', 'Storm flaps and D-ring waist belt.', 215.00, 175.00, 24, 'active', 1, 0, 1, 4.85, 26, 91),
(18, 2, 5, 'Heavyweight Supima Tee', 'heavyweight-supima-tee', 'SIM-TOP-018', 'Thorne & Co.', '260gsm Supima cotton crewneck t-shirt.', 'Boxy modern drape.', 42.00, 34.00, 80, 'active', 0, 1, 1, 4.80, 44, 230),
(19, 1, 9, 'Strappy Block Heel Sandals', 'strappy-block-heel-sandals', 'SIM-SHS-019', 'Atelier Vance', 'Cushioned footbed sandals with 2-inch block heel.', 'All-day comfort in soft nappa leather.', 115.00, 92.00, 27, 'active', 0, 0, 1, 4.70, 17, 63),
(20, 2, 8, 'Full-Grain Leather Belt', 'full-grain-leather-belt', 'SIM-ACC-020', 'Thorne & Co.', 'Hand-burnished leather belt with brushed nickel buckle.', '35mm width.', 55.00, NULL, 55, 'active', 0, 0, 0, 4.80, 19, 85),
(21, 1, 2, 'Boucle Cropped Jacket', 'boucle-cropped-jacket', 'SIM-WMN-021', 'Atelier Vance', 'Textured French boucle jacket with braided trim.', 'Fully lined.', 158.00, 129.00, 16, 'active', 1, 0, 1, 4.85, 13, 49),
(22, 2, 3, 'Merino Knit Crewneck', 'merino-knit-crewneck', 'SIM-MEN-022', 'Thorne & Co.', 'Fine-gauge extra-fine merino wool sweater.', 'Breathable and pill-resistant.', 98.00, 79.00, 34, 'active', 0, 1, 0, 4.75, 20, 77),
(23, 1, 4, 'Pleated Chiffon Maxi Dress', 'pleated-chiffon-maxi-dress', 'SIM-DRS-023', 'Atelier Vance', 'Sunburst pleated chiffon gown in dusty lavender.', 'Concealed back zip.', 175.00, 139.00, 14, 'active', 1, 1, 1, 4.95, 22, 68),
(24, 2, 9, 'Suede Penny Loafers', 'suede-penny-loafers', 'SIM-SHS-024', 'Thorne & Co.', 'Unlined suede loafers with flexible leather sole.', 'Effortless smart-casual staple.', 155.00, 124.00, 21, 'active', 0, 0, 1, 4.80, 15, 58),
(25, 1, 6, 'Wide-Leg Linen Pants', 'wide-leg-linen-pants', 'SIM-BTM-025', 'Atelier Vance', 'Breezy high-rise wide-leg linen trousers.', 'Elasticated back waist.', 88.00, 69.00, 36, 'active', 0, 1, 1, 4.70, 25, 92),
(26, 2, 7, 'Quilted Field Jacket', 'quilted-field-jacket', 'SIM-OUT-026', 'Thorne & Co.', 'Lightweight recycled-fill quilted jacket.', 'Corduroy collar and snap pockets.', 165.00, 132.00, 23, 'active', 0, 0, 1, 4.75, 18, 61),
(27, 1, 8, 'Silk Twill Neck Scarf', 'silk-twill-neck-scarf', 'SIM-ACC-027', 'Atelier Vance', '100% mulberry silk square scarf with hand-rolled edges.', 'Botanical lavender print.', 62.00, 49.00, 48, 'active', 0, 0, 1, 4.90, 14, 55),
(28, 2, 10, 'Canvas Weekender Bag', 'canvas-weekender-bag', 'SIM-ACC-028', 'Thorne & Co.', 'Heavy-duty waxed canvas duffel with leather straps.', 'Carry-on compliant.', 139.00, 99.00, 20, 'active', 1, 0, 0, 4.85, 31, 112),
(29, 1, 10, 'Ribbed Knit Midi Skirt', 'ribbed-knit-midi-skirt', 'SIM-BTM-029', 'Atelier Vance', 'Sculpting ribbed knit skirt with side slit.', 'Comfortable pull-on waist.', 79.00, 55.00, 29, 'active', 0, 1, 0, 4.70, 16, 73),
(30, 2, 10, 'Polarized Acetate Sunglasses', 'polarized-acetate-sunglasses', 'SIM-ACC-030', 'Thorne & Co.', 'Handcrafted Mazzucchelli acetate frames with UV400 lenses.', 'Includes hard leather case.', 110.00, 79.00, 40, 'active', 1, 1, 1, 4.85, 28, 104);

INSERT INTO `product_images` (`product_id`, `image_path`, `is_primary`, `sort_order`) VALUES
(1, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=600&q=80', 1, 1),
(2, 'https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99?auto=format&fit=crop&w=600&q=80', 1, 1),
(3, 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=600&q=80', 1, 1),
(4, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=600&q=80', 1, 1),
(5, 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=600&q=80', 1, 1),
(6, 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80', 1, 1),
(7, 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80', 1, 1),
(8, 'https://images.unsplash.com/photo-1539533018447-63fcce2678e3?auto=format&fit=crop&w=600&q=80', 1, 1),
(9, 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=600&q=80', 1, 1),
(10, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=600&q=80', 1, 1),
(11, 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80', 1, 1),
(12, 'https://images.unsplash.com/photo-1638247025967-b4e38f787b76?auto=format&fit=crop&w=600&q=80', 1, 1),
(13, 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=600&q=80', 1, 1),
(14, 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=600&q=80', 1, 1),
(15, 'https://images.unsplash.com/photo-1551163943-3f6a855d1153?auto=format&fit=crop&w=600&q=80', 1, 1),
(16, 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?auto=format&fit=crop&w=600&q=80', 1, 1),
(17, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=600&q=80', 1, 1),
(18, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=600&q=80', 1, 1),
(19, 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=600&q=80', 1, 1),
(20, 'https://images.unsplash.com/photo-1624222247344-550fb60583dc?auto=format&fit=crop&w=600&q=80', 1, 1),
(21, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=600&q=80', 1, 1),
(22, 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?auto=format&fit=crop&w=600&q=80', 1, 1),
(23, 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=600&q=80', 1, 1),
(24, 'https://images.unsplash.com/photo-1614252235316-8c857d38b5f4?auto=format&fit=crop&w=600&q=80', 1, 1),
(25, 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80', 1, 1),
(26, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=600&q=80', 1, 1),
(27, 'https://images.unsplash.com/photo-1601924994987-69e26d50dc26?auto=format&fit=crop&w=600&q=80', 1, 1),
(28, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=600&q=80', 1, 1),
(29, 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=600&q=80', 1, 1),
(30, 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=600&q=80', 1, 1);

INSERT INTO `product_variants` (`product_id`, `variant_name`, `color_hex`, `size_label`, `stock_qty`) VALUES
(1, 'Lavender / M', '#B39DDB', 'M', 15),
(1, 'Charcoal / L', '#2D1B4E', 'L', 20),
(2, 'Lilac / M', '#9575CD', 'M', 25),
(2, 'Navy / L', '#1E293B', 'L', 25),
(3, 'Floral Violet / S', '#7E57C2', 'S', 14),
(4, 'Pure White / 42', '#F8FAFC', '42', 22),
(4, 'Obsidian / 43', '#0F172A', '43', 20);

INSERT INTO `coupons` (`code`, `discount_type`, `discount_value`, `min_order_value`, `max_uses`, `expires_at`, `is_active`) VALUES
('SIMORA20', 'percentage', 20.00, 50.00, 500, DATE_ADD(NOW(), INTERVAL 90 DAY), 1),
('WELCOME15', 'fixed', 15.00, 75.00, 1000, DATE_ADD(NOW(), INTERVAL 180 DAY), 1);

INSERT INTO `reviews` (`product_id`, `user_id`, `rating`, `title`, `comment`, `is_verified_purchase`) VALUES
(1, 5, 5, 'Stunning lavender tone!', 'The drape and fabric quality feel truly luxury. Fits true to size.', 1),
(2, 6, 5, 'Best polo I own', 'Soft, breathable, and holds its shape after washing.', 1),
(4, 5, 5, 'So comfortable', 'Clean minimal look that goes with everything.', 1);

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'SimOra'),
('site_tagline', 'Elevate Your Everyday Style'),
('support_email', 'support@simora.com'),
('currency', 'USD'),
('currency_symbol', '$'),
('global_commission_rate', '10.00'),
('tax_rate', '8.00'),
('free_shipping_threshold', '99.00'),
('flat_shipping_fee', '9.99'),
('maintenance_mode', '0');

-- Additional 15 Fake-API Style Products (IDs 31-45)
INSERT INTO `products` (`id`, `seller_id`, `category_id`, `name`, `slug`, `sku`, `brand`, `short_description`, `description`, `regular_price`, `sale_price`, `stock_qty`, `status`, `is_featured`, `is_trending`, `is_new_arrival`, `rating_avg`, `rating_count`, `sales_count`) VALUES
(31, 1, 2, 'Velvet Evening Blazer', 'velvet-evening-blazer', 'SIM-WMN-031', 'Atelier Vance', 'Plush tailored velvet blazer in deep plum.', 'Single-breasted silhouette with satin lapel.', 189.00, 149.00, 20, 'active', 1, 1, 1, 4.90, 19, 62),
(32, 2, 8, 'Wireless ANC Headphones', 'wireless-anc-headphones', 'SIM-ACC-032', 'Thorne & Co.', 'Matte-finish active noise cancelling over-ear headphones.', '40-hour battery life with USB-C fast charging.', 249.00, 199.00, 30, 'active', 1, 1, 1, 4.85, 54, 180),
(33, 1, 8, 'Botanical Soy Candle Set', 'botanical-soy-candle-set', 'SIM-ACC-033', 'Atelier Vance', 'Hand-poured lavender & cedarwood soy candles.', 'Set of 3 ceramic vessels.', 54.00, 42.00, 45, 'active', 0, 1, 1, 4.80, 28, 110),
(34, 2, 9, 'Knit Runner Sneakers', 'knit-runner-sneakers', 'SIM-SHS-034', 'Thorne & Co.', 'Breathable 3D-knit upper with responsive foam sole.', 'Featherweight everyday comfort.', 115.00, 89.00, 38, 'active', 1, 1, 1, 4.75, 36, 145),
(35, 1, 4, 'Linen Tiered Midi Dress', 'linen-tiered-midi-dress', 'SIM-DRS-035', 'Atelier Vance', 'Breezy tiered sundress in 100% European linen.', 'Side pockets and smocked bodice.', 125.00, 98.00, 24, 'active', 1, 0, 1, 4.85, 21, 79),
(36, 2, 3, 'Oxford Button-Down Shirt', 'oxford-button-down-shirt', 'SIM-MEN-036', 'Thorne & Co.', 'Classic brushed cotton Oxford shirt.', 'Tailored fit for office or weekend.', 79.00, 64.00, 50, 'active', 0, 1, 0, 4.70, 29, 102),
(37, 1, 5, 'Ribbed Merino Turtleneck', 'ribbed-merino-turtleneck', 'SIM-TOP-037', 'Atelier Vance', 'Fine-knit merino wool turtleneck in ivory.', 'Soft, warm, and non-itchy.', 95.00, 74.00, 32, 'active', 0, 1, 1, 4.80, 17, 68),
(38, 2, 6, 'Tailored Chino Shorts', 'tailored-chino-shorts', 'SIM-BTM-038', 'Thorne & Co.', '7-inch stretch cotton twill shorts.', 'Garment-dyed for lived-in softness.', 58.00, 45.00, 44, 'active', 0, 0, 1, 4.65, 14, 59),
(39, 1, 8, 'Crossbody Saddle Bag', 'crossbody-saddle-bag', 'SIM-ACC-039', 'Atelier Vance', 'Compact vegan leather saddle bag with adjustable strap.', 'Magnetic flap closure.', 118.00, 94.00, 26, 'active', 1, 1, 1, 4.90, 33, 121),
(40, 2, 7, 'Waterproof Rain Parka', 'waterproof-rain-parka', 'SIM-OUT-040', 'Thorne & Co.', 'Seam-sealed breathable shell parka.', 'Adjustable hood and storm cuffs.', 175.00, 139.00, 22, 'active', 0, 1, 1, 4.80, 23, 84),
(41, 1, 2, 'Pleated Satin Midi Skirt', 'pleated-satin-midi-skirt', 'SIM-WMN-041', 'Atelier Vance', 'Fluid knife-pleated satin skirt in champagne.', 'Elasticated waist.', 89.00, 69.00, 30, 'active', 1, 0, 1, 4.85, 19, 71),
(42, 2, 8, 'Leather Tech Backpack', 'leather-tech-backpack', 'SIM-ACC-042', 'Thorne & Co.', 'Sleek 16-inch laptop backpack in pebbled leather.', 'Luggage pass-through strap.', 195.00, 159.00, 18, 'active', 1, 1, 0, 4.90, 41, 136),
(43, 1, 9, 'Pointed Toe Mule Flats', 'pointed-toe-mule-flats', 'SIM-SHS-043', 'Atelier Vance', 'Soft suede slip-on mules with cushioned insole.', 'Effortless polish.', 98.00, 78.00, 27, 'active', 0, 0, 1, 4.75, 16, 52),
(44, 2, 10, 'Smart Fitness Tracker', 'smart-fitness-tracker', 'SIM-ACC-044', 'Thorne & Co.', 'AMOLED display with heart-rate & sleep tracking.', '7-day battery life.', 129.00, 95.00, 35, 'active', 1, 1, 1, 4.80, 47, 165),
(45, 1, 10, 'Cashmere Travel Wrap', 'cashmere-travel-wrap', 'SIM-ACC-045', 'Atelier Vance', 'Oversized 100% cashmere wrap scarf.', 'Doubles as a travel blanket.', 140.00, 99.00, 25, 'active', 1, 1, 0, 4.95, 29, 97);

INSERT INTO `product_images` (`product_id`, `image_path`, `is_primary`, `sort_order`) VALUES
(31, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=600&q=80', 1, 1),
(32, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80', 1, 1),
(33, 'https://images.unsplash.com/photo-1602874801007-bd458bb1b8b6?auto=format&fit=crop&w=600&q=80', 1, 1),
(34, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80', 1, 1),
(35, 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=600&q=80', 1, 1),
(36, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=600&q=80', 1, 1),
(37, 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=600&q=80', 1, 1),
(38, 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?auto=format&fit=crop&w=600&q=80', 1, 1),
(39, 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=600&q=80', 1, 1),
(40, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=600&q=80', 1, 1),
(41, 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=600&q=80', 1, 1),
(42, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=600&q=80', 1, 1),
(43, 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=600&q=80', 1, 1),
(44, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80', 1, 1),
(45, 'https://images.unsplash.com/photo-1601924994987-69e26d50dc26?auto=format&fit=crop&w=600&q=80', 1, 1);
