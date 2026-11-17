-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: mooya
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba','i:3;',1794914797),('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer','i:1794914797;',1794914797);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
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
-- Table structure for table `kategoris`
--

DROP TABLE IF EXISTS `kategoris`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategoris` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategoris_nama_unique` (`nama`),
  UNIQUE KEY `kategoris_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategoris`
--

LOCK TABLES `kategoris` WRITE;
/*!40000 ALTER TABLE `kategoris` DISABLE KEYS */;
INSERT INTO `kategoris` VALUES (1,'Desain Grafis','desain-grafis','2026-11-17 03:50:13','2026-11-17 03:50:13'),(2,'Editing Video','editing-video','2026-11-17 03:50:13','2026-11-17 03:50:13'),(3,'Fotografi','fotografi','2026-11-17 03:50:13','2026-11-17 03:50:13'),(4,'Fashion','fashion','2026-11-17 03:50:13','2026-11-17 03:50:13'),(5,'Kuliner','kuliner','2026-11-17 03:50:13','2026-11-17 03:50:13'),(6,'Kerajinan','kerajinan','2026-11-17 03:50:13','2026-11-17 03:50:13'),(7,'Aksesoris','aksesoris','2026-11-17 03:50:13','2026-11-17 03:50:13'),(8,'Elektronik','elektronik','2026-11-17 03:50:13','2026-11-17 03:50:13'),(9,'Minuman','minuman','2026-11-17 03:50:13','2026-11-17 03:50:13'),(10,'Percetakan','percetakan','2026-11-17 03:50:13','2026-11-17 03:50:13');
/*!40000 ALTER TABLE `kategoris` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `keranjang_items`
--

DROP TABLE IF EXISTS `keranjang_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `keranjang_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `keranjang_id` bigint(20) unsigned NOT NULL,
  `produk_id` bigint(20) unsigned NOT NULL,
  `jumlah` int(10) unsigned NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `keranjang_items_keranjang_id_produk_id_unique` (`keranjang_id`,`produk_id`),
  KEY `keranjang_items_produk_id_foreign` (`produk_id`),
  CONSTRAINT `keranjang_items_keranjang_id_foreign` FOREIGN KEY (`keranjang_id`) REFERENCES `keranjangs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `keranjang_items_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `keranjang_items`
--

LOCK TABLES `keranjang_items` WRITE;
/*!40000 ALTER TABLE `keranjang_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `keranjang_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `keranjangs`
--

DROP TABLE IF EXISTS `keranjangs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `keranjangs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `keranjangs_user_id_unique` (`user_id`),
  CONSTRAINT `keranjangs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `keranjangs`
--

LOCK TABLES `keranjangs` WRITE;
/*!40000 ALTER TABLE `keranjangs` DISABLE KEYS */;
/*!40000 ALTER TABLE `keranjangs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `keuangan_mitras`
--

DROP TABLE IF EXISTS `keuangan_mitras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `keuangan_mitras` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mitra_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `tipe` enum('pemasukan','pengeluaran','penarikan') NOT NULL,
  `jumlah` bigint(20) unsigned NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `keuangan_mitras_order_id_foreign` (`order_id`),
  KEY `keuangan_mitras_mitra_id_tanggal_index` (`mitra_id`,`tanggal`),
  CONSTRAINT `keuangan_mitras_mitra_id_foreign` FOREIGN KEY (`mitra_id`) REFERENCES `mitras` (`id`) ON DELETE CASCADE,
  CONSTRAINT `keuangan_mitras_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `keuangan_mitras`
--

LOCK TABLES `keuangan_mitras` WRITE;
/*!40000 ALTER TABLE `keuangan_mitras` DISABLE KEYS */;
INSERT INTO `keuangan_mitras` VALUES (1,1,1,'pemasukan',300000,'Penjualan ORD-20261117-CONTOH1','2026-11-17','2026-11-17 03:50:18','2026-11-17 03:50:18'),(2,1,NULL,'pengeluaran',50000,'Biaya langganan software desain','2026-11-17','2026-11-17 03:50:18','2026-11-17 03:50:18');
/*!40000 ALTER TABLE `keuangan_mitras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_16_000001_create_kategoris_dan_mitras_table',1),(5,'2026_11_16_000002_create_produks_table',1),(6,'2026_11_16_000003_create_keranjang_tables',1),(7,'2026_11_16_000004_create_orders_tables',1),(8,'2026_11_16_000005_create_wishlist_dan_ulasan_tables',1),(9,'2026_11_16_000006_create_keuangan_mitras_table',1),(10,'2026_11_17_102720_create_personal_access_tokens_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mitras`
--

DROP TABLE IF EXISTS `mitras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mitras` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `nama_usaha` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `asal` enum('kelas_sendiri','kelas_lain') NOT NULL DEFAULT 'kelas_sendiri',
  `kontak` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status_verifikasi` enum('menunggu','terverifikasi','ditolak') NOT NULL DEFAULT 'menunggu',
  `catatan_verifikasi` text DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mitras_user_id_unique` (`user_id`),
  KEY `mitras_status_verifikasi_index` (`status_verifikasi`),
  CONSTRAINT `mitras_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mitras`
--

LOCK TABLES `mitras` WRITE;
/*!40000 ALTER TABLE `mitras` DISABLE KEYS */;
INSERT INTO `mitras` VALUES (1,3,'4 Sekawan Design Studio','Desain Grafis','kelas_sendiri','081300000001','Medan, Sumatera Utara','Usaha 4 Sekawan Design Studio di bidang Desain Grafis.',NULL,'terverifikasi',NULL,'2026-11-17 03:50:14','2026-11-17 03:50:14','2026-11-17 03:50:14'),(2,4,'4 Sekawan Video Edit','Editing Video','kelas_sendiri','081300000002','Medan, Sumatera Utara','Usaha 4 Sekawan Video Edit di bidang Editing Video.',NULL,'terverifikasi',NULL,'2026-11-17 03:50:15','2026-11-17 03:50:15','2026-11-17 03:50:15'),(3,5,'Medan Foto Kita','Fotografi','kelas_lain','081300000003','Medan, Sumatera Utara','Usaha Medan Foto Kita di bidang Fotografi.',NULL,'terverifikasi',NULL,'2026-11-17 03:50:15','2026-11-17 03:50:15','2026-11-17 03:50:15'),(4,6,'Kaos Sumut','Fashion','kelas_lain','081300000004','Medan, Sumatera Utara','Usaha Kaos Sumut di bidang Fashion.',NULL,'terverifikasi',NULL,'2026-11-17 03:50:15','2026-11-17 03:50:15','2026-11-17 03:50:15'),(5,7,'Dapur Mama Sari','Kuliner','kelas_lain','081300000005','Medan, Sumatera Utara','Usaha Dapur Mama Sari di bidang Kuliner.',NULL,'terverifikasi',NULL,'2026-11-17 03:50:16','2026-11-17 03:50:16','2026-11-17 03:50:16'),(6,8,'Kriya Batak Ulos','Kerajinan','kelas_lain','081300000006','Medan, Sumatera Utara','Usaha Kriya Batak Ulos di bidang Kerajinan.',NULL,'terverifikasi',NULL,'2026-11-17 03:50:16','2026-11-17 03:50:16','2026-11-17 03:50:16'),(7,9,'Aksesori Cantik Dewi','Aksesoris','kelas_lain','081300000007','Medan, Sumatera Utara','Usaha Aksesori Cantik Dewi di bidang Aksesoris.',NULL,'terverifikasi',NULL,'2026-11-17 03:50:17','2026-11-17 03:50:17','2026-11-17 03:50:17'),(8,10,'Gadget Corner Polmed','Elektronik','kelas_sendiri','081300000008','Medan, Sumatera Utara','Usaha Gadget Corner Polmed di bidang Elektronik.',NULL,'terverifikasi',NULL,'2026-11-17 03:50:17','2026-11-17 03:50:17','2026-11-17 03:50:17'),(9,11,'Kopi Tuntungan','Minuman','kelas_lain','081300000009','Medan, Sumatera Utara','Usaha Kopi Tuntungan di bidang Minuman.',NULL,'terverifikasi',NULL,'2026-11-17 03:50:18','2026-11-17 03:50:18','2026-11-17 03:50:18'),(10,12,'Cetak Cepat Medan','Percetakan','kelas_lain','081300000010','Medan, Sumatera Utara','Usaha Cetak Cepat Medan di bidang Percetakan.',NULL,'menunggu',NULL,NULL,'2026-11-17 03:50:18','2026-11-17 03:50:18');
/*!40000 ALTER TABLE `mitras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `produk_id` bigint(20) unsigned NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `harga` bigint(20) unsigned NOT NULL,
  `jumlah` int(10) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_produk_id_foreign` (`produk_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,1,'Desain Logo',150000,2,'2026-11-17 03:50:18','2026-11-17 03:50:18');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `mitra_id` bigint(20) unsigned NOT NULL,
  `total` bigint(20) unsigned NOT NULL,
  `status` enum('menunggu_pembayaran','dibayar','diproses','dikirim','selesai','dibatalkan','kedaluwarsa') NOT NULL DEFAULT 'menunggu_pembayaran',
  `alamat_pengiriman` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `expired_at` timestamp NULL DEFAULT NULL,
  `dibayar_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_id_unique` (`order_id`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_mitra_id_foreign` (`mitra_id`),
  KEY `orders_status_index` (`status`),
  CONSTRAINT `orders_mitra_id_foreign` FOREIGN KEY (`mitra_id`) REFERENCES `mitras` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'ORD-20261117-CONTOH1',2,1,300000,'selesai','Jl. Almamater No. 1, Medan',NULL,NULL,'2026-11-17 03:50:18','2026-11-17 03:50:18','2026-11-17 03:50:18');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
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
-- Table structure for table `pembayarans`
--

DROP TABLE IF EXISTS `pembayarans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pembayarans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `metode` varchar(255) DEFAULT NULL,
  `status` enum('pending','berhasil','gagal','kedaluwarsa','dibatalkan') NOT NULL DEFAULT 'pending',
  `waktu_bayar` timestamp NULL DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pembayarans_order_id_foreign` (`order_id`),
  KEY `pembayarans_transaction_id_index` (`transaction_id`),
  CONSTRAINT `pembayarans_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayarans`
--

LOCK TABLES `pembayarans` WRITE;
/*!40000 ALTER TABLE `pembayarans` DISABLE KEYS */;
INSERT INTO `pembayarans` VALUES (1,1,NULL,NULL,'credit_card','berhasil','2026-11-17 03:50:18',NULL,'2026-11-17 03:50:18','2026-11-17 03:50:18');
/*!40000 ALTER TABLE `pembayarans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES (1,'App\\Models\\User',1,'api','79bb1bbc78b6cc5c174112ecf84e5ff786e5db69f5ac1dbd052564c30376239d','[\"*\"]',NULL,NULL,'2026-11-17 03:52:37','2026-11-17 03:52:37'),(2,'App\\Models\\User',2,'api','11d2900a28eae04acb6fcd6a8498a797de3a00666644be35e012c071c034d175','[\"*\"]',NULL,NULL,'2026-11-17 04:01:33','2026-11-17 04:01:33'),(3,'App\\Models\\User',3,'api','59948c18043e57bd4fa10da108b6b4b0f732ee21eac4b565a8cdfbea330f627c','[\"*\"]',NULL,NULL,'2026-11-17 04:02:04','2026-11-17 04:02:04'),(4,'App\\Models\\User',2,'test-role','8f75724057eba0535aa73054cd16ef8accf9ce7f1f3a031554d04fa4b307eafc','[\"*\"]','2026-11-17 04:07:22',NULL,'2026-11-17 04:03:56','2026-11-17 04:07:22'),(5,'App\\Models\\User',3,'test-role-mitra','542db7895486f899e363296de2b6445b3fd44da2738a2bbee8bf7f921caa1d91','[\"*\"]','2026-11-17 04:11:42',NULL,'2026-11-17 04:10:06','2026-11-17 04:11:42'),(6,'App\\Models\\User',1,'api','843950f7a4499d363b1b81047a2061fbdd4513c9a09c7ed5dc036e989af405bd','[\"*\"]',NULL,NULL,'2026-11-17 04:25:37','2026-11-17 04:25:37'),(7,'App\\Models\\User',2,'api','5eabbf1b0252c190af54ac6291110fd653d0b697905fb33af83d18b8eddac9ff','[\"*\"]',NULL,NULL,'2026-11-17 04:26:01','2026-11-17 04:26:01'),(8,'App\\Models\\User',3,'api','8e77859eb493b6da0dcd6cd63f01fed7b05a697d2105b0db0bfee02931003795','[\"*\"]',NULL,NULL,'2026-11-17 04:26:35','2026-11-17 04:26:35');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk_fotos`
--

DROP TABLE IF EXISTS `produk_fotos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produk_fotos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `produk_id` bigint(20) unsigned NOT NULL,
  `path` varchar(255) NOT NULL,
  `is_utama` tinyint(1) NOT NULL DEFAULT 0,
  `urutan` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `produk_fotos_produk_id_foreign` (`produk_id`),
  CONSTRAINT `produk_fotos_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk_fotos`
--

LOCK TABLES `produk_fotos` WRITE;
/*!40000 ALTER TABLE `produk_fotos` DISABLE KEYS */;
/*!40000 ALTER TABLE `produk_fotos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produks`
--

DROP TABLE IF EXISTS `produks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mitra_id` bigint(20) unsigned NOT NULL,
  `kategori_id` bigint(20) unsigned DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` bigint(20) unsigned NOT NULL,
  `stok` int(10) unsigned NOT NULL DEFAULT 0,
  `stok_minimum` int(10) unsigned NOT NULL DEFAULT 5,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `produks_slug_unique` (`slug`),
  KEY `produks_kategori_id_foreign` (`kategori_id`),
  KEY `produks_mitra_id_aktif_index` (`mitra_id`,`aktif`),
  CONSTRAINT `produks_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`) ON DELETE SET NULL,
  CONSTRAINT `produks_mitra_id_foreign` FOREIGN KEY (`mitra_id`) REFERENCES `mitras` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produks`
--

LOCK TABLES `produks` WRITE;
/*!40000 ALTER TABLE `produks` DISABLE KEYS */;
INSERT INTO `produks` VALUES (1,1,1,'Desain Logo','desain-logo-ocpdj','Desain Logo dari 4 Sekawan Design Studio.',150000,18,5,1,'2026-11-17 03:50:14','2026-11-17 03:50:18'),(2,1,1,'Desain Poster','desain-poster-azyye','Desain Poster dari 4 Sekawan Design Studio.',75000,30,5,1,'2026-11-17 03:50:14','2026-11-17 03:50:14'),(3,1,1,'Desain Feed Instagram (5 slide)','desain-feed-instagram-5-slide-vnzqj','Desain Feed Instagram (5 slide) dari 4 Sekawan Design Studio.',100000,25,5,1,'2026-11-17 03:50:14','2026-11-17 03:50:14'),(4,1,1,'Desain Kemasan','desain-kemasan-7yrvu','Desain Kemasan dari 4 Sekawan Design Studio.',200000,10,5,1,'2026-11-17 03:50:14','2026-11-17 03:50:14'),(5,2,2,'Edit Video Reels 30 Detik','edit-video-reels-30-detik-evskg','Edit Video Reels 30 Detik dari 4 Sekawan Video Edit.',80000,20,5,1,'2026-11-17 03:50:15','2026-11-17 03:50:15'),(6,2,2,'Edit Video Profil Usaha','edit-video-profil-usaha-sxy8u','Edit Video Profil Usaha dari 4 Sekawan Video Edit.',250000,8,5,1,'2026-11-17 03:50:15','2026-11-17 03:50:15'),(7,2,2,'Edit Video YouTube 5 Menit','edit-video-youtube-5-menit-esath','Edit Video YouTube 5 Menit dari 4 Sekawan Video Edit.',175000,12,5,1,'2026-11-17 03:50:15','2026-11-17 03:50:15'),(8,3,3,'Foto Produk (10 foto)','foto-produk-10-foto-6t5tt','Foto Produk (10 foto) dari Medan Foto Kita.',120000,15,5,1,'2026-11-17 03:50:15','2026-11-17 03:50:15'),(9,3,3,'Foto Wisuda','foto-wisuda-tvyug','Foto Wisuda dari Medan Foto Kita.',300000,6,5,1,'2026-11-17 03:50:15','2026-11-17 03:50:15'),(10,3,3,'Foto Pas Foto','foto-pas-foto-plxby','Foto Pas Foto dari Medan Foto Kita.',25000,50,5,1,'2026-11-17 03:50:15','2026-11-17 03:50:15'),(11,3,3,'Sesi Foto Portrait','sesi-foto-portrait-hidko','Sesi Foto Portrait dari Medan Foto Kita.',200000,10,5,1,'2026-11-17 03:50:15','2026-11-17 03:50:15'),(12,4,4,'Kaos Polos Cotton 30s','kaos-polos-cotton-30s-9rq94','Kaos Polos Cotton 30s dari Kaos Sumut.',65000,100,5,1,'2026-11-17 03:50:16','2026-11-17 03:50:16'),(13,4,4,'Kaos Sablon Custom','kaos-sablon-custom-recr9','Kaos Sablon Custom dari Kaos Sumut.',95000,60,5,1,'2026-11-17 03:50:16','2026-11-17 03:50:16'),(14,4,4,'Hoodie Custom','hoodie-custom-hxwn0','Hoodie Custom dari Kaos Sumut.',180000,30,5,1,'2026-11-17 03:50:16','2026-11-17 03:50:16'),(15,5,5,'Bolu Meranti Original','bolu-meranti-original-sbd6h','Bolu Meranti Original dari Dapur Mama Sari.',45000,40,5,1,'2026-11-17 03:50:16','2026-11-17 03:50:16'),(16,5,5,'Bika Ambon Mini','bika-ambon-mini-g5pxt','Bika Ambon Mini dari Dapur Mama Sari.',35000,35,5,1,'2026-11-17 03:50:16','2026-11-17 03:50:16'),(17,5,5,'Lemang Ketan','lemang-ketan-iawdm','Lemang Ketan dari Dapur Mama Sari.',30000,25,5,1,'2026-11-17 03:50:16','2026-11-17 03:50:16'),(18,5,5,'Kue Lapis Legit','kue-lapis-legit-yqeye','Kue Lapis Legit dari Dapur Mama Sari.',90000,15,5,1,'2026-11-17 03:50:16','2026-11-17 03:50:16'),(19,5,5,'Pancake Durian','pancake-durian-9tlm2','Pancake Durian dari Dapur Mama Sari.',55000,20,5,1,'2026-11-17 03:50:16','2026-11-17 03:50:16'),(20,6,6,'Gantungan Kunci Ulos','gantungan-kunci-ulos-icrb4','Gantungan Kunci Ulos dari Kriya Batak Ulos.',15000,80,5,1,'2026-11-17 03:50:16','2026-11-17 03:50:16'),(21,6,6,'Tas Ulos Mini','tas-ulos-mini-r6n75','Tas Ulos Mini dari Kriya Batak Ulos.',85000,20,5,1,'2026-11-17 03:50:16','2026-11-17 03:50:16'),(22,6,6,'Dompet Ulos','dompet-ulos-6foke','Dompet Ulos dari Kriya Batak Ulos.',60000,25,5,1,'2026-11-17 03:50:16','2026-11-17 03:50:16'),(23,7,7,'Gelang Manik','gelang-manik-27l9w','Gelang Manik dari Aksesori Cantik Dewi.',20000,70,5,1,'2026-11-17 03:50:17','2026-11-17 03:50:17'),(24,7,7,'Kalung Mutiara Imitasi','kalung-mutiara-imitasi-zfo4e','Kalung Mutiara Imitasi dari Aksesori Cantik Dewi.',45000,30,5,1,'2026-11-17 03:50:17','2026-11-17 03:50:17'),(25,7,7,'Bros Hijab','bros-hijab-ct9gv','Bros Hijab dari Aksesori Cantik Dewi.',12000,100,5,1,'2026-11-17 03:50:17','2026-11-17 03:50:17'),(26,7,7,'Jepit Rambut Set','jepit-rambut-set-ox5es','Jepit Rambut Set dari Aksesori Cantik Dewi.',18000,60,5,1,'2026-11-17 03:50:17','2026-11-17 03:50:17'),(27,8,8,'Casing HP Custom','casing-hp-custom-bkw8d','Casing HP Custom dari Gadget Corner Polmed.',50000,40,5,1,'2026-11-17 03:50:17','2026-11-17 03:50:17'),(28,8,8,'Kabel Data Type-C','kabel-data-type-c-c34he','Kabel Data Type-C dari Gadget Corner Polmed.',35000,60,5,1,'2026-11-17 03:50:17','2026-11-17 03:50:17'),(29,8,8,'Tripod Mini','tripod-mini-paflp','Tripod Mini dari Gadget Corner Polmed.',70000,20,5,1,'2026-11-17 03:50:17','2026-11-17 03:50:17'),(30,9,9,'Kopi Sidikalang 200g','kopi-sidikalang-200g-ubh8q','Kopi Sidikalang 200g dari Kopi Tuntungan.',55000,50,5,1,'2026-11-17 03:50:18','2026-11-17 03:50:18'),(31,9,9,'Es Kopi Susu Botol','es-kopi-susu-botol-jnbeb','Es Kopi Susu Botol dari Kopi Tuntungan.',18000,80,5,1,'2026-11-17 03:50:18','2026-11-17 03:50:18'),(32,9,9,'Teh Tarik Sachet (10)','teh-tarik-sachet-10-q5ysd','Teh Tarik Sachet (10) dari Kopi Tuntungan.',25000,45,5,1,'2026-11-17 03:50:18','2026-11-17 03:50:18'),(33,9,9,'Kopi Gayo 250g','kopi-gayo-250g-keabj','Kopi Gayo 250g dari Kopi Tuntungan.',70000,30,5,1,'2026-11-17 03:50:18','2026-11-17 03:50:18'),(34,10,10,'Cetak Kartu Nama (1 box)','cetak-kartu-nama-1-box-u2acl','Cetak Kartu Nama (1 box) dari Cetak Cepat Medan.',40000,50,5,1,'2026-11-17 03:50:18','2026-11-17 03:50:18'),(35,10,10,'Cetak Banner 1x2 m','cetak-banner-1x2-m-cokqr','Cetak Banner 1x2 m dari Cetak Cepat Medan.',85000,20,5,1,'2026-11-17 03:50:18','2026-11-17 03:50:18'),(36,10,10,'Cetak Stiker A3','cetak-stiker-a3-849ci','Cetak Stiker A3 dari Cetak Cepat Medan.',30000,70,5,1,'2026-11-17 03:50:18','2026-11-17 03:50:18');
/*!40000 ALTER TABLE `produks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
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
INSERT INTO `sessions` VALUES ('89RY4WMFdlxzY2mVU9X0kRij2jCvIRS1kLjWyO6h',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJza0twdjdEVTdha3paeUl6bHdPSU5Tb2V4RzE4alhrRkFTY3g1ZFBkIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1794914137);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stok_riwayats`
--

DROP TABLE IF EXISTS `stok_riwayats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stok_riwayats` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `produk_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `tipe` enum('awal','masuk','keluar','penyesuaian','penjualan','pengembalian') NOT NULL,
  `jumlah` int(11) NOT NULL,
  `stok_sebelum` int(10) unsigned NOT NULL,
  `stok_sesudah` int(10) unsigned NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stok_riwayats_produk_id_foreign` (`produk_id`),
  KEY `stok_riwayats_user_id_foreign` (`user_id`),
  CONSTRAINT `stok_riwayats_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stok_riwayats_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stok_riwayats`
--

LOCK TABLES `stok_riwayats` WRITE;
/*!40000 ALTER TABLE `stok_riwayats` DISABLE KEYS */;
INSERT INTO `stok_riwayats` VALUES (1,1,NULL,NULL,'awal',20,0,20,'Stok awal (data contoh)','2026-11-17 03:50:14','2026-11-17 03:50:14'),(2,2,NULL,NULL,'awal',30,0,30,'Stok awal (data contoh)','2026-11-17 03:50:14','2026-11-17 03:50:14'),(3,3,NULL,NULL,'awal',25,0,25,'Stok awal (data contoh)','2026-11-17 03:50:14','2026-11-17 03:50:14'),(4,4,NULL,NULL,'awal',10,0,10,'Stok awal (data contoh)','2026-11-17 03:50:14','2026-11-17 03:50:14'),(5,5,NULL,NULL,'awal',20,0,20,'Stok awal (data contoh)','2026-11-17 03:50:15','2026-11-17 03:50:15'),(6,6,NULL,NULL,'awal',8,0,8,'Stok awal (data contoh)','2026-11-17 03:50:15','2026-11-17 03:50:15'),(7,7,NULL,NULL,'awal',12,0,12,'Stok awal (data contoh)','2026-11-17 03:50:15','2026-11-17 03:50:15'),(8,8,NULL,NULL,'awal',15,0,15,'Stok awal (data contoh)','2026-11-17 03:50:15','2026-11-17 03:50:15'),(9,9,NULL,NULL,'awal',6,0,6,'Stok awal (data contoh)','2026-11-17 03:50:15','2026-11-17 03:50:15'),(10,10,NULL,NULL,'awal',50,0,50,'Stok awal (data contoh)','2026-11-17 03:50:15','2026-11-17 03:50:15'),(11,11,NULL,NULL,'awal',10,0,10,'Stok awal (data contoh)','2026-11-17 03:50:15','2026-11-17 03:50:15'),(12,12,NULL,NULL,'awal',100,0,100,'Stok awal (data contoh)','2026-11-17 03:50:16','2026-11-17 03:50:16'),(13,13,NULL,NULL,'awal',60,0,60,'Stok awal (data contoh)','2026-11-17 03:50:16','2026-11-17 03:50:16'),(14,14,NULL,NULL,'awal',30,0,30,'Stok awal (data contoh)','2026-11-17 03:50:16','2026-11-17 03:50:16'),(15,15,NULL,NULL,'awal',40,0,40,'Stok awal (data contoh)','2026-11-17 03:50:16','2026-11-17 03:50:16'),(16,16,NULL,NULL,'awal',35,0,35,'Stok awal (data contoh)','2026-11-17 03:50:16','2026-11-17 03:50:16'),(17,17,NULL,NULL,'awal',25,0,25,'Stok awal (data contoh)','2026-11-17 03:50:16','2026-11-17 03:50:16'),(18,18,NULL,NULL,'awal',15,0,15,'Stok awal (data contoh)','2026-11-17 03:50:16','2026-11-17 03:50:16'),(19,19,NULL,NULL,'awal',20,0,20,'Stok awal (data contoh)','2026-11-17 03:50:16','2026-11-17 03:50:16'),(20,20,NULL,NULL,'awal',80,0,80,'Stok awal (data contoh)','2026-11-17 03:50:16','2026-11-17 03:50:16'),(21,21,NULL,NULL,'awal',20,0,20,'Stok awal (data contoh)','2026-11-17 03:50:16','2026-11-17 03:50:16'),(22,22,NULL,NULL,'awal',25,0,25,'Stok awal (data contoh)','2026-11-17 03:50:16','2026-11-17 03:50:16'),(23,23,NULL,NULL,'awal',70,0,70,'Stok awal (data contoh)','2026-11-17 03:50:17','2026-11-17 03:50:17'),(24,24,NULL,NULL,'awal',30,0,30,'Stok awal (data contoh)','2026-11-17 03:50:17','2026-11-17 03:50:17'),(25,25,NULL,NULL,'awal',100,0,100,'Stok awal (data contoh)','2026-11-17 03:50:17','2026-11-17 03:50:17'),(26,26,NULL,NULL,'awal',60,0,60,'Stok awal (data contoh)','2026-11-17 03:50:17','2026-11-17 03:50:17'),(27,27,NULL,NULL,'awal',40,0,40,'Stok awal (data contoh)','2026-11-17 03:50:17','2026-11-17 03:50:17'),(28,28,NULL,NULL,'awal',60,0,60,'Stok awal (data contoh)','2026-11-17 03:50:17','2026-11-17 03:50:17'),(29,29,NULL,NULL,'awal',20,0,20,'Stok awal (data contoh)','2026-11-17 03:50:17','2026-11-17 03:50:17'),(30,30,NULL,NULL,'awal',50,0,50,'Stok awal (data contoh)','2026-11-17 03:50:18','2026-11-17 03:50:18'),(31,31,NULL,NULL,'awal',80,0,80,'Stok awal (data contoh)','2026-11-17 03:50:18','2026-11-17 03:50:18'),(32,32,NULL,NULL,'awal',45,0,45,'Stok awal (data contoh)','2026-11-17 03:50:18','2026-11-17 03:50:18'),(33,33,NULL,NULL,'awal',30,0,30,'Stok awal (data contoh)','2026-11-17 03:50:18','2026-11-17 03:50:18'),(34,34,NULL,NULL,'awal',50,0,50,'Stok awal (data contoh)','2026-11-17 03:50:18','2026-11-17 03:50:18'),(35,35,NULL,NULL,'awal',20,0,20,'Stok awal (data contoh)','2026-11-17 03:50:18','2026-11-17 03:50:18'),(36,36,NULL,NULL,'awal',70,0,70,'Stok awal (data contoh)','2026-11-17 03:50:18','2026-11-17 03:50:18'),(37,1,NULL,1,'penjualan',-2,20,18,'Pesanan ORD-20261117-CONTOH1','2026-11-17 03:50:18','2026-11-17 03:50:18');
/*!40000 ALTER TABLE `stok_riwayats` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ulasan_fotos`
--

DROP TABLE IF EXISTS `ulasan_fotos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ulasan_fotos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ulasan_id` bigint(20) unsigned NOT NULL,
  `path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ulasan_fotos_ulasan_id_foreign` (`ulasan_id`),
  CONSTRAINT `ulasan_fotos_ulasan_id_foreign` FOREIGN KEY (`ulasan_id`) REFERENCES `ulasans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ulasan_fotos`
--

LOCK TABLES `ulasan_fotos` WRITE;
/*!40000 ALTER TABLE `ulasan_fotos` DISABLE KEYS */;
/*!40000 ALTER TABLE `ulasan_fotos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ulasans`
--

DROP TABLE IF EXISTS `ulasans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ulasans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `produk_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `komentar` text DEFAULT NULL,
  `balasan_mitra` text DEFAULT NULL,
  `balasan_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ulasans_user_id_produk_id_unique` (`user_id`,`produk_id`),
  KEY `ulasans_produk_id_foreign` (`produk_id`),
  KEY `ulasans_order_id_foreign` (`order_id`),
  CONSTRAINT `ulasans_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `ulasans_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ulasans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ulasans`
--

LOCK TABLES `ulasans` WRITE;
/*!40000 ALTER TABLE `ulasans` DISABLE KEYS */;
INSERT INTO `ulasans` VALUES (1,2,1,1,5,'Hasilnya bagus dan cepat!',NULL,NULL,'2026-11-17 03:50:18','2026-11-17 03:50:18');
/*!40000 ALTER TABLE `ulasans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pembeli','mitra','admin') NOT NULL DEFAULT 'pembeli',
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin MOOYA','admin@mooya.test','$2y$12$QF9U0SURDvFx12GGhHv1Se9d1LKvsMp0GQi2/iViE/ua.4hQbyBz6','admin',NULL,NULL,NULL,1,NULL,NULL,'2026-11-17 03:50:13','2026-11-17 04:25:06'),(2,'Pembeli Contoh','pembeli@mooya.test','$2y$12$g0dezfHr6MRyjrnNbW1pr.kM7uzpXOhUGwws0gIzunqLUzVGoP1Be','pembeli','081200000000','Jl. Almamater No. 1, Medan',NULL,1,NULL,NULL,'2026-11-17 03:50:14','2026-11-17 04:25:06'),(3,'Pemilik 4 Sekawan Design Studio','mitra1@mooya.test','$2y$12$49KNaP6IY9HztbVdMmjZ3.rhVTUP/gj/YI.i24J1zIOiWOPinTw9e','mitra','081300000001',NULL,NULL,1,NULL,NULL,'2026-11-17 03:50:14','2026-11-17 04:25:06'),(4,'Pemilik 4 Sekawan Video Edit','mitra2@mooya.test','$2y$12$HMqNDL6YakvUvVSbMNybwuehIVV9Acb0VGsVBmHd8XoTANOYiGjWi','mitra','081300000002',NULL,NULL,1,NULL,NULL,'2026-11-17 03:50:15','2026-11-17 04:25:06'),(5,'Pemilik Medan Foto Kita','mitra3@mooya.test','$2y$12$ueb7dFJ.4uGebv8tuJHClumMikaeWtcXMCunEmFiaJ88O7mLfy.dW','mitra','081300000003',NULL,NULL,1,NULL,NULL,'2026-11-17 03:50:15','2026-11-17 04:25:06'),(6,'Pemilik Kaos Sumut','mitra4@mooya.test','$2y$12$bRAsDMKBvjuXcXaZQ1wvyO77.agvmLPOBq.HIdTz2rlHiUK718.g6','mitra','081300000004',NULL,NULL,1,NULL,NULL,'2026-11-17 03:50:15','2026-11-17 04:25:06'),(7,'Pemilik Dapur Mama Sari','mitra5@mooya.test','$2y$12$l4LqALJg.14qcX5DMYSR8OhTF6raAqCM/zaHJ2TCUy3GnjoiffFRC','mitra','081300000005',NULL,NULL,1,NULL,NULL,'2026-11-17 03:50:16','2026-11-17 04:25:06'),(8,'Pemilik Kriya Batak Ulos','mitra6@mooya.test','$2y$12$wn9ekXETYGQKOSqzxm3hp.76xT0uK0ATRpF1kMARoSKs956DuGUKu','mitra','081300000006',NULL,NULL,1,NULL,NULL,'2026-11-17 03:50:16','2026-11-17 04:25:06'),(9,'Pemilik Aksesori Cantik Dewi','mitra7@mooya.test','$2y$12$4sNnQgzR.iKumtL/8r2aOO9GyGlJQT0jTE/5OnPTIsyHqsXy4SIkS','mitra','081300000007',NULL,NULL,1,NULL,NULL,'2026-11-17 03:50:17','2026-11-17 04:25:06'),(10,'Pemilik Gadget Corner Polmed','mitra8@mooya.test','$2y$12$PM3gtWzB6VyVokMBrlUT/OsnL0mb3aGz2AELANPXwC7ti6wcXRkSm','mitra','081300000008',NULL,NULL,1,NULL,NULL,'2026-11-17 03:50:17','2026-11-17 04:25:06'),(11,'Pemilik Kopi Tuntungan','mitra9@mooya.test','$2y$12$eJXs/Irv2dKtjphyRIwN.esLWbZtirMOhJp1TFIlx4iFnxn3v1MEC','mitra','081300000009',NULL,NULL,1,NULL,NULL,'2026-11-17 03:50:18','2026-11-17 04:25:06'),(12,'Pemilik Cetak Cepat Medan','mitra10@mooya.test','$2y$12$D8S8ZVYGYeL6.eRAXBdnqeWQ/i.rFJU4RX5jqAftGgJro1musYQRi','mitra','081300000010',NULL,NULL,1,NULL,NULL,'2026-11-17 03:50:18','2026-11-17 04:25:06');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `produk_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_user_id_produk_id_unique` (`user_id`,`produk_id`),
  KEY `wishlists_produk_id_foreign` (`produk_id`),
  CONSTRAINT `wishlists_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
INSERT INTO `wishlists` VALUES (1,2,2,'2026-11-17 03:50:18','2026-11-17 03:50:18');
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-17 18:50:18
