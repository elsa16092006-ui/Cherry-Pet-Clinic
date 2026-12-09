CREATE DATABASE IF NOT EXISTS `cherry_pet_clinic` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `cherry_pet_clinic`;

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Tabel STAFF
DROP TABLE IF EXISTS `staff`;
CREATE TABLE `staff` (
  `id_staff` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_staff` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL,
  `email_terverifikasi` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_staff`),
  UNIQUE KEY `staff_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel OTP_VERIFIKASI
DROP TABLE IF EXISTS `otp_verifikasi`;
CREATE TABLE `otp_verifikasi` (
  `id_otp` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_staff` BIGINT UNSIGNED NOT NULL,
  `kode` VARCHAR(6) NOT NULL,
  `tujuan` VARCHAR(30) NOT NULL,
  `kadaluarsa` DATETIME NOT NULL,
  `terpakai` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_otp`),
  CONSTRAINT `fk_otp_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel DOKTER
DROP TABLE IF EXISTS `dokter`;
CREATE TABLE `dokter` (
  `id_dokter` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_dokter` VARCHAR(100) NOT NULL,
  `spesialisasi` VARCHAR(100) NOT NULL,
  `foto` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_dokter`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel JADWAL_PRAKTIK
DROP TABLE IF EXISTS `jadwal_praktik`;
CREATE TABLE `jadwal_praktik` (
  `id_jadwal` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_dokter` BIGINT UNSIGNED NOT NULL,
  `hari` VARCHAR(20) NOT NULL,
  `jam_mulai` TIME NOT NULL,
  `jam_selesai` TIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_jadwal`),
  CONSTRAINT `fk_jadwal_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel LAYANAN
DROP TABLE IF EXISTS `layanan`;
CREATE TABLE `layanan` (
  `id_layanan` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_layanan` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT NULL DEFAULT NULL,
  `harga` DECIMAL(10, 2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_layanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel PEMILIK
DROP TABLE IF EXISTS `pemilik`;
CREATE TABLE `pemilik` (
  `id_pemilik` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_pemilik` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(15) NOT NULL,
  `email` VARCHAR(100) NULL DEFAULT NULL,
  `alamat` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pemilik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabel HEWAN
DROP TABLE IF EXISTS `hewan`;
CREATE TABLE `hewan` (
  `id_hewan` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pemilik` BIGINT UNSIGNED NOT NULL,
  `no_rekam_medis` VARCHAR(20) NOT NULL,
  `nama_hewan` VARCHAR(100) NOT NULL,
  `jenis` VARCHAR(30) NOT NULL,
  `ras` VARCHAR(50) NULL DEFAULT NULL,
  `jenis_kelamin` VARCHAR(10) NOT NULL,
  `tgl_lahir` DATE NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_hewan`),
  UNIQUE KEY `hewan_no_rekam_medis_unique` (`no_rekam_medis`),
  CONSTRAINT `fk_hewan_pemilik` FOREIGN KEY (`id_pemilik`) REFERENCES `pemilik` (`id_pemilik`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Tabel PENDAFTARAN
DROP TABLE IF EXISTS `pendaftaran`;
CREATE TABLE `pendaftaran` (
  `id_pendaftaran` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_hewan` BIGINT UNSIGNED NOT NULL,
  `id_dokter` BIGINT UNSIGNED NOT NULL,
  `id_layanan` BIGINT UNSIGNED NOT NULL,
  `id_staff` BIGINT UNSIGNED NULL DEFAULT NULL,
  `kode_reservasi` VARCHAR(20) NOT NULL,
  `tgl_kunjungan` DATE NOT NULL,
  `jam_kunjungan` TIME NOT NULL,
  `keluhan` TEXT NULL DEFAULT NULL,
  `sumber` VARCHAR(20) NOT NULL,
  `status` VARCHAR(30) NOT NULL,
  `alasan_tolak` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pendaftaran`),
  UNIQUE KEY `pendaftaran_kode_reservasi_unique` (`kode_reservasi`),
  CONSTRAINT `fk_pendaftaran_hewan` FOREIGN KEY (`id_hewan`) REFERENCES `hewan` (`id_hewan`) ON DELETE CASCADE,
  CONSTRAINT `fk_pendaftaran_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE CASCADE,
  CONSTRAINT `fk_pendaftaran_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`) ON DELETE CASCADE,
  CONSTRAINT `fk_pendaftaran_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Tabel ANTRIAN
DROP TABLE IF EXISTS `antrian`;
CREATE TABLE `antrian` (
  `id_antrean` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pendaftaran` BIGINT UNSIGNED NOT NULL,
  `nomor_antrean` VARCHAR(10) NOT NULL,
  `status_antrean` VARCHAR(30) NOT NULL,
  `estimasi_layanan` TIME NULL DEFAULT NULL,
  `kode_qr` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_antrean`),
  CONSTRAINT `fk_antrian_pendaftaran` FOREIGN KEY (`id_pendaftaran`) REFERENCES `pendaftaran` (`id_pendaftaran`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Tabel PEMERIKSAAN
DROP TABLE IF EXISTS `pemeriksaan`;
CREATE TABLE `pemeriksaan` (
  `id_pemeriksaan` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_antrean` BIGINT UNSIGNED NOT NULL,
  `diagnosis` TEXT NOT NULL,
  `catatan` TEXT NULL DEFAULT NULL,
  `waktu_selesai` DATETIME NULL DEFAULT NULL,
  `perlu_kontrol` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pemeriksaan`),
  CONSTRAINT `fk_pemeriksaan_antrian` FOREIGN KEY (`id_antrean`) REFERENCES `antrian` (`id_antrean`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Tabel KONTROL_ULANG
DROP TABLE IF EXISTS `kontrol_ulang`;
CREATE TABLE `kontrol_ulang` (
  `id_kontrol` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pemeriksaan` BIGINT UNSIGNED NOT NULL,
  `id_dokter` BIGINT UNSIGNED NOT NULL,
  `id_staff` BIGINT UNSIGNED NULL DEFAULT NULL,
  `tgl_kontrol` DATE NOT NULL,
  `jam_kontrol` TIME NOT NULL,
  `alasan` TEXT NULL DEFAULT NULL,
  `status_kontrol` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kontrol`),
  CONSTRAINT `fk_kontrol_pemeriksaan` FOREIGN KEY (`id_pemeriksaan`) REFERENCES `pemeriksaan` (`id_pemeriksaan`) ON DELETE CASCADE,
  CONSTRAINT `fk_kontrol_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE CASCADE,
  CONSTRAINT `fk_kontrol_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Tabel PERMINTAAN_JADWAL_ULANG
DROP TABLE IF EXISTS `permintaan_jadwal_ulang`;
CREATE TABLE `permintaan_jadwal_ulang` (
  `id_permintaan` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_kontrol` BIGINT UNSIGNED NOT NULL,
  `tgl_diminta` DATE NOT NULL,
  `jam_diminta` TIME NOT NULL,
  `alasan` TEXT NOT NULL,
  `catatan` TEXT NULL DEFAULT NULL,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_permintaan`),
  CONSTRAINT `fk_permintaan_kontrol` FOREIGN KEY (`id_kontrol`) REFERENCES `kontrol_ulang` (`id_kontrol`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Tabel PENGINGAT
DROP TABLE IF EXISTS `pengingat`;
CREATE TABLE `pengingat` (
  `id_pengingat` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_kontrol` BIGINT UNSIGNED NOT NULL,
  `saluran` VARCHAR(20) NOT NULL,
  `jadwal_kirim` DATETIME NOT NULL,
  `status_kirim` VARCHAR(20) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengingat`),
  CONSTRAINT `fk_pengingat_kontrol` FOREIGN KEY (`id_kontrol`) REFERENCES `kontrol_ulang` (`id_kontrol`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Tabel LOG_TINDAK_LANJUT
DROP TABLE IF EXISTS `log_tindak_lanjut`;
CREATE TABLE `log_tindak_lanjut` (
  `id_log` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_kontrol` BIGINT UNSIGNED NOT NULL,
  `id_staff` BIGINT UNSIGNED NOT NULL,
  `hasil` VARCHAR(50) NOT NULL,
  `catatan` TEXT NULL DEFAULT NULL,
  `waktu` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`),
  CONSTRAINT `fk_log_kontrol` FOREIGN KEY (`id_kontrol`) REFERENCES `kontrol_ulang` (`id_kontrol`) ON DELETE CASCADE,
  CONSTRAINT `fk_log_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Tabel BARANG
DROP TABLE IF EXISTS `barang`;
CREATE TABLE `barang` (
  `id_barang` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_barang` VARCHAR(100) NOT NULL,
  `kategori` VARCHAR(30) NOT NULL,
  `satuan` VARCHAR(20) NOT NULL,
  `stok_saat_ini` INT NOT NULL DEFAULT 0,
  `stok_minimum` INT NOT NULL DEFAULT 0,
  `harga_jual` DECIMAL(10, 2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_barang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. Tabel MUTASI_STOK
DROP TABLE IF EXISTS `mutasi_stok`;
CREATE TABLE `mutasi_stok` (
  `id_mutasi` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barang` BIGINT UNSIGNED NOT NULL,
  `tipe` VARCHAR(20) NOT NULL,
  `jumlah` INT NOT NULL,
  `saldo_akhir` INT NOT NULL,
  `ref_tipe` VARCHAR(30) NULL DEFAULT NULL,
  `ref_id` VARCHAR(30) NULL DEFAULT NULL,
  `waktu` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_mutasi`),
  CONSTRAINT `fk_mutasi_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. Tabel TAGIHAN
DROP TABLE IF EXISTS `tagihan`;
CREATE TABLE `tagihan` (
  `id_tagihan` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pemeriksaan` BIGINT UNSIGNED NOT NULL,
  `id_staff` BIGINT UNSIGNED NULL DEFAULT NULL,
  `kode_pembayaran` VARCHAR(30) NOT NULL,
  `total_tagihan` DECIMAL(10, 2) NOT NULL,
  `status_tagihan` VARCHAR(30) NOT NULL,
  `tgl_dibuat` DATE NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tagihan`),
  UNIQUE KEY `tagihan_kode_pembayaran_unique` (`kode_pembayaran`),
  CONSTRAINT `fk_tagihan_pemeriksaan` FOREIGN KEY (`id_pemeriksaan`) REFERENCES `pemeriksaan` (`id_pemeriksaan`) ON DELETE CASCADE,
  CONSTRAINT `fk_tagihan_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. Tabel DETAIL_TINDAKAN
DROP TABLE IF EXISTS `detail_tindakan`;
CREATE TABLE `detail_tindakan` (
  `id_detail` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_tagihan` BIGINT UNSIGNED NOT NULL,
  `id_layanan` BIGINT UNSIGNED NOT NULL,
  `jumlah` INT NOT NULL,
  `harga` DECIMAL(10, 2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_detail`),
  CONSTRAINT `fk_detail_tindakan_tagihan` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_tindakan_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 19. Tabel DETAIL_OBAT
DROP TABLE IF EXISTS `detail_obat`;
CREATE TABLE `detail_obat` (
  `id_detail` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_tagihan` BIGINT UNSIGNED NOT NULL,
  `id_barang` BIGINT UNSIGNED NOT NULL,
  `jumlah` INT NOT NULL,
  `harga_satuan` DECIMAL(10, 2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_detail`),
  CONSTRAINT `fk_detail_obat_tagihan` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_obat_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 20. Tabel PEMBAYARAN
DROP TABLE IF EXISTS `pembayaran`;
CREATE TABLE `pembayaran` (
  `id_pembayaran` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_tagihan` BIGINT UNSIGNED NOT NULL,
  `id_staff` BIGINT UNSIGNED NULL DEFAULT NULL,
  `no_transaksi` VARCHAR(30) NOT NULL,
  `metode` VARCHAR(30) NOT NULL,
  `nominal` DECIMAL(10, 2) NOT NULL,
  `waktu_bayar` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `pembayaran_no_transaksi_unique` (`no_transaksi`),
  CONSTRAINT `fk_pembayaran_tagihan` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`) ON DELETE CASCADE,
  CONSTRAINT `fk_pembayaran_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 21. Tabel PENGIRIMAN_STRUK
DROP TABLE IF EXISTS `pengiriman_struk`;
CREATE TABLE `pengiriman_struk` (
  `id_pengiriman` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pembayaran` BIGINT UNSIGNED NOT NULL,
  `saluran` VARCHAR(20) NOT NULL,
  `status_kirim` VARCHAR(30) NOT NULL,
  `waktu_kirim` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengiriman`),
  CONSTRAINT `fk_struk_pembayaran` FOREIGN KEY (`id_pembayaran`) REFERENCES `pembayaran` (`id_pembayaran`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 22. Tabel SESSIONS (Pendukung Session Driver Database Bawaan Laravel)
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL DEFAULT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;