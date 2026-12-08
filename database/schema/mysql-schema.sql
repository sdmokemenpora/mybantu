-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: mybantu
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Super Admin',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AKTIF',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'Super Administrator','admin@mybantu.id','$2y$12$PH8TFmx5OJRoU64sBK2/j.SKx1KgMBmC.Hsdy3UUwlekiBQmoOMUe','081234567890','Super Admin','AKTIF',NULL,'2026-11-02 04:37:56','2026-11-18 05:14:47');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-login:account:snoopdog@mybantu.com|127.0.0.1','i:2;',1796736632),('laravel-cache-login:account:snoopdog@mybantu.com|127.0.0.1:timer','i:1796736632;',1796736632),('laravel-cache-login:ip:127.0.0.1','i:2;',1796736632),('laravel-cache-login:ip:127.0.0.1:timer','i:1796736632;',1796736632);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_17_075708_create_workers_table',1),(5,'2026_10_17_075737_create_contact_messages_table',1),(6,'2026_10_19_103751_create_transactions_table',1),(7,'2026_10_30_000001_add_fields_to_users_workers_transactions_tables',1),(8,'2026_10_31_000001_modify_konfirmasi_in_transactions_table',1),(9,'2026_10_31_000002_add_payout_fields_to_transactions_table',1),(10,'2026_10_31_000003_add_updated_at_to_ratings_table',2),(11,'2026_10_31_000004_drop_legacy_fk_on_ratings_table',2),(12,'2026_10_31_000005_create_provinces_and_regencies_tables',2),(13,'2026_11_02_000001_create_admins_table',2),(14,'2026_11_10_000001_add_midtrans_fields_to_transactions_table',2),(15,'2026_11_10_000002_add_saldo_to_users_table',2),(16,'2026_11_10_000003_add_alasan_cancel_to_transactions_table',2),(17,'2026_11_18_000001_create_security_logs_table',2),(18,'2026_11_29_000001_add_kecamatan_to_workers_table',3),(19,'2026_11_29_000002_add_tipe_pekerjaan_to_price_worker_table',4),(20,'2026_11_29_000003_add_id_transaksi_to_ratings_table',5),(21,'2026_10_18_000001_create_price_worker_and_ratings_tables',6),(22,'2026_12_01_000001_create_sop_sessions_and_evidences_tables',6),(23,'2026_12_01_000002_create_sop_checklists_and_reworks_tables',6),(24,'2026_12_01_000003_create_sop_governance_tables',6);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `price_worker`
--

