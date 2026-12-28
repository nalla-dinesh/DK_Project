-- ============================================================================
-- SHHIMMERSIP AQUA — MySQL / MariaDB Database Schema & Initial Seed Data
-- Compatible with MySQL 8.0+ and MariaDB 10.4+ (XAMPP / Laragon / cPanel)
-- Charset: utf8mb4_unicode_ci | Engine: InnoDB
--
-- Default Admin Login:
--   Email:    admin@shhimmersip.com
--   Password: Admin@1234   (Change immediately after first login!)
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `shhimmersip_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `shhimmersip_db`;

-- ----------------------------------------------------------------------------
-- 1. admins
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `enquiries`;
DROP TABLE IF EXISTS `product_videos`;
DROP TABLE IF EXISTS `product_images`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `gallery_videos`;
DROP TABLE IF EXISTS `gallery_images`;
DROP TABLE IF EXISTS `sliders`;
DROP TABLE IF EXISTS `about_us`;
DROP TABLE IF EXISTS `branches`;
DROP TABLE IF EXISTS `site_settings`;
DROP TABLE IF EXISTS `admins`;

CREATE TABLE `admins` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `last_login_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admins` (`id`, `name`, `email`, `password_hash`, `created_at`, `updated_at`) VALUES
(1, 'Site Administrator', 'admin@shhimmersip.com', '$2y$10$0GPF/lP3OLdbqJEuphTVZutjSL5KhwzMSBRgppaDz3imzkskNqwwq', NOW(), NOW());

-- ----------------------------------------------------------------------------
-- 2. site_settings (single row)
-- ----------------------------------------------------------------------------
CREATE TABLE `site_settings` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `site_name` VARCHAR(150) NOT NULL,
  `tagline` VARCHAR(150) NOT NULL DEFAULT '',
  `company_name` VARCHAR(200) NOT NULL DEFAULT '',
  `description` TEXT DEFAULT NULL,
  `logo` VARCHAR(255) DEFAULT NULL,
  `favicon` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(60) NOT NULL DEFAULT '',
  `email` VARCHAR(150) NOT NULL DEFAULT '',
  `fssai_no` VARCHAR(60) NOT NULL DEFAULT '',
  `whatsapp_number` VARCHAR(30) NOT NULL DEFAULT '',
  `whatsapp_message` VARCHAR(255) NOT NULL DEFAULT '',
  `whatsapp_home_only` TINYINT(1) NOT NULL DEFAULT 0,
  `facebook_url` VARCHAR(255) NOT NULL DEFAULT '',
  `instagram_url` VARCHAR(255) NOT NULL DEFAULT '',
  `youtube_url` VARCHAR(255) NOT NULL DEFAULT '',
  `linkedin_url` VARCHAR(255) NOT NULL DEFAULT '',
  `twitter_url` VARCHAR(255) NOT NULL DEFAULT '',
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` VALUES
(1, 'SHHIMMERSIP AQUA', 'Love For Purity', 'Vishwapream Foods pvt ltd',
 'Delivering pure, safe, and hygienically packaged drinking water with added minerals for everyday hydration across homes, offices, hospitality, and events.',
 'logo.png', 'favicon.png', '+91 80558 07523', 'vishwapream123@gmail.com', '11525999000483',
 '918055807523', 'Hello SHHIMMERSIP AQUA! I would like to enquire about packaged drinking water supply.',
 0, '', '', '', '', '', NOW());

