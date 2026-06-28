/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: rekain
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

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
-- Table structure for table `badges`
--

DROP TABLE IF EXISTS `badges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `badges` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_badge` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `syarat_minimal_impact_score` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `badges`
--

LOCK TABLES `badges` WRITE;
/*!40000 ALTER TABLE `badges` DISABLE KEYS */;
INSERT INTO `badges` VALUES
(1,'Green Partner','🌱',NULL,0,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(2,'Eco Contributor','🌿',NULL,1000,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(3,'Sustainability Champion','♻️',NULL,2500,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(4,'UMKM Supporter','🤝',NULL,3000,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(5,'Gold Contributor','🥇',NULL,4000,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(6,'Platinum Impact Partner','💎',NULL,6000,'2026-06-20 10:20:52','2026-06-20 10:20:52');
/*!40000 ALTER TABLE `badges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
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
-- Table structure for table `impact_scores`
--

DROP TABLE IF EXISTS `impact_scores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `impact_scores` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `konveksi_id` bigint(20) unsigned DEFAULT NULL,
  `umkm_id` bigint(20) unsigned DEFAULT NULL,
  `periode` varchar(255) NOT NULL,
  `sustainability_score` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `impact_score` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `impact_scores_konveksi_id_foreign` (`konveksi_id`),
  KEY `impact_scores_umkm_id_foreign` (`umkm_id`),
  CONSTRAINT `impact_scores_konveksi_id_foreign` FOREIGN KEY (`konveksi_id`) REFERENCES `konveksi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `impact_scores_umkm_id_foreign` FOREIGN KEY (`umkm_id`) REFERENCES `umkm` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `impact_scores`
--

LOCK TABLES `impact_scores` WRITE;
/*!40000 ALTER TABLE `impact_scores` DISABLE KEYS */;
/*!40000 ALTER TABLE `impact_scores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `impact_stories`
--

DROP TABLE IF EXISTS `impact_stories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `impact_stories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `umkm_id` bigint(20) unsigned NOT NULL,
  `konveksi_id` bigint(20) unsigned DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `cerita` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status_publikasi` enum('menunggu','tampil','ditolak') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `impact_stories_umkm_id_foreign` (`umkm_id`),
  KEY `impact_stories_konveksi_id_foreign` (`konveksi_id`),
  CONSTRAINT `impact_stories_konveksi_id_foreign` FOREIGN KEY (`konveksi_id`) REFERENCES `konveksi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `impact_stories_umkm_id_foreign` FOREIGN KEY (`umkm_id`) REFERENCES `umkm` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `impact_stories`
--

LOCK TABLES `impact_stories` WRITE;
/*!40000 ALTER TABLE `impact_stories` DISABLE KEYS */;
INSERT INTO `impact_stories` VALUES
(1,1,1,'Tote Bag dari Sisa Katun','Sisa kain dari PT Maju Textile berhasil kami olah menjadi 500 tote bag ramah lingkungan.',NULL,'tampil','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(2,2,2,'Scrunchie dari Sisa Linen','CV Nusantara Garment menyalurkan sisa kain katun, kini menjadi koleksi scrunchie dan aksesoris rambut.',NULL,'tampil','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(3,3,3,'Selimut Patchwork dari Perca Denim','PT Karya Fashion berkolaborasi mengubah perca kain menjadi selimut patchwork bertema daur ulang.',NULL,'tampil','2026-06-20 10:20:53','2026-06-20 10:20:53');
/*!40000 ALTER TABLE `impact_stories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kain`
--

DROP TABLE IF EXISTS `kain`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kain` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `konveksi_id` bigint(20) unsigned NOT NULL,
  `kategori_kain_id` bigint(20) unsigned NOT NULL,
  `nama_kain` varchar(255) NOT NULL,
  `warna` varchar(255) DEFAULT NULL,
  `berat_kg` decimal(8,2) NOT NULL,
  `ukuran` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('tersedia','diajukan','tersalurkan') NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kain_konveksi_id_foreign` (`konveksi_id`),
  KEY `kain_kategori_kain_id_foreign` (`kategori_kain_id`),
  CONSTRAINT `kain_kategori_kain_id_foreign` FOREIGN KEY (`kategori_kain_id`) REFERENCES `kategori_kain` (`id`),
  CONSTRAINT `kain_konveksi_id_foreign` FOREIGN KEY (`konveksi_id`) REFERENCES `konveksi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kain`
--

LOCK TABLES `kain` WRITE;
/*!40000 ALTER TABLE `kain` DISABLE KEYS */;
INSERT INTO `kain` VALUES
(1,1,1,'Katun Polos Terracotta','Terracotta',25.00,'2x1.4 m',NULL,NULL,'tersedia','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(2,2,2,'Linen Hijau Sage','Sage Green',18.00,'1.8x1.2 m',NULL,NULL,'tersedia','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(3,3,3,'Denim Sisa Potong','Indigo',40.00,'Campuran',NULL,NULL,'tersedia','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(4,1,1,'Katun Motif Pastel','Pastel',12.00,'1x1 m',NULL,NULL,'tersedia','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(5,1,1,'Katun Sisa Produksi','Putih',50.00,'Campuran',NULL,NULL,'tersalurkan','2026-06-20 10:20:53','2026-06-20 10:20:53');
/*!40000 ALTER TABLE `kain` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori_kain`
--

DROP TABLE IF EXISTS `kategori_kain`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori_kain` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_kain`
--

LOCK TABLES `kategori_kain` WRITE;
/*!40000 ALTER TABLE `kategori_kain` DISABLE KEYS */;
INSERT INTO `kategori_kain` VALUES
(1,'Katun',NULL,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(2,'Linen',NULL,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(3,'Denim',NULL,'2026-06-20 10:20:52','2026-06-20 10:20:52');
/*!40000 ALTER TABLE `kategori_kain` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `konveksi`
--

DROP TABLE IF EXISTS `konveksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `konveksi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `nama_perusahaan` varchar(255) NOT NULL,
  `kota` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `status_verifikasi` enum('menunggu','terverifikasi','ditolak') NOT NULL DEFAULT 'menunggu',
  `sustainability_score` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `impact_score` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `konveksi_user_id_foreign` (`user_id`),
  CONSTRAINT `konveksi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `konveksi`
--

LOCK TABLES `konveksi` WRITE;
/*!40000 ALTER TABLE `konveksi` DISABLE KEYS */;
INSERT INTO `konveksi` VALUES
(1,2,'PT Maju Textile','Bandung',NULL,NULL,NULL,'terverifikasi',92,4850,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(2,3,'CV Nusantara Garment','Solo',NULL,NULL,NULL,'terverifikasi',85,4210,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(3,4,'PT Karya Fashion','Bekasi',NULL,NULL,NULL,'terverifikasi',80,3940,'2026-06-20 10:20:52','2026-06-20 10:20:52');
/*!40000 ALTER TABLE `konveksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `laporan`
--

DROP TABLE IF EXISTS `laporan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `laporan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `periode` varchar(255) NOT NULL,
  `total_konveksi` int(10) unsigned NOT NULL DEFAULT 0,
  `total_umkm` int(10) unsigned NOT NULL DEFAULT 0,
  `total_kain_kg` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_penyaluran` int(10) unsigned NOT NULL DEFAULT 0,
  `generated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `laporan_generated_by_foreign` (`generated_by`),
  CONSTRAINT `laporan_generated_by_foreign` FOREIGN KEY (`generated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `laporan`
--

LOCK TABLES `laporan` WRITE;
/*!40000 ALTER TABLE `laporan` DISABLE KEYS */;
/*!40000 ALTER TABLE `laporan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2014_10_12_100000_create_password_reset_tokens_table',1),
(2,'2019_08_19_000000_create_failed_jobs_table',1),
(3,'2019_12_14_000001_create_personal_access_tokens_table',1),
(4,'2026_01_01_000001_create_roles_table',1),
(5,'2026_01_01_000002_create_users_table',1),
(6,'2026_01_01_000003_create_konveksi_table',1),
(7,'2026_01_01_000004_create_umkm_table',1),
(8,'2026_01_01_000005_create_kategori_kain_table',1),
(9,'2026_01_01_000006_create_kain_table',1),
(10,'2026_01_01_000007_create_pengajuan_table',1),
(11,'2026_01_01_000008_create_penyaluran_table',1),
(12,'2026_01_01_000009_create_impact_scores_table',1),
(13,'2026_01_01_000010_create_badges_table',1),
(14,'2026_01_01_000011_create_user_badges_table',1),
(15,'2026_01_01_000012_create_impact_stories_table',1),
(16,'2026_01_01_000013_create_notifications_table',1),
(17,'2026_01_01_000014_create_laporan_table',1),
(18,'2026_01_01_000015_create_pesan_kontak_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_foreign` (`user_id`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES
(1,2,'Badge baru diraih! 🌿','Selamat! Anda baru saja meraih badge \"Eco Contributor\" berkat kontribusi konsisten Anda.',0,'2026-06-20 10:20:53','2026-06-20 10:20:53'),
(2,3,'Badge baru diraih! 🌱','Selamat! Anda baru saja meraih badge \"Green Partner\" berkat kontribusi konsisten Anda.',0,'2026-06-20 10:20:53','2026-06-20 10:20:53'),
(3,3,'Badge baru diraih! 🌿','Selamat! Anda baru saja meraih badge \"Eco Contributor\" berkat kontribusi konsisten Anda.',0,'2026-06-20 10:20:53','2026-06-20 10:20:53'),
(4,3,'Badge baru diraih! ♻️','Selamat! Anda baru saja meraih badge \"Sustainability Champion\" berkat kontribusi konsisten Anda.',0,'2026-06-20 10:20:53','2026-06-20 10:20:53'),
(5,3,'Badge baru diraih! 🤝','Selamat! Anda baru saja meraih badge \"UMKM Supporter\" berkat kontribusi konsisten Anda.',0,'2026-06-20 10:20:53','2026-06-20 10:20:53'),
(6,3,'Badge baru diraih! 🥇','Selamat! Anda baru saja meraih badge \"Gold Contributor\" berkat kontribusi konsisten Anda.',0,'2026-06-20 10:20:53','2026-06-20 10:20:53'),
(7,4,'Badge baru diraih! 🌱','Selamat! Anda baru saja meraih badge \"Green Partner\" berkat kontribusi konsisten Anda.',0,'2026-06-20 10:20:53','2026-06-20 10:20:53'),
(8,4,'Badge baru diraih! 🌿','Selamat! Anda baru saja meraih badge \"Eco Contributor\" berkat kontribusi konsisten Anda.',0,'2026-06-20 10:20:53','2026-06-20 10:20:53'),
(9,4,'Badge baru diraih! ♻️','Selamat! Anda baru saja meraih badge \"Sustainability Champion\" berkat kontribusi konsisten Anda.',0,'2026-06-20 10:20:53','2026-06-20 10:20:53'),
(10,4,'Badge baru diraih! 🤝','Selamat! Anda baru saja meraih badge \"UMKM Supporter\" berkat kontribusi konsisten Anda.',0,'2026-06-20 10:20:53','2026-06-20 10:20:53');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `pengajuan`
--

DROP TABLE IF EXISTS `pengajuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengajuan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `umkm_id` bigint(20) unsigned NOT NULL,
  `kain_id` bigint(20) unsigned NOT NULL,
  `jumlah_kg` decimal(8,2) NOT NULL,
  `pesan` text DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pengajuan_umkm_id_foreign` (`umkm_id`),
  KEY `pengajuan_kain_id_foreign` (`kain_id`),
  CONSTRAINT `pengajuan_kain_id_foreign` FOREIGN KEY (`kain_id`) REFERENCES `kain` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pengajuan_umkm_id_foreign` FOREIGN KEY (`umkm_id`) REFERENCES `umkm` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengajuan`
--

LOCK TABLES `pengajuan` WRITE;
/*!40000 ALTER TABLE `pengajuan` DISABLE KEYS */;
INSERT INTO `pengajuan` VALUES
(1,1,5,50.00,NULL,'disetujui','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(2,2,2,18.00,NULL,'menunggu','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(3,3,3,40.00,NULL,'disetujui','2026-06-20 10:20:53','2026-06-20 10:20:53');
/*!40000 ALTER TABLE `pengajuan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penyaluran`
--

DROP TABLE IF EXISTS `penyaluran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `penyaluran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pengajuan_id` bigint(20) unsigned NOT NULL,
  `konveksi_id` bigint(20) unsigned NOT NULL,
  `umkm_id` bigint(20) unsigned NOT NULL,
  `kain_id` bigint(20) unsigned NOT NULL,
  `berat_kg` decimal(8,2) NOT NULL,
  `tanggal_penyaluran` date NOT NULL,
  `catatan` text DEFAULT NULL,
  `status` enum('menunggu_pengambilan','selesai') NOT NULL DEFAULT 'menunggu_pengambilan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `penyaluran_pengajuan_id_foreign` (`pengajuan_id`),
  KEY `penyaluran_konveksi_id_foreign` (`konveksi_id`),
  KEY `penyaluran_umkm_id_foreign` (`umkm_id`),
  KEY `penyaluran_kain_id_foreign` (`kain_id`),
  CONSTRAINT `penyaluran_kain_id_foreign` FOREIGN KEY (`kain_id`) REFERENCES `kain` (`id`),
  CONSTRAINT `penyaluran_konveksi_id_foreign` FOREIGN KEY (`konveksi_id`) REFERENCES `konveksi` (`id`),
  CONSTRAINT `penyaluran_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penyaluran_umkm_id_foreign` FOREIGN KEY (`umkm_id`) REFERENCES `umkm` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penyaluran`
--

LOCK TABLES `penyaluran` WRITE;
/*!40000 ALTER TABLE `penyaluran` DISABLE KEYS */;
INSERT INTO `penyaluran` VALUES
(1,1,1,1,5,50.00,'2026-06-15',NULL,'selesai','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(2,3,3,3,3,40.00,'2026-06-01',NULL,'menunggu_pengambilan','2026-06-20 10:20:53','2026-06-20 10:20:53');
/*!40000 ALTER TABLE `penyaluran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesan_kontak`
--

DROP TABLE IF EXISTS `pesan_kontak`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesan_kontak` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subjek` varchar(150) DEFAULT NULL,
  `pesan` text NOT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesan_kontak`
--

LOCK TABLES `pesan_kontak` WRITE;
/*!40000 ALTER TABLE `pesan_kontak` DISABLE KEYS */;
/*!40000 ALTER TABLE `pesan_kontak` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES
(1,'admin','Administrator','2026-06-20 10:20:51','2026-06-20 10:20:51'),
(2,'konveksi','Konveksi','2026-06-20 10:20:51','2026-06-20 10:20:51'),
(3,'umkm','UMKM','2026-06-20 10:20:51','2026-06-20 10:20:51');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `umkm`
--

DROP TABLE IF EXISTS `umkm`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `umkm` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `nama_umkm` varchar(255) NOT NULL,
  `kategori_usaha` varchar(255) DEFAULT NULL,
  `kota` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `status_verifikasi` enum('menunggu','terverifikasi','ditolak') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `umkm_user_id_foreign` (`user_id`),
  CONSTRAINT `umkm_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `umkm`
--

LOCK TABLES `umkm` WRITE;
/*!40000 ALTER TABLE `umkm` DISABLE KEYS */;
INSERT INTO `umkm` VALUES
(1,5,'UMKM Kreativa','Fashion',NULL,NULL,NULL,NULL,'terverifikasi','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(2,6,'UMKM Sumber Asri','Aksesoris',NULL,NULL,NULL,NULL,'terverifikasi','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(3,7,'UMKM Anyam Asa','Home Decor',NULL,NULL,NULL,NULL,'terverifikasi','2026-06-20 10:20:53','2026-06-20 10:20:53');
/*!40000 ALTER TABLE `umkm` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_badges`
--

DROP TABLE IF EXISTS `user_badges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_badges` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `badge_id` bigint(20) unsigned NOT NULL,
  `tanggal_diperoleh` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_badges_user_id_badge_id_unique` (`user_id`,`badge_id`),
  KEY `user_badges_badge_id_foreign` (`badge_id`),
  CONSTRAINT `user_badges_badge_id_foreign` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_badges_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_badges`
--

LOCK TABLES `user_badges` WRITE;
/*!40000 ALTER TABLE `user_badges` DISABLE KEYS */;
INSERT INTO `user_badges` VALUES
(1,5,1,'2026-06-20',NULL,NULL),
(2,6,1,'2026-06-20',NULL,NULL),
(3,7,1,'2026-06-20',NULL,NULL),
(4,2,1,'2025-12-20',NULL,NULL),
(5,2,3,'2026-02-20',NULL,NULL),
(6,2,4,'2026-04-20',NULL,NULL),
(7,2,5,'2026-05-20',NULL,NULL),
(8,2,2,'2026-06-20','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(9,3,1,'2026-06-20','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(10,3,2,'2026-06-20','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(11,3,3,'2026-06-20','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(12,3,4,'2026-06-20','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(13,3,5,'2026-06-20','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(14,4,1,'2026-06-20','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(15,4,2,'2026-06-20','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(16,4,3,'2026-06-20','2026-06-20 10:20:53','2026-06-20 10:20:53'),
(17,4,4,'2026-06-20','2026-06-20 10:20:53','2026-06-20 10:20:53');
/*!40000 ALTER TABLE `user_badges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,1,'Admin ReKain','admin@rekain.id',NULL,NULL,NULL,'$2y$12$P9o6NjnsP/wp6VMibr2Q9OrTjIL9s7FqrhqMpVSOMHuMMlmQuXtSa',NULL,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(2,2,'PT Maju Textile','konveksi1@rekain.id',NULL,NULL,NULL,'$2y$12$WPXJ5ivhsYgrHtIAqXYOHeWJ/Da7sMUAb54i5sI83W8MK6zVF/74q',NULL,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(3,2,'CV Nusantara Garment','konveksi2@rekain.id',NULL,NULL,NULL,'$2y$12$frZqVqP/lI8vCU1XXUihl.GLzbvEDtnhasrDkFSf1HcpW30AXYDSG',NULL,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(4,2,'PT Karya Fashion','konveksi3@rekain.id',NULL,NULL,NULL,'$2y$12$l7.aO9SZTOqtXd9gDfiVPuo.Vxc0J9OtX8YQolDB9Ik0ei7oGFs7G',NULL,'2026-06-20 10:20:52','2026-06-20 10:20:52'),
(5,3,'UMKM Kreativa','umkm1@rekain.id',NULL,NULL,NULL,'$2y$12$8vqohkGBnZ4ZhdnPMQJQXe/TGipvKCmoRPvtBqmLgncEIQ8Ln9IGu',NULL,'2026-06-20 10:20:53','2026-06-20 10:20:53'),
(6,3,'UMKM Sumber Asri','umkm2@rekain.id',NULL,NULL,NULL,'$2y$12$A50ia4667QLzpyqQ6tbA1uLAlsP0ghSsphL0oIhcDUPxt5mZRCBeO',NULL,'2026-06-20 10:20:53','2026-06-20 10:20:53'),
(7,3,'UMKM Anyam Asa','umkm3@rekain.id',NULL,NULL,NULL,'$2y$12$Am0jL96mx7lH6Mkzjf5OU.bT35lqLqeTdz8muZU5JQvcRwce2i8UO',NULL,'2026-06-20 10:20:53','2026-06-20 10:20:53');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-20 10:20:53
