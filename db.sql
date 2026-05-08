-- =========================================================
-- Database schema untuk landing page produk
-- Cara import:
--   1. Buat database baru di phpMyAdmin (mis: landingpage_produk)
--   2. Import file ini, atau jalankan: mysql -u root -p landingpage_produk < db.sql
--   3. Sesuaikan kredensial DB di config.php
-- Kredensial admin default:
--   username: admin
--   password: admin123  (segera ubah setelah login pertama!)
-- =========================================================

CREATE DATABASE IF NOT EXISTS `landingpage_produk`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `landingpage_produk`;

-- ---------- Tabel admins ----------
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(64) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun admin default akan di-seed oleh install.php (jalankan sekali setelah import).

-- ---------- Tabel products ----------
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `original_price` DECIMAL(15,2) DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `store_link` VARCHAR(500) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Tabel site_settings (untuk konfigurasi landing page) ----------
CREATE TABLE IF NOT EXISTS `site_settings` (
  `key_name` VARCHAR(64) NOT NULL,
  `value` TEXT,
  PRIMARY KEY (`key_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`key_name`, `value`) VALUES
  ('site_title',        'Toko Produk Pilihan'),
  ('store_description', 'Toko online terpercaya dengan kurasi produk berkualitas dan harga terbaik untuk Anda.'),
  ('hero_headline',     'Produk Berkualitas, Harga Terbaik'),
  ('hero_subtitle',     'Temukan produk pilihan kami dan dapatkan langsung dari toko resmi.'),
  ('whatsapp',          ''),
  ('footer_text',       '© 2026 Toko Produk Pilihan')
ON DUPLICATE KEY UPDATE `key_name` = `key_name`;