DROP TABLE IF EXISTS `price_worker`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `price_worker` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `worker_id` bigint unsigned NOT NULL,
  `tipe_pekerjaan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Harian',
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT '0.00',
  `satuan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `price_worker_worker_id_index` (`worker_id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `price_worker`
--

LOCK TABLES `price_worker` WRITE;
/*!40000 ALTER TABLE `price_worker` DISABLE KEYS */;
INSERT INTO `price_worker` VALUES (1,1,'Harian',NULL,120000.00,NULL,NULL,NULL),(2,2,'Harian',NULL,120000.00,NULL,NULL,NULL),(3,2,'Mingguan',NULL,700000.00,NULL,NULL,NULL),(4,6,'Harian',NULL,90000.00,NULL,NULL,NULL),(5,6,'Mingguan',NULL,500000.00,NULL,NULL,NULL),(6,7,'Mingguan',NULL,750000.00,NULL,NULL,NULL),(7,1,'Mingguan',NULL,0.00,NULL,NULL,NULL),(8,5,'Harian',NULL,80000.00,NULL,NULL,NULL),(9,5,'Mingguan',NULL,500000.00,NULL,NULL,NULL),(11,7,'Harian',NULL,0.00,NULL,NULL,NULL),(12,9,'Harian',NULL,120000.00,NULL,NULL,NULL),(13,9,'Mingguan',NULL,0.00,NULL,NULL,NULL),(16,3,'Harian',NULL,120000.00,NULL,NULL,NULL),(17,3,'Mingguan',NULL,750000.00,NULL,NULL,NULL),(18,4,'Harian',NULL,120000.00,NULL,NULL,NULL),(19,11,'Harian',NULL,120000.00,NULL,NULL,NULL),(20,11,'Mingguan',NULL,750000.00,NULL,NULL,NULL),(21,12,'Harian',NULL,120000.00,NULL,NULL,NULL),(22,12,'Mingguan',NULL,760000.00,NULL,NULL,NULL);
/*!40000 ALTER TABLE `price_worker` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `provinces`
--

DROP TABLE IF EXISTS `provinces`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `provinces` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `provinces_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `provinces`
--

LOCK TABLES `provinces` WRITE;
/*!40000 ALTER TABLE `provinces` DISABLE KEYS */;
INSERT INTO `provinces` VALUES (1,'DKI Jakarta','dki-jakarta','2026-11-29 00:28:14','2026-11-29 00:28:14'),(2,'Jawa Barat','jawa-barat','2026-11-29 00:28:14','2026-11-29 00:28:14'),(3,'Banten','banten','2026-11-29 00:28:15','2026-11-29 00:28:15'),(4,'Jawa Tengah','jawa-tengah','2026-11-29 00:28:15','2026-11-29 00:28:15'),(5,'D.I. Yogyakarta','di-yogyakarta','2026-11-29 00:28:15','2026-11-29 00:28:15'),(6,'Jawa Timur','jawa-timur','2026-11-29 00:28:15','2026-11-29 00:28:15'),(7,'Bali','bali','2026-11-29 00:28:15','2026-11-29 00:28:15'),(8,'Sumatera Utara','sumatera-utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(9,'Sumatera Barat','sumatera-barat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(10,'Riau','riau','2026-11-29 00:28:15','2026-11-29 00:28:15'),(11,'Kepulauan Riau','kepulauan-riau','2026-11-29 00:28:15','2026-11-29 00:28:15'),(12,'Sumatera Selatan','sumatera-selatan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(13,'Lampung','lampung','2026-11-29 00:28:15','2026-11-29 00:28:15'),(14,'Kalimantan Barat','kalimantan-barat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(15,'Kalimantan Timur','kalimantan-timur','2026-11-29 00:28:15','2026-11-29 00:28:15'),(16,'Kalimantan Selatan','kalimantan-selatan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(17,'Sulawesi Selatan','sulawesi-selatan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(18,'Sulawesi Utara','sulawesi-utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(19,'Nusa Tenggara Barat','nusa-tenggara-barat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(20,'Nusa Tenggara Timur','nusa-tenggara-timur','2026-11-29 00:28:15','2026-11-29 00:28:15');
/*!40000 ALTER TABLE `provinces` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ratings`
--

DROP TABLE IF EXISTS `ratings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ratings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_transaksi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `worker_id` bigint unsigned DEFAULT NULL,
  `transaction_id` bigint unsigned DEFAULT NULL,
  `rating` int DEFAULT NULL,
  `review` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ratings_id_transaksi_index` (`id_transaksi`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ratings`
--

LOCK TABLES `ratings` WRITE;
/*!40000 ALTER TABLE `ratings` DISABLE KEYS */;
INSERT INTO `ratings` VALUES (2,'TRX-2026103110001',1,1,NULL,5,'Pekerja sangat memuaskan, rajin, tepat waktu, dan sangat ramah! Rumah jadi bersih berkilau, rekomendasi banget.','2026-10-31 03:52:19','2026-10-31 04:03:52'),(3,'TRX-20261201110001',3,11,NULL,5,'Sangat bersih, teliti, dapur kinclong dan patuh SOP!','2026-12-01 05:33:54','2026-12-01 05:33:54');
/*!40000 ALTER TABLE `ratings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `regencies`
--

DROP TABLE IF EXISTS `regencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `regencies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `province_id` bigint unsigned NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `regencies_province_id_name_index` (`province_id`,`name`),
  CONSTRAINT `regencies_province_id_foreign` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=333 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `regencies`
--

LOCK TABLES `regencies` WRITE;
/*!40000 ALTER TABLE `regencies` DISABLE KEYS */;
INSERT INTO `regencies` VALUES (1,1,'Jakarta Pusat','2026-11-29 00:28:14','2026-11-29 00:28:14'),(2,1,'Jakarta Barat','2026-11-29 00:28:14','2026-11-29 00:28:14'),(3,1,'Jakarta Selatan','2026-11-29 00:28:14','2026-11-29 00:28:14'),(4,1,'Jakarta Timur','2026-11-29 00:28:14','2026-11-29 00:28:14'),(5,1,'Jakarta Utara','2026-11-29 00:28:14','2026-11-29 00:28:14'),(6,1,'Kepulauan Seribu','2026-11-29 00:28:14','2026-11-29 00:28:14'),(7,2,'Kota Bogor','2026-11-29 00:28:14','2026-11-29 00:28:14'),(8,2,'Kabupaten Bogor','2026-11-29 00:28:14','2026-11-29 00:28:14'),(9,2,'Kota Depok','2026-11-29 00:28:14','2026-11-29 00:28:14'),(10,2,'Kota Bekasi','2026-11-29 00:28:14','2026-11-29 00:28:14'),(11,2,'Kabupaten Bekasi','2026-11-29 00:28:14','2026-11-29 00:28:14'),(12,2,'Bandung','2026-11-29 00:28:14','2026-11-29 00:28:14'),(13,2,'Bandung Barat','2026-11-29 00:28:14','2026-11-29 00:28:14'),(14,2,'Bekasi','2026-11-29 00:28:14','2026-11-29 00:28:14'),(15,2,'Bogor','2026-11-29 00:28:14','2026-11-29 00:28:14'),(16,2,'Ciamis','2026-11-29 00:28:14','2026-11-29 00:28:14'),(17,2,'Cianjur','2026-11-29 00:28:14','2026-11-29 00:28:14'),(18,2,'Cirebon','2026-11-29 00:28:14','2026-11-29 00:28:14'),(19,2,'Garut','2026-11-29 00:28:14','2026-11-29 00:28:14'),(20,2,'Indramayu','2026-11-29 00:28:14','2026-11-29 00:28:14'),(21,2,'Karawang','2026-11-29 00:28:14','2026-11-29 00:28:14'),(22,2,'Kuningan','2026-11-29 00:28:14','2026-11-29 00:28:14'),(23,2,'Majalengka','2026-11-29 00:28:14','2026-11-29 00:28:14'),(24,2,'Pangandaran','2026-11-29 00:28:14','2026-11-29 00:28:14'),(25,2,'Purwakarta','2026-11-29 00:28:14','2026-11-29 00:28:14'),(26,2,'Subang','2026-11-29 00:28:14','2026-11-29 00:28:14'),(27,2,'Sukabumi','2026-11-29 00:28:14','2026-11-29 00:28:14'),(28,2,'Sumedang','2026-11-29 00:28:14','2026-11-29 00:28:14'),(29,2,'Tasikmalaya','2026-11-29 00:28:14','2026-11-29 00:28:14'),(30,2,'Kota Bandung','2026-11-29 00:28:14','2026-11-29 00:28:14'),(31,2,'Kota Banjar','2026-11-29 00:28:14','2026-11-29 00:28:14'),(32,2,'Kota Cimahi','2026-11-29 00:28:15','2026-11-29 00:28:15'),(33,2,'Kota Cirebon','2026-11-29 00:28:15','2026-11-29 00:28:15'),(34,2,'Kota Sukabumi','2026-11-29 00:28:15','2026-11-29 00:28:15'),(35,2,'Kota Tasikmalaya','2026-11-29 00:28:15','2026-11-29 00:28:15'),(36,2,'Depok','2026-11-29 00:28:15','2026-11-29 00:28:15'),(37,3,'Kota Tangerang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(38,3,'Kota Tangerang Selatan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(39,3,'Kabupaten Tangerang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(40,3,'Tangerang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(41,3,'Lebak','2026-11-29 00:28:15','2026-11-29 00:28:15'),(42,3,'Pandeglang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(43,3,'Serang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(44,3,'Kota Cilegon','2026-11-29 00:28:15','2026-11-29 00:28:15'),(45,3,'Kota Serang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(46,4,'Banjarnegara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(47,4,'Banyumas','2026-11-29 00:28:15','2026-11-29 00:28:15'),(48,4,'Batang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(49,4,'Blora','2026-11-29 00:28:15','2026-11-29 00:28:15'),(50,4,'Boyolali','2026-11-29 00:28:15','2026-11-29 00:28:15'),(51,4,'Brebes','2026-11-29 00:28:15','2026-11-29 00:28:15'),(52,4,'Cilacap','2026-11-29 00:28:15','2026-11-29 00:28:15'),(53,4,'Demak','2026-11-29 00:28:15','2026-11-29 00:28:15'),(54,4,'Grobogan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(55,4,'Jepara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(56,4,'Karanganyar','2026-11-29 00:28:15','2026-11-29 00:28:15'),(57,4,'Kebumen','2026-11-29 00:28:15','2026-11-29 00:28:15'),(58,4,'Kendal','2026-11-29 00:28:15','2026-11-29 00:28:15'),(59,4,'Klaten','2026-11-29 00:28:15','2026-11-29 00:28:15'),(60,4,'Kudus','2026-11-29 00:28:15','2026-11-29 00:28:15'),(61,4,'Magelang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(62,4,'Pati','2026-11-29 00:28:15','2026-11-29 00:28:15'),(63,4,'Pekalongan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(64,4,'Pemalang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(65,4,'Purbalingga','2026-11-29 00:28:15','2026-11-29 00:28:15'),(66,4,'Purworejo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(67,4,'Rembang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(68,4,'Semarang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(69,4,'Sragen','2026-11-29 00:28:15','2026-11-29 00:28:15'),(70,4,'Sukoharjo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(71,4,'Tegal','2026-11-29 00:28:15','2026-11-29 00:28:15'),(72,4,'Temanggung','2026-11-29 00:28:15','2026-11-29 00:28:15'),(73,4,'Wonogiri','2026-11-29 00:28:15','2026-11-29 00:28:15'),(74,4,'Wonosobo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(75,4,'Kota Magelang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(76,4,'Kota Pekalongan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(77,4,'Kota Salatiga','2026-11-29 00:28:15','2026-11-29 00:28:15'),(78,4,'Kota Semarang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(79,4,'Kota Surakarta','2026-11-29 00:28:15','2026-11-29 00:28:15'),(80,4,'Kota Tegal','2026-11-29 00:28:15','2026-11-29 00:28:15'),(81,5,'Bantul','2026-11-29 00:28:15','2026-11-29 00:28:15'),(82,5,'Gunungkidul','2026-11-29 00:28:15','2026-11-29 00:28:15'),(83,5,'Kulon Progo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(84,5,'Sleman','2026-11-29 00:28:15','2026-11-29 00:28:15'),(85,5,'Kota Yogyakarta','2026-11-29 00:28:15','2026-11-29 00:28:15'),(86,6,'Bangkalan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(87,6,'Banyuwangi','2026-11-29 00:28:15','2026-11-29 00:28:15'),(88,6,'Blitar','2026-11-29 00:28:15','2026-11-29 00:28:15'),(89,6,'Bojonegoro','2026-11-29 00:28:15','2026-11-29 00:28:15'),(90,6,'Bondowoso','2026-11-29 00:28:15','2026-11-29 00:28:15'),(91,6,'Gresik','2026-11-29 00:28:15','2026-11-29 00:28:15'),(92,6,'Jember','2026-11-29 00:28:15','2026-11-29 00:28:15'),(93,6,'Jombang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(94,6,'Kediri','2026-11-29 00:28:15','2026-11-29 00:28:15'),(95,6,'Lamongan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(96,6,'Lumajang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(97,6,'Madiun','2026-11-29 00:28:15','2026-11-29 00:28:15'),(98,6,'Magetan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(99,6,'Malang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(100,6,'Mojokerto','2026-11-29 00:28:15','2026-11-29 00:28:15'),(101,6,'Nganjuk','2026-11-29 00:28:15','2026-11-29 00:28:15'),(102,6,'Ngawi','2026-11-29 00:28:15','2026-11-29 00:28:15'),(103,6,'Pacitan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(104,6,'Pamekasan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(105,6,'Pasuruan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(106,6,'Ponorogo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(107,6,'Probolinggo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(108,6,'Sampang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(109,6,'Sidoarjo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(110,6,'Situbondo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(111,6,'Sumenep','2026-11-29 00:28:15','2026-11-29 00:28:15'),(112,6,'Trenggalek','2026-11-29 00:28:15','2026-11-29 00:28:15'),(113,6,'Tuban','2026-11-29 00:28:15','2026-11-29 00:28:15'),(114,6,'Tulungagung','2026-11-29 00:28:15','2026-11-29 00:28:15'),(115,6,'Kota Batu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(116,6,'Kota Blitar','2026-11-29 00:28:15','2026-11-29 00:28:15'),(117,6,'Kota Kediri','2026-11-29 00:28:15','2026-11-29 00:28:15'),(118,6,'Kota Madiun','2026-11-29 00:28:15','2026-11-29 00:28:15'),(119,6,'Kota Malang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(120,6,'Kota Mojokerto','2026-11-29 00:28:15','2026-11-29 00:28:15'),(121,6,'Kota Pasuruan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(122,6,'Kota Probolinggo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(123,6,'Kota Surabaya','2026-11-29 00:28:15','2026-11-29 00:28:15'),(124,7,'Badung','2026-11-29 00:28:15','2026-11-29 00:28:15'),(125,7,'Bangli','2026-11-29 00:28:15','2026-11-29 00:28:15'),(126,7,'Buleleng','2026-11-29 00:28:15','2026-11-29 00:28:15'),(127,7,'Gianyar','2026-11-29 00:28:15','2026-11-29 00:28:15'),(128,7,'Jembrana','2026-11-29 00:28:15','2026-11-29 00:28:15'),(129,7,'Karangasem','2026-11-29 00:28:15','2026-11-29 00:28:15'),(130,7,'Klungkung','2026-11-29 00:28:15','2026-11-29 00:28:15'),(131,7,'Tabanan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(132,7,'Kota Denpasar','2026-11-29 00:28:15','2026-11-29 00:28:15'),(133,8,'Asahan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(134,8,'Batubara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(135,8,'Dairi','2026-11-29 00:28:15','2026-11-29 00:28:15'),(136,8,'Deli Serdang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(137,8,'Humbang Hasundutan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(138,8,'Karo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(139,8,'Labuhanbatu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(140,8,'Labuhanbatu Selatan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(141,8,'Labuhanbatu Utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(142,8,'Langkat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(143,8,'Mandailing Natal','2026-11-29 00:28:15','2026-11-29 00:28:15'),(144,8,'Nias','2026-11-29 00:28:15','2026-11-29 00:28:15'),(145,8,'Padang Lawas','2026-11-29 00:28:15','2026-11-29 00:28:15'),(146,8,'Pakpak Bharat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(147,8,'Samosir','2026-11-29 00:28:15','2026-11-29 00:28:15'),(148,8,'Serdang Bedagai','2026-11-29 00:28:15','2026-11-29 00:28:15'),(149,8,'Simalungun','2026-11-29 00:28:15','2026-11-29 00:28:15'),(150,8,'Tapanuli Selatan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(151,8,'Tapanuli Tengah','2026-11-29 00:28:15','2026-11-29 00:28:15'),(152,8,'Tapanuli Utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(153,8,'Toba','2026-11-29 00:28:15','2026-11-29 00:28:15'),(154,8,'Kota Binjai','2026-11-29 00:28:15','2026-11-29 00:28:15'),(155,8,'Kota Gunungsitoli','2026-11-29 00:28:15','2026-11-29 00:28:15'),(156,8,'Kota Medan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(157,8,'Kota Padang Sidempuan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(158,8,'Kota Pematangsiantar','2026-11-29 00:28:15','2026-11-29 00:28:15'),(159,8,'Kota Sibolga','2026-11-29 00:28:15','2026-11-29 00:28:15'),(160,8,'Kota Tanjungbalai','2026-11-29 00:28:15','2026-11-29 00:28:15'),(161,8,'Kota Tebing Tinggi','2026-11-29 00:28:15','2026-11-29 00:28:15'),(162,9,'Agam','2026-11-29 00:28:15','2026-11-29 00:28:15'),(163,9,'Dharmasraya','2026-11-29 00:28:15','2026-11-29 00:28:15'),(164,9,'Kepulauan Mentawai','2026-11-29 00:28:15','2026-11-29 00:28:15'),(165,9,'Lima Puluh Kota','2026-11-29 00:28:15','2026-11-29 00:28:15'),(166,9,'Padang Pariaman','2026-11-29 00:28:15','2026-11-29 00:28:15'),(167,9,'Pasaman','2026-11-29 00:28:15','2026-11-29 00:28:15'),(168,9,'Pasaman Barat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(169,9,'Pesisir Selatan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(170,9,'Sijunjung','2026-11-29 00:28:15','2026-11-29 00:28:15'),(171,9,'Solok','2026-11-29 00:28:15','2026-11-29 00:28:15'),(172,9,'Solok Selatan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(173,9,'Tanah Datar','2026-11-29 00:28:15','2026-11-29 00:28:15'),(174,9,'Kota Bukittinggi','2026-11-29 00:28:15','2026-11-29 00:28:15'),(175,9,'Kota Padang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(176,9,'Kota Padang Panjang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(177,9,'Kota Pariaman','2026-11-29 00:28:15','2026-11-29 00:28:15'),(178,9,'Kota Payakumbuh','2026-11-29 00:28:15','2026-11-29 00:28:15'),(179,9,'Kota Sawahlunto','2026-11-29 00:28:15','2026-11-29 00:28:15'),(180,9,'Kota Solok','2026-11-29 00:28:15','2026-11-29 00:28:15'),(181,10,'Bengkalis','2026-11-29 00:28:15','2026-11-29 00:28:15'),(182,10,'Indragiri Hilir','2026-11-29 00:28:15','2026-11-29 00:28:15'),(183,10,'Indragiri Hulu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(184,10,'Kampar','2026-11-29 00:28:15','2026-11-29 00:28:15'),(185,10,'Kepulauan Meranti','2026-11-29 00:28:15','2026-11-29 00:28:15'),(186,10,'Kuantan Singingi','2026-11-29 00:28:15','2026-11-29 00:28:15'),(187,10,'Pelalawan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(188,10,'Rokan Hilir','2026-11-29 00:28:15','2026-11-29 00:28:15'),(189,10,'Rokan Hulu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(190,10,'Siak','2026-11-29 00:28:15','2026-11-29 00:28:15'),(191,10,'Kota Dumai','2026-11-29 00:28:15','2026-11-29 00:28:15'),(192,10,'Kota Pekanbaru','2026-11-29 00:28:15','2026-11-29 00:28:15'),(193,11,'Bintan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(194,11,'Karimun','2026-11-29 00:28:15','2026-11-29 00:28:15'),(195,11,'Kepulauan Anambas','2026-11-29 00:28:15','2026-11-29 00:28:15'),(196,11,'Lingga','2026-11-29 00:28:15','2026-11-29 00:28:15'),(197,11,'Natuna','2026-11-29 00:28:15','2026-11-29 00:28:15'),(198,11,'Kota Batam','2026-11-29 00:28:15','2026-11-29 00:28:15'),(199,11,'Kota Tanjungpinang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(200,12,'Banyuasin','2026-11-29 00:28:15','2026-11-29 00:28:15'),(201,12,'Empat Lawang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(202,12,'Lahat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(203,12,'Muara Enim','2026-11-29 00:28:15','2026-11-29 00:28:15'),(204,12,'Musi Banyuasin','2026-11-29 00:28:15','2026-11-29 00:28:15'),(205,12,'Musi Rawas','2026-11-29 00:28:15','2026-11-29 00:28:15'),(206,12,'Musi Rawas Utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(207,12,'Ogan Ilir','2026-11-29 00:28:15','2026-11-29 00:28:15'),(208,12,'Ogan Komering Ilir','2026-11-29 00:28:15','2026-11-29 00:28:15'),(209,12,'Ogan Komering Ulu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(210,12,'Penukal Abab Lematang Ilir','2026-11-29 00:28:15','2026-11-29 00:28:15'),(211,12,'Kota Lubuklinggau','2026-11-29 00:28:15','2026-11-29 00:28:15'),(212,12,'Kota Pagar Alam','2026-11-29 00:28:15','2026-11-29 00:28:15'),(213,12,'Kota Palembang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(214,12,'Kota Prabumulih','2026-11-29 00:28:15','2026-11-29 00:28:15'),(215,13,'Lampung Barat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(216,13,'Lampung Selatan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(217,13,'Lampung Tengah','2026-11-29 00:28:15','2026-11-29 00:28:15'),(218,13,'Lampung Timur','2026-11-29 00:28:15','2026-11-29 00:28:15'),(219,13,'Lampung Utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(220,13,'Mesuji','2026-11-29 00:28:15','2026-11-29 00:28:15'),(221,13,'Pesawaran','2026-11-29 00:28:15','2026-11-29 00:28:15'),(222,13,'Pesisir Barat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(223,13,'Pringsewu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(224,13,'Tanggamus','2026-11-29 00:28:15','2026-11-29 00:28:15'),(225,13,'Tulang Bawang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(226,13,'Way Kanan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(227,13,'Kota Bandar Lampung','2026-11-29 00:28:15','2026-11-29 00:28:15'),(228,13,'Kota Metro','2026-11-29 00:28:15','2026-11-29 00:28:15'),(229,14,'Bengkayang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(230,14,'Kapuas Hulu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(231,14,'Kayong Utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(232,14,'Ketapang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(233,14,'Kubu Raya','2026-11-29 00:28:15','2026-11-29 00:28:15'),(234,14,'Landak','2026-11-29 00:28:15','2026-11-29 00:28:15'),(235,14,'Melawi','2026-11-29 00:28:15','2026-11-29 00:28:15'),(236,14,'Mempawah','2026-11-29 00:28:15','2026-11-29 00:28:15'),(237,14,'Sambas','2026-11-29 00:28:15','2026-11-29 00:28:15'),(238,14,'Sanggau','2026-11-29 00:28:15','2026-11-29 00:28:15'),(239,14,'Sekadau','2026-11-29 00:28:15','2026-11-29 00:28:15'),(240,14,'Sintang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(241,14,'Kota Pontianak','2026-11-29 00:28:15','2026-11-29 00:28:15'),(242,14,'Kota Singkawang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(243,15,'Berau','2026-11-29 00:28:15','2026-11-29 00:28:15'),(244,15,'Kutai Barat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(245,15,'Kutai Kartanegara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(246,15,'Kutai Timur','2026-11-29 00:28:15','2026-11-29 00:28:15'),(247,15,'Mahakam Ulu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(248,15,'Paser','2026-11-29 00:28:15','2026-11-29 00:28:15'),(249,15,'Penajam Paser Utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(250,15,'Kota Balikpapan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(251,15,'Kota Bontang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(252,15,'Kota Samarinda','2026-11-29 00:28:15','2026-11-29 00:28:15'),(253,16,'Balangan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(254,16,'Banjar','2026-11-29 00:28:15','2026-11-29 00:28:15'),(255,16,'Barito Kuala','2026-11-29 00:28:15','2026-11-29 00:28:15'),(256,16,'Hulu Sungai Selatan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(257,16,'Hulu Sungai Tengah','2026-11-29 00:28:15','2026-11-29 00:28:15'),(258,16,'Hulu Sungai Utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(259,16,'Kotabaru','2026-11-29 00:28:15','2026-11-29 00:28:15'),(260,16,'Tabalong','2026-11-29 00:28:15','2026-11-29 00:28:15'),(261,16,'Tanah Bumbu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(262,16,'Tanah Laut','2026-11-29 00:28:15','2026-11-29 00:28:15'),(263,16,'Tapin','2026-11-29 00:28:15','2026-11-29 00:28:15'),(264,16,'Kota Banjarbaru','2026-11-29 00:28:15','2026-11-29 00:28:15'),(265,16,'Kota Banjarmasin','2026-11-29 00:28:15','2026-11-29 00:28:15'),(266,17,'Bantaeng','2026-11-29 00:28:15','2026-11-29 00:28:15'),(267,17,'Barru','2026-11-29 00:28:15','2026-11-29 00:28:15'),(268,17,'Bone','2026-11-29 00:28:15','2026-11-29 00:28:15'),(269,17,'Bulukumba','2026-11-29 00:28:15','2026-11-29 00:28:15'),(270,17,'Enrekang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(271,17,'Gowa','2026-11-29 00:28:15','2026-11-29 00:28:15'),(272,17,'Jeneponto','2026-11-29 00:28:15','2026-11-29 00:28:15'),(273,17,'Kepulauan Selayar','2026-11-29 00:28:15','2026-11-29 00:28:15'),(274,17,'Luwu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(275,17,'Luwu Timur','2026-11-29 00:28:15','2026-11-29 00:28:15'),(276,17,'Luwu Utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(277,17,'Maros','2026-11-29 00:28:15','2026-11-29 00:28:15'),(278,17,'Pangkajene dan Kepulauan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(279,17,'Pinrang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(280,17,'Sidenreng Rappang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(281,17,'Sinjai','2026-11-29 00:28:15','2026-11-29 00:28:15'),(282,17,'Soppeng','2026-11-29 00:28:15','2026-11-29 00:28:15'),(283,17,'Takalar','2026-11-29 00:28:15','2026-11-29 00:28:15'),(284,17,'Tana Toraja','2026-11-29 00:28:15','2026-11-29 00:28:15'),(285,17,'Toraja Utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(286,17,'Wajo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(287,17,'Kota Makassar','2026-11-29 00:28:15','2026-11-29 00:28:15'),(288,17,'Kota Palopo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(289,17,'Kota Parepare','2026-11-29 00:28:15','2026-11-29 00:28:15'),(290,18,'Bolaang Mongondow','2026-11-29 00:28:15','2026-11-29 00:28:15'),(291,18,'Kepulauan Sangihe','2026-11-29 00:28:15','2026-11-29 00:28:15'),(292,18,'Kepulauan Talaud','2026-11-29 00:28:15','2026-11-29 00:28:15'),(293,18,'Minahasa','2026-11-29 00:28:15','2026-11-29 00:28:15'),(294,18,'Minahasa Selatan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(295,18,'Minahasa Tenggara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(296,18,'Minahasa Utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(297,18,'Kota Bitung','2026-11-29 00:28:15','2026-11-29 00:28:15'),(298,18,'Kota Kotamobagu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(299,18,'Kota Manado','2026-11-29 00:28:15','2026-11-29 00:28:15'),(300,18,'Kota Tomohon','2026-11-29 00:28:15','2026-11-29 00:28:15'),(301,19,'Bima','2026-11-29 00:28:15','2026-11-29 00:28:15'),(302,19,'Dompu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(303,19,'Lombok Barat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(304,19,'Lombok Tengah','2026-11-29 00:28:15','2026-11-29 00:28:15'),(305,19,'Lombok Timur','2026-11-29 00:28:15','2026-11-29 00:28:15'),(306,19,'Lombok Utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(307,19,'Sumbawa','2026-11-29 00:28:15','2026-11-29 00:28:15'),(308,19,'Sumbawa Barat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(309,19,'Kota Bima','2026-11-29 00:28:15','2026-11-29 00:28:15'),(310,19,'Kota Mataram','2026-11-29 00:28:15','2026-11-29 00:28:15'),(311,20,'Alor','2026-11-29 00:28:15','2026-11-29 00:28:15'),(312,20,'Belu','2026-11-29 00:28:15','2026-11-29 00:28:15'),(313,20,'Ende','2026-11-29 00:28:15','2026-11-29 00:28:15'),(314,20,'Flores Timur','2026-11-29 00:28:15','2026-11-29 00:28:15'),(315,20,'Kupang','2026-11-29 00:28:15','2026-11-29 00:28:15'),(316,20,'Lembata','2026-11-29 00:28:15','2026-11-29 00:28:15'),(317,20,'Malaka','2026-11-29 00:28:15','2026-11-29 00:28:15'),(318,20,'Manggarai','2026-11-29 00:28:15','2026-11-29 00:28:15'),(319,20,'Manggarai Barat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(320,20,'Manggarai Timur','2026-11-29 00:28:15','2026-11-29 00:28:15'),(321,20,'Ngada','2026-11-29 00:28:15','2026-11-29 00:28:15'),(322,20,'Nagekeo','2026-11-29 00:28:15','2026-11-29 00:28:15'),(323,20,'Rote Ndao','2026-11-29 00:28:15','2026-11-29 00:28:15'),(324,20,'Sabu Raijua','2026-11-29 00:28:15','2026-11-29 00:28:15'),(325,20,'Sikka','2026-11-29 00:28:15','2026-11-29 00:28:15'),(326,20,'Sumba Barat','2026-11-29 00:28:15','2026-11-29 00:28:15'),(327,20,'Sumba Barat Daya','2026-11-29 00:28:15','2026-11-29 00:28:15'),(328,20,'Sumba Tengah','2026-11-29 00:28:15','2026-11-29 00:28:15'),(329,20,'Sumba Timur','2026-11-29 00:28:15','2026-11-29 00:28:15'),(330,20,'Timor Tengah Selatan','2026-11-29 00:28:15','2026-11-29 00:28:15'),(331,20,'Timor Tengah Utara','2026-11-29 00:28:15','2026-11-29 00:28:15'),(332,20,'Kota Kupang','2026-11-29 00:28:15','2026-11-29 00:28:15');
/*!40000 ALTER TABLE `regencies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `security_logs`
--

DROP TABLE IF EXISTS `security_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `security_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_type` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `endpoint` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'web',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attempts_in_window` int unsigned NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `security_logs_ip_address_created_at_index` (`ip_address`,`created_at`),
  KEY `security_logs_email_created_at_index` (`email`,`created_at`),
  KEY `security_logs_event_type_index` (`event_type`),
  KEY `security_logs_email_index` (`email`),
  KEY `security_logs_ip_address_index` (`ip_address`),
  KEY `security_logs_created_at_index` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=147 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `security_logs`
--

LOCK TABLES `security_logs` WRITE;
/*!40000 ALTER TABLE `security_logs` DISABLE KEYS */;
INSERT INTO `security_logs` VALUES (1,'failed_login','/login','web','victim@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',1,'2026-11-18 05:15:30'),(2,'failed_login','/login','web','victim@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',2,'2026-11-18 05:15:32'),(3,'failed_login','/login','web','victim@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',3,'2026-11-18 05:15:34'),(4,'failed_login','/login','web','victim@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',4,'2026-11-18 05:15:36'),(5,'failed_login','/login','web','victim@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',5,'2026-11-18 05:15:37'),(6,'rate_limited','/login','user','victim@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-18 05:15:38'),(7,'rate_limited','/login','user','victim@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-18 05:15:39'),(8,'rate_limited','/login','user','victim@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-18 05:15:40'),(9,'failed_login','/login','web','spray_1@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',1,'2026-11-18 05:26:59'),(10,'failed_login','/login','web','spray_2@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',2,'2026-11-18 05:27:01'),(11,'failed_login','/login','web','spray_3@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',3,'2026-11-18 05:27:02'),(12,'failed_login','/login','web','spray_4@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',4,'2026-11-18 05:27:04'),(13,'failed_login','/login','web','spray_5@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',5,'2026-11-18 05:27:05'),(14,'failed_login','/login','web','spray_6@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',6,'2026-11-18 05:27:06'),(15,'failed_login','/login','web','spray_7@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',7,'2026-11-18 05:27:07'),(16,'failed_login','/login','web','spray_8@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',8,'2026-11-18 05:27:09'),(17,'failed_login','/login','web','spray_9@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',9,'2026-11-18 05:27:10'),(18,'failed_login','/login','web','spray_10@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',10,'2026-11-18 05:27:11'),(19,'failed_login','/login','web','spray_11@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',11,'2026-11-18 05:27:13'),(20,'failed_login','/login','web','spray_12@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',12,'2026-11-18 05:27:14'),(21,'failed_login','/login','web','spray_13@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',13,'2026-11-18 05:27:15'),(22,'failed_login','/login','web','spray_14@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',14,'2026-11-18 05:27:16'),(23,'failed_login','/login','web','spray_15@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',15,'2026-11-18 05:27:18'),(24,'rate_limited','/login','user','spray_16@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:18'),(25,'rate_limited','/login','user','spray_17@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:19'),(26,'rate_limited','/login','user','spray_18@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:19'),(27,'rate_limited','/admin/login','admin','admin@mybantu.id','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:37'),(28,'rate_limited','/admin/login','admin','admin@mybantu.id','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:37'),(29,'rate_limited','/admin/login','admin','admin@mybantu.id','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:37'),(30,'rate_limited','/admin/login','admin','admin@mybantu.id','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:38'),(31,'rate_limited','/admin/login','admin','admin@mybantu.id','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:38'),(32,'rate_limited','/admin/login','admin','admin@mybantu.id','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:39'),(33,'rate_limited','/admin/login','admin','admin@mybantu.id','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:39'),(34,'rate_limited','/admin/login','admin','admin@mybantu.id','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:39'),(35,'rate_limited','/login','worker','mitra@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:46'),(36,'rate_limited','/login','worker','mitra@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:47'),(37,'rate_limited','/login','worker','mitra@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:47'),(38,'rate_limited','/login','worker','mitra@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:48'),(39,'rate_limited','/login','worker','mitra@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:48'),(40,'rate_limited','/login','worker','mitra@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:48'),(41,'rate_limited','/login','worker','mitra@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:49'),(42,'rate_limited','/login','user','slow@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-18 05:27:57'),(43,'failed_login','/login','web','slow@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',1,'2026-11-18 05:28:13'),(44,'failed_login','/login','web','slow@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',2,'2026-11-18 05:28:30'),(45,'failed_login','/login','web','slow@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',3,'2026-11-18 05:28:47'),(46,'failed_login','/login','web','slow@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',4,'2026-11-18 05:29:03'),(47,'failed_login','/login','web','slow@example.com','127.0.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',1,'2026-11-18 05:29:19'),(48,'failed_login','/login','web','rizaludin@gmail.com','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','invalid_credentials',1,'2026-11-18 06:06:04'),(49,'login_success','/login','web','rizaludin@gmail.com','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','authenticated',0,'2026-11-18 06:07:20'),(50,'login_success','/admin/login','admin','admin@mybantu.id','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','authenticated',0,'2026-11-21 06:16:08'),(51,'failed_login','/login','web','wazuh-test@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',1,'2026-11-21 08:48:07'),(52,'failed_login','/login','web','wazuh-test@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',2,'2026-11-21 08:48:14'),(53,'failed_login','/login','web','wazuh-test@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',3,'2026-11-21 08:48:16'),(54,'failed_login','/login','web','wazuh-test@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',4,'2026-11-21 08:48:19'),(55,'failed_login','/login','web','wazuh-test@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',5,'2026-11-21 08:48:21'),(56,'rate_limited','/login','user','wazuh-test@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-21 08:48:23'),(57,'rate_limited','/login','user','wazuh-test@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-21 08:48:24'),(58,'rate_limited','/login','user','wazuh-test@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-21 08:48:25'),(59,'failed_login','/login','web','spray_1@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',1,'2026-11-21 09:15:45'),(60,'failed_login','/login','web','spray_2@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',2,'2026-11-21 09:15:46'),(61,'failed_login','/login','web','spray_3@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',3,'2026-11-21 09:15:47'),(62,'failed_login','/login','web','spray_4@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',4,'2026-11-21 09:15:49'),(63,'failed_login','/login','web','spray_5@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',5,'2026-11-21 09:15:50'),(64,'failed_login','/login','web','spray_6@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',6,'2026-11-21 09:15:51'),(65,'failed_login','/login','web','spray_7@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',7,'2026-11-21 09:15:53'),(66,'failed_login','/login','web','spray_8@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',8,'2026-11-21 09:15:54'),(67,'failed_login','/login','web','spray_9@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',9,'2026-11-21 09:15:56'),(68,'failed_login','/login','web','spray_10@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',10,'2026-11-21 09:15:57'),(69,'failed_login','/login','web','spray_11@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',11,'2026-11-21 09:15:58'),(70,'failed_login','/login','web','spray_12@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',12,'2026-11-21 09:15:59'),(71,'failed_login','/login','web','spray_13@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',13,'2026-11-21 09:16:01'),(72,'failed_login','/login','web','spray_14@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',14,'2026-11-21 09:16:02'),(73,'failed_login','/login','web','spray_15@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','invalid_credentials',15,'2026-11-21 09:16:03'),(74,'rate_limited','/login','user','spray_16@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-21 09:16:04'),(75,'rate_limited','/login','user','spray_17@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-21 09:16:04'),(76,'rate_limited','/login','user','spray_18@example.com','172.21.0.1','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-21 09:16:05'),(77,'login_success','/admin/login','admin','admin@mybantu.id','172.21.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','authenticated',0,'2026-11-21 09:24:44'),(78,'login_success','/admin/login','admin','admin@mybantu.id','172.21.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','authenticated',0,'2026-11-22 08:50:45'),(79,'failed_login','/login','web','korban-demo@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',1,'2026-11-22 08:55:57'),(80,'failed_login','/login','web','korban-demo@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',2,'2026-11-22 08:56:00'),(81,'failed_login','/login','web','korban-demo@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',3,'2026-11-22 08:56:04'),(82,'failed_login','/login','web','korban-demo@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',4,'2026-11-22 08:56:07'),(83,'failed_login','/login','web','korban-demo@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',5,'2026-11-22 08:56:11'),(84,'rate_limited','/login','user','korban-demo@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-22 08:56:14'),(85,'rate_limited','/login','user','korban-demo@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-22 08:56:15'),(86,'rate_limited','/login','user','korban-demo@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-22 08:56:17'),(87,'failed_login','/admin/login','admin','admin@mybantu.id','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',1,'2026-11-22 08:58:41'),(88,'failed_login','/admin/login','admin','admin@mybantu.id','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',2,'2026-11-22 08:58:46'),(89,'failed_login','/admin/login','admin','admin@mybantu.id','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',3,'2026-11-22 08:58:50'),(90,'failed_login','/admin/login','admin','admin@mybantu.id','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',4,'2026-11-22 08:58:54'),(91,'failed_login','/admin/login','admin','admin@mybantu.id','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',5,'2026-11-22 08:58:58'),(92,'rate_limited','/admin/login','admin','admin@mybantu.id','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-22 08:59:01'),(93,'rate_limited','/admin/login','admin','admin@mybantu.id','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-22 08:59:03'),(94,'rate_limited','/admin/login','admin','admin@mybantu.id','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-22 08:59:04'),(95,'failed_login','/login','web','spray_1@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',1,'2026-11-22 09:01:37'),(96,'failed_login','/login','web','spray_2@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',2,'2026-11-22 09:01:40'),(97,'failed_login','/login','web','spray_3@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',3,'2026-11-22 09:01:42'),(98,'failed_login','/login','web','spray_4@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',4,'2026-11-22 09:01:45'),(99,'failed_login','/login','web','spray_5@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',5,'2026-11-22 09:01:48'),(100,'failed_login','/login','web','spray_6@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',6,'2026-11-22 09:01:52'),(101,'failed_login','/login','web','spray_7@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',7,'2026-11-22 09:01:57'),(102,'failed_login','/login','web','spray_8@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',8,'2026-11-22 09:02:00'),(103,'failed_login','/login','web','spray_9@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',9,'2026-11-22 09:02:04'),(104,'failed_login','/login','web','spray_10@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',10,'2026-11-22 09:02:09'),(105,'failed_login','/login','web','spray_11@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',11,'2026-11-22 09:02:13'),(106,'failed_login','/login','web','spray_12@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',12,'2026-11-22 09:02:18'),(107,'failed_login','/login','web','spray_13@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',13,'2026-11-22 09:02:21'),(108,'failed_login','/login','web','spray_14@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',14,'2026-11-22 09:02:25'),(109,'failed_login','/login','web','spray_15@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','invalid_credentials',15,'2026-11-22 09:02:29'),(110,'rate_limited','/login','user','spray_16@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-22 09:02:32'),(111,'rate_limited','/login','user','spray_17@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-22 09:02:34'),(112,'rate_limited','/login','user','spray_18@example.com','2404:c0:a206:7dc:c4a3:4451:37f:74cb','MyBantu-BruteForceSim/1.0','ip_rate_limit_exceeded',15,'2026-11-22 09:02:36'),(113,'login_success','/admin/login','admin','admin@mybantu.id','172.21.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','authenticated',0,'2026-11-23 04:01:55'),(114,'login_success','/admin/login','admin','admin@mybantu.id','172.21.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','authenticated',0,'2026-11-23 04:01:59'),(115,'failed_login','/login','web','korban-demo@example.com','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','invalid_credentials',1,'2026-11-23 04:36:18'),(116,'failed_login','/login','web','korban-demo@example.com','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','invalid_credentials',2,'2026-11-23 04:36:23'),(117,'failed_login','/login','web','korban-demo@example.com','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','invalid_credentials',3,'2026-11-23 04:36:27'),(118,'failed_login','/login','web','korban-demo@example.com','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','invalid_credentials',4,'2026-11-23 04:36:30'),(119,'failed_login','/login','web','korban-demo@example.com','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','invalid_credentials',5,'2026-11-23 04:36:34'),(120,'rate_limited','/login','user','korban-demo@example.com','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-23 04:36:37'),(121,'rate_limited','/login','user','korban-demo@example.com','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-23 04:36:38'),(122,'rate_limited','/login','user','korban-demo@example.com','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-23 04:36:40'),(123,'failed_login','/admin/login','admin','admin@mybantu.id','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','invalid_credentials',1,'2026-11-23 04:40:37'),(124,'failed_login','/admin/login','admin','admin@mybantu.id','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','invalid_credentials',2,'2026-11-23 04:40:41'),(125,'failed_login','/admin/login','admin','admin@mybantu.id','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','invalid_credentials',3,'2026-11-23 04:40:45'),(126,'failed_login','/admin/login','admin','admin@mybantu.id','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','invalid_credentials',4,'2026-11-23 04:40:49'),(127,'failed_login','/admin/login','admin','admin@mybantu.id','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','invalid_credentials',5,'2026-11-23 04:40:53'),(128,'rate_limited','/admin/login','admin','admin@mybantu.id','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-23 04:40:56'),(129,'rate_limited','/admin/login','admin','admin@mybantu.id','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-23 04:40:57'),(130,'rate_limited','/admin/login','admin','admin@mybantu.id','2405:8180:203:1df0:a06f:dfeb:21a4:59b6','MyBantu-BruteForceSim/1.0','account_rate_limit_exceeded',5,'2026-11-23 04:40:59'),(131,'login_success','/login','worker','siti.e2e.20261201@mybantu.test','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','authenticated',0,'2026-12-01 05:16:41'),(132,'login_success','/admin/login','admin','admin@mybantu.id','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','authenticated',0,'2026-12-01 05:18:53'),(133,'login_success','/login','worker','siti.e2e.20261201@mybantu.test','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','authenticated',0,'2026-12-01 05:26:40'),(134,'login_success','/login','worker','siti.e2e.20261201@mybantu.test','127.0.0.1','','authenticated',0,'2026-12-01 05:29:28'),(135,'login_success','/login','web','budi.e2e.20261201@mybantu.test','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','authenticated',0,'2026-12-01 05:31:47'),(136,'login_success','/login','worker','siti.e2e.20261201@mybantu.test','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','authenticated',0,'2026-12-01 05:35:07'),(137,'login_success','/admin/login','admin','admin@mybantu.id','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','authenticated',0,'2026-12-01 05:38:39'),(138,'failed_login','/login','worker','johnwick@mitramybantu.id','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','invalid_credentials',1,'2026-12-08 06:22:01'),(139,'failed_login','/login','worker','johnwick@mitramybantu.id','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','invalid_credentials',2,'2026-12-08 06:22:12'),(140,'failed_login','/login','worker','johnwick@mitramybantu.id','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','invalid_credentials',3,'2026-12-08 06:22:20'),(141,'failed_login','/login','worker','johnwick@mitramybantu.id','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','invalid_credentials',4,'2026-12-08 06:22:24'),(142,'login_success','/admin/login','admin','admin@mybantu.id','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','authenticated',0,'2026-12-08 06:23:06'),(143,'failed_login','/login','worker','johnwick@mitramybantu.id','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','invalid_credentials',1,'2026-12-08 06:24:34'),(144,'login_success','/login','worker','johnwick@mitramybantu.id','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','authenticated',0,'2026-12-08 06:25:05'),(145,'failed_login','/login','web','snoopdog@mybantu.com','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','invalid_credentials',1,'2026-12-08 06:29:32'),(146,'failed_login','/login','web','snoopdog@mybantu.com','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','invalid_credentials',2,'2026-12-08 06:29:37');
/*!40000 ALTER TABLE `security_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('278nXMq9Hxx0C9AMgkb84FznVsJ8lO3PFqWVLxYY',4,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJwMlZmS0pYYmVIU3hVZVFpZWZNVXhEVW5sbnM0bDdEYnhacjJXVGlTIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3RyYW5zYWtzaT9zdGF0dXM9bWVudW5nZ3Vfa29uZmlybWFzaSIsInJvdXRlIjoidHJhbnNha3NpIn0sImJvb2tpbmdfc2VhcmNoIjp7InRhbmdnYWxfbXVsYWkiOiIyMDI2LTEyLTA5IiwidGlwZV9wZWtlcmphYW4iOiJIYXJpYW4iLCJqdW1sYWhfcXR5IjoxfSwicmVxdWVzdGVyX2xvY2F0aW9uIjp7ImxhdCI6LTYuNTk3MSwibG5nIjoxMDYuODA2LCJsYWJlbCI6IktvdGEgQm9nb3IiLCJzb3VyY2UiOiJtYW51YWwifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjQsInBhc3N3b3JkX2hhc2hfd2ViIjoiOGQ4NTg2MGRhODJiNTg5MGYwNjkyYmVkODY1OWZmYjcxZWIzMjQxYjA1MGZkZGExMGZjZmJiYjRhNTI1NTVmZiJ9',1796736717);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sop_audits`
--

DROP TABLE IF EXISTS `sop_audits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sop_audits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sop_session_id` bigint unsigned NOT NULL,
  `admin_id` bigint unsigned NOT NULL,
  `result` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo_quality_score` tinyint unsigned NOT NULL DEFAULT '5',
  `checklist_accuracy_score` tinyint unsigned NOT NULL DEFAULT '5',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sop_audits_sop_session_id_foreign` (`sop_session_id`),
  KEY `sop_audits_result_index` (`result`),
  CONSTRAINT `sop_audits_sop_session_id_foreign` FOREIGN KEY (`sop_session_id`) REFERENCES `sop_sessions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sop_audits`
--

LOCK TABLES `sop_audits` WRITE;
/*!40000 ALTER TABLE `sop_audits` DISABLE KEYS */;
INSERT INTO `sop_audits` VALUES (1,1,1,'pass',5,5,'Laporan SOP lengkap & rapi','2026-12-01 05:44:07','2026-12-01 05:44:07');
/*!40000 ALTER TABLE `sop_audits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sop_checklist_items`
--

DROP TABLE IF EXISTS `sop_checklist_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sop_checklist_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sop_session_id` bigint unsigned NOT NULL,
  `area_key` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_custom_request` tinyint(1) NOT NULL DEFAULT '0',
  `is_required` tinyint(1) NOT NULL DEFAULT '1',
  `is_checked` tinyint(1) NOT NULL DEFAULT '0',
  `checked_at` timestamp NULL DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sop_checklist_items_sop_session_id_foreign` (`sop_session_id`),
  CONSTRAINT `sop_checklist_items_sop_session_id_foreign` FOREIGN KEY (`sop_session_id`) REFERENCES `sop_sessions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sop_checklist_items`
--

LOCK TABLES `sop_checklist_items` WRITE;
/*!40000 ALTER TABLE `sop_checklist_items` DISABLE KEYS */;
INSERT INTO `sop_checklist_items` VALUES (1,1,'ruang_tamu','Menyapu & mengepel lantai ruang tamu hingga bersih',0,1,1,'2026-12-01 05:28:32',10,'2026-12-01 05:23:00','2026-12-01 05:28:32'),(2,1,'ruang_tamu','Mengelap debu meja, sofa, rak, dan permukaan kaca',0,1,1,'2026-12-01 05:28:33',20,'2026-12-01 05:23:00','2026-12-01 05:28:33'),(3,1,'dapur','Mencuci peralatan makan/masak & membersihkan bak cuci piring',0,1,1,'2026-12-01 05:28:33',30,'2026-12-01 05:23:00','2026-12-01 05:28:33'),(4,1,'dapur','Mengelap meja dapur, kompor, dan membuang sampah dapur',0,1,1,'2026-12-01 05:28:34',40,'2026-12-01 05:23:00','2026-12-01 05:28:34'),(5,1,'kamar_mandi','Menyikat lantai, kloset, dan membersihkan wastafel kamar mandi',0,1,1,'2026-12-01 05:28:34',50,'2026-12-01 05:23:00','2026-12-01 05:28:34'),(6,1,'kamar','Merapikan tempat tidur, menyapu/mengepel lantai, dan membuang sampah',0,1,1,'2026-12-01 05:28:35',60,'2026-12-01 05:23:00','2026-12-01 05:28:35'),(7,1,'permintaan_khusus','Tolong bersihkan dapur ekstra',1,1,1,'2026-12-01 05:28:35',70,'2026-12-01 05:23:00','2026-12-01 05:28:35'),(8,1,'permintaan_khusus','kucing jangan keluar',1,1,1,'2026-12-01 05:28:36',80,'2026-12-01 05:23:00','2026-12-01 05:28:36'),(9,2,'ruang_tamu','Menyapu & mengepel lantai ruang tamu hingga bersih',0,1,0,NULL,10,'2026-12-08 06:31:42','2026-12-08 06:31:42'),(10,2,'ruang_tamu','Mengelap debu meja, sofa, rak, dan permukaan kaca',0,1,0,NULL,20,'2026-12-08 06:31:42','2026-12-08 06:31:42'),(11,2,'dapur','Mencuci peralatan makan/masak & membersihkan bak cuci piring',0,1,0,NULL,30,'2026-12-08 06:31:42','2026-12-08 06:31:42'),(12,2,'dapur','Mengelap meja dapur, kompor, dan membuang sampah dapur',0,1,0,NULL,40,'2026-12-08 06:31:42','2026-12-08 06:31:42'),(13,2,'kamar_mandi','Menyikat lantai, kloset, dan membersihkan wastafel kamar mandi',0,1,0,NULL,50,'2026-12-08 06:31:42','2026-12-08 06:31:42'),(14,2,'kamar','Merapikan tempat tidur, menyapu/mengepel lantai, dan membuang sampah',0,1,0,NULL,60,'2026-12-08 06:31:42','2026-12-08 06:31:42');
/*!40000 ALTER TABLE `sop_checklist_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sop_evidences`
--

DROP TABLE IF EXISTS `sop_evidences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sop_evidences` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sop_session_id` bigint unsigned NOT NULL,
  `phase` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area_key` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area_label` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `media_type` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'photo',
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration_seconds` tinyint unsigned DEFAULT NULL,
  `capture_source` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'camera_live',
  `captured_at` timestamp NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `sha256_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `purged_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sop_evidences_sop_session_id_foreign` (`sop_session_id`),
  KEY `sop_evidences_phase_index` (`phase`),
  KEY `sop_evidences_expires_at_index` (`expires_at`),
  CONSTRAINT `sop_evidences_sop_session_id_foreign` FOREIGN KEY (`sop_session_id`) REFERENCES `sop_sessions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sop_evidences`
--

LOCK TABLES `sop_evidences` WRITE;
/*!40000 ALTER TABLE `sop_evidences` DISABLE KEYS */;
INSERT INTO `sop_evidences` VALUES (1,1,'before','dapur','Dapur','photo','sop_evidence/TRX-20261201110001/iWJPELMNKxV84MYaerwCOne1s88aL8gV00tyNuFX.jpg',NULL,'camera_live','2026-12-01 05:29:30',-6.2615000,106.8106000,'96ecbdea03c4eed1eca07377ed3ed970a6e2767bd91adae8c586fb615361ff1f',NULL,'2026-12-31 05:29:31',NULL,'2026-12-01 05:29:31','2026-12-01 05:29:31'),(2,1,'before','kamar_mandi','Kamar Mandi','photo','sop_evidence/TRX-20261201110001/8RMqAX0W76VE9BaHo0h9b9jJDeWiQJk0OTNP5ufA.jpg',NULL,'camera_live','2026-12-01 05:29:31',-6.2615000,106.8106000,'96ecbdea03c4eed1eca07377ed3ed970a6e2767bd91adae8c586fb615361ff1f',NULL,'2026-12-31 05:29:31',NULL,'2026-12-01 05:29:31','2026-12-01 05:29:31'),(3,1,'before','ruang_tamu','Ruang Tamu','photo','sop_evidence/TRX-20261201110001/MROxlSQREGpatW4RglqoZjMgjc50YjZIEO7yLhO2.jpg',NULL,'camera_live','2026-12-01 05:29:31',-6.2615000,106.8106000,'96ecbdea03c4eed1eca07377ed3ed970a6e2767bd91adae8c586fb615361ff1f',NULL,'2026-12-31 05:29:32',NULL,'2026-12-01 05:29:32','2026-12-01 05:29:32'),(4,1,'before','kamar','Kamar Tidur','photo','sop_evidence/TRX-20261201110001/WZsThS0Aaz0F3YSKaFzYJPeZ2isyA4RVDgderGtH.jpg',NULL,'camera_live','2026-12-01 05:29:32',-6.2615000,106.8106000,'96ecbdea03c4eed1eca07377ed3ed970a6e2767bd91adae8c586fb615361ff1f',NULL,'2026-12-31 05:29:32',NULL,'2026-12-01 05:29:32','2026-12-01 05:29:32'),(5,1,'valuables','barang_berharga','Kondisi Barang Berharga','photo','sop_evidence/TRX-20261201110001/l4LCQfjU53Et10aN2tsBmCYwuEYxgu25zB5x04d1.jpg',NULL,'camera_live','2026-12-01 05:29:32',-6.2615000,106.8106000,'96ecbdea03c4eed1eca07377ed3ed970a6e2767bd91adae8c586fb615361ff1f',NULL,'2026-12-31 05:29:33',NULL,'2026-12-01 05:29:33','2026-12-01 05:29:33'),(6,1,'after','dapur','Dapur','photo','sop_evidence/TRX-20261201110001/RFmz4KJ8EnkRy5lenyv5SO2daKWWIX6xJYlR3wl7.jpg',NULL,'camera_live','2026-12-01 05:29:33',-6.2615000,106.8106000,'57ac04d68601117eb0a986610d85ca51a5caa2a414b2a0780ef3881046618b5f',NULL,'2026-12-31 05:29:33',NULL,'2026-12-01 05:29:33','2026-12-01 05:29:33'),(7,1,'after','kamar_mandi','Kamar Mandi','photo','sop_evidence/TRX-20261201110001/RGMAclVVswDRUaYwEgEBc6xGv4zEwaBtbAxdhscW.jpg',NULL,'camera_live','2026-12-01 05:29:33',-6.2615000,106.8106000,'57ac04d68601117eb0a986610d85ca51a5caa2a414b2a0780ef3881046618b5f',NULL,'2026-12-31 05:29:34',NULL,'2026-12-01 05:29:34','2026-12-01 05:29:34'),(8,1,'after','ruang_tamu','Ruang Tamu','photo','sop_evidence/TRX-20261201110001/VoyUz33Q8sP4CdFm4ancDJVoHpf9S8x0SbEs0ibb.jpg',NULL,'camera_live','2026-12-01 05:29:34',-6.2615000,106.8106000,'57ac04d68601117eb0a986610d85ca51a5caa2a414b2a0780ef3881046618b5f',NULL,'2026-12-31 05:29:35',NULL,'2026-12-01 05:29:35','2026-12-01 05:29:35'),(9,1,'after','kamar','Kamar Tidur','photo','sop_evidence/TRX-20261201110001/67EwvyVUQoDjuynNk63uCfZDK7YBOwM9yjK1l5hV.jpg',NULL,'camera_live','2026-12-01 05:29:35',-6.2615000,106.8106000,'57ac04d68601117eb0a986610d85ca51a5caa2a414b2a0780ef3881046618b5f',NULL,'2026-12-31 05:29:35',NULL,'2026-12-01 05:29:35','2026-12-01 05:29:35');
/*!40000 ALTER TABLE `sop_evidences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sop_rework_requests`
--

DROP TABLE IF EXISTS `sop_rework_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sop_rework_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sop_session_id` bigint unsigned NOT NULL,
  `sop_checklist_item_id` bigint unsigned DEFAULT NULL,
  `requested_by_user_id` bigint unsigned NOT NULL,
  `complaint_note` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `resolution_evidence_id` bigint unsigned DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sop_rework_requests_sop_session_id_foreign` (`sop_session_id`),
  KEY `sop_rework_requests_sop_checklist_item_id_foreign` (`sop_checklist_item_id`),
  KEY `sop_rework_requests_resolution_evidence_id_foreign` (`resolution_evidence_id`),
  KEY `sop_rework_requests_status_index` (`status`),
  CONSTRAINT `sop_rework_requests_resolution_evidence_id_foreign` FOREIGN KEY (`resolution_evidence_id`) REFERENCES `sop_evidences` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sop_rework_requests_sop_checklist_item_id_foreign` FOREIGN KEY (`sop_checklist_item_id`) REFERENCES `sop_checklist_items` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sop_rework_requests_sop_session_id_foreign` FOREIGN KEY (`sop_session_id`) REFERENCES `sop_sessions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sop_rework_requests`
--

LOCK TABLES `sop_rework_requests` WRITE;
/*!40000 ALTER TABLE `sop_rework_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `sop_rework_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sop_sessions`
--

DROP TABLE IF EXISTS `sop_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sop_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_transaksi` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_date` date NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `worker_id` bigint unsigned NOT NULL,
  `service_type` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Harian',
  `allow_area_photo` tinyint(1) NOT NULL DEFAULT '1',
  `allow_valuables_photo` tinyint(1) NOT NULL DEFAULT '0',
  `special_requests` text COLLATE utf8mb4_unicode_ci,
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `checkin_lat` decimal(10,7) DEFAULT NULL,
  `checkin_lng` decimal(10,7) DEFAULT NULL,
  `checkin_distance_km` decimal(6,2) DEFAULT NULL,
  `checked_out_at` timestamp NULL DEFAULT NULL,
  `checkout_lat` decimal(10,7) DEFAULT NULL,
  `checkout_lng` decimal(10,7) DEFAULT NULL,
  `status` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `confirmation_deadline_at` timestamp NULL DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `confirmed_by` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_notified_started` tinyint(1) NOT NULL DEFAULT '0',
  `customer_notified_finished` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sop_sessions_id_transaksi_work_date_unique` (`id_transaksi`,`work_date`),
  KEY `sop_sessions_id_transaksi_index` (`id_transaksi`),
  KEY `sop_sessions_work_date_index` (`work_date`),
  KEY `sop_sessions_user_id_index` (`user_id`),
  KEY `sop_sessions_worker_id_index` (`worker_id`),
  KEY `sop_sessions_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sop_sessions`
--

LOCK TABLES `sop_sessions` WRITE;
/*!40000 ALTER TABLE `sop_sessions` DISABLE KEYS */;
INSERT INTO `sop_sessions` VALUES (1,'TRX-20261201110001','2026-12-01',3,11,'Harian',1,1,'Tolong bersihkan dapur ekstra; kucing jangan keluar','2026-12-01 05:28:00',NULL,NULL,NULL,'2026-12-01 05:30:49',NULL,NULL,'approved','2026-12-02 05:30:49','2026-12-01 05:33:02','customer',1,1,'2026-12-01 05:23:00','2026-12-01 05:33:02'),(2,'TRX-20261208120001','2026-12-09',4,12,'Harian',1,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'pending',NULL,NULL,NULL,0,0,'2026-12-08 06:31:42','2026-12-08 06:31:42');
/*!40000 ALTER TABLE `sop_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sop_templates`
--

DROP TABLE IF EXISTS `sop_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sop_templates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_type` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area_key` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sop_templates_service_type_index` (`service_type`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sop_templates`
--

LOCK TABLES `sop_templates` WRITE;
/*!40000 ALTER TABLE `sop_templates` DISABLE KEYS */;
INSERT INTO `sop_templates` VALUES (1,'Harian','ruang_tamu','Menyapu & mengepel lantai ruang tamu hingga bersih',1,10,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(2,'Mingguan','ruang_tamu','Menyapu & mengepel lantai ruang tamu hingga bersih',1,10,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(3,'Harian','ruang_tamu','Mengelap debu meja, sofa, rak, dan permukaan kaca',1,20,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(4,'Mingguan','ruang_tamu','Mengelap debu meja, sofa, rak, dan permukaan kaca',1,20,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(5,'Harian','dapur','Mencuci peralatan makan/masak & membersihkan bak cuci piring',1,30,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(6,'Mingguan','dapur','Mencuci peralatan makan/masak & membersihkan bak cuci piring',1,30,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(7,'Harian','dapur','Mengelap meja dapur, kompor, dan membuang sampah dapur',1,40,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(8,'Mingguan','dapur','Mengelap meja dapur, kompor, dan membuang sampah dapur',1,40,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(9,'Harian','kamar_mandi','Menyikat lantai, kloset, dan membersihkan wastafel kamar mandi',1,50,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(10,'Mingguan','kamar_mandi','Menyikat lantai, kloset, dan membersihkan wastafel kamar mandi',1,50,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(11,'Harian','kamar','Merapikan tempat tidur, menyapu/mengepel lantai, dan membuang sampah',1,60,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(12,'Mingguan','kamar','Merapikan tempat tidur, menyapu/mengepel lantai, dan membuang sampah',1,60,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(13,'Mingguan','kamar','Mengganti sprei/sarung bantal & merapikan lemari bagian luar',1,70,1,'2026-12-08 06:04:59','2026-12-08 06:04:59'),(14,'Mingguan','dapur','Membersihkan bagian luar kulkas, dispenser, dan rak bumbu',1,80,1,'2026-12-08 06:04:59','2026-12-08 06:04:59');
/*!40000 ALTER TABLE `sop_templates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_transaksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `worker_id` bigint unsigned NOT NULL,
  `tipe_pekerjaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_qty` int NOT NULL,
  `date_from` date DEFAULT NULL,
  `date_to` date DEFAULT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_pemesan` text COLLATE utf8mb4_unicode_ci,
  `kabupaten` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provinsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_kerja` date NOT NULL,
  `konfirmasi` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No',
  `status_bekerja` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_selesai` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum Bayar',
  `snap_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_dana_terkirim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum',
  `alasan_cancel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_tujuan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_rekening` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fee_platform` decimal(15,2) NOT NULL DEFAULT '0.00',
  `nominal_cair` decimal(15,2) NOT NULL DEFAULT '0.00',
  `waktu_cair` timestamp NULL DEFAULT NULL,
  `rating` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transactions_user_id_foreign` (`user_id`),
  KEY `transactions_worker_id_foreign` (`worker_id`),
  CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transactions_worker_id_foreign` FOREIGN KEY (`worker_id`) REFERENCES `workers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=105 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
INSERT INTO `transactions` VALUES (1,'TRX-2026112910001','2026-11-29',2,1,'Harian',1,'2026-11-29','2026-11-29','081288997721','Jalan jalan','Kota Bogor','Jawa Barat','2026-11-29','Yes','Menunggu',NULL,'Sudah Bayar',NULL,'manual_transfer','Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-29 01:41:45','2026-11-29 02:29:32'),(2,'TRX-2026112910002','2026-11-29',2,1,'Harian',1,'2026-11-29','2026-11-29','081288997721','Jalan jalan','Kota Bogor','Jawa Barat','2026-11-29','No',NULL,NULL,'Belum Bayar','1dd79060-fe19-460f-b56b-1b9e448ea842',NULL,'Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-29 02:10:31','2026-11-29 02:16:45'),(3,'TRX-2026112910003','2026-11-29',2,1,'Harian',1,'2026-11-29','2026-11-29','081288997721','Jalan jalan','Kota Bogor','Jawa Barat','2026-11-29','No',NULL,NULL,'Belum Bayar',NULL,NULL,'Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-29 02:42:55','2026-11-29 02:42:55'),(4,'TRX-2026112910004','2026-11-29',2,1,'Harian',1,'2026-11-29','2026-11-29','081288997721','Jalan jalan','Kota Bogor','Jawa Barat','2026-11-29','No',NULL,NULL,'Belum Bayar',NULL,NULL,'Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-29 03:04:27','2026-11-29 03:04:27'),(5,'TRX-2026112910005','2026-11-29',2,1,'Harian',1,'2026-11-29','2026-11-29','081288997721','Jalan jalan','Kota Bogor','Jawa Barat','2026-11-29','No',NULL,NULL,'Belum Bayar',NULL,NULL,'Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-29 03:15:14','2026-11-29 03:15:14'),(6,'TRX-2026120110001','2026-12-01',2,1,'Harian',1,'2026-12-01','2026-12-01','081288997721','Jalan jalan','Kota Bogor','Jawa Barat','2026-12-01','No',NULL,NULL,'Belum Bayar',NULL,NULL,'Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-30 22:50:15','2026-11-30 22:50:15'),(40,'TRX-2026103110001','2026-10-31',1,1,'Harian',3,'2026-10-31','2026-11-02','081345678910','Jalan Gotong Royong','Jakarta Timur','DKI Jakarta','2026-10-31','Yes','Proses','Selesai','Sudah Bayar',NULL,NULL,'Terkirim',NULL,'BCA','12345678910','Budi',45000.00,255000.00,'2026-10-31 04:02:33',5,'2026-10-31 02:39:18','2026-10-31 04:03:52'),(41,'TRX-2026103110001','2026-10-31',1,1,'Harian',3,'2026-10-31','2026-11-02','081345678910','Jalan Gotong Royong','Jakarta Timur','DKI Jakarta','2026-11-01','Yes','Proses','Selesai','Sudah Bayar',NULL,NULL,'Terkirim',NULL,'BCA','12345678910','Budi',45000.00,255000.00,'2026-10-31 04:02:33',5,'2026-10-31 02:39:18','2026-10-31 04:03:52'),(42,'TRX-2026103110001','2026-10-31',1,1,'Harian',3,'2026-10-31','2026-11-02','081345678910','Jalan Gotong Royong','Jakarta Timur','DKI Jakarta','2026-11-02','Yes','Proses','Selesai','Sudah Bayar',NULL,NULL,'Terkirim',NULL,'BCA','12345678910','Budi',45000.00,255000.00,'2026-10-31 04:02:33',5,'2026-10-31 02:39:18','2026-10-31 04:03:52'),(47,'TRX-2026111020002','2026-11-10',2,2,'Harian',2,'2026-11-10','2026-11-11','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-10','Yes','Menunggu',NULL,'Sudah Bayar','ab96a3e2-d9eb-4059-b89a-71a64987f7f6','bank_transfer','Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:07:51','2026-11-10 07:05:32'),(48,'TRX-2026111020002','2026-11-10',2,2,'Harian',2,'2026-11-10','2026-11-11','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-11','Yes','Menunggu',NULL,'Sudah Bayar','ab96a3e2-d9eb-4059-b89a-71a64987f7f6','bank_transfer','Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:07:51','2026-11-10 07:05:32'),(49,'TRX-2026111070001','2026-11-10',2,7,'Mingguan',1,'2026-11-12','2026-11-18','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-12','No',NULL,NULL,'Sudah Bayar','d5a042da-bd12-4ba5-a889-f456af62ba1e','qris','Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:10:12','2026-11-09 21:15:22'),(50,'TRX-2026111070001','2026-11-10',2,7,'Mingguan',1,'2026-11-12','2026-11-18','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-13','No',NULL,NULL,'Sudah Bayar','d5a042da-bd12-4ba5-a889-f456af62ba1e','qris','Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:10:12','2026-11-09 21:15:22'),(51,'TRX-2026111070001','2026-11-10',2,7,'Mingguan',1,'2026-11-12','2026-11-18','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-14','No',NULL,NULL,'Sudah Bayar','d5a042da-bd12-4ba5-a889-f456af62ba1e','qris','Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:10:12','2026-11-09 21:15:22'),(52,'TRX-2026111070001','2026-11-10',2,7,'Mingguan',1,'2026-11-12','2026-11-18','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-15','No',NULL,NULL,'Sudah Bayar','d5a042da-bd12-4ba5-a889-f456af62ba1e','qris','Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:10:12','2026-11-09 21:15:22'),(53,'TRX-2026111070001','2026-11-10',2,7,'Mingguan',1,'2026-11-12','2026-11-18','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-16','No',NULL,NULL,'Sudah Bayar','d5a042da-bd12-4ba5-a889-f456af62ba1e','qris','Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:10:12','2026-11-09 21:15:22'),(54,'TRX-2026111070001','2026-11-10',2,7,'Mingguan',1,'2026-11-12','2026-11-18','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-17','No',NULL,NULL,'Sudah Bayar','d5a042da-bd12-4ba5-a889-f456af62ba1e','qris','Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:10:12','2026-11-09 21:15:22'),(55,'TRX-2026111070001','2026-11-10',2,7,'Mingguan',1,'2026-11-12','2026-11-18','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-18','No',NULL,NULL,'Sudah Bayar','d5a042da-bd12-4ba5-a889-f456af62ba1e','qris','Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:10:12','2026-11-09 21:15:22'),(56,'TRX-2026111020003','2026-11-10',2,2,'Mingguan',1,'2026-11-11','2026-11-17','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-11','Rejected','Ditolak',NULL,'Batal','8a895f16-886e-49ea-880e-f1bd6d87f63d','cstore','Refund ke Saldo','Tercancel karena tidak dikonfirmasi (tidak) oleh worker (jadwal bentrok dengan order #TRX-2026111020002)',NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:16:50','2026-11-10 07:36:49'),(57,'TRX-2026111020003','2026-11-10',2,2,'Mingguan',1,'2026-11-11','2026-11-17','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-12','Rejected','Ditolak',NULL,'Batal','8a895f16-886e-49ea-880e-f1bd6d87f63d','cstore','Refund ke Saldo','Tercancel karena tidak dikonfirmasi (tidak) oleh worker (jadwal bentrok dengan order #TRX-2026111020002)',NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:16:50','2026-11-10 07:36:49'),(58,'TRX-2026111020003','2026-11-10',2,2,'Mingguan',1,'2026-11-11','2026-11-17','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-13','Rejected','Ditolak',NULL,'Batal','8a895f16-886e-49ea-880e-f1bd6d87f63d','cstore','Refund ke Saldo','Tercancel karena tidak dikonfirmasi (tidak) oleh worker (jadwal bentrok dengan order #TRX-2026111020002)',NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:16:50','2026-11-10 07:36:49'),(59,'TRX-2026111020003','2026-11-10',2,2,'Mingguan',1,'2026-11-11','2026-11-17','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-14','Rejected','Ditolak',NULL,'Batal','8a895f16-886e-49ea-880e-f1bd6d87f63d','cstore','Refund ke Saldo','Tercancel karena tidak dikonfirmasi (tidak) oleh worker (jadwal bentrok dengan order #TRX-2026111020002)',NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:16:50','2026-11-10 07:36:49'),(60,'TRX-2026111020003','2026-11-10',2,2,'Mingguan',1,'2026-11-11','2026-11-17','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-15','Rejected','Ditolak',NULL,'Batal','8a895f16-886e-49ea-880e-f1bd6d87f63d','cstore','Refund ke Saldo','Tercancel karena tidak dikonfirmasi (tidak) oleh worker (jadwal bentrok dengan order #TRX-2026111020002)',NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:16:50','2026-11-10 07:36:49'),(61,'TRX-2026111020003','2026-11-10',2,2,'Mingguan',1,'2026-11-11','2026-11-17','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-16','Rejected','Ditolak',NULL,'Batal','8a895f16-886e-49ea-880e-f1bd6d87f63d','cstore','Refund ke Saldo','Tercancel karena tidak dikonfirmasi (tidak) oleh worker (jadwal bentrok dengan order #TRX-2026111020002)',NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:16:50','2026-11-10 07:36:49'),(62,'TRX-2026111020003','2026-11-10',2,2,'Mingguan',1,'2026-11-11','2026-11-17','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-17','Rejected','Ditolak',NULL,'Batal','8a895f16-886e-49ea-880e-f1bd6d87f63d','cstore','Refund ke Saldo','Tercancel karena tidak dikonfirmasi (tidak) oleh worker (jadwal bentrok dengan order #TRX-2026111020002)',NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 21:16:50','2026-11-10 07:36:49'),(63,'TRX-REFUND-1794291987','2026-11-10',1,1,'Harian',1,'2026-11-10','2026-11-10','08123456789','Alamat Uji Coba','Jakarta Selatan','DKI Jakarta','2026-11-10','Rejected','Ditolak',NULL,'Sudah Bayar',NULL,'midtrans','Refund ke Saldo',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-09 23:26:27','2026-11-09 23:26:27'),(80,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-13','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:34','2026-11-10 07:30:52'),(81,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-14','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:34','2026-11-10 07:30:52'),(82,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-15','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:34','2026-11-10 07:30:52'),(83,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-16','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:34','2026-11-10 07:30:52'),(84,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-17','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:35','2026-11-10 07:30:52'),(85,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-18','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:35','2026-11-10 07:30:52'),(86,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-19','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:35','2026-11-10 07:30:52'),(87,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-20','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:35','2026-11-10 07:30:52'),(88,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-21','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:35','2026-11-10 07:30:52'),(89,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-22','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:35','2026-11-10 07:30:52'),(90,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-23','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:35','2026-11-10 07:30:52'),(91,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-24','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:35','2026-11-10 07:30:52'),(92,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-25','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:35','2026-11-10 07:30:52'),(93,'TRX-2026111070002','2026-11-10',2,7,'Mingguan',2,'2026-11-13','2026-11-26','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-26','Yes','Selesai','Selesai','Sudah Bayar','8f8f8490-7bf7-4a1f-aeb9-be486aa3c35b','echannel','Terkirim',NULL,'Mandiri','12345678910','jojo',225000.00,1275000.00,'2026-11-10 07:30:52',NULL,'2026-11-10 07:21:35','2026-11-10 07:30:52'),(102,'TRX-2026111850001','2026-11-18',2,5,'Harian',1,'2026-11-18','2026-11-18','081234567899','Jalan Surabaya No 70','Kota Surabaya','Jawa Timur','2026-11-18','No',NULL,NULL,'Belum Bayar','82c33948-05bf-4ec7-91c4-24e72078b891',NULL,'Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-11-18 06:08:10','2026-11-18 06:08:12'),(103,'TRX-20261201110001','2026-12-01',3,11,'Harian',1,'2026-12-01','2026-12-01','081311223344','Jl. Kemang Selatan No. 12','Jakarta Selatan','DKI Jakarta','2026-12-01','Yes','Selesai','Selesai','Sudah Bayar',NULL,'qris','Terkirim',NULL,'BCA','1234567890','Siti QA E2E',18000.00,102000.00,'2026-12-01 05:36:00',5,'2026-12-01 05:23:00','2026-12-01 05:36:00'),(104,'TRX-20261208120001','2026-12-08',4,12,'Harian',1,'2026-12-09','2026-12-09','081288997721','Jalan jalan','Kota Bogor','Jawa Barat','2026-12-09','No',NULL,NULL,'Sudah Bayar',NULL,'va_mandiri','Belum',NULL,NULL,NULL,NULL,0.00,0.00,NULL,NULL,'2026-12-08 06:31:42','2026-12-08 06:31:56');
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `saldo` decimal(14,2) NOT NULL DEFAULT '0.00',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sex` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `provinsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kabupaten` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_lengkap` text COLLATE utf8mb4_unicode_ci,
  `foto_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Reinnaldo Hasman','aldodrraf@gmail.com',720000.00,NULL,'$2y$12$sP88TAo3IeGvWm7i206RhujzkPvSpjxKrUnvhPdqMCkKoMtJc7PtW','123456789101112','081345678910','Male','1995-12-28','DKI Jakarta','Jakarta Timur','Jalan Gotong Royong','uploads/user_foto/user_reinnaldo_hasman_1793444839.jpg',NULL,'2026-10-19 04:12:12','2026-11-10 08:15:08'),(2,'Rizaludin','rizaludin@gmail.com',700000.00,NULL,'$2y$12$RVfMfQSK5bGi0e0CG.G1KuNlE.bGVLp3yc1K4UhPhEPuF4A0/lTzS','31750123456789','081234567899','Male','1998-11-11','Jawa Timur','Kota Surabaya','Jalan Surabaya No 70',NULL,NULL,'2026-11-09 21:06:35','2026-11-18 06:06:46'),(3,'Budi QA E2E','budi.e2e.20261201@mybantu.test',0.00,NULL,'$2y$12$78dVxlKiTyDU1CeT31FxreXd3VKEsZIrjGMbOZvzSq4SR49VV1gq6','3174010506900011','081311223344','Male','1990-06-05','DKI Jakarta','Jakarta Selatan','Jl. Kemang Selatan No. 12',NULL,NULL,'2026-12-01 05:21:17','2026-12-01 05:21:17'),(4,'Snoop Dog','snoopdog@mybantu.com',0.00,NULL,'$2y$12$TuanRW70EcSUSzs7DQsLKOeXnoSBHtTPGUwnwBWY2ZyfgdsZql5nq','3270879900212','081288997721','Male','1982-09-19','Jawa Barat','Kota Bogor','Jalan jalan',NULL,NULL,'2026-12-08 06:30:18','2026-12-08 06:30:18');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `worker_sanctions`
--

DROP TABLE IF EXISTS `worker_sanctions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `worker_sanctions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `worker_id` bigint unsigned NOT NULL,
  `admin_id` bigint unsigned DEFAULT NULL,
  `level` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `worker_sanctions_worker_id_foreign` (`worker_id`),
  KEY `worker_sanctions_level_index` (`level`),
  CONSTRAINT `worker_sanctions_worker_id_foreign` FOREIGN KEY (`worker_id`) REFERENCES `workers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `worker_sanctions`
--

LOCK TABLES `worker_sanctions` WRITE;
/*!40000 ALTER TABLE `worker_sanctions` DISABLE KEYS */;
/*!40000 ALTER TABLE `worker_sanctions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `worker_sop_onboardings`
--

DROP TABLE IF EXISTS `worker_sop_onboardings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `worker_sop_onboardings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `worker_id` bigint unsigned NOT NULL,
  `quiz_score` tinyint unsigned NOT NULL DEFAULT '0',
  `passed` tinyint(1) NOT NULL DEFAULT '0',
  `quiz_answers` json DEFAULT NULL,
  `agreed_appearance_ethics` tinyint(1) NOT NULL DEFAULT '0',
  `agreed_privacy_rules` tinyint(1) NOT NULL DEFAULT '0',
  `agreed_safety_rules` tinyint(1) NOT NULL DEFAULT '0',
  `signed_fullname` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signature_ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `worker_sop_onboardings_worker_id_foreign` (`worker_id`),
  CONSTRAINT `worker_sop_onboardings_worker_id_foreign` FOREIGN KEY (`worker_id`) REFERENCES `workers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `worker_sop_onboardings`
--

LOCK TABLES `worker_sop_onboardings` WRITE;
/*!40000 ALTER TABLE `worker_sop_onboardings` DISABLE KEYS */;
INSERT INTO `worker_sop_onboardings` VALUES (1,11,100,1,'{\"q1\": \"b\", \"q2\": \"b\", \"q3\": \"a\", \"q4\": \"b\", \"q5\": \"b\"}',1,1,1,'Siti QA E2E','127.0.0.1','2026-12-01 05:17:45','2026-12-01 05:17:45','2026-12-01 05:17:45'),(2,12,100,1,'{\"q1\": \"b\", \"q2\": \"b\", \"q3\": \"a\", \"q4\": \"b\", \"q5\": \"b\"}',1,1,1,'john Wick','127.0.0.1','2026-12-08 06:25:48','2026-12-08 06:25:48','2026-12-08 06:25:48');
/*!40000 ALTER TABLE `worker_sop_onboardings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `workers`
--

DROP TABLE IF EXISTS `workers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `workers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `fullname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `emergency_contact_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emergency_contact_relation` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emergency_contact_phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emergency_contact_verified_at` timestamp NULL DEFAULT NULL,
  `emergency_contact_verified_by` bigint unsigned DEFAULT NULL,
  `sex` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `provinsi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kabupaten` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kecamatan` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_lengkap` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ktp_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skck_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe_pekerjaan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status_data` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum terverifikasi',
  `status_worker` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AKTIF',
  `sop_level` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baru',
  `sop_compliance_score` decimal(5,2) NOT NULL DEFAULT '0.00',
  `sop_onboarding_passed` tinyint(1) NOT NULL DEFAULT '0',
  `code_of_ethics_signed_at` timestamp NULL DEFAULT NULL,
  `suspended_until` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `workers_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `workers`
--

LOCK TABLES `workers` WRITE;
/*!40000 ALTER TABLE `workers` DISABLE KEYS */;
INSERT INTO `workers` VALUES (1,'Budi','budi@gmail.com','$2y$12$11HYThsGsySUFZZ/elgdAeTlNv2FJeuU6tedLF.9MQTU7PeaRb1Gm','123456789101112','081345678910',NULL,NULL,NULL,NULL,NULL,'Male','1995-01-01','DKI Jakarta','Jakarta Timur',NULL,'Jalan Jakarta',NULL,'uploads/ktp/budi_KTP_001.pdf','uploads/skck/budi_SKCK_001.pdf','Harian',NULL,'sudah terverifikasi','AKTIF','Baru',0.00,0,NULL,NULL,'2026-10-19 03:51:56','2026-11-24 02:42:04'),(2,'Banu','banu@gmail.com','$2y$12$11HYThsGsySUFZZ/elgdAeTlNv2FJeuU6tedLF.9MQTU7PeaRb1Gm','123456789101112','081345678910',NULL,NULL,NULL,NULL,NULL,'Male','1995-01-01','DKI Jakarta','Jakarta Selatan',NULL,'Jalan Jakarta',NULL,'uploads/ktp/budi_KTP_001.pdf','uploads/skck/budi_SKCK_001.pdf','Harian, Mingguan',NULL,'belum terverifikasi','AKTIF','Baru',0.00,0,NULL,NULL,'2026-10-19 03:51:56','2026-11-24 02:42:04'),(3,'Bowo','bowo@gmail.com','$2y$12$11HYThsGsySUFZZ/elgdAeTlNv2FJeuU6tedLF.9MQTU7PeaRb1Gm','123456789101112','081345678910',NULL,NULL,NULL,NULL,NULL,'Male','1995-01-01','DKI Jakarta','Jakarta Timur',NULL,'Jalan Jakarta',NULL,'uploads/ktp/budi_KTP_001.pdf','uploads/skck/budi_SKCK_001.pdf','Harian, Mingguan',NULL,'belum terverifikasi','AKTIF','Baru',0.00,0,NULL,NULL,'2026-10-19 03:51:56','2026-11-24 02:42:04'),(4,'Asep','asep@gmail.com','$2y$12$11HYThsGsySUFZZ/elgdAeTlNv2FJeuU6tedLF.9MQTU7PeaRb1Gm','123456789101112','081345678910',NULL,NULL,NULL,NULL,NULL,'Male','1995-01-01','DKI Jakarta','Jakarta Timur',NULL,'Jalan Jakarta',NULL,'uploads/ktp/budi_KTP_001.pdf','uploads/skck/budi_SKCK_001.pdf','Harian',NULL,'belum terverifikasi','AKTIF','Baru',0.00,0,NULL,NULL,'2026-10-19 03:51:56','2026-11-24 02:42:04'),(5,'Joko','joko@gmail.com','$2y$12$11HYThsGsySUFZZ/elgdAeTlNv2FJeuU6tedLF.9MQTU7PeaRb1Gm','123456789101112','081345678910',NULL,NULL,NULL,NULL,NULL,'Male','1995-01-01','Jawa Barat','Depok',NULL,'Jalan Depok',NULL,'uploads/ktp/budi_KTP_001.pdf','uploads/skck/budi_SKCK_001.pdf','Harian, Mingguan','Saya memiliki pengalaman dalam 10 tahun untuk membersihkan segala hal-hal yang kotor, baik rumah kecil ataupun rumah besar,','belum terverifikasi','AKTIF','Baru',0.00,0,NULL,NULL,'2026-10-19 03:51:56','2026-11-24 02:42:04'),(6,'Sisi','sisi@gmail.com','$2y$12$hDDS4uqa8cg.SnIVbLTUG.Tc2MRaTJqxMXAFZcMiqhFZkwXgiIXu.','123456789101112','081345678910',NULL,NULL,NULL,NULL,NULL,'Female','2000-01-01','Jawa Tengah','Semarang',NULL,'Jl. Semarang','uploads/foto/sisi_Foto_001.jpg','uploads/ktp/sisi_KTP_001.pdf','uploads/skck/sisi_SKCK_001.pdf','Harian, Mingguan',NULL,'belum terverifikasi','AKTIF','Baru',0.00,0,NULL,NULL,'2026-10-21 04:51:29','2026-10-21 04:51:29'),(7,'jojo','jojo@gmail.com','$2y$12$T9NqyJJe/V9V.jZhMpT2MeTe4pCXfi2xI7RRnfqixaQib4kz1TynW','123456789101112','081345678910',NULL,NULL,NULL,NULL,NULL,'Male','1995-01-10','DKI Jakarta','Jakarta Timur',NULL,'Jalan Jalan','uploads/foto/jojo_Foto_001.png','uploads/ktp/jojo_KTP_001.pdf','uploads/skck/jojo_SKCK_001.pdf','Mingguan',NULL,'sudah terverifikasi','NONAKTIF','Baru',0.00,0,NULL,NULL,'2026-10-21 08:52:46','2026-11-10 07:43:53'),(9,'Siti Nonaktif Test','siti_nonaktif_1794326417@test.com','$2y$12$KZ7bfrymh2rIjelMkcnT4emsHqQf27jlkq5aelA/ymGsVE5sFLJh.','1234567890123456','081299887766',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'DKI Jakarta','Jakarta Selatan',NULL,'Jl. Test No. 123',NULL,NULL,NULL,NULL,NULL,'belum terverifikasi','NONAKTIF','Baru',0.00,0,NULL,NULL,'2026-11-10 09:00:17','2026-11-10 09:00:17'),(11,'Siti QA E2E','siti.e2e.20261201@mybantu.test','$2y$12$x9ip7WJDUBzss7Ibe5tQN.WeiuWk5sB530IocaX0JLhWx1ntPL7JO','3174011205950009','081299887766',NULL,NULL,NULL,NULL,NULL,'Female','1995-05-12','DKI Jakarta','Jakarta Selatan','Kebayoran Baru','Jl. Melawai Raya No. 45, Kebayoran Baru','uploads/foto/siti_qa_e2e_Foto_001.jpg',NULL,NULL,'Harian, Mingguan',NULL,'sudah terverifikasi','AKTIF','Baru',100.00,1,'2026-12-01 05:17:45',NULL,'2026-12-01 05:15:27','2026-12-01 05:44:07'),(12,'john Wick','johnwick@mitramybantu.id','$2y$12$Lqt3MIy7K7xOMjq2mmIK5.dbAGffSHMwOblqb9rMOv2WUdURqIqXa','3270879900226','087788829099',NULL,NULL,NULL,NULL,NULL,'Male','1999-08-19','Jawa Barat','Kota Bogor','Bogor Tengah','Jalan jalan','uploads/foto/john_wick_Foto_001.jpg',NULL,'uploads/skck/SKCK_john_wick_1796736504.jpg','Harian, Mingguan',NULL,'belum terverifikasi','AKTIF','Baru',0.00,1,'2026-12-08 06:25:48',NULL,'2026-12-08 06:21:20','2026-12-08 06:28:24');
/*!40000 ALTER TABLE `workers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'mybantu'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-08 20:41:41
