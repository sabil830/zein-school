-- MySQL dump 10.13  Distrib 8.4.11, for Linux (x86_64)
--
-- Host: localhost    Database: sekolahku_db
-- ------------------------------------------------------
-- Server version	8.4.11-0ubuntu0.26.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `achievements`
--

DROP TABLE IF EXISTS `achievements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `achievements` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `student_name` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `class_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `achievement` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `year` year DEFAULT NULL,
  `medal` enum('gold','silver','bronze') COLLATE utf8mb4_general_ci DEFAULT 'gold',
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `achievements`
--

LOCK TABLES `achievements` WRITE;
/*!40000 ALTER TABLE `achievements` DISABLE KEYS */;
/*!40000 ALTER TABLE `achievements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_messages_read` (`is_read`),
  KEY `idx_messages_created` (`created_at`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `downloads`
--

DROP TABLE IF EXISTS `downloads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `downloads` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `url` varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  `file_size` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` int unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_downloads_category` (`category`),
  KEY `idx_downloads_sort_order` (`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `downloads`
--

LOCK TABLES `downloads` WRITE;
/*!40000 ALTER TABLE `downloads` DISABLE KEYS */;
/*!40000 ALTER TABLE `downloads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `location` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` tinyint unsigned DEFAULT '0',
  `status` enum('upcoming','ongoing','completed','cancelled') COLLATE utf8mb4_general_ci DEFAULT 'upcoming',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_events_date` (`event_date`),
  KEY `idx_events_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `extracurriculars`
--

DROP TABLE IF EXISTS `extracurriculars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `extracurriculars` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `icon` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'star',
  `icon_color` varchar(7) COLLATE utf8mb4_general_ci DEFAULT '#14b8a6',
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `extracurriculars`
--

LOCK TABLES `extracurriculars` WRITE;
/*!40000 ALTER TABLE `extracurriculars` DISABLE KEYS */;
/*!40000 ALTER TABLE `extracurriculars` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faq` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `answer` text COLLATE utf8mb4_general_ci NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faq`
--

LOCK TABLES `faq` WRITE;
/*!40000 ALTER TABLE `faq` DISABLE KEYS */;
/*!40000 ALTER TABLE `faq` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galleries` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `caption` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT '0',
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int unsigned DEFAULT NULL,
  `title` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `target` enum('_self','_blank') COLLATE utf8mb4_general_ci DEFAULT '_self',
  `icon` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `section_key` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` int unsigned DEFAULT '0',
  `status` tinyint(1) DEFAULT '1',
  `type` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'custom',
  `page_id` int unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  KEY `page_id` (`page_id`),
  CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `menu_items_ibfk_2` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_items`
--

LOCK TABLES `menu_items` WRITE;
/*!40000 ALTER TABLE `menu_items` DISABLE KEYS */;
INSERT INTO `menu_items` VALUES (1,NULL,'Beranda','','_self',NULL,NULL,0,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(2,NULL,'Profil','#profile','_self',NULL,'profile',1,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(3,NULL,'Program','#programs','_self',NULL,'programs',2,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(4,NULL,'Berita','news','_self',NULL,NULL,3,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(5,NULL,'Kontak','#contact','_self',NULL,'contact',4,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(6,NULL,'Lainnya','#','_self',NULL,NULL,5,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(7,6,'Pengajar','#teachers','_self',NULL,'teachers',0,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(8,6,'Prestasi','#achievements','_self',NULL,'achievements',1,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(9,6,'Ekstrakurikuler','#extracurriculars','_self',NULL,'extracurriculars',2,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(10,6,'Testimoni','#testimonials','_self',NULL,'testimonials',3,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(11,6,'Galeri','#gallery','_self',NULL,'gallery',4,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(12,6,'Agenda','#events','_self',NULL,'events',5,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(13,6,'FAQ','#faq','_self',NULL,'faq',6,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39'),(14,6,'Download','downloads','_self',NULL,NULL,7,1,'system',NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39');
/*!40000 ALTER TABLE `menu_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `news` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tags` json DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_general_ci,
  `content` longtext COLLATE utf8mb4_general_ci,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `author` varchar(100) COLLATE utf8mb4_general_ci DEFAULT 'Admin',
  `published_at` datetime DEFAULT NULL,
  `status` enum('draft','published','archived') COLLATE utf8mb4_general_ci DEFAULT 'draft',
  `is_featured` tinyint(1) DEFAULT '0',
  `meta_title` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `meta_description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `view_count` int unsigned DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_news_status` (`status`),
  KEY `idx_news_published` (`published_at`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news`
--

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
INSERT INTO `news` VALUES (1,'Pengumuman','[\"spmb\", \"pendaftaran\", \"siswa-baru\"]','Pendaftaran SPMB Tahun Ajaran 2026/2027 Telah Dibuka','pendaftaran-spmb-tahun-ajaran-2026-2027-telah-dibuka','Penerimaan Peserta Didik Baru (SPMB) MDT, MTs, dan MA Sabilul Muttaqin tahun ajaran 2026/2027 telah dibuka. Simak informasi lengkapnya di halaman PPDB.','<p>Yayasan Sabilul Muttaqin membuka pendaftaran Penerimaan Peserta Didik Baru (SPMB) untuk MDT, MTs, dan MA tahun ajaran 2026/2027. Informasi jadwal, persyaratan, dan cara mendaftar dapat dilihat di halaman PPDB website ini atau menghubungi madrasah.</p>',NULL,'Admin','2026-06-01 07:00:00','published',0,NULL,NULL,0,'2026-10-30 23:03:39','2026-10-30 23:03:39');
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news_comments`
--

DROP TABLE IF EXISTS `news_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `news_comments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `news_id` int unsigned NOT NULL,
  `parent_id` int unsigned DEFAULT NULL,
  `name` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `comment` text COLLATE utf8mb4_general_ci NOT NULL,
  `is_approved` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `news_id` (`news_id`),
  KEY `parent_id` (`parent_id`),
  KEY `idx_comments_approved` (`is_approved`),
  KEY `idx_comments_created` (`created_at`,`id`),
  CONSTRAINT `news_comments_ibfk_1` FOREIGN KEY (`news_id`) REFERENCES `news` (`id`) ON DELETE CASCADE,
  CONSTRAINT `news_comments_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `news_comments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news_comments`
--

LOCK TABLES `news_comments` WRITE;
/*!40000 ALTER TABLE `news_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `news_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_general_ci,
  `excerpt` text COLLATE utf8mb4_general_ci,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_general_ci DEFAULT 'draft',
  `meta_title` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `meta_description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `programs`
--

DROP TABLE IF EXISTS `programs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `programs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `icon` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'star',
  `link_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link_text` varchar(100) COLLATE utf8mb4_general_ci DEFAULT 'Selengkapnya',
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `programs`
--

LOCK TABLES `programs` WRITE;
/*!40000 ALTER TABLE `programs` DISABLE KEYS */;
/*!40000 ALTER TABLE `programs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `value` text COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'site_name','Yayasan Sabilul Muttaqin','2026-10-30 23:03:39','2026-10-30 23:03:39'),(2,'site_tagline','Where Tomorrow''s Leaders Come Together','2026-10-30 23:03:39','2026-10-30 23:03:39'),(3,'site_description','Website resmi Yayasan Sabilul Muttaqin — MDT, MTs, dan MA — Pengabuan, Tanjung Jabung Barat, Jambi.','2026-10-30 23:03:39','2026-10-30 23:03:39'),(4,'site_logo_text','Yayasan Sabilul Muttaqin','2026-10-30 23:03:39','2026-10-30 23:03:39'),(5,'site_logo_icon','graduation-cap','2026-10-30 23:03:39','2026-10-30 23:03:39'),(6,'site_url','','2026-10-30 23:03:39','2026-10-30 23:03:39'),(7,'contact_phone','085229664661','2026-10-30 23:03:39','2026-10-30 23:03:39'),(8,'contact_email','sabilulmuttaqin59@gmail.com','2026-10-30 23:03:39','2026-10-30 23:03:39'),(9,'contact_address','Jl. Simpang Raya Parit 12, Karya Maju, Pengabuan, Tanjung Jabung Barat, Jambi','2026-10-30 23:03:39','2026-10-30 23:03:39'),(10,'contact_hours','Senin–Jumat: 07.00–15.30 WIB · Sabtu: 08.00–11.00 WIB','2026-10-30 23:03:39','2026-10-30 23:03:39'),(11,'social_facebook','','2026-10-30 23:03:39','2026-10-30 23:03:39'),(12,'social_instagram','','2026-10-30 23:03:39','2026-10-30 23:03:39'),(13,'social_youtube','','2026-10-30 23:03:39','2026-10-30 23:03:39'),(14,'social_tiktok','','2026-10-30 23:03:39','2026-10-30 23:03:39'),(15,'meta_author','Yayasan Sabilul Muttaqin','2026-10-30 23:03:39','2026-10-30 23:03:39'),(16,'meta_keywords','yayasan sabilul muttaqin, mdt, mts, ma, pengabuan, tanjung jabung barat, ppdb','2026-10-30 23:03:39','2026-10-30 23:03:39'),(17,'meta_description','Website resmi Yayasan Sabilul Muttaqin — MDT, MTs, dan MA — Pengabuan, Tanjung Jabung Barat, Jambi.','2026-10-30 23:03:39','2026-10-30 23:03:39'),(18,'hero_badge','Yayasan Sabilul Muttaqin · Pengabuan','2026-10-30 23:03:39','2026-10-30 23:03:39'),(19,'hero_title','Tumbuh Berilmu, Tegak Berkarakter.','2026-10-30 23:03:39','2026-10-30 23:03:39'),(20,'hero_subtitle','Selamat datang di website resmi Yayasan Sabilul Muttaqin: MDT, MTs, dan MA dalam satu atap di Dusun Simpang Raya, Desa Karya Maju, Kecamatan Pengabuan, Kabupaten Tanjung Jabung Barat.','2026-10-30 23:03:39','2026-10-30 23:03:39'),(21,'hero_btn_primary_text','Daftar SPMB','2026-10-30 23:03:39','2026-10-30 23:03:39'),(22,'hero_btn_primary_url','#spmb','2026-10-30 23:03:39','2026-10-30 23:03:39'),(23,'hero_btn_secondary_text','Jelajahi Sekolah','2026-10-30 23:03:39','2026-10-30 23:03:39'),(24,'hero_btn_secondary_url','profile','2026-10-30 23:03:39','2026-10-30 23:03:39'),(25,'spmb_url','ppdb','2026-10-30 23:03:39','2026-10-30 23:03:39'),(26,'hero_stats','[{\"label\":\"Siswa\",\"value\":\"-\",\"icon\":\"user-graduate\"},{\"label\":\"Guru & Tendik\",\"value\":\"-\",\"icon\":\"chalkboard-teacher\"},{\"label\":\"Prestasi\",\"value\":\"-\",\"icon\":\"trophy\"}]','2026-10-30 23:03:39','2026-10-30 23:03:39'),(27,'principal','{\"name\":\"Diisi admin\",\"photo\":\"\",\"role\":\"Ketua Yayasan\",\"role_title\":\"Ketua Yayasan\",\"quote\":\"Pendidikan merupakan tiket untuk masa depan.\",\"welcome_message\":\"Assalamu\u2019alaikum warahmatullahi wabarakatuh. Selamat datang di website resmi Yayasan Sabilul Muttaqin.\",\"sambutan\":\"Assalamu\u2019alaikum warahmatullahi wabarakatuh. Selamat datang di website resmi Yayasan Sabilul Muttaqin.\",\"education\":\"\",\"years_of_service\":\"\"}','2026-10-30 23:03:39','2026-10-30 23:03:39'),(28,'about','{\"image\":\"\",\"content_title\":\"Mengenal Yayasan Sabilul Muttaqin\",\"content_1\":\"Yayasan Sabilul Muttaqin menaungi MDT, MTs, dan MA, berada di Dusun Simpang Raya, Desa Karya Maju, Kecamatan Pengabuan, Kabupaten Tanjung Jabung Barat, Provinsi Jambi.\",\"content_2\":\"\",\"visi\":\"\",\"misi\":\"\",\"accreditation\":\"\",\"accreditation_label\":\"\",\"highlights\":[]}','2026-10-30 23:03:39','2026-10-30 23:03:39'),(29,'section_settings','{\"hero\":{\"title\":\"Tumbuh Berilmu, Tegak Berkarakter\",\"subtitle\":\"Profil Yayasan Sabilul Muttaqin\",\"icon\":\"fa-school\",\"show\":true},\"profile\":{\"title\":\"Profil Sekolah\",\"subtitle\":\"Mengenal lebih dekat sejarah dan visi-misi yayasan\",\"icon\":\"fa-building-columns\",\"show\":true},\"programs\":{\"title\":\"Program Unggulan\",\"subtitle\":\"Program unggulan MDT, MTs, dan MA\",\"icon\":\"fa-gem\",\"show\":true},\"extracurriculars\":{\"title\":\"Ekstrakurikuler\",\"subtitle\":\"Kegiatan siswa MDT, MTs, dan MA\",\"icon\":\"fa-futbol\",\"show\":true},\"teachers\":{\"title\":\"Tenaga Pengajar\",\"subtitle\":\"Guru dan tenaga kependidikan yayasan\",\"icon\":\"fa-chalkboard-user\",\"show\":true},\"achievements\":{\"title\":\"Prestasi Siswa\",\"subtitle\":\"Prestasi siswa MDT, MTs, dan MA\",\"icon\":\"fa-trophy\",\"show\":true},\"testimonials\":{\"title\":\"Testimoni\",\"subtitle\":\"Apa kata siswa, alumni, dan orang tua?\",\"icon\":\"fa-comment\",\"show\":true},\"news\":{\"title\":\"Berita & Artikel\",\"subtitle\":\"Kabar, prestasi, dan pengumuman yayasan\",\"icon\":\"fa-newspaper\",\"show\":true},\"events\":{\"title\":\"Agenda & Kegiatan\",\"subtitle\":\"Kalender kegiatan yayasan\",\"icon\":\"fa-calendar-days\",\"show\":true},\"gallery\":{\"title\":\"Galeri\",\"subtitle\":\"Suasana kegiatan MDT, MTs, dan MA\",\"icon\":\"fa-images\",\"show\":true},\"faq\":{\"title\":\"FAQ\",\"subtitle\":\"Jawaban atas pertanyaan yang sering diajukan\",\"icon\":\"fa-circle-question\",\"show\":true},\"downloads\":{\"title\":\"Download Center\",\"subtitle\":\"Dokumen dan formulir resmi yayasan\",\"icon\":\"fa-download\",\"show\":true},\"contact\":{\"title\":\"Kontak Kami\",\"subtitle\":\"Pengabuan, Tanjung Jabung Barat, Jambi\",\"icon\":\"fa-address-card\",\"show\":true}}','2026-10-30 23:03:39','2026-10-30 23:03:39'),(30,'page_banners','{\"news\":{\"badge\":\"Berita & Artikel\",\"title\":\"Kabar Kampus\",\"subtitle\":\"Berita dan pengumuman resmi yayasan\"},\"single_post\":{\"badge\":\"Detail Berita\",\"title\":\"Baca Berita\",\"subtitle\":\"Liputan lengkap kegiatan dan prestasi yayasan\"},\"pages\":{\"badge\":\"Halaman\",\"title\":\"Baca Halaman\",\"subtitle\":\"Informasi resmi Yayasan Sabilul Muttaqin\"},\"downloads\":{\"badge\":\"Download Center\",\"title\":\"Dokumen Resmi\",\"subtitle\":\"Dokumen resmi yayasan\"}}','2026-10-30 23:03:39','2026-10-30 23:03:39'),(31,'footer_description','Yayasan Sabilul Muttaqin (MDT · MTs · MA) — Pengabuan, Tanjung Jabung Barat, Jambi.','2026-10-30 23:03:39','2026-10-30 23:03:39'),(32,'footer_copyright','© 2026 Yayasan Sabilul Muttaqin — All rights reserved.','2026-10-30 23:03:39','2026-10-30 23:03:39'),(33,'footer_services','[{\"label\":\"MDT Sabilul Muttaqin\",\"url\":\"program\"},{\"label\":\"MTs Sabilul Muttaqin\",\"url\":\"program\"},{\"label\":\"MA Sabilul Muttaqin\",\"url\":\"program\"},{\"label\":\"PPDB / SPMB\",\"url\":\"program\"},{\"label\":\"PTSP Online\",\"url\":\"achievements\"}]','2026-10-30 23:03:39','2026-10-30 23:03:39'),(34,'footer_links','[{\"label\":\"SPMB Online\",\"url\":\"ppdb\"},{\"label\":\"E-Learning\",\"url\":\"#\"},{\"label\":\"Perpustakaan Digital\",\"url\":\"#\"},{\"label\":\"FAQ\",\"url\":\"faq\"},{\"label\":\"Kontak\",\"url\":\"contact\"}]','2026-10-30 23:03:39','2026-10-30 23:03:39'),(35,'active_theme','sabilul','2026-10-30 23:03:39','2026-10-30 23:03:39'),(36,'counter_stats','[{\"icon\":\"user-graduate\",\"number\":\"0\",\"suffix\":\"\",\"label\":\"Siswa\"},{\"icon\":\"chalkboard-teacher\",\"number\":\"0\",\"suffix\":\"\",\"label\":\"Guru & Tendik\"},{\"icon\":\"trophy\",\"number\":\"0\",\"suffix\":\"\",\"label\":\"Prestasi\"},{\"icon\":\"graduation-cap\",\"number\":\"0\",\"suffix\":\"\",\"label\":\"Alumni\"}]','2026-10-30 23:03:39','2026-10-30 23:03:39'),(37,'spmb_steps','[{\"title\":\"Identitas Diri\",\"desc\":\"Nama lengkap, TTL, jenis kelamin\"},{\"title\":\"Alamat Tinggal\",\"desc\":\"Alamat, kelurahan, kecamatan, kota, provinsi\"},{\"title\":\"Kontak\",\"desc\":\"Telepon, email, kontak darurat\"},{\"title\":\"Data Ayah & Ibu\",\"desc\":\"Nama, pekerjaan, pendidikan, penghasilan\"},{\"title\":\"Data Wali\",\"desc\":\"Nama, alamat, hubungan, kontak\"},{\"title\":\"Asal Sekolah\",\"desc\":\"Nama sekolah, alamat, NISN\"},{\"title\":\"Pilihan Program\",\"desc\":\"Pilih program\\/jurusan yang diminati\"},{\"title\":\"Input Nilai Rapor\",\"desc\":\"Isi nilai sesuai mata pelajaran\"},{\"title\":\"Upload Dokumen\",\"desc\":\"Foto, ijazah, KK, dokumen pendukung\"},{\"title\":\"Finalisasi & Cetak PDF\",\"desc\":\"Periksa kembali lalu cetak formulir\"}]','2026-10-30 23:03:39','2026-10-30 23:03:39');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `teachers`
--

DROP TABLE IF EXISTS `teachers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `teachers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `experience` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `education` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `social_facebook` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `social_instagram` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `social_linkedin` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `teachers`
--

LOCK TABLES `teachers` WRITE;
/*!40000 ALTER TABLE `teachers` DISABLE KEYS */;
/*!40000 ALTER TABLE `teachers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `quote` text COLLATE utf8mb4_general_ci NOT NULL,
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `full_name` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` enum('superadmin','admin','editor') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'editor',
  `is_active` tinyint(1) DEFAULT '1',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'administrator','sabilulmuttaqin59@gmail.com','$2y$12$/6fVMqzamUsht1avGfImfe9ZSp7ZquSLlk/R2GFjbvBNaCOnijO0i','Administrator',NULL,'superadmin',1,NULL,'2026-10-30 23:03:39','2026-10-30 23:03:39');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'sekolahku_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-30 23:03:39
