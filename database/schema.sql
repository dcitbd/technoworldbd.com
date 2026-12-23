-- Techno World BD — Complete MySQL/MariaDB Schema (cPanel Ready)
-- Import this file via cPanel -> phpMyAdmin, or use /install.php
-- Admin Login: admin-TWBD / Twbd@2026

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` LONGTEXT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(80) NULL UNIQUE,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `phone` VARCHAR(30) NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','staff','customer','reseller','wholesaler') NOT NULL DEFAULT 'customer',
  `shop_name` VARCHAR(190) NULL,
  `address` TEXT NULL,
  `avatar` VARCHAR(255) NULL,
  `google_id` VARCHAR(190) NULL UNIQUE,
  `email_verified_at` DATETIME NULL,
  `verification_token` VARCHAR(100) NULL,
  `status` ENUM('active','pending','suspended') NOT NULL DEFAULT 'active',
  `last_login_at` DATETIME NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `brands` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(140) NOT NULL UNIQUE,
  `image` VARCHAR(255) NULL,
  `is_weekly_top` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(140) NOT NULL UNIQUE,
  `image` VARCHAR(255) NULL,
  `parent_id` INT UNSIGNED NULL,
  `is_popular` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `variants` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `type` ENUM('color','size') NOT NULL,
  `name` VARCHAR(80) NOT NULL,
  `code` VARCHAR(30) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `products` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `sku` VARCHAR(80) NOT NULL UNIQUE,
  `name` VARCHAR(220) NOT NULL,
  `slug` VARCHAR(240) NOT NULL UNIQUE,
  `brand_id` INT UNSIGNED NULL,
  `category_id` INT UNSIGNED NULL,
  `short_description` TEXT NULL,
  `description` LONGTEXT NULL,
  `image` VARCHAR(255) NULL,
  `gallery` TEXT NULL,
  `regular_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` DECIMAL(12,2) NULL,
  `reseller_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `wholesale_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `wholesale_min_qty` INT NOT NULL DEFAULT 3,
  `stock` INT NOT NULL DEFAULT 0,
  `low_stock_alert` INT NOT NULL DEFAULT 5,
  `variants_json` TEXT NULL,
  `specs_json` TEXT NULL,
  `rating` DECIMAL(3,2) NOT NULL DEFAULT 0.00,
  `review_count` INT NOT NULL DEFAULT 0,
  `sold_count` INT NOT NULL DEFAULT 0,
  `is_trending` TINYINT(1) NOT NULL DEFAULT 0,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_new` TINYINT(1) NOT NULL DEFAULT 1,
  `has_issue` TINYINT(1) NOT NULL DEFAULT 0,
  `issue_note` TEXT NULL,
  `status` ENUM('active','draft','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_products_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `banners` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(180) NOT NULL,
  `subtitle` VARCHAR(255) NULL,
  `image` VARCHAR(255) NOT NULL,
  `link_url` VARCHAR(255) NULL,
  `placement` ENUM('hero_main','grid_top_1','grid_top_2','grid_bottom_1','grid_bottom_2','swiper_notice') NOT NULL DEFAULT 'hero_main',
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ads` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(160) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `link_url` VARCHAR(255) NULL,
  `slot` ENUM('ads1','ads2','ads3','sidebar','popup') NOT NULL DEFAULT 'ads1',
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `landing_pages` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL UNIQUE,
  `hero_image` VARCHAR(255) NULL,
  `content_html` LONGTEXT NULL,
  `product_ids` VARCHAR(255) NULL,
  `status` ENUM('active','draft') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `coupons` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `discount_type` ENUM('percent','fixed') NOT NULL DEFAULT 'percent',
  `discount_value` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `min_order` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `usage_limit` INT NULL,
  `used_count` INT NOT NULL DEFAULT 0,
  `expires_at` DATE NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `couriers` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `api_url` VARCHAR(255) NULL,
  `api_key` VARCHAR(255) NULL,
  `api_secret` VARCHAR(255) NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payment_methods` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `code` VARCHAR(60) NOT NULL UNIQUE,
  `account_number` VARCHAR(100) NULL,
  `instructions` TEXT NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `delivery_areas` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `area_name` VARCHAR(120) NOT NULL,
  `fee` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `estimated_days` VARCHAR(60) NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_number` VARCHAR(50) NOT NULL UNIQUE,
  `user_id` INT UNSIGNED NULL,
  `order_role` ENUM('customer','reseller','wholesaler','guest') NOT NULL DEFAULT 'guest',
  `customer_name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(190) NULL,
  `address` TEXT NOT NULL,
  `delivery_area` VARCHAR(120) NULL,
  `delivery_fee` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `discount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `coupon_code` VARCHAR(50) NULL,
  `total` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `paid_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `due_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` VARCHAR(80) NOT NULL DEFAULT 'cod',
  `payment_trx_id` VARCHAR(120) NULL,
  `courier_name` VARCHAR(120) NULL,
  `tracking_code` VARCHAR(120) NULL,
  `order_status` ENUM('incomplete','pending','confirmed','processing','shipped','delivered','cancelled','returned') NOT NULL DEFAULT 'pending',
  `notes` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NULL,
  `product_name` VARCHAR(220) NOT NULL,
  `variant_info` VARCHAR(150) NULL,
  `unit_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `qty` INT NOT NULL DEFAULT 1,
  `line_total` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `custom_orders` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NULL,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(190) NULL,
  `product_title` VARCHAR(220) NOT NULL,
  `brand_model` VARCHAR(180) NULL,
  `quantity` INT NOT NULL DEFAULT 1,
  `budget` VARCHAR(100) NULL,
  `details` TEXT NULL,
  `status` ENUM('new','quoted','approved','completed','cancelled') NOT NULL DEFAULT 'new',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `carts` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `session_id` VARCHAR(120) NULL,
  `user_id` INT UNSIGNED NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `qty` INT NOT NULL DEFAULT 1,
  `variant_info` VARCHAR(150) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_carts_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `favorites` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `session_id` VARCHAR(120) NULL,
  `user_id` INT UNSIGNED NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_fav_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `reviews` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NULL,
  `reviewer_name` VARCHAR(120) NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL,
  `comment` TEXT NULL,
  `status` ENUM('approved','pending','hidden') NOT NULL DEFAULT 'approved',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `support_messages` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `sender_role` ENUM('user','admin') NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_support_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(190) NULL,
  `phone` VARCHAR(30) NULL,
  `subject` VARCHAR(200) NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `live_visitors` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `session_id` VARCHAR(120) NOT NULL UNIQUE,
  `ip_address` VARCHAR(64) NULL,
  `current_page` VARCHAR(255) NULL,
  `user_agent` VARCHAR(255) NULL,
  `last_seen` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NULL,
  `user_label` VARCHAR(150) NULL,
  `action` VARCHAR(255) NOT NULL,
  `ip_address` VARCHAR(64) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default Website Settings (Editable from Admin Panel)
INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'Techno World BD'),
('site_name_bn', 'টেকনো ওয়ার্ল্ড বি.ডি'),
('tagline', 'ক্যামেরা ও প্রফেশনাল গিয়ারের বিশ্বস্ত ঠিকানা'),
('phone', '+880 1351-003958'),
('email', 'contact@technoworldbd.com'),
('address', 'ঢাকা, বাংলাদেশ'),
('notice_text', 'টেকনো ওয়ার্ল্ড বি.ডি তে স্বাগতম — অরিজিনাল ক্যামেরা, লেন্স ও অ্যাক্সেসরিজ সারা বাংলাদেশে হোম ডেলিভারি।'),
('swiper_notices', '["অরিজিনাল ব্র্যান্ড ওয়ারেন্টি সহ ক্যামেরা ও লেন্স","রিসেলার ও হোলসেলারদের জন্য বিশেষ পাইকারি মূল্য","সারা বাংলাদেশে দ্রুত কুরিয়ার ডেলিভারি"]'),
('facebook_url', 'https://www.facebook.com/technoworlbd'),
('instagram_url', 'https://www.instagram.com/technoworld.bd'),
('tiktok_url', 'https://www.tiktok.com/@technoworldbd?lang=en'),
('youtube_url', 'https://www.youtube.com/@technoworldbd1'),
('whatsapp_url', 'https://wa.me/8801351003958'),
('telegram_url', ''),
('twitter_url', ''),
('linkedin_url', ''),
('messenger_url', ''),
('threads_url', ''),
('pinterest_url', ''),
('google_client_id', ''),
('google_client_secret', ''),
('about_html', '<p>টেকনো ওয়ার্ল্ড বি.ডি (Techno World BD) বাংলাদেশে ক্যামেরা, লেন্স, গিম্বল, ট্রাইপড ও ফটোগ্রাফি অ্যাক্সেসরিজের একটি আধুনিক অনলাইন প্ল্যাটফর্ম। কাস্টমার, রিসেলার এবং হোলসেলারদের জন্য আলাদা প্যানেল ও স্বচ্ছ মূল্যের সুবিধা রয়েছে।</p>'),
('privacy_html', '<p>আমরা আপনার ব্যক্তিগত তথ্য (নাম, মোবাইল নম্বর, ইমেইল এবং ডেলিভারি ঠিকানা) শুধুমাত্র অর্ডার প্রক্রিয়াকরণ, অ্যাকাউন্ট নিরাপত্তা ও গ্রাহক সেবার জন্য ব্যবহার করি। আপনার তথ্য কোনো তৃতীয় পক্ষের কাছে বিক্রি করা হয় না।</p>');

-- Default Admin Account (User ID: admin-TWBD | Password: Twbd@2026)
-- Initial SHA-256 bootstrap hash automatically upgraded to bcrypt on first login or via install.php
INSERT IGNORE INTO `users` (`username`, `name`, `email`, `phone`, `password`, `role`, `email_verified_at`, `status`) VALUES
('admin-TWBD', 'Techno World Admin', 'contact@technoworldbd.com', '01351003958', 'sha256:9f0d8a7b6c5e4d3a:BOOTSTRAP', 'admin', NOW(), 'active');

-- Default Payment Methods
INSERT IGNORE INTO `payment_methods` (`name`, `code`, `account_number`, `instructions`, `status`) VALUES
('ক্যাশ অন ডেলিভারি (COD)', 'cod', '', 'পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন।', 'active'),
('বিকাশ (bKash)', 'bkash', '01351003958', 'Send Money বা Payment করে Transaction ID প্রদান করুন।', 'active'),
('নগদ (Nagad)', 'nagad', '01351003958', 'Send Money করে Transaction ID প্রদান করুন।', 'active'),
('রকেট (Rocket)', 'rocket', '01351003958', 'Payment সম্পন্ন করে Transaction ID প্রদান করুন।', 'active');

-- Default Delivery Areas
INSERT IGNORE INTO `delivery_areas` (`area_name`, `fee`, `estimated_days`, `status`) VALUES
('ঢাকার ভেতরে', 70.00, '১-২ দিন', 'active'),
('ঢাকার বাইরে', 130.00, '২-৪ দিন', 'active');

-- Default Couriers
INSERT IGNORE INTO `couriers` (`name`, `status`) VALUES
('Steadfast Courier', 'active'),
('Pathao Courier', 'active'),
('RedX', 'active'),
('Sundarban Courier', 'active');

-- Default Camera Brands & Categories (ready for admin management)
INSERT IGNORE INTO `brands` (`name`, `slug`, `is_weekly_top`, `sort_order`, `status`) VALUES
('Canon', 'canon', 1, 1, 'active'),
('Sony', 'sony', 1, 2, 'active'),
('Nikon', 'nikon', 1, 3, 'active'),
('Fujifilm', 'fujifilm', 1, 4, 'active'),
('DJI', 'dji', 1, 5, 'active'),
('GoPro', 'gopro', 1, 6, 'active'),
('Sigma', 'sigma', 0, 7, 'active'),
('Tamron', 'tamron', 0, 8, 'active'),
('Godox', 'godox', 0, 9, 'active'),
('Rode', 'rode', 0, 10, 'active');

INSERT IGNORE INTO `categories` (`name`, `slug`, `is_popular`, `sort_order`, `status`) VALUES
('DSLR Camera', 'dslr-camera', 1, 1, 'active'),
('Mirrorless Camera', 'mirrorless-camera', 1, 2, 'active'),
('Action Camera', 'action-camera', 1, 3, 'active'),
('Camera Lens', 'camera-lens', 1, 4, 'active'),
('Gimbal & Stabilizer', 'gimbal-stabilizer', 1, 5, 'active'),
('Drone', 'drone', 1, 6, 'active'),
('Tripod & Monopod', 'tripod-monopod', 0, 7, 'active'),
('Studio Lighting', 'studio-lighting', 0, 8, 'active'),
('Microphone & Audio', 'microphone-audio', 0, 9, 'active'),
('Memory Card & Battery', 'memory-card-battery', 0, 10, 'active');

INSERT IGNORE INTO `variants` (`type`, `name`, `code`) VALUES
('color', 'Matte Black', '#111827'),
('color', 'Graphite Silver', '#64748b'),
('color', 'Lens Blue', '#0284c7'),
('size', 'Body Only', ''),
('size', 'Kit Lens', ''),
('size', 'Standard Pack', '');

SET FOREIGN_KEY_CHECKS = 1;
