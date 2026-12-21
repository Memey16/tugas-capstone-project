-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for eladilmil
CREATE DATABASE IF NOT EXISTS `eladilmil` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `eladilmil`;

-- Dumping structure for table eladilmil.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eladilmil.cache: ~8 rows (approximately)
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
	('laravel-cache-akram@gmail.com|127.0.0.1', 'i:2;', 1795765433),
	('laravel-cache-akram@gmail.com|127.0.0.1:timer', 'i:1795765433;', 1795765433),
	('laravel-cache-meiilindaa16@gmail.com|127.0.0.1', 'i:4;', 1797570397),
	('laravel-cache-meiilindaa16@gmail.com|127.0.0.1:timer', 'i:1797570397;', 1797570397),
	('laravel-cache-meilindra34@gmail.com|127.0.0.1', 'i:1;', 1797570436),
	('laravel-cache-meilindra34@gmail.com|127.0.0.1:timer', 'i:1797570436;', 1797570436),
	('laravel-cache-risawahyuni735@gmail.com|127.0.0.1', 'i:1;', 1795768510),
	('laravel-cache-risawahyuni735@gmail.com|127.0.0.1:timer', 'i:1795768510;', 1795768510);

-- Dumping structure for table eladilmil.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eladilmil.cache_locks: ~0 rows (approximately)

-- Dumping structure for table eladilmil.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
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

-- Dumping data for table eladilmil.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table eladilmil.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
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

-- Dumping data for table eladilmil.jobs: ~0 rows (approximately)

-- Dumping structure for table eladilmil.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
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

-- Dumping data for table eladilmil.job_batches: ~0 rows (approximately)