-- ----------------------------------------------------------------------------
-- 3. branches (multiple locations)
-- ----------------------------------------------------------------------------
CREATE TABLE `branches` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) NOT NULL,
  `label_badge` VARCHAR(60) NOT NULL DEFAULT 'Branch',
  `address` TEXT NOT NULL,
  `city` VARCHAR(100) NOT NULL DEFAULT '',
  `state` VARCHAR(100) NOT NULL DEFAULT 'Maharashtra',
  `pincode` VARCHAR(20) NOT NULL DEFAULT '',
  `phone` VARCHAR(60) NOT NULL DEFAULT '',
  `email` VARCHAR(150) NOT NULL DEFAULT '',
  `map_embed_url` TEXT DEFAULT NULL,
  `map_query` VARCHAR(255) NOT NULL DEFAULT '',
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `branches` VALUES
(1, 'Head Office — Latur', 'Head Office', 'Vishwapream Building, Uttam Nagar / Soni Colony, Latur', 'Latur', 'Maharashtra', '413512', '+91 80558 07523', 'vishwapream123@gmail.com', '', 'Latur Maharashtra 413512', 1, 1, 1, NOW(), NOW()),
(2, 'Manufacturing Plant — Nilanga', 'Plant', 'Chincholi Road, At Panchincholi, Tq. Nilanga, Dist. Latur', 'Nilanga, Latur', 'Maharashtra', '413521', '+91 80558 87523', 'vishwapream123@gmail.com', '', 'Panchincholi Nilanga Latur Maharashtra 413521', 0, 2, 1, NOW(), NOW()),
(3, 'Regional Distribution Desk — Pune', 'Branch', '123 Pure Water Road, Pune (update from Admin Settings)', 'Pune', 'Maharashtra', '411001', '+91 80558 07523', 'vishwapream123@gmail.com', '', 'Pune Maharashtra 411001', 0, 3, 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- 4. about_us (single row)
-- ----------------------------------------------------------------------------
CREATE TABLE `about_us` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_title` VARCHAR(150) NOT NULL DEFAULT 'About Us',
  `banner_image` VARCHAR(255) DEFAULT NULL,
  `heading` VARCHAR(200) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `feature_image` VARCHAR(255) DEFAULT NULL,
  `mission` TEXT DEFAULT NULL,
  `vision` TEXT DEFAULT NULL,
  `values_title` VARCHAR(200) NOT NULL DEFAULT '',
  `values_text` TEXT DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `about_us` VALUES
(1, 'About Us', 'banner.jpg', 'Delivering Pure & Safe Drinking Water',
 'SHHIMMERSIP AQUA, crafted by Vishwapream Foods pvt ltd, is committed to providing clean, safe, and hygienically packaged drinking water enriched with balanced added minerals.\n\nEvery bottle goes through multi-stage purification including micro-filtration, reverse osmosis, mineral balancing, UV treatment, and ozonisation inside a modern, automated bottling facility with minimal human contact.\n\nWhether you need compact event bottles, convenient travel packs, everyday family 1-litre bottles, or bulk commercial supply, our promise stays unchanged: Love For Purity in every single drop.',
 'facility.jpg',
 'To deliver safe, refreshing, and hygienically packaged drinking water with consistent quality, balanced minerals, and dependable service to every customer.',
 'To become a trusted, responsible hydration brand recognized for manufacturing hygiene, transparency, and community wellness across Maharashtra and beyond.',
 'Quality | Hygiene | Trust | Responsibility',
 'Strict batch-wise laboratory testing, food-grade recyclable PET packaging, automated touch-free filling, and honest service for distributors, retailers, and families.',
 NOW());

-- ----------------------------------------------------------------------------
-- 5. sliders
-- ----------------------------------------------------------------------------
CREATE TABLE `sliders` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `image` VARCHAR(255) NOT NULL,
  `eyebrow` VARCHAR(120) NOT NULL DEFAULT '',
  `title` VARCHAR(200) NOT NULL,
  `subtitle` VARCHAR(300) NOT NULL DEFAULT '',
  `theme` VARCHAR(20) NOT NULL DEFAULT 'light',
  `show_badges` TINYINT(1) NOT NULL DEFAULT 0,
  `btn1_text` VARCHAR(80) NOT NULL DEFAULT '',
  `btn1_link` VARCHAR(255) NOT NULL DEFAULT '',
  `btn2_text` VARCHAR(80) NOT NULL DEFAULT '',
  `btn2_link` VARCHAR(255) NOT NULL DEFAULT '',
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sliders` VALUES
(1, 'slide-1.jpg', 'Vishwapream Foods pvt ltd', 'Pure. Fresh. Trusted Drinking Water.', 'Hygienically packaged drinking water with added minerals for everyday hydration — Love For Purity.', 'light', 1, 'Explore Products', '/products', 'Contact Us', '/contact', 1, 1, NOW(), NOW()),
(2, 'slide-2.jpg', 'Balanced Minerals · UV & Ozonised', 'Every Drop Tested For Purity.', 'Available in convenient pack sizes for travel, offices, hospitality, celebrations, and family homes.', 'light', 0, 'Our Quality Process', '/quality', 'View 1 L Bottle', '/products/1l-water-bottle', 2, 1, NOW(), NOW()),
(3, 'slide-3.jpg', 'Modern Automated Bottling', 'Sealed With Hygiene & Care.', 'High-speed rinsing, filling, and tamper-evident capping designed to protect freshness from plant to palm.', 'dark', 0, 'About Our Facility', '/about', 'Photo Gallery', '/gallery/images', 3, 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- 6. gallery_images
-- ----------------------------------------------------------------------------
CREATE TABLE `gallery_images` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `category` VARCHAR(50) NOT NULL DEFAULT 'products',
  `image` VARCHAR(255) NOT NULL,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `gallery_images` VALUES
(1, 'SHHIMMERSIP AQUA 1 L Bottle', 'products', 'bottle-1l.jpg', 1, 1, NOW(), NOW()),
(2, 'SHHIMMERSIP AQUA 500 ml Bottle', 'products', 'bottle-500ml.jpg', 2, 1, NOW(), NOW()),
(3, 'Product Lineup Trio', 'products', 'products-trio.jpg', 3, 1, NOW(), NOW()),
(4, 'Automated Bottling Conveyor', 'manufacturing', 'bottling-line.jpg', 4, 1, NOW(), NOW()),
(5, 'Stainless Steel Purification Tanks', 'manufacturing', 'gallery-tanks.jpg', 5, 1, NOW(), NOW()),
(6, 'Water Quality Testing Lab', 'lab', 'quality-lab.jpg', 6, 1, NOW(), NOW()),
(7, 'In-House Lab Analysis & TDS Check', 'lab', 'gallery-lab-tech.jpg', 7, 1, NOW(), NOW()),
(8, 'Shrink-Wrapped Dispatch Cartons', 'facility', 'gallery-cartons.jpg', 8, 1, NOW(), NOW()),
(9, 'Distribution Fleet & Delivery Truck', 'events', 'gallery-truck.jpg', 9, 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- 7. gallery_videos
-- ----------------------------------------------------------------------------
CREATE TABLE `gallery_videos` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `youtube_url` VARCHAR(255) NOT NULL,
  `youtube_id` VARCHAR(20) NOT NULL,
  `thumbnail` VARCHAR(255) DEFAULT NULL,
  `duration` VARCHAR(20) NOT NULL DEFAULT '',
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `gallery_videos` VALUES
(1, 'Inside Our Automated Bottling Process', 'Sample YouTube embed — update with your official SHHIMMERSIP AQUA plant tour video URL from Admin -> Video Gallery.', 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 'M7lc1UVf-VE', 'vid-manufacturing.jpg', '02:15', 1, 1, NOW(), NOW()),
(2, 'Multi-Stage Purification & Quality Lab', 'Discover how every batch is treated with RO, UV, ozonisation, and balanced minerals for safe drinking water.', 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 'M7lc1UVf-VE', 'vid-quality.jpg', '01:48', 2, 1, NOW(), NOW()),
(3, 'SHHIMMERSIP AQUA Pack Sizes Overview', 'From compact event bottles to 1 L everyday packs — find the right hydration pack for your need.', 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 'M7lc1UVf-VE', 'vid-products.jpg', '01:22', 3, 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- 8. products
-- ----------------------------------------------------------------------------
CREATE TABLE `products` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(180) NOT NULL,
  `slug` VARCHAR(190) NOT NULL,
  `pack_size` VARCHAR(50) NOT NULL,
  `badge_label` VARCHAR(60) NOT NULL DEFAULT '',
  `short_tagline` VARCHAR(220) NOT NULL DEFAULT '',
  `description` TEXT DEFAULT NULL,
  `shelf_life` VARCHAR(120) NOT NULL DEFAULT 'Best before 6 months from manufacture',
  `bottle_type` VARCHAR(120) NOT NULL DEFAULT 'Food-grade 100% recyclable PET',
  `purification` VARCHAR(180) NOT NULL DEFAULT 'RO + UV Treated + Ozonised',
  `ingredients` VARCHAR(255) NOT NULL DEFAULT 'Treated Water, Added Minerals (MgSO4, KHCO3)',
  `best_for` VARCHAR(200) NOT NULL DEFAULT '',
  `case_pack` VARCHAR(100) NOT NULL DEFAULT '',
  `mrp` VARCHAR(50) NOT NULL DEFAULT '',
  `recycle_note` VARCHAR(200) NOT NULL DEFAULT 'Crush the bottle after use. Recycle value Rs. 15/kg in MH.',
  `sodium_mg` VARCHAR(30) NOT NULL DEFAULT '0.2 – 0.3 mg',
  `potassium_mg` VARCHAR(30) NOT NULL DEFAULT '0.1 mg',
  `magnesium_mg` VARCHAR(30) NOT NULL DEFAULT '0.5 – 0.6 mg',
  `calcium_mg` VARCHAR(30) NOT NULL DEFAULT '1.2 – 1.5 mg',
  `cover_image` VARCHAR(255) DEFAULT NULL,
  `bottle_scale` VARCHAR(30) NOT NULL DEFAULT 'bottle-scale-lg',
  `pdf_file` VARCHAR(255) DEFAULT NULL,
  `pdf_title` VARCHAR(180) NOT NULL DEFAULT '',
  `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` VALUES
(1, '250 ml Water Bottle', '250ml-water-bottle', '250 ml', 'Events & Hospitality',
 'Compact single-serve bottle ideal for weddings, conferences, and hospitality.',
 'Designed for zero-wastage serving at events, corporate boardrooms, weddings, and hospitality counters.\n\nEach compact bottle contains hygienically packaged drinking water with added minerals, UV treated and ozonised, sealed with a tamper-evident blue cap. (Confirm exact small-pack net quantity 200 ml / 250 ml from Admin -> Products.)',
 'Best before 6 months from manufacture', 'Food-grade 100% recyclable PET', 'RO + UV Treated + Ozonised',
 'Treated Water, Added Minerals (Magnesium Sulphate, Potassium Bicarbonate)',
 'Weddings, Conferences, Corporate Meetings, Hospitality', '24 / 48 Bottles per case (confirm)', 'Rs. 6 (confirm)',
 'Crush the bottle after use. Recycle value Rs. 15/kg in Maharashtra.',
 '0.2 – 0.3 mg', '0.1 mg', '0.5 – 0.6 mg', '1.2 – 1.5 mg',
 'bottle-250ml.jpg', 'bottle-scale-sm', 'brochure-250ml.pdf', '250 ml Product Specification Sheet (PDF)', 1, 1, 1, NOW(), NOW()),

(2, '500 ml Water Bottle', '500ml-water-bottle', '500 ml', 'On-The-Go',
 'Handy hydration companion for travel, commute, workouts, and retail.',
 'Balanced portability meets crisp, refreshing taste. The SHHIMMERSIP AQUA 500 ml bottle fits easily into backpacks, car cup holders, and office desks.\n\nProcessed through our multi-stage RO, UV, and ozonisation line with carefully added minerals for clean everyday refreshment.',
 'Best before 6 months from manufacture', 'Food-grade 100% recyclable PET', 'RO + UV Treated + Ozonised',
 'Treated Water, Added Minerals (Magnesium Sulphate, Potassium Bicarbonate)',
 'Daily Travel, Commuters, Gyms, Retail Stores, Offices', '24 Bottles per case', 'Rs. 10 (confirm)',
 'Crush the bottle after use. Recycle value Rs. 15/kg in Maharashtra.',
 '0.2 – 0.3 mg', '0.1 mg', '0.5 – 0.6 mg', '1.2 – 1.5 mg',
 'bottle-500ml.jpg', 'bottle-scale-md', 'brochure-500ml.pdf', '500 ml Product Specification Sheet (PDF)', 1, 2, 1, NOW(), NOW()),

(3, '1 L Water Bottle', '1l-water-bottle', '1 Litre', 'Most Popular',
 'Our flagship everyday pack for families, dining, travel, and workplaces.',
 'SHHIMMERSIP AQUA 1 Litre is our bestselling pack size, trusted by families, restaurants, hotels, offices, and long-distance travellers.\n\nWith our signature ergonomic fluted grip, deep sapphire-blue branding, and UV-treated, ozonised mineral water, every bottle delivers consistent purity and great taste.',
 'Best before 6 months from manufacture', 'Food-grade 100% recyclable PET', 'RO + UV Treated + Ozonised',
 'Treated Water, Added Minerals (Magnesium Sulphate, Potassium Bicarbonate)',
 'Homes, Restaurants, Hotels, Travel, Wholesale & Retail', '12 Bottles per case', 'Rs. 20 (confirm)',
 'Crush the bottle after use. Recycle value Rs. 15/kg in Maharashtra.',
 '0.2 – 0.3 mg', '0.1 mg', '0.5 – 0.6 mg', '1.2 – 1.5 mg',
 'bottle-1l.jpg', 'bottle-scale-lg', 'brochure-1l.pdf', '1 L Product Specification Sheet (PDF)', 1, 3, 1, NOW(), NOW()),

(4, '2 L Water Bottle', '2l-water-bottle', '2 Litre', 'Family & Sharing',
 'Generous sharing pack for family dining, road trips, and small gatherings.',
 'Ideal for family meals, highway road trips, clinics, and shared workspaces. The 2 Litre pack reduces single-bottle usage while providing the same crisp, mineral-balanced SHHIMMERSIP AQUA quality.\n\n(Note: If 2 L is not yet in production, you can disable or delete this SKU anytime from Admin -> Products.)',
 'Best before 6 months from manufacture', 'Food-grade 100% recyclable PET', 'RO + UV Treated + Ozonised',
 'Treated Water, Added Minerals (Magnesium Sulphate, Potassium Bicarbonate)',
 'Family Dining, Road Trips, Small Gatherings, Clinics', '9 Bottles per case (confirm)', 'Rs. 30 (confirm)',
 'Crush the bottle after use. Recycle value Rs. 15/kg in Maharashtra.',
 '0.2 – 0.3 mg', '0.1 mg', '0.5 – 0.6 mg', '1.2 – 1.5 mg',
 'bottle-2l.jpg', 'bottle-scale-xl', 'brochure-2l.pdf', '2 L Product Specification Sheet (PDF)', 1, 4, 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- 9. product_images
-- ----------------------------------------------------------------------------
CREATE TABLE `product_images` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT(11) UNSIGNED NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `caption` VARCHAR(200) NOT NULL DEFAULT '',
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_product_images_product_id` (`product_id`),
  CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `product_images` VALUES
(1, 1, '250ml-real.jpg', 'Actual small-bottle label photograph', 1, NOW()),
(2, 1, '250ml-trio.jpg', 'SHHIMMERSIP AQUA range comparison', 2, NOW()),
(3, 2, '500ml-real.jpg', 'Actual 500 ml bottle photograph', 1, NOW()),
(4, 2, '500ml-lineup.jpg', 'Multi-pack 500 ml lineup', 2, NOW()),
(5, 3, '1l-real.jpg', 'Actual 1 L bottle photograph', 1, NOW()),
(6, 3, '1l-trio.jpg', 'Complete SHHIMMERSIP AQUA family', 2, NOW()),
(7, 4, '2l-trio.jpg', 'Family sharing pack overview', 1, NOW());

-- ----------------------------------------------------------------------------
-- 10. product_videos
-- ----------------------------------------------------------------------------
CREATE TABLE `product_videos` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT(11) UNSIGNED NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `youtube_url` VARCHAR(255) NOT NULL,
  `youtube_id` VARCHAR(20) NOT NULL,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_product_videos_product_id` (`product_id`),
  CONSTRAINT `fk_product_videos_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `product_videos` VALUES
(1, 3, 'How Our 1 L Bottle Is Filled & Sealed', 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 'M7lc1UVf-VE', 1, NOW()),
(2, 2, '500 ml Bottle Quality & Mineral Check', 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 'M7lc1UVf-VE', 1, NOW()),
(3, 1, 'Event & Hospitality Packaging Demo', 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 'M7lc1UVf-VE', 1, NOW());

-- ----------------------------------------------------------------------------
-- 11. enquiries (contact form inbox)
-- ----------------------------------------------------------------------------
CREATE TABLE `enquiries` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `mobile` VARCHAR(40) NOT NULL,
  `email` VARCHAR(150) NOT NULL DEFAULT '',
  `subject` VARCHAR(180) NOT NULL DEFAULT 'General Enquiry',
  `product_id` INT(11) UNSIGNED DEFAULT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `ip_address` VARCHAR(45) NOT NULL DEFAULT '',
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_enquiries_product_id` (`product_id`),
  CONSTRAINT `fk_enquiries_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `enquiries` VALUES
(1, 'Rahul Deshmukh', '+91 98220 12345', 'rahul.sample@example.com', 'Wholesale & Distributorship Enquiry', 3, 'Sample enquiry record: Interested in stocking 1 L and 500 ml cases (100 cases/month). Please share dealer rates.', 0, '127.0.0.1', NOW());

SET FOREIGN_KEY_CHECKS = 1;
