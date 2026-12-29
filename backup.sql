-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: cherry_pet_clinic
-- ------------------------------------------------------
-- Server version	8.4.3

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
-- Table structure for table `antrian`
--

DROP TABLE IF EXISTS `antrian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `antrian` (
  `id_antrean` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pendaftaran` bigint unsigned NOT NULL,
  `nomor_antrean` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_antrean` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estimasi_layanan` time DEFAULT NULL,
  `kode_qr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_antrean`),
  KEY `fk_antrian_pendaftaran` (`id_pendaftaran`),
  CONSTRAINT `fk_antrian_pendaftaran` FOREIGN KEY (`id_pendaftaran`) REFERENCES `pendaftaran` (`id_pendaftaran`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `antrian`
--

LOCK TABLES `antrian` WRITE;
/*!40000 ALTER TABLE `antrian` DISABLE KEYS */;
INSERT INTO `antrian` VALUES (1,1,'A01','selesai',NULL,NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(2,2,'A02','selesai',NULL,NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(3,3,'A03','selesai',NULL,NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(4,4,'A04','selesai',NULL,NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(5,5,'A05','selesai',NULL,NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(6,6,'A06','selesai',NULL,NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(7,7,'A07','selesai',NULL,NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(8,8,'A08','selesai',NULL,NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(9,9,'A09','selesai',NULL,NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(10,10,'A10','selesai',NULL,NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(11,11,'A11','selesai',NULL,NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(12,12,'A12','selesai',NULL,NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(13,13,'A13','selesai',NULL,NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(15,15,'A-001','Selesai','00:00:08',NULL,'2026-12-27 21:34:41','2026-12-27 21:43:10');
/*!40000 ALTER TABLE `antrian` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `barang`
--

DROP TABLE IF EXISTS `barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barang` (
  `id_barang` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_barang` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stok_saat_ini` int NOT NULL DEFAULT '0',
  `stok_minimum` int NOT NULL DEFAULT '0',
  `harga_jual` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_barang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang`
--

LOCK TABLES `barang` WRITE;
/*!40000 ALTER TABLE `barang` DISABLE KEYS */;
/*!40000 ALTER TABLE `barang` ENABLE KEYS */;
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
  `expiration` int NOT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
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
-- Table structure for table `detail_obat`
--

DROP TABLE IF EXISTS `detail_obat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_obat` (
  `id_detail` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_tagihan` bigint unsigned NOT NULL,
  `id_barang` bigint unsigned NOT NULL,
  `jumlah` int NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_detail`),
  KEY `fk_detail_obat_tagihan` (`id_tagihan`),
  KEY `fk_detail_obat_barang` (`id_barang`),
  CONSTRAINT `fk_detail_obat_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_obat_tagihan` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_obat`
--

LOCK TABLES `detail_obat` WRITE;
/*!40000 ALTER TABLE `detail_obat` DISABLE KEYS */;
/*!40000 ALTER TABLE `detail_obat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_tindakan`
--

DROP TABLE IF EXISTS `detail_tindakan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_tindakan` (
  `id_detail` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_tagihan` bigint unsigned NOT NULL,
  `id_layanan` bigint unsigned NOT NULL,
  `jumlah` int NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_detail`),
  KEY `fk_detail_tindakan_tagihan` (`id_tagihan`),
  KEY `fk_detail_tindakan_layanan` (`id_layanan`),
  CONSTRAINT `fk_detail_tindakan_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_tindakan_tagihan` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_tindakan`
--

LOCK TABLES `detail_tindakan` WRITE;
/*!40000 ALTER TABLE `detail_tindakan` DISABLE KEYS */;
/*!40000 ALTER TABLE `detail_tindakan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dokter`
--

DROP TABLE IF EXISTS `dokter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dokter` (
  `id_dokter` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_dokter` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `spesialisasi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_dokter`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dokter`
--

LOCK TABLES `dokter` WRITE;
/*!40000 ALTER TABLE `dokter` DISABLE KEYS */;
INSERT INTO `dokter` VALUES (1,'Drh. Endah','Dokter Hewan','images/dokter.jpg','2026-12-26 04:01:08','2026-12-26 04:01:08'),(2,'Drh. Yosephin','Dokter Hewan','images/dokter.jpg','2026-12-26 04:01:08','2026-12-26 04:01:08'),(3,'Drh. Eka','Dokter Hewan','images/dokter.jpg','2026-12-26 04:01:08','2026-12-26 04:01:08'),(4,'Drh. Lidiana','Dokter Hewan','images/dokter.jpg','2026-12-26 04:01:09','2026-12-26 04:01:09'),(5,'Drh. Nia','Dokter Hewan','images/dokter.jpg','2026-12-26 04:01:09','2026-12-26 04:01:09');
/*!40000 ALTER TABLE `dokter` ENABLE KEYS */;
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
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
-- Table structure for table `hewan`
--

DROP TABLE IF EXISTS `hewan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hewan` (
  `id_hewan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pemilik` bigint unsigned NOT NULL,
  `no_rekam_medis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_hewan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ras` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_kelamin` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_hewan`),
  UNIQUE KEY `hewan_no_rekam_medis_unique` (`no_rekam_medis`),
  KEY `fk_hewan_pemilik` (`id_pemilik`),
  CONSTRAINT `fk_hewan_pemilik` FOREIGN KEY (`id_pemilik`) REFERENCES `pemilik` (`id_pemilik`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hewan`
--

LOCK TABLES `hewan` WRITE;
/*!40000 ALTER TABLE `hewan` DISABLE KEYS */;
INSERT INTO `hewan` VALUES (1,1,'RM-0001','Kopi','Kucing','Domestik','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(2,2,'RM-0002','Nino','Kucing','Domestik','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(3,3,'RM-0003','Tom','Kucing','Domestik','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(4,4,'RM-0004','Molly','Kucing','Persia','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(5,5,'RM-0005','Choco','Anjing','Domestik','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(6,6,'RM-0006','Simba','Kucing','Domestik','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(7,7,'RM-0007','Luna','Kucing','Domestik','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(8,8,'RM-0008','Bruno','Anjing','Domestik','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(9,9,'RM-0009','Rio','Kucing','Domestik','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(10,10,'RM-0010','Cleo','Kucing','Domestik','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(11,11,'RM-0011','Daisy','Kucing','Domestik','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(12,12,'RM-0012','Oscar','Kucing','Domestik','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(13,13,'RM-0013','Mochi','Kucing','Persia','L','2024-01-01','2026-12-26 04:01:09','2026-12-26 04:01:09'),(14,14,'RM-20261227-L1HP','machi','Kucing','persia','Jantan',NULL,'2026-12-27 08:15:06','2026-12-27 08:15:06'),(15,1,'RM-20261228-EMG2','koko','Kucing','-','Jantan',NULL,'2026-12-27 21:32:24','2026-12-27 21:32:24');
/*!40000 ALTER TABLE `hewan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jadwal_praktik`
--

DROP TABLE IF EXISTS `jadwal_praktik`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jadwal_praktik` (
  `id_jadwal` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_dokter` bigint unsigned NOT NULL,
  `hari` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_jadwal`),
  KEY `fk_jadwal_dokter` (`id_dokter`),
  CONSTRAINT `fk_jadwal_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jadwal_praktik`
--

LOCK TABLES `jadwal_praktik` WRITE;
/*!40000 ALTER TABLE `jadwal_praktik` DISABLE KEYS */;
INSERT INTO `jadwal_praktik` VALUES (1,1,'Senin','08:00:00','15:00:00','2026-12-26 04:01:08','2026-12-26 04:01:08'),(2,1,'Selasa','08:00:00','15:00:00','2026-12-26 04:01:08','2026-12-26 04:01:08'),(3,1,'Rabu','08:00:00','15:00:00','2026-12-26 04:01:08','2026-12-26 04:01:08'),(4,1,'Kamis','08:00:00','15:00:00','2026-12-26 04:01:08','2026-12-26 04:01:08'),(5,1,'Jumat','08:00:00','15:00:00','2026-12-26 04:01:08','2026-12-26 04:01:08'),(6,2,'Senin','14:00:00','21:00:00','2026-12-26 04:01:08','2026-12-26 04:01:08'),(7,2,'Selasa','14:00:00','21:00:00','2026-12-26 04:01:08','2026-12-26 04:01:08'),(8,2,'Rabu','14:00:00','21:00:00','2026-12-26 04:01:08','2026-12-26 04:01:08'),(9,2,'Kamis','14:00:00','21:00:00','2026-12-26 04:01:08','2026-12-26 04:01:08'),(10,2,'Jumat','14:00:00','21:00:00','2026-12-26 04:01:08','2026-12-26 04:01:08'),(11,3,'Sabtu','08:00:00','15:00:00','2026-12-26 04:01:08','2026-12-26 04:01:08'),(12,3,'Minggu','08:00:00','15:00:00','2026-12-26 04:01:09','2026-12-26 04:01:09'),(13,4,'Sabtu','14:00:00','21:00:00','2026-12-26 04:01:09','2026-12-26 04:01:09'),(14,4,'Minggu','14:00:00','21:00:00','2026-12-26 04:01:09','2026-12-26 04:01:09'),(15,5,'Rabu','12:00:00','18:00:00','2026-12-26 04:01:09','2026-12-26 04:01:09'),(16,5,'Jumat','12:00:00','18:00:00','2026-12-26 04:01:09','2026-12-26 04:01:09'),(17,5,'Minggu','12:00:00','18:00:00','2026-12-26 04:01:09','2026-12-26 04:01:09');
/*!40000 ALTER TABLE `jadwal_praktik` ENABLE KEYS */;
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
  `attempts` tinyint unsigned NOT NULL,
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
-- Table structure for table `kontrol_ulang`
--

DROP TABLE IF EXISTS `kontrol_ulang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kontrol_ulang` (
  `id_kontrol` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_reservasi` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_pemeriksaan` bigint unsigned NOT NULL,
  `id_dokter` bigint unsigned NOT NULL,
  `id_staff` bigint unsigned DEFAULT NULL,
  `no_hp_pemilik` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_kontrol` date NOT NULL,
  `jam_kontrol` time NOT NULL,
  `alasan` text COLLATE utf8mb4_unicode_ci,
  `status_kontrol` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_reschedule` int NOT NULL DEFAULT '0',
  `terakhir_dihubungi` datetime DEFAULT NULL,
  `konfirmasi_hadir_at` datetime DEFAULT NULL,
  `sumber` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kontrol`),
  UNIQUE KEY `kontrol_ulang_kode_reservasi_unique` (`kode_reservasi`),
  KEY `fk_kontrol_pemeriksaan` (`id_pemeriksaan`),
  KEY `fk_kontrol_dokter` (`id_dokter`),
  KEY `fk_kontrol_staff` (`id_staff`),
  CONSTRAINT `fk_kontrol_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE CASCADE,
  CONSTRAINT `fk_kontrol_pemeriksaan` FOREIGN KEY (`id_pemeriksaan`) REFERENCES `pemeriksaan` (`id_pemeriksaan`) ON DELETE CASCADE,
  CONSTRAINT `fk_kontrol_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kontrol_ulang`
--

LOCK TABLES `kontrol_ulang` WRITE;
/*!40000 ALTER TABLE `kontrol_ulang` DISABLE KEYS */;
INSERT INTO `kontrol_ulang` VALUES (1,'RES-20261111-001',1,1,1,'6285722050591','2026-12-27','10:00:00','Cek hasil pengobatan kutu','belum_datang',0,NULL,NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(2,'RES-20261111-002',2,1,1,'6285722050591','2026-12-27','11:00:00','Suntik vaksin lanjutan','belum_datang',0,NULL,NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(3,'RES-20261111-003',3,1,1,'6285722050591','2026-12-27','13:00:00','Cek luka operasi','belum_datang',0,NULL,NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(4,'RES-20261030-004',4,1,1,'6285722050591','2026-12-15','10:30:00','Evaluasi pascabedah dan lepas jahitan','terlambat',0,NULL,NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(5,'RES-20261103-005',5,2,1,'6285722050591','2026-12-19','10:30:00','Suntik vaksin lanjutan','terlambat',0,'2026-12-26 00:00:00',NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(6,'RES-20261105-006',6,1,1,'6285722050591','2026-12-21','14:00:00','Kontrol rutin','terlambat',0,NULL,NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(7,'RES-20261106-007',7,1,1,'6285722050591','2026-12-22','10:00:00','Kontrol rutin','terlambat',0,NULL,NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(8,'RES-20261108-008',8,1,1,'6285722050591','2026-12-24','11:00:00','Kontrol rutin','terlambat',0,NULL,NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(9,'RES-20261112-009',9,1,1,'6285722050591','2026-12-28','09:00:00','Cek hasil pengobatan','terjadwal',0,NULL,NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(10,'RES-20261113-010',10,1,1,'6285722050591','2026-12-29','10:30:00','Suntik vaksin lanjutan','terjadwal',0,NULL,NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(11,'RES-20261114-011',11,1,1,'6285722050591','2026-12-30','09:30:00','Cek luka operasi','terjadwal',0,NULL,NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(12,'RES-20261116-012',12,1,1,'6285722050591','2026-12-31','13:00:00','Cek hasil lab','terjadwal',0,NULL,NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(13,'RES-20261117-013',13,1,1,'6285722050591','2027-01-01','10:30:00','Evaluasi pascabedah dan lepas jahitan','terjadwal',0,NULL,NULL,'admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(14,'RES-20261227-014',8,4,1,'6285722050591','2026-12-28','20:00:00','Masih sakit','terjadwal',0,NULL,NULL,'admin','2026-12-27 07:40:16','2026-12-27 07:39:47','2026-12-27 07:40:16');
/*!40000 ALTER TABLE `kontrol_ulang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `layanan`
--

DROP TABLE IF EXISTS `layanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `layanan` (
  `id_layanan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_layanan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `harga` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_layanan`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `layanan`
--

LOCK TABLES `layanan` WRITE;
/*!40000 ALTER TABLE `layanan` DISABLE KEYS */;
INSERT INTO `layanan` VALUES (1,'Konsultasi & Pemeriksaan Rutin','Cek kesehatan berkala dan konsultasi langsung dengan dokter hewan.',50000.00,'2026-12-26 04:01:08','2026-12-26 04:01:08'),(2,'Rawat Inap & ICU','Perawatan intensif dengan pemantauan hewan sepanjang hari.',150000.00,'2026-12-26 04:01:08','2026-12-26 04:01:08'),(3,'Vaksinasi & Sterilisasi','Vaksin lengkap dan sterilisasi yang aman untuk kucing dan anjing.',100000.00,'2026-12-26 04:01:08','2026-12-26 04:01:08'),(4,'Operasi Bedah & Emergency Care','Penanganan bedah dan kondisi darurat oleh dokter hewan.',500000.00,'2026-12-26 04:01:08','2026-12-26 04:01:08'),(5,'X-Ray','Rontgen untuk melihat kondisi tulang dan organ dalam.',120000.00,'2026-12-26 04:01:08','2026-12-26 04:01:08'),(6,'Dental Scaling','Pembersihan karang gigi agar mulut hewan tetap sehat.',80000.00,'2026-12-26 04:01:08','2026-12-26 04:01:08'),(7,'Obat Lengkap','Obat dan vitamin hewan tersedia langsung di klinik.',50000.00,'2026-12-26 04:01:08','2026-12-26 04:01:08'),(8,'Laboratorium & Diagnostik','Tes darah dan pemeriksaan penunjang untuk diagnosis yang tepat.',100000.00,'2026-12-26 04:01:08','2026-12-26 04:01:08'),(9,'USG','Pemeriksaan USG untuk kehamilan dan organ dalam.',130000.00,'2026-12-26 04:01:08','2026-12-26 04:01:08');
/*!40000 ALTER TABLE `layanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_tindak_lanjut`
--

DROP TABLE IF EXISTS `log_tindak_lanjut`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `log_tindak_lanjut` (
  `id_log` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_kontrol` bigint unsigned NOT NULL,
  `id_staff` bigint unsigned NOT NULL,
  `hasil` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `waktu` datetime NOT NULL,
  `jenis_tindakan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `petugas` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data_tambahan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`),
  KEY `fk_log_kontrol` (`id_kontrol`),
  KEY `fk_log_staff` (`id_staff`),
  CONSTRAINT `fk_log_kontrol` FOREIGN KEY (`id_kontrol`) REFERENCES `kontrol_ulang` (`id_kontrol`) ON DELETE CASCADE,
  CONSTRAINT `fk_log_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_tindak_lanjut`
--

LOCK TABLES `log_tindak_lanjut` WRITE;
/*!40000 ALTER TABLE `log_tindak_lanjut` DISABLE KEYS */;
INSERT INTO `log_tindak_lanjut` VALUES (1,5,1,'tidak_diangkat','Halo Pak Dedi, Choco dijadwalkan kontrol...','2026-12-26 00:00:00','hubungi_whatsapp','Admin',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46');
/*!40000 ALTER TABLE `log_tindak_lanjut` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',2),(3,'0001_01_01_000002_create_jobs_table',2),(4,'2026_12_11_171201_create_pemeriksaan_table',1),(9,'2026_12_11_173138_add_indexes_to_pemeriksaan_and_kontrol_ulang_table',3),(10,'2026_12_15_114433_add_followup_columns_to_pemeriksaan_table',4),(11,'2026_12_15_121106_create_kontrol_ulang_table',4),(12,'2026_12_15_121124_create_pengingat_table',4),(13,'2026_12_15_121145_create_log_tindak_lanjut_table',4),(14,'2026_12_15_121157_create_permintaan_jadwal_ulang_table',4),(15,'2026_12_20_161256_tambah_kolom_nama_klinik_dan_no_hp_di_staff',5),(16,'2026_12_09_084522_create_personal_access_tokens_table',6),(17,'2026_12_27_102004_add_kontrol_ulang_columns_to_kontrol_ulang_table',6),(18,'2026_12_27_102836_add_pengingat_columns_to_pengingat_table',6),(19,'2026_12_27_103208_add_log_tindak_lanjut_columns_to_log_tindak_lanjut_table',6);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mutasi_stok`
--

DROP TABLE IF EXISTS `mutasi_stok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mutasi_stok` (
  `id_mutasi` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_barang` bigint unsigned NOT NULL,
  `tipe` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int NOT NULL,
  `saldo_akhir` int NOT NULL,
  `ref_tipe` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ref_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `waktu` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_mutasi`),
  KEY `fk_mutasi_barang` (`id_barang`),
  CONSTRAINT `fk_mutasi_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mutasi_stok`
--

LOCK TABLES `mutasi_stok` WRITE;
/*!40000 ALTER TABLE `mutasi_stok` DISABLE KEYS */;
/*!40000 ALTER TABLE `mutasi_stok` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `otp_verifikasi`
--

DROP TABLE IF EXISTS `otp_verifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `otp_verifikasi` (
  `id_otp` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_staff` bigint unsigned NOT NULL,
  `kode` varchar(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tujuan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kadaluarsa` datetime NOT NULL,
  `terpakai` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_otp`),
  KEY `fk_otp_staff` (`id_staff`),
  CONSTRAINT `fk_otp_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `otp_verifikasi`
--

LOCK TABLES `otp_verifikasi` WRITE;
/*!40000 ALTER TABLE `otp_verifikasi` DISABLE KEYS */;
/*!40000 ALTER TABLE `otp_verifikasi` ENABLE KEYS */;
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
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `id_pembayaran` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_tagihan` bigint unsigned NOT NULL,
  `id_staff` bigint unsigned DEFAULT NULL,
  `no_transaksi` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` decimal(10,2) NOT NULL,
  `waktu_bayar` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `pembayaran_no_transaksi_unique` (`no_transaksi`),
  KEY `fk_pembayaran_tagihan` (`id_tagihan`),
  KEY `fk_pembayaran_staff` (`id_staff`),
  CONSTRAINT `fk_pembayaran_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE SET NULL,
  CONSTRAINT `fk_pembayaran_tagihan` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pemeriksaan`
--

DROP TABLE IF EXISTS `pemeriksaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pemeriksaan` (
  `id_pemeriksaan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_antrean` bigint unsigned NOT NULL,
  `nomor_rekam_medis` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diagnosis` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `waktu_selesai` datetime DEFAULT NULL,
  `status` enum('berlangsung','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'berlangsung',
  `perlu_kontrol` tinyint(1) NOT NULL DEFAULT '0',
  `interval_kontrol_hari` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pemeriksaan`),
  UNIQUE KEY `pemeriksaan_nomor_rekam_medis_unique` (`nomor_rekam_medis`),
  KEY `idx_pemeriksaan_antrean_kontrol_waktu` (`id_antrean`,`perlu_kontrol`,`waktu_selesai`),
  CONSTRAINT `fk_pemeriksaan_antrian` FOREIGN KEY (`id_antrean`) REFERENCES `antrian` (`id_antrean`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemeriksaan`
--

LOCK TABLES `pemeriksaan` WRITE;
/*!40000 ALTER TABLE `pemeriksaan` DISABLE KEYS */;
INSERT INTO `pemeriksaan` VALUES (1,1,'RM-0001','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:45','2026-12-27 07:30:45',NULL),(2,2,'RM-0002','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:45','2026-12-27 07:30:45',NULL),(3,3,'RM-0003','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:45','2026-12-27 07:30:45',NULL),(4,4,'RM-0004','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:45','2026-12-27 07:30:45',NULL),(5,5,'RM-0005','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:45','2026-12-27 07:30:45',NULL),(6,6,'RM-0006','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:45','2026-12-27 07:30:45',NULL),(7,7,'RM-0007','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:45','2026-12-27 07:30:45',NULL),(8,8,'RM-0008','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:45','2026-12-27 07:30:45',NULL),(9,9,'RM-0009','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:45','2026-12-27 07:30:45',NULL),(10,10,'RM-0010','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:45','2026-12-27 07:30:45',NULL),(11,11,'RM-0011','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:45','2026-12-27 07:30:45',NULL),(12,12,'RM-0012','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:45','2026-12-27 07:30:45',NULL),(13,13,'RM-0013','Kondisi stabil','Perlu kontrol ulang','2026-11-27 10:00:00','selesai',1,14,'2026-12-27 07:30:46','2026-12-27 07:30:46',NULL);
/*!40000 ALTER TABLE `pemeriksaan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pemilik`
--

DROP TABLE IF EXISTS `pemilik`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pemilik` (
  `id_pemilik` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_pemilik` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pemilik`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemilik`
--

LOCK TABLES `pemilik` WRITE;
/*!40000 ALTER TABLE `pemilik` DISABLE KEYS */;
INSERT INTO `pemilik` VALUES (1,'Ibu Lia','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(2,'Pak Eko','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(3,'Ibu Yuni','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(4,'Ibu Rina','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(5,'Pak Dedi','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(6,'Ibu Wati','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(7,'Pak Budi','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(8,'Ibu Ani','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(9,'Pak Andi','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(10,'Ibu Ratna','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(11,'Pak Rudi','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(12,'Ibu Fitri','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(13,'Ibu Sari','085722050591',NULL,NULL,'2026-12-26 04:01:09','2026-12-26 04:01:09'),(14,'abdul','08123456789',NULL,'pwt','2026-12-27 08:15:06','2026-12-27 08:15:06');
/*!40000 ALTER TABLE `pemilik` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pendaftaran`
--

DROP TABLE IF EXISTS `pendaftaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pendaftaran` (
  `id_pendaftaran` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_hewan` bigint unsigned NOT NULL,
  `id_dokter` bigint unsigned NOT NULL,
  `id_layanan` bigint unsigned NOT NULL,
  `id_staff` bigint unsigned DEFAULT NULL,
  `kode_reservasi` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_kunjungan` date NOT NULL,
  `jam_kunjungan` time NOT NULL,
  `keluhan` text COLLATE utf8mb4_unicode_ci,
  `sumber` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alasan_tolak` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pendaftaran`),
  UNIQUE KEY `pendaftaran_kode_reservasi_unique` (`kode_reservasi`),
  KEY `fk_pendaftaran_hewan` (`id_hewan`),
  KEY `fk_pendaftaran_dokter` (`id_dokter`),
  KEY `fk_pendaftaran_layanan` (`id_layanan`),
  KEY `fk_pendaftaran_staff` (`id_staff`),
  CONSTRAINT `fk_pendaftaran_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE CASCADE,
  CONSTRAINT `fk_pendaftaran_hewan` FOREIGN KEY (`id_hewan`) REFERENCES `hewan` (`id_hewan`) ON DELETE CASCADE,
  CONSTRAINT `fk_pendaftaran_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`) ON DELETE CASCADE,
  CONSTRAINT `fk_pendaftaran_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pendaftaran`
--

LOCK TABLES `pendaftaran` WRITE;
/*!40000 ALTER TABLE `pendaftaran` DISABLE KEYS */;
INSERT INTO `pendaftaran` VALUES (1,1,1,1,1,'KU-001','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(2,2,1,1,1,'KU-002','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(3,3,1,1,1,'KU-003','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(4,4,1,1,1,'KU-004','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(5,5,1,1,1,'KU-005','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(6,6,1,1,1,'KU-006','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(7,7,1,1,1,'KU-007','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(8,8,1,1,1,'KU-008','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(9,9,1,1,1,'KU-009','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(10,10,1,1,1,'KU-010','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(11,11,1,1,1,'KU-011','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(12,12,1,1,1,'KU-012','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:45','2026-12-27 07:30:45'),(13,13,1,1,1,'KU-013','2026-11-27','09:00:00','Kontrol rutin','admin','selesai',NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(15,15,4,8,1,'RSV-20261228-CZPG','2026-12-28','00:00:08',NULL,'online','Selesai',NULL,'2026-12-27 21:32:24','2026-12-27 21:43:10');
/*!40000 ALTER TABLE `pendaftaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengingat`
--

DROP TABLE IF EXISTS `pengingat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengingat` (
  `id_pengingat` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_kontrol` bigint unsigned NOT NULL,
  `saluran` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jadwal_kirim` datetime NOT NULL,
  `status_kirim` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi_pesan` text COLLATE utf8mb4_unicode_ci,
  `waktu_terkirim` datetime DEFAULT NULL,
  `jumlah_retry` int NOT NULL DEFAULT '0',
  `pesan_error` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengingat`),
  KEY `fk_pengingat_kontrol` (`id_kontrol`),
  CONSTRAINT `fk_pengingat_kontrol` FOREIGN KEY (`id_kontrol`) REFERENCES `kontrol_ulang` (`id_kontrol`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengingat`
--

LOCK TABLES `pengingat` WRITE;
/*!40000 ALTER TABLE `pengingat` DISABLE KEYS */;
INSERT INTO `pengingat` VALUES (1,9,'whatsapp','2026-12-26 09:00:00','terkirim','Halo Pak Andi, Rio dijadwalkan kontrol besok.','2026-12-26 09:00:00',0,NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(2,10,'whatsapp','2026-12-28 09:00:00','terjadwal','Halo Ibu Ratna, Cleo dijadwalkan kontrol besok.',NULL,0,NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(3,11,'whatsapp','2026-12-29 09:00:00','terjadwal','Halo Pak Rudi, Daisy dijadwalkan kontrol besok.',NULL,0,NULL,'2026-12-27 07:30:46','2026-12-27 07:30:46'),(4,14,'h_minus_1','2026-12-27 09:00:00','dibatalkan',NULL,NULL,0,NULL,'2026-12-27 07:39:47','2026-12-27 07:40:16'),(5,14,'hari_h_pagi','2026-12-28 07:00:00','dibatalkan',NULL,NULL,0,NULL,'2026-12-27 07:39:47','2026-12-27 07:40:16');
/*!40000 ALTER TABLE `pengingat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengiriman_struk`
--

DROP TABLE IF EXISTS `pengiriman_struk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengiriman_struk` (
  `id_pengiriman` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pembayaran` bigint unsigned NOT NULL,
  `saluran` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_kirim` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `waktu_kirim` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengiriman`),
  KEY `fk_struk_pembayaran` (`id_pembayaran`),
  CONSTRAINT `fk_struk_pembayaran` FOREIGN KEY (`id_pembayaran`) REFERENCES `pembayaran` (`id_pembayaran`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengiriman_struk`
--

LOCK TABLES `pengiriman_struk` WRITE;
/*!40000 ALTER TABLE `pengiriman_struk` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengiriman_struk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permintaan_jadwal_ulang`
--

DROP TABLE IF EXISTS `permintaan_jadwal_ulang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permintaan_jadwal_ulang` (
  `id_permintaan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_kontrol` bigint unsigned NOT NULL,
  `tgl_diminta` date NOT NULL,
  `jam_diminta` time NOT NULL,
  `alasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_permintaan`),
  KEY `fk_permintaan_kontrol` (`id_kontrol`),
  CONSTRAINT `fk_permintaan_kontrol` FOREIGN KEY (`id_kontrol`) REFERENCES `kontrol_ulang` (`id_kontrol`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permintaan_jadwal_ulang`
--

LOCK TABLES `permintaan_jadwal_ulang` WRITE;
/*!40000 ALTER TABLE `permintaan_jadwal_ulang` DISABLE KEYS */;
/*!40000 ALTER TABLE `permintaan_jadwal_ulang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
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
INSERT INTO `sessions` VALUES ('ETBJ5bowN1Gm55rx6USucLwrVDF79xKfNTVOSBnr',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiSTlvUU9KTmFjWTZsOWxIOUVRSGZ6b0txR2tZUWRzQ0dmeHhycElFdiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM1OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAva29udHJvbC11bGFuZyI7czo1OiJyb3V0ZSI7czoxMzoia29udHJvbC5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjhhMjIzMjFhMTg1MmU5ZjM5N2ZmN2U4MzljYWY2NmVhZjJhMmYxMjc3OTA3MmU1OGYzYjZhYjU4MThmZDAwZDQiO30=',1798437959),('hHkvqNEAOoKcAAFZ3GZjA3g8nu3YG3BzKqNWd8SJ',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRGxyQjRBUmFJTU9KOGpRd0FJdEQxYjBua2d2ekZJdlI2ZVpleDlUOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wZW5kYWZ0YXJhbiI7czo1OiJyb3V0ZSI7czoxNzoicGVuZGFmdGFyYW4uaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI4YTIyMzIxYTE4NTJlOWYzOTdmZjdlODM5Y2FmNjZlYWYyYTJmMTI3NzkwNzJlNThmM2I2YWI1ODE4ZmQwMGQ0Ijt9',1798457449),('RA5LSqc89qajJR1Xb4gTQswgC7WiQooQhNrTksYi',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoibENDZDdZMHRNYWR4Y0Zsc0tVaUFMZEUyVVRkRG5nOHc4dE9kTXZHSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1798457397);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff`
--

DROP TABLE IF EXISTS `staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff` (
  `id_staff` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_staff` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_klinik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_terverifikasi` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_staff`),
  UNIQUE KEY `staff_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff`
--

LOCK TABLES `staff` WRITE;
/*!40000 ALTER TABLE `staff` DISABLE KEYS */;
INSERT INTO `staff` VALUES (1,'Admin Cherry',NULL,'admin@cherrypetclinic.com',NULL,'$2y$12$FYCR58E.gfqgjQM9gE3SweMw.RDY/1ew75qpZN7d18QZXySMmzszq','admin',1,'2026-12-10 02:13:34','2026-12-10 02:13:34');
/*!40000 ALTER TABLE `staff` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tagihan`
--

DROP TABLE IF EXISTS `tagihan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tagihan` (
  `id_tagihan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pemeriksaan` bigint unsigned NOT NULL,
  `id_staff` bigint unsigned DEFAULT NULL,
  `kode_pembayaran` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_tagihan` decimal(10,2) NOT NULL,
  `status_tagihan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_dibuat` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tagihan`),
  UNIQUE KEY `tagihan_kode_pembayaran_unique` (`kode_pembayaran`),
  KEY `fk_tagihan_pemeriksaan` (`id_pemeriksaan`),
  KEY `fk_tagihan_staff` (`id_staff`),
  CONSTRAINT `fk_tagihan_pemeriksaan` FOREIGN KEY (`id_pemeriksaan`) REFERENCES `pemeriksaan` (`id_pemeriksaan`) ON DELETE CASCADE,
  CONSTRAINT `fk_tagihan_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tagihan`
--

LOCK TABLES `tagihan` WRITE;
/*!40000 ALTER TABLE `tagihan` DISABLE KEYS */;
/*!40000 ALTER TABLE `tagihan` ENABLE KEYS */;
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
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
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

-- Dump completed on 2026-12-28 20:21:51