-- Dumping structure for table eladilmil.layanan
CREATE TABLE IF NOT EXISTS `layanan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_layanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `persyaratan` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eladilmil.layanan: ~4 rows (approximately)
INSERT INTO `layanan` (`id`, `nama_layanan`, `deskripsi`, `is_active`, `created_at`, `updated_at`, `persyaratan`) VALUES
	(2, 'Magang / Praktik Kerja', 'Pengajuan permohonan kegiatan magang, prakerin, atau kerja praktik bagi siswa sekolah menengah dan mahasiswa.', 1, '2026-11-01 12:49:45', '2026-11-01 12:49:45', '1. Surat Pengantar Instansi/Kampus\n2. Fotokopi KTP/KTM\n3. Pas Foto Terbaru'),
	(3, 'Penelitian / Riset Akademik', 'Pengajuan izin riset atau pengambilan data instansi untuk keperluan penyusunan tugas akhir, skripsi, tesis, maupun jurnal.', 1, '2026-11-01 12:49:45', '2026-11-01 12:49:45', '1. Surat Permohonan Izin Riset\n2. Proposal Penelitian\n3. Surat Pengantar dari Kampus'),
	(4, 'Studi Banding / Kunjungan', 'Pengajuan permohonan kunjungan instansi resmi, instansi pendidikan, atau studi banding ke Pengadilan Militer.', 1, '2026-11-01 12:49:45', '2026-11-01 12:49:45', '1. Proposal Kunjungan\n2. Surat Pengantar Resmi\n3. Daftar Nama Peserta Kunjungan'),
	(6, 'surat keterangn tidak pernah di pidana', 'untuk TNI', 1, '2026-11-01 12:51:35', '2026-11-01 12:51:35', '1. ktp\r\n2. SK\r\n3. Surat Pengantar');

-- Dumping structure for table eladilmil.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eladilmil.migrations: ~10 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_10_30_014854_create_layanans_table', 1),
	(5, '2026_10_30_014902_create_pengajuans_table', 1),
	(6, '2026_10_30_014915_create_dokumen_pengajuans_table', 1),
	(8, '2026_10_31_112442_create_notifications_table', 2),
	(9, '2026_11_01_124758_add_is_active_to_users_table', 3),
	(13, '2026_11_14_085731_add_tni_and_panitera_support', 4),
	(16, '2026_12_10_000001_create_pengaturan_surats_table', 5);

-- Dumping structure for table eladilmil.notifications
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `pengajuan_id` bigint unsigned DEFAULT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_tipe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eladilmil.notifications: ~18 rows (approximately)
INSERT INTO `notifications` (`id`, `user_id`, `pengajuan_id`, `judul`, `pesan`, `status_tipe`, `read_at`, `created_at`, `updated_at`) VALUES
	(1, 4, 2, 'Permintaan Perbaikan Berkas', 'Petugas meminta perbaikan berkas dengan catatan: "kirim surat pengantar atau permohonan resmi dari instans". Silakan periksa detail dan unggah ulang.', 'perbaikan', '2026-10-31 04:54:50', '2026-10-31 04:54:31', '2026-10-31 04:54:50'),
	(2, 4, 2, 'Pengajuan Sedang Diproses', 'Permohonan layanan magang Anda telah diverifikasi valid dan kini sedang dalam proses internal.', 'diproses', '2026-10-31 05:05:00', '2026-10-31 05:04:32', '2026-10-31 05:05:00'),
	(3, 4, 2, 'Pengajuan Selesai & Disetujui', 'Permohonan Anda telah disetujui! Surat balasan resmi sudah diterbitkan, silahkan unduh melalui detail pengajuan.', 'selesai', '2026-10-31 12:08:52', '2026-10-31 12:08:40', '2026-10-31 12:08:52'),
	(4, 5, 8, 'Permohonan SKTPD Terkirim', 'Permohonan SKTPD (SKTPD-20261114-XLEG) berhasil diajukan dan sedang menunggu verifikasi berkas oleh Bagian Kepaniteraan.', 'info', '2026-11-14 03:40:44', '2026-11-14 03:40:21', '2026-11-14 03:40:44'),
	(5, 5, 8, 'Berkas SKTPD Valid & Sedang Diproses', 'Berkas permohonan SKTPD Anda dinyatakan lengkap oleh Bagian Kepaniteraan dan sedang dalam tahap pemeriksaan register perkara serta penandatanganan.', 'diproses', '2026-11-14 03:50:35', '2026-11-14 03:47:09', '2026-11-14 03:50:35'),
	(6, 5, 8, 'SKTPD Resmi Telah Terbit', 'Surat Keterangan Tidak Pernah Dipidana (SKTPD) Anda telah diterbitkan oleh Kepaniteraan Pengadilan Militer I-05 Palembang. Silakan unduh pada halaman detail pengajuan.', 'selesai', '2026-11-14 03:50:35', '2026-11-14 03:48:29', '2026-11-14 03:50:35'),
	(7, 5, 9, 'Permohonan SKTPD Terkirim', 'Permohonan SKTPD (SKTPD-20261114-AG1J) berhasil diajukan dan sedang menunggu verifikasi berkas oleh Bagian Kepaniteraan.', 'info', NULL, '2026-11-14 07:23:34', '2026-11-14 07:23:34'),
	(8, 7, 10, 'Permohonan SKTPD Terkirim', 'Permohonan SKTPD (SKTPD-20261127-X0LN) berhasil diajukan dan sedang menunggu verifikasi berkas oleh Bagian Kepaniteraan.', 'info', '2026-11-27 08:10:44', '2026-11-27 07:53:02', '2026-11-27 08:10:44'),
	(9, 7, 11, 'Permohonan SKTPD Terkirim', 'Permohonan SKTPD (SKTPD-20261127-QP1A) berhasil diajukan dan sedang menunggu verifikasi berkas oleh Bagian Kepaniteraan.', 'info', '2026-11-27 08:10:44', '2026-11-27 07:53:03', '2026-11-27 08:10:44'),
	(10, 7, 11, 'Berkas SKTPD Valid & Sedang Diproses', 'Berkas permohonan SKTPD Anda dinyatakan lengkap oleh Bagian Kepaniteraan dan sedang dalam tahap pemeriksaan register perkara serta penandatanganan.', 'diproses', '2026-11-27 08:10:44', '2026-11-27 07:57:52', '2026-11-27 08:10:44'),
	(11, 7, 11, 'SKTPD Resmi Telah Terbit', 'Surat Keterangan Tidak Pernah Dipidana (SKTPD) Anda telah diterbitkan oleh Kepaniteraan Pengadilan Militer I-05 Palembang. Silakan unduh pada halaman detail pengajuan.', 'selesai', '2026-11-27 08:10:44', '2026-11-27 08:09:01', '2026-11-27 08:10:44'),
	(12, 7, 10, 'Berkas SKTPD Valid & Sedang Diproses', 'Berkas permohonan SKTPD Anda dinyatakan lengkap oleh Bagian Kepaniteraan dan sedang dalam tahap pemeriksaan register perkara serta penandatanganan.', 'diproses', '2026-12-18 05:08:14', '2026-12-04 08:23:31', '2026-12-18 05:08:14'),
	(13, 5, 9, 'Berkas SKTPD Valid & Sedang Diproses', 'Berkas permohonan SKTPD Anda dinyatakan lengkap oleh Bagian Kepaniteraan dan sedang dalam tahap pemeriksaan register perkara serta penandatanganan.', 'diproses', NULL, '2026-12-04 08:51:16', '2026-12-04 08:51:16'),
	(14, 3, 7, 'Penyesuaian Jadwal Pelaksanaan', 'Jadwal kegiatan Anda telah disesuaikan oleh instansi menjadi tanggal 2027-02-16.', 'info', NULL, '2026-12-17 08:16:45', '2026-12-17 08:16:45'),
	(15, 3, 7, 'Pengajuan Selesai & Disetujui', 'Permohonan Anda telah disetujui! Surat balasan resmi sudah diterbitkan, silahkan unduh melalui detail pengajuan.', 'selesai', NULL, '2026-12-17 08:17:52', '2026-12-17 08:17:52'),
	(16, 8, 12, 'Permohonan SKTPD Terkirim', 'Permohonan SKTPD (SKTPD-20261217-QJRI) berhasil diajukan dan sedang menunggu verifikasi berkas oleh Bagian Kepaniteraan.', 'info', '2026-12-17 08:22:11', '2026-12-17 08:22:01', '2026-12-17 08:22:11'),
	(17, 8, 12, 'Berkas SKTPD Valid & Sedang Diproses', 'Berkas permohonan SKTPD Anda dinyatakan lengkap oleh Bagian Kepaniteraan dan sedang dalam tahap pemeriksaan register perkara serta penandatanganan.', 'diproses', '2026-12-17 08:23:31', '2026-12-17 08:23:08', '2026-12-17 08:23:31'),
	(18, 8, 12, 'Permohonan SKTPD Ditolak', 'Permohonan SKTPD Anda tidak dapat diproses dengan keterangan: "Pernah telibat Kasus Pidana".', 'ditolak', '2026-12-17 08:25:14', '2026-12-17 08:24:51', '2026-12-17 08:25:14');

-- Dumping structure for table eladilmil.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eladilmil.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table eladilmil.pengajuan
CREATE TABLE IF NOT EXISTS `pengajuan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_pengajuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `jenis_layanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nrp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pangkat_korps` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kesatuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keperluan` text COLLATE utf8mb4_unicode_ci,
  `asal_instansi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `program_studi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_peserta` int NOT NULL DEFAULT '1',
  `jenjang_penelitian` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `file_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_surat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_kta` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `surat_balasan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengajuan_kode_pengajuan_unique` (`kode_pengajuan`),
  KEY `pengajuan_user_id_foreign` (`user_id`),
  CONSTRAINT `pengajuan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eladilmil.pengajuan: ~9 rows (approximately)
INSERT INTO `pengajuan` (`id`, `kode_pengajuan`, `user_id`, `jenis_layanan`, `nama`, `nomor_telepon`, `nrp`, `pangkat_korps`, `jabatan`, `kesatuan`, `keperluan`, `asal_instansi`, `program_studi`, `jumlah_peserta`, `jenjang_penelitian`, `tanggal_mulai`, `tanggal_selesai`, `file_ktp`, `file_foto`, `file_surat`, `file_kta`, `catatan`, `surat_balasan`, `status`, `created_at`, `updated_at`) VALUES
	(2, 'MAG-20261031-2241', 4, 'magang', 'Risa Wahyuni', '082127749968', NULL, NULL, NULL, NULL, NULL, 'UIN Raden Fatah', 'Sistem Informasi', 4, NULL, '2026-08-07', '2026-10-22', 'pengajuan/ktp/yzaZXvppmbT14lEJFYgZLaQtbD9iIDTcZYtA49Z4.jpg', 'pengajuan/foto/6LT5e45L1o69307TNwxdkODLMbLqegzFsiH3AIAW.jpg', 'pengajuan/surat/rfXmmR5ANKvZmhuthG3eqtEVIPd05wrDp9yem1bv.pdf', NULL, NULL, 'pengajuan/surat_balasan/6ZxZzm57jDp5Pd2LVjcJ8u6vsnTqmrSAq1v4oSPa.pdf', 'selesai', '2026-10-30 19:23:44', '2026-10-31 12:08:40'),
	(4, 'STU-20261031-7301', 3, 'studi-banding', 'Meylinda', '082127749968', NULL, NULL, NULL, NULL, NULL, 'UIN Raden Fatah', 'Ilu Hukum', 20, NULL, '2026-11-16', '2026-11-16', 'pengajuan/ktp/w1n2RHukj3ydLhzigz4zd8CPqtfn22Y49e6c8X3O.jpg', 'pengajuan/foto/1KncshOtNAttYqmOyY4Pb3Ex95koH7kzbhWxbtZG.jpg', 'pengajuan/surat/X67AHAKvHBAK5TSmZPPXo3mZ2GJNGrodhc8McY94.pdf', NULL, 'Permohonan disetujui. Surat balasan resmi telah diterbitkan.', 'surat_balasan/rAQ8q6sPBS1JG5FVnJuz6ZsQUkRC6Cf3YIpFVihh.pdf', 'selesai', '2026-10-30 19:28:15', '2026-10-31 00:35:51'),
	(5, 'IZI-20261031-6086', 3, 'izin-sidang', 'Meylinda', '082127749968', NULL, NULL, NULL, NULL, NULL, 'UIN Raden Fatah', 'Ilmu Hukum', 25, NULL, '2026-11-20', NULL, 'pengajuan/ktp/HDKIuYi5aQDhFKHeruCsUPm7d3bdPBG3Y2QyJDh1.jpg', 'pengajuan/foto/DEytP3dyq3L4deBrrbbCYJYtzGXqvPaF0ABjn5yt.jpg', 'pengajuan/surat/IGkhtx83Var5pxC1i25RkDYLxeRPeOHx25vjlxkl.pdf', NULL, 'Permohonan disetujui. Surat balasan resmi telah diterbitkan.', 'surat_balasan/AWMCHDTQA6lXRZ7tLvI6wXUhsG7g7KDUwF8eI4yl.pdf', 'selesai', '2026-10-30 19:29:43', '2026-10-31 00:47:19'),
	(7, 'MAG-20261031-2516', 3, 'magang', 'Meylinda', '085932818918', NULL, NULL, NULL, NULL, NULL, 'UIN Raden Fatah', 'Prodi Sistem Informasi', 4, NULL, '2027-02-16', '2027-03-16', 'pengajuan/ktp/935mHQm8QRtSkYfFuFt1XQ9a5HbgWHUyrqY6kt9q.jpg', 'pengajuan/foto/NdMrGjw0QuMkFE8YWJ9UVdl4eG6Pp93hdNCQocqS.jpg', 'pengajuan/surat/puMiMPMGfcT4OMNWvXYWE6QchvLQSzCLBhgpCdYF.pdf', NULL, 'di tanggal tersebut sudah penuh tidak dapat mengajukan permohonan magang di tanggal tersebut', 'pengajuan/surat_balasan/8SBV8CvWIbp0UNCz8rrJD5YxbE9W2m0cr4ZxzkDw.pdf', 'selesai', '2026-10-31 01:11:54', '2026-12-17 08:17:52'),
	(8, 'SKTPD-20261114-XLEG', 5, 'sktpd', 'Prabuwo', '085367896543', NULL, NULL, NULL, NULL, NULL, 'Kumdam II/Sriwijaya', NULL, 1, NULL, NULL, NULL, 'pengajuan/sktpd/ktp/VskQSxyDRyHzinSIDWL6njm03rJTN4WvczYMKr0r.jpg', 'pengajuan/sktpd/foto/0ijJGids4PMsZOet6zaCGtJSByisosqB4pW0L3O7.jpg', 'pengajuan/sktpd/surat/kKsjtmvLtu46UpB0PrYCTKnmdesQXEwkGdNHk3Ga.pdf', NULL, NULL, 'pengajuan/sktpd/terbit/tGwBXoVBY9qgwaSkB0ZKm4iU9ySSUgxzoKSb4ttt.pdf', 'selesai', '2026-11-14 03:40:21', '2026-11-14 03:48:29'),
	(9, 'SKTPD-20261114-AG1J', 5, 'sktpd', 'Someone', '085367896543', '09876543211234', 'Serka Inf', 'Kaurtu', 'Kumdam II/Sriwijaya', 'Persyaratan Usul Kenaikan Pangkat', 'Kumdam II/Sriwijaya', NULL, 1, NULL, NULL, NULL, NULL, 'pengajuan/sktpd/foto/fu8Bq3ETR6qPqRZ9JMFKrcGafUM80HuP0qlNrtgt.jpg', 'pengajuan/sktpd/surat/yU4GyVhI4WjfvAXLF05Rfo1IhVoLVnFmwAKTrF6a.pdf', 'pengajuan/sktpd/kta/Vb2AmsKeMWhxeVnKZ6ydqLB0fStR2ntpbY5vNUeD.jpg', NULL, NULL, 'diproses', '2026-11-14 07:23:34', '2026-12-04 08:51:16'),
	(10, 'SKTPD-20261127-X0LN', 7, 'sktpd', 'Meylinda', '085932818918', '12345678900999887', 'Serka Inf', 'Kaurtu', 'Kumdam II/Sriwijaya', 'KKJHGFGJH', 'Kumdam II/Sriwijaya', NULL, 1, NULL, NULL, NULL, NULL, 'pengajuan/sktpd/foto/CzdCZHu5MT1PNO5vBqv02J7Og6AytTxnlPZgWi53.jpg', 'pengajuan/sktpd/surat/SP3Q5qQJ8RE6p0xRwYwgyipRbbhVwCJWDSwpWV5r.pdf', 'pengajuan/sktpd/kta/PYfORoUBQFtJxvpx375EPUBzLg9yHk0sw6dsgJ3o.jpg', NULL, NULL, 'diproses', '2026-11-27 07:53:02', '2026-12-04 08:23:31'),
	(11, 'SKTPD-20261127-QP1A', 7, 'sktpd', 'Meylinda', '085932818918', '12345678900999887', 'Serka Inf', 'Kaurtu', 'Kumdam II/Sriwijaya', 'KKJHGFGJH', 'Kumdam II/Sriwijaya', NULL, 1, NULL, NULL, NULL, NULL, 'pengajuan/sktpd/foto/aXwcEGrdgJgoCyg5RAmA73qzXNY7MWLfT2TdCnvP.jpg', 'pengajuan/sktpd/surat/zefYi8QoyENUmnBSUwwcXokw1vhpKLeH2FPc0L3L.pdf', 'pengajuan/sktpd/kta/IfRc1W2YJidZw96d31WfF2FQFqUQOxpqg1kJA4pI.jpg', NULL, 'pengajuan/sktpd/terbit/DBt2wJ8oHE8CgSvuu4cImHNgJcijmMW4Cg6Sookr.pdf', 'selesai', '2026-11-27 07:53:03', '2026-11-27 08:09:00'),
	(12, 'SKTPD-20261217-QJRI', 8, 'sktpd', 'Someone', '08123456789', '1234567', 'Letnan Kolonel Kum', 'Kurtu', 'Kumdam II/Sriwijaya', 'Untuk mencalonkan diri menjadi kepala desa', 'Kumdam II/Sriwijaya', NULL, 1, NULL, NULL, NULL, NULL, 'pengajuan/sktpd/foto/Sec6rLLz2bS96ePiIMjmqu7UYgReZ6O5n5CsGytD.jpg', 'pengajuan/sktpd/surat/yCw8pVbwJouZSEgku3y7ZB1XAUa9cifhRMVuAG1m.pdf', 'pengajuan/sktpd/kta/rnywIVxWagcRs7bj94J3d4XOljm4rzbUSJmAvXQU.jpg', 'Pernah telibat Kasus Pidana', NULL, 'ditolak', '2026-12-17 08:22:01', '2026-12-17 08:24:51');

-- Dumping structure for table eladilmil.pengajuans
CREATE TABLE IF NOT EXISTS `pengajuans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `jenis_layanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nrp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pangkat_korps` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kesatuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keperluan` text COLLATE utf8mb4_unicode_ci,
  `asal_instansi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `program_studi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_peserta` int DEFAULT NULL,
  `jenjang_penelitian` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `file_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_surat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_kta` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu Verifikasi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pengajuans_user_id_foreign` (`user_id`),
  CONSTRAINT `pengajuans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eladilmil.pengajuans: ~0 rows (approximately)

