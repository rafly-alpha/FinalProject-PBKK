-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: skolara
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB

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
-- Table structure for table `absensi`
--

DROP TABLE IF EXISTS `absensi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `absensi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tahun_ajaran_id` bigint(20) unsigned NOT NULL,
  `kelas_id` bigint(20) unsigned NOT NULL,
  `mapel_id` bigint(20) unsigned DEFAULT NULL,
  `siswa_id` bigint(20) unsigned NOT NULL,
  `guru_id` bigint(20) unsigned DEFAULT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Hadir','Izin','Sakit','Alpa') NOT NULL DEFAULT 'Hadir',
  `keterangan` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `absensi_kelas_id_foreign` (`kelas_id`),
  KEY `absensi_mapel_id_foreign` (`mapel_id`),
  KEY `absensi_siswa_id_foreign` (`siswa_id`),
  KEY `absensi_guru_id_foreign` (`guru_id`),
  KEY `absensi_tahun_ajaran_id_kelas_id_tanggal_index` (`tahun_ajaran_id`,`kelas_id`,`tanggal`),
  CONSTRAINT `absensi_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL,
  CONSTRAINT `absensi_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `absensi_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE SET NULL,
  CONSTRAINT `absensi_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  CONSTRAINT `absensi_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `absensi`
--

