-- Zein School — Zein Group
-- Migrasi fitur Plus (idempoten, aman dijalankan ulang).
-- Sebenarnya tabel dibuat otomatis saat aplikasi pertama dibuka;
-- file ini untuk pemasangan manual / cadangan.
-- Pondasi: CMS Sekolahku v3.2.0 (MIT) oleh sekolahku.web.id

CREATE TABLE IF NOT EXISTS `plus_ptsp` (
                `id` int unsigned NOT NULL AUTO_INCREMENT,
                `code` varchar(24) NOT NULL,
                `service` varchar(80) NOT NULL,
                `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan',
                `name` varchar(120) NOT NULL,
                `whatsapp` varchar(25) NOT NULL,
                `message` text NOT NULL,
                `attachment` varchar(255) DEFAULT NULL,
                `status` enum('Diterima','Diproses','Selesai','Ditolak') NOT NULL DEFAULT 'Diterima',
                `admin_note` text DEFAULT NULL,
                `ip_address` varchar(45) DEFAULT NULL,
                `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `code` (`code`),
                KEY `idx_ptsp_status` (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `plus_slides` (
                `id` int unsigned NOT NULL AUTO_INCREMENT,
                `title` varchar(160) NOT NULL DEFAULT '',
                `subtitle` varchar(255) NOT NULL DEFAULT '',
                `button_text` varchar(60) NOT NULL DEFAULT '',
                `button_url` varchar(255) NOT NULL DEFAULT '',
                `image` varchar(255) NOT NULL DEFAULT '',
                `sort_order` int NOT NULL DEFAULT 0,
                `is_active` tinyint(1) NOT NULL DEFAULT 1,
                `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_slides_active` (`is_active`,`sort_order`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `plus_graduations` (
                `id` int unsigned NOT NULL AUTO_INCREMENT,
                `nisn` varchar(20) NOT NULL,
                `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan',
                `name` varchar(120) NOT NULL,
                `birth_date` date DEFAULT NULL,
                `class_name` varchar(60) DEFAULT NULL,
                `grad_year` varchar(10) DEFAULT NULL,
                `status` varchar(30) NOT NULL DEFAULT 'Lulus',
                `note` varchar(255) DEFAULT NULL,
                `is_sample` tinyint(1) NOT NULL DEFAULT 0,
                `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `jenjang_nisn` (`jenjang`,`nisn`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `plus_alumni` (
                `id` int unsigned NOT NULL AUTO_INCREMENT,
                `name` varchar(120) NOT NULL,
                `grad_year` varchar(10) NOT NULL,
                `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan',
                `whatsapp` varchar(25) NOT NULL,
                `occupation` varchar(160) DEFAULT NULL,
                `address` varchar(255) DEFAULT NULL,
                `ip_address` varchar(45) DEFAULT NULL,
                `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `plus_news_redirects` (
                `id` int unsigned NOT NULL AUTO_INCREMENT,
                `old_slug` varchar(255) NOT NULL,
                `news_id` int unsigned NOT NULL,
                `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `old_slug` (`old_slug`),
                KEY `idx_redirect_news` (`news_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Kolom wajib ganti password (MySQL 8 tidak mendukung ADD COLUMN IF NOT EXISTS di semua versi; abaikan error bila kolom sudah ada)
-- ALTER TABLE `users` ADD COLUMN `must_change_password` tinyint(1) NOT NULL DEFAULT 0;
-- UPDATE `users` SET `must_change_password`=1 WHERE `username`='administrator';


-- Yayasan 3 jenjang (1.1.0): kolom jenjang tabel konten.
-- Migrasi ini juga berjalan otomatis; lihat YAYASAN.sql.
ALTER TABLE `news` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `events` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `achievements` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `galleries` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `teachers` ADD COLUMN IF NOT EXISTS `jenjang` varchar(60) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `programs` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