-- Dumping structure for table eladilmil.pengaturan_surats
CREATE TABLE IF NOT EXISTS `pengaturan_surats` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_dilmilti` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENGADILAN MILITER TINGGI I MEDAN',
  `nama_satker` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENGADILAN MILITER I-05 PALEMBANG',
  `nama_satker_surat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pengadilan Militer I-05 Palembang',
  `kode_surat_satker` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'KPM.W1-Mil 05',
  `kota_surat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Palembang',
  `alamat_satker` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Jl. H. Bastari Komplek Ogan Permata Indah (OPI) Jakabaring Palembang',
  `telepon_satker` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Telp/Fax. (0711) - 5620579',
  `email_satker` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'palembang.dilmil05@gmail.com',
  `website_satker` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'www.dilmil.palembang.go.id',
  `file_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kepala Pengadilan Militer I-05 Palembang',
  `pangkat_korps` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_pejabat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Nama Pejabat Penandatangan',
  `nrp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_ttd` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_cap` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eladilmil.pengaturan_surats: ~1 rows (approximately)
INSERT INTO `pengaturan_surats` (`id`, `nama_dilmilti`, `nama_satker`, `nama_satker_surat`, `kode_surat_satker`, `kota_surat`, `alamat_satker`, `telepon_satker`, `email_satker`, `website_satker`, `file_logo`, `jabatan`, `pangkat_korps`, `nama_pejabat`, `nrp`, `file_ttd`, `file_cap`, `created_at`, `updated_at`) VALUES
	(1, 'PENGADILAN MILITER TINGGI I MEDAN', 'PENGADILAN MILITER I-05 PALEMBANG', 'Pengadilan Militer I-05 Palembang', 'KPM.W1-Mil 05', 'Palembang', 'Jl. H. Bastari Komplek Ogan Permata Indah (OPI) Jakabaring Palembang', 'Telp/Fax. (0711) - 5620579', 'palembang.dilmil05@gmail.com', 'www.dilmil.palembang.go.id', 'pengaturan-surat/djIrmq0SGqwCZMm74fLi4KrE2mzK96MCGXFUBQZQ.png', 'Kepala Pengadilan Militer I-05 Palembang', 'Letnan Kolonel Kum', 'Rahmansyah Faharuddin, S.H., M.H., M.Han.,', NULL, NULL, NULL, '2026-12-10 04:08:35', '2026-12-10 04:39:49');

-- Dumping structure for table eladilmil.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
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

-- Dumping data for table eladilmil.sessions: ~2 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('8fcRwxPw5Yu0BcTklq4JxLiFEmJS8DtEVwrFheiv', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoib0Rja3cyanBQSkk3bUF4d2ZvYUtBUkg3UXo2bTFMdDVvUFFic3M2VSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYW5pdGVyYS9wZW5nYWp1YW4vMTIiO3M6NToicm91dGUiO3M6MTU6InBhbml0ZXJhLmRldGFpbCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjY7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImFkYWQwZWVkMGZmMTMxYjFkZmI5NTI2MTdjNmQ0ZGRiZmI0N2VhZTU4OTVkNTNmM2Y3NmU0N2JkNTM0NmI3MjgiO30=', 1797571948),
	('ru2YrP4rpBXa2cLuMJZLfhJWZfAoK2tllGDXIJh2', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.151.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVzRaQWZTbkx4N2twMmdOa3RpcFF6a1d6RFpaNmg0VVk0eXdOUm5CTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo3OiJiZXJhbmRhIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797571886);

-- Dumping structure for table eladilmil.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('pemohon','pemohon_tni','panitera','umum_keuangan','admin_ptip') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pemohon',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `nomor_identitas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nrp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pangkat_korps` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kesatuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `asal_instansi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `program_studi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_telepon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eladilmil.users: ~8 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `nomor_identitas`, `nrp`, `pangkat_korps`, `kesatuan`, `asal_instansi`, `program_studi`, `nomor_telepon`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Administrator PTIP', 'admin@ptip.com', NULL, '$2y$12$O0EWko387HkWHt/MC3dzn.9jGg8W2lmnqz84la7kUiccUq/Hq1dZ.', 'admin_ptip', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-30 18:49:32', '2026-10-30 18:49:32'),
	(2, 'Petugas Umum & Keuangan', 'umku@eladilmil.com', NULL, '$2y$12$tUEpILtNmSNrWEaKfZhvRewKcoiKWX6rPlRHkppFl5U.LxrA5Xtyq', 'umum_keuangan', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-30 18:49:32', '2026-10-30 18:49:32'),
	(3, 'Meylinda', 'meilindra34@gmail.com', NULL, '$2y$12$r7mC7SL6WSSsMEiWuabrseRc7oH.iXT7oQO/Yqb/TuHrEEzyoAw8S', 'pemohon', 1, '16711758909876543', NULL, NULL, NULL, 'UIN Raden Fatah', 'Sistem Informasi', '085932818918', NULL, '2026-10-30 18:50:14', '2026-11-05 07:07:09'),
	(4, 'Risa Wahyuni', 'risawahyuni735@gmail.com', NULL, '$2y$12$eFKXb.X2pH8/WPJ9TWLQlOUN6NRV85CzOGwOm59KZzZ3WHLtRKen6', 'pemohon', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-30 19:21:45', '2026-11-05 05:39:37'),
	(5, 'Prabuwo', 'prabu567@gmail.com', NULL, '$2y$12$gJ.hiMwTrVnrCDpPblIAV.N6cK3gWyozjPX1CVMjwvaQ9rghTBgL2', 'pemohon_tni', 1, NULL, NULL, NULL, NULL, 'Kumdam II/Sriwijaya', NULL, '085367896543', NULL, '2026-11-14 03:32:17', '2026-11-14 03:50:05'),
	(6, 'Panitera', 'panitera@eladilmil.com', NULL, '$2y$12$XNVgMjNDWoLqVfU6MxAcxe7w543j4OfW.wLpr2xeRvjpa8cZejNFO', 'panitera', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-14 03:45:33', '2026-11-14 03:45:33'),
	(7, 'Meylinda', 'memey16@gamil.com', NULL, '$2y$12$tq4DVfKRf/MblO94NHATnONpfrKLV6B5yV7qg2amF/tph7dkn1Pfy', 'pemohon_tni', 1, NULL, '12345678900999887', 'Serka Inf', 'Kumdam II/Sriwijaya', 'Kumdam II/Sriwijaya', NULL, '085932818918', NULL, '2026-11-27 07:44:54', '2026-11-27 07:44:54'),
	(8, 'Someone', 'prabu5667@gmail.com', NULL, '$2y$12$QPg.vKppfyU6.gUOHrpq1OVyrQY15RfpXTsvSozMCeIU/1.nfHnga', 'pemohon_tni', 1, NULL, '1234567', 'Letnan Kolonel Kum', 'Kumdam II/Sriwijaya', 'Kumdam II/Sriwijaya', NULL, '08123456789', NULL, '2026-12-17 08:20:35', '2026-12-17 08:20:35');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