LOCK TABLES `absensi` WRITE;
/*!40000 ALTER TABLE `absensi` DISABLE KEYS */;
INSERT INTO `absensi` VALUES
(1,2,1,1,1,2,'2026-12-14','Hadir',NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(2,2,2,1,2,1,'2026-12-14','Hadir',NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(3,2,3,1,3,5,'2026-12-14','Hadir',NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(4,2,4,1,4,4,'2026-12-14','Hadir',NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(5,2,1,1,5,2,'2026-12-14','Hadir',NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(6,2,2,1,6,1,'2026-12-14','Izin','Keterangan Izin siswa','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(7,2,3,1,7,5,'2026-12-14','Sakit','Keterangan Sakit siswa','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(8,2,4,1,8,4,'2026-12-14','Hadir',NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(9,2,1,1,9,2,'2026-12-14','Alpa','Keterangan Alpa siswa','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(10,2,2,1,10,1,'2026-12-14','Hadir',NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(11,2,3,1,11,5,'2026-12-14','Hadir',NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(12,2,4,1,12,4,'2026-12-14','Hadir',NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(13,2,1,1,13,2,'2026-12-14','Hadir',NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(14,2,2,1,14,1,'2026-12-14','Hadir',NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(15,2,3,1,15,5,'2026-12-14','Hadir',NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(16,2,4,1,16,4,'2026-12-14','Izin','Keterangan Izin siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(17,2,1,1,1,2,'2026-12-13','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(18,2,2,1,2,1,'2026-12-13','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(19,2,3,1,3,5,'2026-12-13','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(20,2,4,1,4,4,'2026-12-13','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(21,2,1,1,5,2,'2026-12-13','Izin','Keterangan Izin siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(22,2,2,1,6,1,'2026-12-13','Sakit','Keterangan Sakit siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(23,2,3,1,7,5,'2026-12-13','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(24,2,4,1,8,4,'2026-12-13','Alpa','Keterangan Alpa siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(25,2,1,1,9,2,'2026-12-13','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(26,2,2,1,10,1,'2026-12-13','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(27,2,3,1,11,5,'2026-12-13','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(28,2,4,1,12,4,'2026-12-13','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(29,2,1,1,13,2,'2026-12-13','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(30,2,2,1,14,1,'2026-12-13','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(31,2,3,1,15,5,'2026-12-13','Izin','Keterangan Izin siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(32,2,4,1,16,4,'2026-12-13','Sakit','Keterangan Sakit siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(33,2,1,1,1,2,'2026-12-12','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(34,2,2,1,2,1,'2026-12-12','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(35,2,3,1,3,5,'2026-12-12','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(36,2,4,1,4,4,'2026-12-12','Izin','Keterangan Izin siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(37,2,1,1,5,2,'2026-12-12','Sakit','Keterangan Sakit siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(38,2,2,1,6,1,'2026-12-12','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(39,2,3,1,7,5,'2026-12-12','Alpa','Keterangan Alpa siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(40,2,4,1,8,4,'2026-12-12','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(41,2,1,1,9,2,'2026-12-12','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(42,2,2,1,10,1,'2026-12-12','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(43,2,3,1,11,5,'2026-12-12','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(44,2,4,1,12,4,'2026-12-12','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(45,2,1,1,13,2,'2026-12-12','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(46,2,2,1,14,1,'2026-12-12','Izin','Keterangan Izin siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(47,2,3,1,15,5,'2026-12-12','Sakit','Keterangan Sakit siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(48,2,4,1,16,4,'2026-12-12','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(49,2,1,1,1,2,'2026-12-11','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(50,2,2,1,2,1,'2026-12-11','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(51,2,3,1,3,5,'2026-12-11','Izin','Keterangan Izin siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(52,2,4,1,4,4,'2026-12-11','Sakit','Keterangan Sakit siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(53,2,1,1,5,2,'2026-12-11','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(54,2,2,1,6,1,'2026-12-11','Alpa','Keterangan Alpa siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(55,2,3,1,7,5,'2026-12-11','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(56,2,4,1,8,4,'2026-12-11','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(57,2,1,1,9,2,'2026-12-11','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(58,2,2,1,10,1,'2026-12-11','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(59,2,3,1,11,5,'2026-12-11','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(60,2,4,1,12,4,'2026-12-11','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(61,2,1,1,13,2,'2026-12-11','Izin','Keterangan Izin siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(62,2,2,1,14,1,'2026-12-11','Sakit','Keterangan Sakit siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(63,2,3,1,15,5,'2026-12-11','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(64,2,4,1,16,4,'2026-12-11','Alpa','Keterangan Alpa siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(65,2,1,1,1,2,'2026-12-10','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(66,2,2,1,2,1,'2026-12-10','Izin','Keterangan Izin siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(67,2,3,1,3,5,'2026-12-10','Sakit','Keterangan Sakit siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(68,2,4,1,4,4,'2026-12-10','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(69,2,1,1,5,2,'2026-12-10','Alpa','Keterangan Alpa siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(70,2,2,1,6,1,'2026-12-10','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(71,2,3,1,7,5,'2026-12-10','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(72,2,4,1,8,4,'2026-12-10','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(73,2,1,1,9,2,'2026-12-10','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(74,2,2,1,10,1,'2026-12-10','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(75,2,3,1,11,5,'2026-12-10','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(76,2,4,1,12,4,'2026-12-10','Izin','Keterangan Izin siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(77,2,1,1,13,2,'2026-12-10','Sakit','Keterangan Sakit siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(78,2,2,1,14,1,'2026-12-10','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(79,2,3,1,15,5,'2026-12-10','Alpa','Keterangan Alpa siswa','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(80,2,4,1,16,4,'2026-12-10','Hadir',NULL,'2026-12-15 15:49:41','2026-12-15 15:49:41');
/*!40000 ALTER TABLE `absensi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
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
-- Table structure for table `catatan_wali_kelas`
--

DROP TABLE IF EXISTS `catatan_wali_kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `catatan_wali_kelas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tahun_ajaran_id` bigint(20) unsigned NOT NULL,
  `siswa_id` bigint(20) unsigned NOT NULL,
  `guru_id` bigint(20) unsigned DEFAULT NULL,
  `sikap_spiritual` enum('Sangat Baik','Baik','Cukup') NOT NULL DEFAULT 'Baik',
  `sikap_sosial` enum('Sangat Baik','Baik','Cukup') NOT NULL DEFAULT 'Baik',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `catatan_wali_periode_siswa_unique` (`tahun_ajaran_id`,`siswa_id`),
  KEY `catatan_wali_kelas_siswa_id_foreign` (`siswa_id`),
  KEY `catatan_wali_kelas_guru_id_foreign` (`guru_id`),
  CONSTRAINT `catatan_wali_kelas_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL,
  CONSTRAINT `catatan_wali_kelas_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  CONSTRAINT `catatan_wali_kelas_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `catatan_wali_kelas`
--

LOCK TABLES `catatan_wali_kelas` WRITE;
/*!40000 ALTER TABLE `catatan_wali_kelas` DISABLE KEYS */;
INSERT INTO `catatan_wali_kelas` VALUES
(1,2,1,2,'Sangat Baik','Sangat Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(2,2,2,1,'Baik','Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(3,2,3,5,'Baik','Sangat Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(4,2,4,4,'Sangat Baik','Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(5,2,5,2,'Baik','Sangat Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(6,2,6,1,'Baik','Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(7,2,7,5,'Sangat Baik','Sangat Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(8,2,8,4,'Baik','Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(9,2,9,2,'Baik','Sangat Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(10,2,10,1,'Sangat Baik','Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(11,2,11,5,'Baik','Sangat Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(12,2,12,4,'Baik','Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(13,2,13,2,'Sangat Baik','Sangat Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(14,2,14,1,'Baik','Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(15,2,15,5,'Baik','Sangat Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41'),
(16,2,16,4,'Sangat Baik','Baik','Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.','2026-12-15 15:49:41','2026-12-15 15:49:41');
/*!40000 ALTER TABLE `catatan_wali_kelas` ENABLE KEYS */;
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
-- Table structure for table `guru`
--

DROP TABLE IF EXISTS `guru`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `guru` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `nip` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tempat_lahir` varchar(60) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `spesialisasi` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `guru_nip_unique` (`nip`),
  KEY `guru_user_id_foreign` (`user_id`),
  CONSTRAINT `guru_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guru`
--

LOCK TABLES `guru` WRITE;
/*!40000 ALTER TABLE `guru` DISABLE KEYS */;
INSERT INTO `guru` VALUES
(1,2,'198503122010011001','Drs. Budi Santoso, M.Pd.','L','Surabaya','1988-05-10','081234567801','Jl. Pendidikan No. 57, Surabaya','Matematika','2026-12-15 15:49:34','2026-12-15 15:49:34'),
(2,3,'198807212012012002','Siti Aminah, S.Kom., M.T.','P','Surabaya','1988-05-10','081234567802','Jl. Pendidikan No. 59, Surabaya','Rekayasa Perangkat Lunak','2026-12-15 15:49:35','2026-12-15 15:49:35'),
(3,4,'199001152014021003','Ahmad Fauzi, S.Pd.','L','Surabaya','1988-05-10','081234567803','Jl. Pendidikan No. 18, Surabaya','Bahasa Inggris','2026-12-15 15:49:35','2026-12-15 15:49:35'),
(4,5,'198711042011012004','Rina Kusuma, S.Si.','P','Surabaya','1988-05-10','081234567804','Jl. Pendidikan No. 42, Surabaya','Fisika & IPA','2026-12-15 15:49:35','2026-12-15 15:49:35'),
(5,6,'199205192016031005','Dedi Pratama, S.Kom.','L','Surabaya','1988-05-10','081234567805','Jl. Pendidikan No. 43, Surabaya','Teknik Komputer & Jaringan','2026-12-15 15:49:35','2026-12-15 15:49:35');
/*!40000 ALTER TABLE `guru` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jadwal_pelajaran`
--

DROP TABLE IF EXISTS `jadwal_pelajaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jadwal_pelajaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tahun_ajaran_id` bigint(20) unsigned NOT NULL,
  `kelas_id` bigint(20) unsigned NOT NULL,
  `mapel_id` bigint(20) unsigned NOT NULL,
  `guru_id` bigint(20) unsigned NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruangan` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jadwal_pelajaran_tahun_ajaran_id_foreign` (`tahun_ajaran_id`),
  KEY `jadwal_pelajaran_kelas_id_foreign` (`kelas_id`),
  KEY `jadwal_pelajaran_mapel_id_foreign` (`mapel_id`),
  KEY `jadwal_pelajaran_guru_id_foreign` (`guru_id`),
  CONSTRAINT `jadwal_pelajaran_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE,
  CONSTRAINT `jadwal_pelajaran_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `jadwal_pelajaran_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE CASCADE,
  CONSTRAINT `jadwal_pelajaran_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jadwal_pelajaran`
--

LOCK TABLES `jadwal_pelajaran` WRITE;
/*!40000 ALTER TABLE `jadwal_pelajaran` DISABLE KEYS */;
INSERT INTO `jadwal_pelajaran` VALUES
(1,2,1,1,1,'Senin','07:30:00','09:00:00','R. 101','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(2,2,1,2,2,'Senin','09:15:00','11:00:00','Lab RPL 1','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(3,2,1,3,3,'Selasa','07:30:00','09:00:00','R. 101','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(4,2,1,6,2,'Rabu','08:00:00','10:00:00','Lab Basis Data','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(5,2,2,2,2,'Senin','07:30:00','09:00:00','Lab RPL 2','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(6,2,2,1,1,'Selasa','07:30:00','09:00:00','R. 201','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(7,2,2,6,2,'Kamis','09:15:00','11:00:00','Lab RPL 2','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(8,2,3,5,5,'Senin','08:00:00','10:00:00','Lab Jaringan','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(9,2,3,3,3,'Rabu','07:30:00','09:00:00','R. 202','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(10,2,4,4,4,'Selasa','09:15:00','11:00:00','Lab Fisika','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(11,2,4,1,1,'Kamis','07:30:00','09:00:00','R. 301','2026-12-15 15:49:40','2026-12-15 15:49:40');
/*!40000 ALTER TABLE `jadwal_pelajaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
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
-- Table structure for table `kelas`
--

DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(50) NOT NULL,
  `tingkat` enum('X','XI','XII') NOT NULL,
  `jurusan` varchar(50) NOT NULL,
  `wali_kelas_id` bigint(20) unsigned DEFAULT NULL,
  `kapasitas` smallint(5) unsigned NOT NULL DEFAULT 36,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kelas_nama_kelas_unique` (`nama_kelas`),
  KEY `kelas_wali_kelas_id_foreign` (`wali_kelas_id`),
  CONSTRAINT `kelas_wali_kelas_id_foreign` FOREIGN KEY (`wali_kelas_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelas`
--

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES
(1,'X RPL 1','X','RPL',2,36,'2026-12-15 15:49:35','2026-12-15 15:49:35'),
(2,'XI RPL 1','XI','RPL',1,36,'2026-12-15 15:49:35','2026-12-15 15:49:35'),
(3,'XI TKJ 1','XI','TKJ',5,36,'2026-12-15 15:49:35','2026-12-15 15:49:35'),
(4,'XII IPA 1','XII','IPA',4,36,'2026-12-15 15:49:35','2026-12-15 15:49:35');
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mapel`
--

DROP TABLE IF EXISTS `mapel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mapel` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_mapel` varchar(20) NOT NULL,
  `nama_mapel` varchar(100) NOT NULL,
  `kategori` enum('Wajib','Kejuruan','Muatan Lokal') NOT NULL DEFAULT 'Wajib',
  `kkm` tinyint(3) unsigned NOT NULL DEFAULT 75,
  `guru_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mapel_kode_mapel_unique` (`kode_mapel`),
  KEY `mapel_guru_id_foreign` (`guru_id`),
  CONSTRAINT `mapel_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mapel`
--

LOCK TABLES `mapel` WRITE;
/*!40000 ALTER TABLE `mapel` DISABLE KEYS */;
INSERT INTO `mapel` VALUES
(1,'MTK-01','Matematika','Wajib',75,1,'2026-12-15 15:49:35','2026-12-15 15:49:35'),
(2,'RPL-01','Pemrograman Web & Framework','Kejuruan',78,2,'2026-12-15 15:49:35','2026-12-15 15:49:35'),
(3,'BIG-01','Bahasa Inggris','Wajib',75,3,'2026-12-15 15:49:35','2026-12-15 15:49:35'),
(4,'FIS-01','Fisika Terapan','Wajib',75,4,'2026-12-15 15:49:35','2026-12-15 15:49:35'),
(5,'TKJ-01','Administrasi Jaringan','Kejuruan',78,5,'2026-12-15 15:49:35','2026-12-15 15:49:35'),
(6,'RPL-02','Basis Data Relasional','Kejuruan',78,2,'2026-12-15 15:49:35','2026-12-15 15:49:35');
/*!40000 ALTER TABLE `mapel` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_01_01_000001_create_tahun_ajaran_table',1),
(5,'2026_01_01_000002_create_guru_table',1),
(6,'2026_01_01_000003_create_kelas_table',1),
(7,'2026_01_01_000004_create_siswa_table',1),
(8,'2026_01_01_000005_create_mapel_table',1),
(9,'2026_01_01_000006_create_jadwal_pelajaran_table',1),
(10,'2026_01_01_000007_create_nilai_table',1),
(11,'2026_01_01_000008_create_absensi_table',1),
(12,'2026_01_01_000009_create_catatan_wali_kelas_table',1),
(13,'2026_01_01_000010_create_pengumuman_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nilai`
--

DROP TABLE IF EXISTS `nilai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `nilai` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tahun_ajaran_id` bigint(20) unsigned NOT NULL,
  `siswa_id` bigint(20) unsigned NOT NULL,
  `mapel_id` bigint(20) unsigned NOT NULL,
  `guru_id` bigint(20) unsigned DEFAULT NULL,
  `nilai_tugas` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_uts` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_uas` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_akhir` decimal(5,2) NOT NULL DEFAULT 0.00,
  `predikat` char(1) NOT NULL DEFAULT 'D',
  `deskripsi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nilai_periode_siswa_mapel_unique` (`tahun_ajaran_id`,`siswa_id`,`mapel_id`),
  KEY `nilai_siswa_id_foreign` (`siswa_id`),
  KEY `nilai_mapel_id_foreign` (`mapel_id`),
  KEY `nilai_guru_id_foreign` (`guru_id`),
  CONSTRAINT `nilai_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL,
  CONSTRAINT `nilai_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE CASCADE,
  CONSTRAINT `nilai_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  CONSTRAINT `nilai_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=97 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nilai`
--

LOCK TABLES `nilai` WRITE;
/*!40000 ALTER TABLE `nilai` DISABLE KEYS */;
INSERT INTO `nilai` VALUES
(1,2,1,1,1,92.00,88.00,94.00,91.60,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(2,2,1,2,2,85.00,82.00,86.00,84.50,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(3,2,1,3,3,78.00,76.00,80.00,78.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(4,2,1,4,4,95.00,91.00,93.00,93.00,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(5,2,1,5,5,88.00,85.00,90.00,87.90,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(6,2,1,6,2,80.00,78.00,82.00,80.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(7,2,2,1,1,85.00,82.00,86.00,84.50,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(8,2,2,2,2,78.00,76.00,80.00,78.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(9,2,2,3,3,95.00,91.00,93.00,93.00,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(10,2,2,4,4,88.00,85.00,90.00,87.90,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(11,2,2,5,5,80.00,78.00,82.00,80.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(12,2,2,6,2,72.00,70.00,74.00,72.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(13,2,3,1,1,78.00,76.00,80.00,78.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(14,2,3,2,2,95.00,91.00,93.00,93.00,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(15,2,3,3,3,88.00,85.00,90.00,87.90,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(16,2,3,4,4,80.00,78.00,82.00,80.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(17,2,3,5,5,72.00,70.00,74.00,72.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(18,2,3,6,2,90.00,86.00,89.00,88.40,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(19,2,4,1,1,95.00,91.00,93.00,93.00,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(20,2,4,2,2,88.00,85.00,90.00,87.90,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(21,2,4,3,3,80.00,78.00,82.00,80.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(22,2,4,4,4,72.00,70.00,74.00,72.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(23,2,4,5,5,90.00,86.00,89.00,88.40,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(24,2,4,6,2,84.00,80.00,85.00,83.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(25,2,5,1,1,88.00,85.00,90.00,87.90,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(26,2,5,2,2,80.00,78.00,82.00,80.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(27,2,5,3,3,72.00,70.00,74.00,72.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(28,2,5,4,4,90.00,86.00,89.00,88.40,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(29,2,5,5,5,84.00,80.00,85.00,83.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(30,2,5,6,2,76.00,75.00,79.00,76.90,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(31,2,6,1,1,80.00,78.00,82.00,80.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(32,2,6,2,2,72.00,70.00,74.00,72.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(33,2,6,3,3,90.00,86.00,89.00,88.40,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(34,2,6,4,4,84.00,80.00,85.00,83.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(35,2,6,5,5,76.00,75.00,79.00,76.90,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(36,2,6,6,2,92.00,88.00,94.00,91.60,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(37,2,7,1,1,72.00,70.00,74.00,72.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(38,2,7,2,2,90.00,86.00,89.00,88.40,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(39,2,7,3,3,84.00,80.00,85.00,83.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(40,2,7,4,4,76.00,75.00,79.00,76.90,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(41,2,7,5,5,92.00,88.00,94.00,91.60,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(42,2,7,6,2,85.00,82.00,86.00,84.50,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(43,2,8,1,1,90.00,86.00,89.00,88.40,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(44,2,8,2,2,84.00,80.00,85.00,83.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(45,2,8,3,3,76.00,75.00,79.00,76.90,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(46,2,8,4,4,92.00,88.00,94.00,91.60,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(47,2,8,5,5,85.00,82.00,86.00,84.50,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(48,2,8,6,2,78.00,76.00,80.00,78.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(49,2,9,1,1,84.00,80.00,85.00,83.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(50,2,9,2,2,76.00,75.00,79.00,76.90,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(51,2,9,3,3,92.00,88.00,94.00,91.60,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(52,2,9,4,4,85.00,82.00,86.00,84.50,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(53,2,9,5,5,78.00,76.00,80.00,78.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(54,2,9,6,2,95.00,91.00,93.00,93.00,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(55,2,10,1,1,76.00,75.00,79.00,76.90,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(56,2,10,2,2,92.00,88.00,94.00,91.60,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(57,2,10,3,3,85.00,82.00,86.00,84.50,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(58,2,10,4,4,78.00,76.00,80.00,78.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(59,2,10,5,5,95.00,91.00,93.00,93.00,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(60,2,10,6,2,88.00,85.00,90.00,87.90,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(61,2,11,1,1,92.00,88.00,94.00,91.60,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(62,2,11,2,2,85.00,82.00,86.00,84.50,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(63,2,11,3,3,78.00,76.00,80.00,78.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(64,2,11,4,4,95.00,91.00,93.00,93.00,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(65,2,11,5,5,88.00,85.00,90.00,87.90,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(66,2,11,6,2,80.00,78.00,82.00,80.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(67,2,12,1,1,85.00,82.00,86.00,84.50,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(68,2,12,2,2,78.00,76.00,80.00,78.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(69,2,12,3,3,95.00,91.00,93.00,93.00,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(70,2,12,4,4,88.00,85.00,90.00,87.90,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(71,2,12,5,5,80.00,78.00,82.00,80.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(72,2,12,6,2,72.00,70.00,74.00,72.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(73,2,13,1,1,78.00,76.00,80.00,78.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(74,2,13,2,2,95.00,91.00,93.00,93.00,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(75,2,13,3,3,88.00,85.00,90.00,87.90,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(76,2,13,4,4,80.00,78.00,82.00,80.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(77,2,13,5,5,72.00,70.00,74.00,72.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(78,2,13,6,2,90.00,86.00,89.00,88.40,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(79,2,14,1,1,95.00,91.00,93.00,93.00,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(80,2,14,2,2,88.00,85.00,90.00,87.90,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(81,2,14,3,3,80.00,78.00,82.00,80.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(82,2,14,4,4,72.00,70.00,74.00,72.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(83,2,14,5,5,90.00,86.00,89.00,88.40,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(84,2,14,6,2,84.00,80.00,85.00,83.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(85,2,15,1,1,88.00,85.00,90.00,87.90,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(86,2,15,2,2,80.00,78.00,82.00,80.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(87,2,15,3,3,72.00,70.00,74.00,72.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(88,2,15,4,4,90.00,86.00,89.00,88.40,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(89,2,15,5,5,84.00,80.00,85.00,83.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(90,2,15,6,2,76.00,75.00,79.00,76.90,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(91,2,16,1,1,80.00,78.00,82.00,80.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(92,2,16,2,2,72.00,70.00,74.00,72.20,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(93,2,16,3,3,90.00,86.00,89.00,88.40,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(94,2,16,4,4,84.00,80.00,85.00,83.20,'B','Mencapai kompetensi yang diharapkan dengan baik.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(95,2,16,5,5,76.00,75.00,79.00,76.90,'C','Cukup mencapai kompetensi minimum yang ditetapkan.','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(96,2,16,6,2,92.00,88.00,94.00,91.60,'A','Melampaui capaian kompetensi dengan sangat baik.','2026-12-15 15:49:40','2026-12-15 15:49:40');
/*!40000 ALTER TABLE `nilai` ENABLE KEYS */;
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
-- Table structure for table `pengumuman`
--

DROP TABLE IF EXISTS `pengumuman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengumuman` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `target_role` enum('semua','guru','siswa') NOT NULL DEFAULT 'semua',
  `tanggal_publish` date NOT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pengumuman_user_id_foreign` (`user_id`),
  CONSTRAINT `pengumuman_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengumuman`
--

LOCK TABLES `pengumuman` WRITE;
/*!40000 ALTER TABLE `pengumuman` DISABLE KEYS */;
INSERT INTO `pengumuman` VALUES
(1,1,'Jadwal Penilaian Akhir Semester (PAS) Ganjil 2026/2027','Pelaksanaan Penilaian Akhir Semester (PAS) Ganjil Tahun Ajaran 2026/2027 akan dilaksanakan mulai tanggal 1 Desember 2026. Seluruh siswa diharapkan mempersiapkan diri dengan baik dan memastikan kartu ujian telah dicetak.','semua','2026-12-12',1,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(2,1,'Batas Akhir Penginputan Nilai & Catatan Wali Kelas','Kepada Bapak/Ibu Guru pengampu mata pelajaran dan Wali Kelas, mohon menyelesaikan penginputan nilai tugas, UTS, UAS, serta catatan wali kelas paling lambat tanggal 15 Desember 2026 sebelum pencetakan rapor digital.','guru','2026-12-13',0,'2026-12-15 15:49:41','2026-12-15 15:49:41'),
(3,3,'Pengumpulan Proyek Akhir Pemrograman Web','Untuk seluruh siswa kelas X RPL 1 dan XI RPL 1, pengumpulan proyek akhir Pemrograman Web dilaksanakan pada hari Jumat melalui repository GitHub masing-masing.','siswa','2026-12-14',0,'2026-12-15 15:49:41','2026-12-15 15:49:41');
/*!40000 ALTER TABLE `pengumuman` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
INSERT INTO `sessions` VALUES
('2QVLWKVYRt7lYIoIOXGzvP8nxEuwBimI64TFnZvt',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.40.0','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRFdRbVlTbHJnM3I5MXFsdXkzUmtLQzR3b1pQbnlud1puaWNRWVhWTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiYjZhYTMxNGM3OGIxM2EyZGMzOTliYjJmNmFhZTczMmZjNzliMjA1YzQ1OWQ5YWJjNWNiZDNhMDBlMDQ4M2IzNiI7fQ==',1797376900),
('ViGNsliBeFdoQ6v1MeEZ0uhHIHWHUOlP1kc4nKWV',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSjBob2NWTkhoS1o2OFR2MVhaMkhtb0E3SFBnNzBXcFJGclcwTjRtTCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=',1797380932);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `siswa`
--

DROP TABLE IF EXISTS `siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siswa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `kelas_id` bigint(20) unsigned DEFAULT NULL,
  `nis` varchar(20) NOT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tempat_lahir` varchar(60) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `nama_ortu` varchar(100) DEFAULT NULL,
  `no_hp_ortu` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `siswa_nis_unique` (`nis`),
  UNIQUE KEY `siswa_nisn_unique` (`nisn`),
  KEY `siswa_user_id_foreign` (`user_id`),
  KEY `siswa_kelas_id_foreign` (`kelas_id`),
  CONSTRAINT `siswa_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `siswa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `siswa`
--

LOCK TABLES `siswa` WRITE;
/*!40000 ALTER TABLE `siswa` DISABLE KEYS */;
INSERT INTO `siswa` VALUES
(1,7,1,'20250001','0080010001','Andi Saputra','L','Surabaya','2009-01-15','085612340001','Jl. Merdeka No. 11, Surabaya','Bapak/Ibu Andi','081398760001','2026-12-15 15:49:36','2026-12-15 15:49:36'),
(2,8,2,'20250002','0080010002','Nadia Putri Rahayu','P','Surabaya','2009-02-15','085612340002','Jl. Merdeka No. 12, Surabaya','Bapak/Ibu Nadia','081398760002','2026-12-15 15:49:36','2026-12-15 15:49:36'),
(3,9,3,'20250003','0080010003','Dimas Prasetyo','L','Surabaya','2009-03-15','085612340003','Jl. Merdeka No. 13, Surabaya','Bapak/Ibu Dimas','081398760003','2026-12-15 15:49:36','2026-12-15 15:49:36'),
(4,10,4,'20250004','0080010004','Aulia Azzahra','P','Surabaya','2009-04-15','085612340004','Jl. Merdeka No. 14, Surabaya','Bapak/Ibu Aulia','081398760004','2026-12-15 15:49:37','2026-12-15 15:49:37'),
(5,11,1,'20250005','0080010005','Rizky Ramadhan','L','Surabaya','2009-05-15','085612340005','Jl. Merdeka No. 15, Surabaya','Bapak/Ibu Rizky','081398760005','2026-12-15 15:49:37','2026-12-15 15:49:37'),
(6,12,2,'20250006','0080010006','Salsa Bella Wijaya','P','Surabaya','2009-06-15','085612340006','Jl. Merdeka No. 16, Surabaya','Bapak/Ibu Salsa','081398760006','2026-12-15 15:49:37','2026-12-15 15:49:37'),
(7,13,3,'20250007','0080010007','Fajar Nugroho','L','Surabaya','2009-07-15','085612340007','Jl. Merdeka No. 17, Surabaya','Bapak/Ibu Fajar','081398760007','2026-12-15 15:49:37','2026-12-15 15:49:37'),
(8,14,4,'20250008','0080010008','Citra Dewi Lestari','P','Surabaya','2009-08-15','085612340008','Jl. Merdeka No. 18, Surabaya','Bapak/Ibu Citra','081398760008','2026-12-15 15:49:38','2026-12-15 15:49:38'),
(9,15,1,'20250009','0080010009','Bagas Setiawan','L','Surabaya','2009-09-15','085612340009','Jl. Merdeka No. 19, Surabaya','Bapak/Ibu Bagas','081398760009','2026-12-15 15:49:38','2026-12-15 15:49:38'),
(10,16,2,'20250010','0080010010','Intan Permata Sari','P','Surabaya','2009-01-15','085612340010','Jl. Merdeka No. 20, Surabaya','Bapak/Ibu Intan','081398760010','2026-12-15 15:49:38','2026-12-15 15:49:38'),
(11,17,3,'20250011','0080010011','Kevin Pratama','L','Surabaya','2009-02-15','085612340011','Jl. Merdeka No. 21, Surabaya','Bapak/Ibu Kevin','081398760011','2026-12-15 15:49:39','2026-12-15 15:49:39'),
(12,18,4,'20250012','0080010012','Tiara Maharani','P','Surabaya','2009-03-15','085612340012','Jl. Merdeka No. 22, Surabaya','Bapak/Ibu Tiara','081398760012','2026-12-15 15:49:39','2026-12-15 15:49:39'),
(13,19,1,'20250013','0080010013','Arif Hidayat','L','Surabaya','2009-04-15','085612340013','Jl. Merdeka No. 23, Surabaya','Bapak/Ibu Arif','081398760013','2026-12-15 15:49:39','2026-12-15 15:49:39'),
(14,20,2,'20250014','0080010014','Putri Handayani','P','Surabaya','2009-05-15','085612340014','Jl. Merdeka No. 24, Surabaya','Bapak/Ibu Putri','081398760014','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(15,21,3,'20250015','0080010015','Yoga Mahendra','L','Surabaya','2009-06-15','085612340015','Jl. Merdeka No. 25, Surabaya','Bapak/Ibu Yoga','081398760015','2026-12-15 15:49:40','2026-12-15 15:49:40'),
(16,22,4,'20250016','0080010016','Nabila Khairunnisa','P','Surabaya','2009-07-15','085612340016','Jl. Merdeka No. 26, Surabaya','Bapak/Ibu Nabila','081398760016','2026-12-15 15:49:40','2026-12-15 15:49:40');
/*!40000 ALTER TABLE `siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tahun_ajaran`
--

DROP TABLE IF EXISTS `tahun_ajaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tahun_ajaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(20) NOT NULL,
  `semester` enum('Ganjil','Genap') NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tahun_ajaran_nama_semester_unique` (`nama`,`semester`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tahun_ajaran`
--

LOCK TABLES `tahun_ajaran` WRITE;
/*!40000 ALTER TABLE `tahun_ajaran` DISABLE KEYS */;
INSERT INTO `tahun_ajaran` VALUES
(1,'2025/2026','Genap',0,'2026-01-05','2026-06-19','2026-12-15 15:49:34','2026-12-15 15:49:34'),
(2,'2026/2027','Ganjil',1,'2026-07-13','2026-12-18','2026-12-15 15:49:34','2026-12-15 15:49:34');
/*!40000 ALTER TABLE `tahun_ajaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guru','siswa') NOT NULL DEFAULT 'siswa',
  `foto` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Administrator Skolara','admin@skolara.sch.id',NULL,'$2y$12$vfdRtlEnSBYr8VB.5SezbO.ls6nIZOvMoMwXO06kfaAsf6qqgzrvm','admin',NULL,1,NULL,'2026-12-15 15:49:34','2026-12-15 15:49:34'),
(2,'Drs. Budi Santoso, M.Pd.','budi@skolara.sch.id',NULL,'$2y$12$/N5Esbo58dxUnpUFMxIzueGwLDDIdnCx0NaYYV1YYmwcSkEBvzkTa','guru',NULL,1,NULL,'2026-12-15 15:49:34','2026-12-15 15:49:34'),
(3,'Siti Aminah, S.Kom., M.T.','siti@skolara.sch.id',NULL,'$2y$12$6Ln.NA5gsXtdhrPT0yc4o.tiYn7BocbqE.BJJKw4DwrpENye7O1Vm','guru',NULL,1,NULL,'2026-12-15 15:49:35','2026-12-15 15:49:35'),
(4,'Ahmad Fauzi, S.Pd.','ahmad@skolara.sch.id',NULL,'$2y$12$/caNqdjqW8OeSw8QQaDqkOGCDpqBj2Uc17eO.tri2qOOAsxbO8zZG','guru',NULL,1,NULL,'2026-12-15 15:49:35','2026-12-15 15:49:35'),
(5,'Rina Kusuma, S.Si.','rina@skolara.sch.id',NULL,'$2y$12$NL9FPr7HHV5EfbfcKiSd4uHBU/ACv3rAKnhMenAcrKTYdQBm.TWd2','guru',NULL,1,NULL,'2026-12-15 15:49:35','2026-12-15 15:49:35'),
(6,'Dedi Pratama, S.Kom.','dedi@skolara.sch.id',NULL,'$2y$12$eJCjUdSEGq0uR3LKl73Y7uwisYXFSWYZjAbqeyDBblHVEmU8doX6m','guru',NULL,1,NULL,'2026-12-15 15:49:35','2026-12-15 15:49:35'),
(7,'Andi Saputra','andi@skolara.sch.id',NULL,'$2y$12$AgEwWzbyXon4FBq5UTyg2OCRHV/dPqA2mLH2hlgYaBVMFS2vBMX5u','siswa',NULL,1,NULL,'2026-12-15 15:49:36','2026-12-15 15:49:36'),
(8,'Nadia Putri Rahayu','nadia@skolara.sch.id',NULL,'$2y$12$MEwuyomJ/MMsXf5OCXAy8ORqemMaI2oH5rXv3rYRJf2/YAD2R1.sq','siswa',NULL,1,NULL,'2026-12-15 15:49:36','2026-12-15 15:49:36'),
(9,'Dimas Prasetyo','dimas@skolara.sch.id',NULL,'$2y$12$lUOjbVjkB7Jd0wToaEkOUOVWyhJWauWFG8oezArFVsT.ieLKMVOOG','siswa',NULL,1,NULL,'2026-12-15 15:49:36','2026-12-15 15:49:36'),
(10,'Aulia Azzahra','aulia@skolara.sch.id',NULL,'$2y$12$FIot6wmUFNyWXCg3yVnHQeZ2EI2n17Gz7knh8wuw5ioWHb4Xbk0Za','siswa',NULL,1,NULL,'2026-12-15 15:49:37','2026-12-15 15:49:37'),
(11,'Rizky Ramadhan','rizky@skolara.sch.id',NULL,'$2y$12$F9Gb6nbF.9eDiMHFHaPEI.F3BpFyWizlszDXN1vrY6xDX6oLaHwwW','siswa',NULL,1,NULL,'2026-12-15 15:49:37','2026-12-15 15:49:37'),
(12,'Salsa Bella Wijaya','salsa@skolara.sch.id',NULL,'$2y$12$HkLRvMwSs.TMFDASaysLe.SLGrcCKWudkV2FroxWV/nGmPg7qU9JO','siswa',NULL,1,NULL,'2026-12-15 15:49:37','2026-12-15 15:49:37'),
(13,'Fajar Nugroho','fajar@skolara.sch.id',NULL,'$2y$12$hySdAbLgYF1YV7bqVZeS1O.N7IcwH49cIKy8Kj2l5rlGj3pLkbpIu','siswa',NULL,1,NULL,'2026-12-15 15:49:37','2026-12-15 15:49:37'),
(14,'Citra Dewi Lestari','citra@skolara.sch.id',NULL,'$2y$12$fFWOX/qxQNJiGFJyYL4.m.pwZ2/rkQBbfubH.htWOl.ddiE75uKKy','siswa',NULL,1,NULL,'2026-12-15 15:49:38','2026-12-15 15:49:38'),
(15,'Bagas Setiawan','bagas@skolara.sch.id',NULL,'$2y$12$B1mfjquFbqHduhL0TY.4MursyCjIbz9WDX.i5motw8oagpzG58flC','siswa',NULL,1,NULL,'2026-12-15 15:49:38','2026-12-15 15:49:38'),
(16,'Intan Permata Sari','intan@skolara.sch.id',NULL,'$2y$12$RCPHl44wUcjSlEeK2VwOeeAoDXKWLiWPIf20luqL4340jrzeiTMsy','siswa',NULL,1,NULL,'2026-12-15 15:49:38','2026-12-15 15:49:38'),
(17,'Kevin Pratama','kevin@skolara.sch.id',NULL,'$2y$12$fusqBAvbaXgRrk65BEBCc.t0OQ6hb/1BsB7q.R8zI2EnM7FyasAYS','siswa',NULL,1,NULL,'2026-12-15 15:49:39','2026-12-15 15:49:39'),
(18,'Tiara Maharani','tiara@skolara.sch.id',NULL,'$2y$12$44HRKJYWqAiWixWL5UNEje6GAEUkgJkbxqLppA2nMoL76zmmrIeZ6','siswa',NULL,1,NULL,'2026-12-15 15:49:39','2026-12-15 15:49:39'),
(19,'Arif Hidayat','arif@skolara.sch.id',NULL,'$2y$12$PSPH0aevl2ONjOZZH0w0gubSAHHy46USzWj31IOQ47Rflz9xcNUFa','siswa',NULL,1,NULL,'2026-12-15 15:49:39','2026-12-15 15:49:39'),
(20,'Putri Handayani','putri@skolara.sch.id',NULL,'$2y$12$4Gc9sypEIhkj8wfGi9ZOl.GliCj8Lfjjvz3DwboLMdNg46Z4VPFfe','siswa',NULL,1,NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(21,'Yoga Mahendra','yoga@skolara.sch.id',NULL,'$2y$12$4irM9fUI6OThTwgUf8XPD.l79k6f65FCWIL6QBafiEa70UbaGfT.G','siswa',NULL,1,NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40'),
(22,'Nabila Khairunnisa','nabila@skolara.sch.id',NULL,'$2y$12$9bTVlTah53dnvyj/WVXMs.qb9tLB5Vkw2daSbO/nPyoRXa0bnBKEW','siswa',NULL,1,NULL,'2026-12-15 15:49:40','2026-12-15 15:49:40');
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

-- Dump completed on 2026-12-16  8:14:04
