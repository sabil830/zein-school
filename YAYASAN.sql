-- Zein School 1.1.0 Yayasan — Zein Group
-- Migrasi yayasan 3 jenjang (MDT/MTs/MA). Idempoten di MariaDB 10.11.
-- Sebenarnya migrasi berjalan OTOMATIS saat aplikasi dibuka setelah update
-- file dipasang; file ini hanya cadangan manual (phpMyAdmin → Import).
-- Data lama tidak dihapus: kolom baru ber-DEFAULT 'yayasan'.

ALTER TABLE `news` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `events` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `achievements` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `galleries` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `teachers` ADD COLUMN IF NOT EXISTS `jenjang` varchar(60) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `programs` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `plus_ptsp` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `plus_graduations` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
ALTER TABLE `plus_alumni` ADD COLUMN IF NOT EXISTS `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan';
