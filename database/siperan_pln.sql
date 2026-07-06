-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 06, 2026 at 08:01 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `siperan_pln`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-&#039;006214083|127.0.0.1', 'i:1;', 1775626563),
('laravel-cache-&#039;006214083|127.0.0.1:timer', 'i:1775626563;', 1775626563),
('pln-bank-perencanaan-cache-006124083|114.10.42.243', 'i:2;', 1764557815),
('pln-bank-perencanaan-cache-006124083|114.10.42.243:timer', 'i:1764557815;', 1764557815),
('pln-bank-perencanaan-cache-7804024b|103.108.33.131', 'i:1;', 1760789560),
('pln-bank-perencanaan-cache-7804024b|103.108.33.131:timer', 'i:1760789560;', 1760789560);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jabatans`
--

CREATE TABLE `jabatans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_jabatan` varchar(255) NOT NULL,
  `is_for_admin` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jabatans`
--

INSERT INTO `jabatans` (`id`, `nama_jabatan`, `is_for_admin`, `created_at`, `updated_at`) VALUES
(1, 'Manager UP3', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(2, 'Asman Jaringan', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(3, 'Pemeliharaan', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(4, 'Operasi', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(5, 'Asman Niaga dan Pemasaran', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(6, 'Pemasaran', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(7, 'Asman Perencanaan', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(8, 'Perencanaan Sistem', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(9, 'Mapping', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(12, 'Asman Transaksi Energi', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(13, 'Transaksi Energi', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(15, 'Akuntansi', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(16, 'K3L dan Kam', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(17, 'MULP', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(18, 'Teknik', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(19, 'PUT', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(20, 'Administrator', 1, '2026-04-17 01:00:00', '2026-04-17 01:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kriterias`
--

CREATE TABLE `kriterias` (
  `id` int(11) NOT NULL,
  `kode_kriteria` varchar(10) NOT NULL,
  `nama_kriteria` varchar(255) NOT NULL,
  `atribut` varchar(20) NOT NULL,
  `bobot` decimal(5,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriterias`
--

INSERT INTO `kriterias` (`id`, `kode_kriteria`, `nama_kriteria`, `atribut`, `bobot`, `created_at`, `updated_at`) VALUES
(1, 'C1', 'Biaya Investasi', 'Cost', 0.22, NULL, NULL),
(2, 'C2', 'Manfaat Usulan', 'Benefit', 0.28, NULL, NULL),
(3, 'C3', 'Potensi Penurunan Losses', 'Benefit', 0.22, NULL, NULL),
(4, 'C4', 'Tingkat Atensi', 'Benefit', 0.17, NULL, NULL),
(5, 'C5', 'Program Pemerintah', 'Benefit', 0.11, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_17_070239_create_permission_tables', 1),
(5, '2026_04_17_085451_create_units_table', 1),
(6, '2026_04_17_085452_create_jabatans_table', 1),
(7, '2026_04_17_091550_add_is_for_admin_to_units_table', 1),
(8, '2026_04_17_091553_add_is_for_admin_to_jabatans_table', 1),
(9, '2026_04_17_093000_add_custom_columns_to_users_table', 1),
(10, '2026_04_17_095454_create_usulans_table', 1),
(12, '2026_04_17_072932_add_verification_fields_to_usulans_table', 1),
(16, '2026_04_17_085526_add_rejection_note_to_usulans_table', 1),
(21, '2026_04_17_123150_create_notifications_table', 1),
(22, '2026_04_28_121723_add_perencanaan_nota_dinas_to_usulans_table', 1),
(23, '2026_04_28_122237_add_nomor_nota_dinas_to_usulans_table', 1),
(24, '2026_04_28_122440_remove_perencanaan_nomor_nota_dinas_from_usulans_table', 1),
(25, '2026_04_30_135211_add_progress_fields_to_pekerjaan_items_table', 1),
(26, '2026_05_10_052138_add_jumlah_pemohon_to_usulans_table', 1),
(27, '2026_05_10_053716_add_pemasaran_sub_jenis_to_usulans_table', 1),
(28, '2026_05_10_054459_add_provinsi_to_usulans_table', 1),
(29, '2026_05_10_062209_add_perencanaan_timer_to_usulans_table', 1),
(30, '2026_05_10_073507_add_technical_details_to_usulans_table', 1),
(31, '2026_05_10_082528_change_hasil_inspeksi_to_nullable_in_usulans_table', 1),
(33, '2026_05_10_052138_add_jumlah_pelanggan_to_usulans_table', 2),
(34, '2026_05_10_032919_change_permohonan_fields_to_nullable_in_usulans_table', 3),
(35, '2026_05_17_043823_update_pemasaran_fields_in_usulans_table', 4),
(36, '2026_05_17_043823_update_pemasaran_fields_in_usulans_table', 3),
(37, '2026_05_17_030622_add_uid_to_usulans_table', 3),
(38, '2026_05_17_171506_add_gi_td_no_gardu_to_usulans_table', 3),
(39, '2026_05_17_060817_add_new_fields_to_usulans_table', 3),
(40, '2026_05_17_060652_update_usulan_documents_fields', 3),
(41, '2026_05_17_061738_add_data_eam_maximo_to_usulans_table', 3),
(42, '2026_05_17_100000_change_path_gambar_usulan_to_nullable_in_usulans_table', 3),
(43, '2026_05_26_043915_create_kriterias_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 9),
(1, 'App\\Models\\User', 10),
(1, 'App\\Models\\User', 20),
(1, 'App\\Models\\User', 23),
(1, 'App\\Models\\User', 24),
(1, 'App\\Models\\User', 25),
(1, 'App\\Models\\User', 26),
(1, 'App\\Models\\User', 27),
(1, 'App\\Models\\User', 28),
(1, 'App\\Models\\User', 29),
(1, 'App\\Models\\User', 30),
(1, 'App\\Models\\User', 31),
(1, 'App\\Models\\User', 32),
(1, 'App\\Models\\User', 33),
(1, 'App\\Models\\User', 36),
(2, 'App\\Models\\User', 20),
(2, 'App\\Models\\User', 23),
(2, 'App\\Models\\User', 24),
(2, 'App\\Models\\User', 25),
(2, 'App\\Models\\User', 26),
(2, 'App\\Models\\User', 27),
(2, 'App\\Models\\User', 28),
(2, 'App\\Models\\User', 29),
(2, 'App\\Models\\User', 30),
(2, 'App\\Models\\User', 31),
(2, 'App\\Models\\User', 32),
(2, 'App\\Models\\User', 33),
(2, 'App\\Models\\User', 36),
(3, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3),
(3, 'App\\Models\\User', 4),
(3, 'App\\Models\\User', 5),
(3, 'App\\Models\\User', 6),
(3, 'App\\Models\\User', 7),
(3, 'App\\Models\\User', 8),
(3, 'App\\Models\\User', 9),
(3, 'App\\Models\\User', 10),
(3, 'App\\Models\\User', 15),
(3, 'App\\Models\\User', 16),
(3, 'App\\Models\\User', 19),
(4, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 4),
(4, 'App\\Models\\User', 5),
(5, 'App\\Models\\User', 6),
(5, 'App\\Models\\User', 7),
(6, 'App\\Models\\User', 8),
(6, 'App\\Models\\User', 9),
(12, 'App\\Models\\User', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('004a9673-df77-450e-a77d-283bd7d41b95', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 09:29:11', '2026-05-17 09:29:11'),
('0445670a-83dc-43c7-be6d-b19c1b13fcdd', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/28\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-05 01:33:40', '2026-04-05 01:33:40'),
('05b2e30a-fab6-4de3-8ae0-219b25ac5dde', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 09:28:30', '2026-05-17 09:28:30'),
('06bb2bd5-aad5-4bdc-b1b7-f32097195b99', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/49\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 04:39:36', '2026-05-17 04:39:36'),
('0716f3a9-7a84-40ef-a172-284a46516200', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Dikembalikan UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah dikembalikan oleh UP3 dengan catatan: lengkapi dahulu beban TR nya. Mohon perbaiki dan kirim ulang.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/53\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-24 08:35:42', '2026-05-24 08:35:42'),
('078cb4e8-9bf2-4f28-bda9-524e6560a515', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis PPK dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/20\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('07cef83b-a30f-43f2-a521-3632e2116334', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 4, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/13\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('08aba8f6-576c-415c-81f2-6a6721b6f3eb', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 10:09:26', '2026-05-16 10:09:26'),
('0b9dc4b2-7519-4543-9c54-47c541c456cd', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 11, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis PPK dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/20\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('0dc1de2c-04bf-4f42-b06e-db6f33fe7d7a', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 01:21:27', '2026-05-16 01:21:27'),
('0f7a7820-b53c-4881-a1d9-7c5347802521', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/56\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-30 22:38:54', '2026-05-30 22:38:54'),
('145b58c9-a936-4a49-b8a2-64e283267f63', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 36, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/46\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-04 04:08:19', '2026-05-04 04:08:19'),
('15905d3e-fb77-4428-a0ae-973bbb6537db', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Dikembalikan UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah dikembalikan oleh UP3 dengan catatan: 2. Mohon perbaiki dan kirim ulang.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/19\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('1624ecc3-aae5-485e-b060-20516561b039', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/12\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', '2026-05-20 01:05:00', '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('16d7f588-f113-4467-ae28-0a63dc0a44ee', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('19f1cc56-47ec-4a06-a729-e06d46c3f8b8', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 09:28:30', '2026-05-17 09:28:30'),
('19fab343-7ee8-4d47-bc39-4b41ca0d539e', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis PPK dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/20\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('1a82558f-37ed-45f3-b073-13b5e4cd6e58', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/49\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 10:37:09', '2026-05-16 10:37:09'),
('1a82a9c3-66f7-43d7-956e-c99a667c35f9', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-19 23:45:23', '2026-05-19 23:45:23'),
('1b5ccc0b-4b89-4f17-b04a-848b0642c2e5', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Pemasaran telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/30\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 22:19:46', '2026-04-07 22:19:46'),
('1bb658d3-b8d6-4114-9022-11432aca3964', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-19 23:46:23', '2026-05-19 23:46:23'),
('1c053a24-eeeb-4a47-9250-48df709c6115', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/27\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-08 10:12:52', '2026-03-08 10:12:52'),
('1c708084-9b26-4bc3-b759-eafc932d07fe', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('1cc16fa0-1a1c-460a-b8da-c01b82ffabfc', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda. Peringatan: Usulan ini memiliki lokasi yang sama dengan usulan lain.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/19\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('1ccddbf5-0ba8-4738-8536-2bf77b5336c5', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 06:07:55', '2026-05-16 06:07:55'),
('1cf34c95-6654-4600-8e18-967ade5fbc90', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/31\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:20:17', '2026-04-09 09:20:17'),
('1fcee7f4-d611-4e94-999d-207b7bfa58fd', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/56\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-30 22:38:54', '2026-05-30 22:38:54'),
('2094b6bc-ed54-4cc4-b40f-b901a388555e', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-22 09:59:16', '2026-05-22 09:59:16'),
('2204f879-222d-4fb4-85e8-057ca71dcf23', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/31\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:20:19', '2026-04-09 09:20:19'),
('226113c0-ebed-4405-b50f-22db911454fc', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 11, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/26\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-06 01:52:47', '2026-03-06 01:52:47'),
('240e2f18-efd6-422b-a013-d0c46b7962a7', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 11, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis PPK dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/18\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-01-27 06:47:40', '2026-01-27 06:47:40'),
('24c78659-cbe6-4592-bf2b-9585060abc35', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 11, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/25\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-05 10:04:59', '2026-03-05 10:04:59'),
('25186734-81f9-4450-a095-442c8c48728f', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/55\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-29 08:53:08', '2026-05-29 08:53:08'),
('257bfe37-7677-479f-b9a4-26074b7c84fc', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/52\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 00:17:56', '2026-05-20 00:17:56'),
('2739e81c-6010-487e-b232-a72fc96d8a17', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/45\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-10 19:55:31', '2026-04-10 19:55:31'),
('27e8c938-21f5-4b39-8a52-045991e8addb', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/26\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-06 01:52:46', '2026-03-06 01:52:46'),
('2a6a32a9-9329-4e57-9054-88bd6754c443', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/50\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 08:43:19', '2026-05-17 08:43:19'),
('2ab85d46-b5ce-4175-a1d1-bcbc27433fd8', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis PPK dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/40\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 02:26:04', '2026-04-09 02:26:04'),
('2b5aeec6-71e7-4698-b8df-9ab77270f4d9', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 11, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis PPK dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/15\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('2dde21fb-8665-49bb-b372-e5ab61d22b02', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/45\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-10 19:55:31', '2026-04-10 19:55:31'),
('2e46a4b4-0e51-4048-97f3-c7dea6f4d382', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('2e4a08b4-2e51-4028-80bb-ca8e20fb5f02', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/46\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-04 04:08:19', '2026-05-04 04:08:19'),
('31f630d4-f061-4118-91a1-79fd5c135579', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-19 23:46:32', '2026-05-19 23:46:32'),
('32ffd7b9-cb31-44b3-9127-3a921e4e5467', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 11, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/27\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-08 10:12:52', '2026-03-08 10:12:52'),
('330db440-4bfd-4bc6-b55f-83a7d3fb05f2', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 5, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/13\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', '2026-05-20 01:05:00', '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('3329b71f-83f2-4543-8734-0527adf02575', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-24 08:30:14', '2026-05-24 08:30:14'),
('3336b1cb-f654-4d94-ad1b-df617c1db590', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/41\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 20:18:12', '2026-04-09 20:18:12'),
('33634681-6280-4277-94fa-fcdb7c6ba705', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/54\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-24 23:16:53', '2026-05-24 23:16:53'),
('337794e7-0f98-4ae3-a156-ebbc2400e5c0', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 2, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah berhasil dikirim dan sedang menunggu verifikasi ULP.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/8\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('3434b388-92ac-4af6-8e38-8d0dc34bfef3', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('34417ea0-3069-486c-bb39-80bbe354a9e2', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis PPK telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/18\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-01-27 06:47:39', '2026-01-27 06:47:39'),
('3619477e-3dd6-4e9d-ad11-580d9212e346', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/47\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-04 04:08:21', '2026-05-04 04:08:21'),
('36c5428f-f1a9-4b17-a25d-2ebe4f009279', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 01:24:11', '2026-05-16 01:24:11'),
('3721c507-3c03-43a1-98ce-6cf6f30bd61b', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 2, '{\"title\":\"Kajian Perencanaan Selesai\",\"message\":\"Kajian perencanaan untuk usulan Anda dengan jenis Efisiensi telah selesai dan diteruskan ke bagian Lakdan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/8\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('3b043dd7-bbca-472c-808a-e45b3cfd62fc', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis PPK telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/40\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 02:26:04', '2026-04-09 02:26:04'),
('3c21d9a9-d8ed-4de3-9a49-1d508962d8f9', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keselamatan Ketenagalistrikan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/29\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 22:17:32', '2026-04-07 22:17:32'),
('3c5e365f-ed50-4172-bdf1-a9836ad86640', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/52\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 00:23:07', '2026-05-20 00:23:07'),
('3d946650-1e7d-4e63-8ed6-8e387e489df0', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/26\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-06 01:52:47', '2026-03-06 01:52:47'),
('3e0b9083-59a3-47ba-b57d-d620c0193a46', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 01:24:09', '2026-05-16 01:24:09'),
('45896d45-3859-4403-b4c5-34a326570241', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 09:15:03', '2026-05-17 09:15:03'),
('465f11d8-b28f-4501-a4b2-c28c31cd696a', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis PPK dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/20\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('469c083b-60ea-46d4-b64b-bc489606fae1', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/39\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 02:25:13', '2026-04-09 02:25:13'),
('471cd450-794a-4779-82d2-8a41b45c6a37', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/50\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 09:02:00', '2026-05-17 09:02:00'),
('48ccc1d5-4835-45d7-b8fe-228e513edd05', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 10:09:42', '2026-05-16 10:09:42'),
('4a108de4-a878-4681-8df6-113ff9ebecba', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Pemasaran telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/42\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 03:06:57', '2026-04-09 03:06:57'),
('4acea236-b1c1-4556-8a53-3385e3e4c26a', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda. Peringatan: Usulan ini memiliki lokasi yang sama dengan usulan lain.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/17\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('4f0ef379-ceb3-41cb-aa26-3bc3da5d55f2', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 2, '{\"title\":\"Usulan Diterima ULP\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah diterima oleh ULP dan diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/8\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('4f4c069f-30e0-4422-abd9-b25053c70620', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/53\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-24 08:31:42', '2026-05-24 08:31:42'),
('4fd39727-15bf-4de1-a2f4-b1874485d0a9', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/50\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 09:13:29', '2026-05-17 09:13:29'),
('50296c0f-303b-47fd-95b7-0fe14aca2133', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/28\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-05 01:33:40', '2026-04-05 01:33:40'),
('5194a25a-4955-4d71-b8c9-e6549b671917', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/49\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 10:37:09', '2026-05-16 10:37:09'),
('53310138-10d0-490a-94f4-d26c80794681', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/41\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 20:18:12', '2026-04-09 20:18:12'),
('5527e050-5bf9-4766-a1a2-caa5b0a25d63', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keselamatan Ketenagalistrikan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/43\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 20:33:39', '2026-04-09 20:33:39'),
('5581f244-8b9a-4cc0-8062-7c683ddf7dc0', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Efisiensi dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/17\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('57335b41-65eb-421a-9208-d92fe2ad0b82', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 36, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/56\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-30 22:38:53', '2026-05-30 22:38:53'),
('573fcf0a-ecf5-499e-869b-65616887df64', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Pemasaran dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/30\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 22:19:46', '2026-04-07 22:19:46'),
('588e9a38-373c-48ee-83c3-925b37731556', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/55\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-29 07:46:47', '2026-05-29 07:46:47'),
('589ece55-3e34-4e01-ab32-0735782d61a7', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/26\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-06 01:52:47', '2026-03-06 01:52:47'),
('592cfa94-247f-425b-a4c5-789010e04bb6', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-19 23:45:19', '2026-05-19 23:45:19'),
('5cbbe812-85dd-4538-a73d-752f2a23ad82', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/49\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 10:37:09', '2026-05-16 10:37:09'),
('5d6799b9-ab14-4edb-9ba2-2f7e137bc32a', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Kajian Perencanaan Selesai\",\"message\":\"Kajian perencanaan untuk usulan Anda dengan jenis Keandalan telah selesai dan menunggu realisasi anggaran.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/31\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:20:56', '2026-04-09 09:20:56'),
('62602e81-a704-4ae6-85f4-d8b8598eb171', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/41\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 20:18:12', '2026-04-09 20:18:12'),
('62ebb90b-1a00-4ca2-98cd-88e94b30ca08', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/28\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 21:28:06', '2026-04-07 21:28:06'),
('635c5244-f3a5-454b-ab7a-23a1a72f0691', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/35\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 02:03:29', '2026-04-09 02:03:29'),
('6377c81a-0c6c-4c61-8b6a-fe502f9d3499', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 01:24:11', '2026-05-16 01:24:11'),
('65125604-53e8-4bed-b4e5-4202cad87711', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/32\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:37:03', '2026-04-09 09:37:03'),
('66859dbb-4eae-470a-b6d8-81dcea2345dd', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keselamatan Ketenagalistrikan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/29\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 22:17:32', '2026-04-07 22:17:32'),
('68911abc-13bd-45c9-8f09-289a565f649d', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/31\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:20:19', '2026-04-09 09:20:19'),
('68eecfcd-345a-46e9-b6f8-56dce6ef50fd', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/49\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 10:36:30', '2026-05-16 10:36:30'),
('6956142d-ae9e-43f1-9de8-a6e4bc87d53e', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('6a82dd02-9c8c-4bf3-bba8-e386aa3db4ad', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 36, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/47\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-04 04:08:21', '2026-05-04 04:08:21'),
('6b1bc84d-f6c9-446d-9eb4-e65659de7ebf', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis PPK dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/18\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-01-27 06:47:40', '2026-01-27 06:47:40'),
('6c06939b-47da-4fb2-9aad-fc3fd482e4f8', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis PPK dari  membutuhkan verifikasi Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/18\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('6c6ae407-03f2-4dbd-a688-f05d6bf533f1', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-22 10:04:13', '2026-05-22 10:04:13'),
('6d0af117-b8b5-4bd0-8ae2-c1497d5c9ba9', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/41\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 03:05:06', '2026-04-09 03:05:06'),
('6d86d42a-fa5a-4915-8fb3-11402b51b0c3', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 7, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/13\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('6e816571-3ae0-4598-b605-26f36e7b67cc', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/52\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 00:19:12', '2026-05-20 00:19:12'),
('6ef70166-51d0-4a94-8e9d-c324e13dcf64', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 36, '{\"title\":\"Usulan Selesai\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah selesai dan Berita Acara telah dibuat.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/12\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', '2026-05-20 01:05:00', '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('705f99b4-6684-4e29-9ed9-30ba94b4a557', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 6, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/13\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('7063e3f6-f6eb-4689-bff2-394afa19bdc0', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('7095c7d9-87ea-47ea-9686-a76be27ab269', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('71f71b5d-bbf1-43da-8d7c-3fc31013a3de', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 02:04:39', '2026-05-16 02:04:39'),
('72328a28-06b4-4f5e-b7e2-3e8dccf0b3ec', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/35\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:46:15', '2026-04-09 09:46:15'),
('74358b24-54dc-4b7e-847f-6931c0b3a226', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keselamatan Ketenagalistrikan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/29\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-05 01:45:28', '2026-04-05 01:45:28'),
('75028626-8cde-47d8-b8dc-dd77ec0e2fbd', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/26\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-06 01:48:55', '2026-03-06 01:48:55'),
('75afbebd-6c7c-46c2-a50e-ca83a018a37f', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/25\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-05 10:04:59', '2026-03-05 10:04:59'),
('798dbfb6-ed25-4c19-99a8-1d355e1ecc97', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 36, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/12\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('7a8441fc-bcba-4637-a2d8-8c0bc9d7d272', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 10:09:33', '2026-05-16 10:09:33'),
('7ce43b8f-929f-4874-a372-c8460828dda1', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 01:40:03', '2026-05-16 01:40:03'),
('7d40d85e-7779-43ec-be06-92bbab829149', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/27\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-08 10:02:40', '2026-03-08 10:02:40'),
('7f179e49-f31d-4840-94d4-8b1829be29f4', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/55\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-29 08:53:08', '2026-05-29 08:53:08'),
('7f2e4aaf-c46b-44b5-bdf5-fd700006ca85', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/25\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-05 09:54:28', '2026-03-05 09:54:28'),
('80f4961c-7d4c-4ba0-8bad-550abdf96662', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keselamatan Ketenagalistrikan dari  membutuhkan verifikasi Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/24\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('81491d40-bd06-49b1-ace7-a5ab376737a7', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 01:21:28', '2026-05-16 01:21:28'),
('83773d44-db50-4a64-a85e-ee5cad60b1a3', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 09:28:30', '2026-05-17 09:28:30'),
('839d8a81-6aca-4ee3-934b-0f878047621d', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keselamatan Ketenagalistrikan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/29\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 22:17:32', '2026-04-07 22:17:32'),
('83eb0390-8052-43c1-80c2-6b12edb612b9', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keselamatan Ketenagalistrikan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/43\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 20:33:39', '2026-04-09 20:33:39'),
('853a0b52-d41d-4100-8c17-d199262d6c7a', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 36, '{\"title\":\"Kontrak Dibuat\",\"message\":\"Kontrak untuk usulan Anda dengan jenis Efisiensi telah berhasil dibuat dengan nomor kontrak 0569-21.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/kontrak\\/2\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', '2026-05-20 01:05:00', '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('85ac40b6-7f31-4df4-bbd3-b30a719908b4', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/55\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-29 08:53:07', '2026-05-29 08:53:07'),
('89385c87-08ae-4c7f-850e-ae2a99218f1c', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('89655628-3b79-41da-b16f-7861ba37f5a0', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  membutuhkan verifikasi Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/14\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('89cbee2a-c77e-4c65-a18b-f6835dbf0038', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/55\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-29 08:53:08', '2026-05-29 08:53:08'),
('8a6844de-4f67-4c36-a23c-2a82a5221343', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/50\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 09:02:18', '2026-05-17 09:02:18'),
('8ba74578-5ea2-47b1-84d1-4fa4f6b16eaf', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Pemasaran dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/42\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 03:06:57', '2026-04-09 03:06:57'),
('8ee59e5f-3f2e-41c2-9e29-ec918a3444ba', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/26\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-06 01:48:55', '2026-03-06 01:48:55'),
('8ef4fa3f-9470-4f32-b7d8-9f4cc602a86d', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 2, '{\"title\":\"Kajian Perencanaan Selesai\",\"message\":\"Kajian perencanaan untuk usulan Anda dengan jenis Keandalan telah selesai dan diteruskan ke bagian Lakdan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/9\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', '2026-05-20 01:05:00', '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('9064f7a8-a201-4adb-901c-f6a7f3984d8b', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 11, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/28\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 21:28:06', '2026-04-07 21:28:06'),
('90a675af-27fa-4a6e-bf7c-cc4107e6546d', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/35\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:46:15', '2026-04-09 09:46:15'),
('90e0b836-eeba-4d3c-8f4e-eb0a0b56f06f', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/31\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-08 11:25:41', '2026-04-08 11:25:41'),
('91dbe553-e320-4ce5-952c-7127ca0a8c59', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis PPK dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/15\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('925048c0-6ffa-4381-b68d-a314dd674da5', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/21\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('92dae132-45ec-47eb-9325-f159abde4e72', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/13\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', '2026-05-20 01:05:00', '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('940b2994-cde8-4d4f-8aa0-3b79e21066ec', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/35\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 02:03:29', '2026-04-09 02:03:29'),
('95668c3e-611f-412e-ab85-7e01f4e853e4', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 2, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/9\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('956a887f-03b1-4e27-8166-59c4c383a66b', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/32\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-08 19:54:34', '2026-04-08 19:54:34'),
('9860af4e-1d99-4252-b5af-ae4eb1e664b7', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 09:15:03', '2026-05-17 09:15:03'),
('98a4a034-bfc8-43fa-b682-83ab656d2163', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/49\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 04:53:51', '2026-05-17 04:53:51'),
('98c86e73-ed30-4625-9ee4-5070acc02ff6', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 36, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/12\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('9a0c4e6e-e092-4a42-8983-ea7688b98b04', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/55\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-29 07:46:47', '2026-05-29 07:46:47'),
('9c4230ec-aef2-4eab-af27-da605a69560b', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('9d3e57f7-9c3d-47b6-be8a-f873c6fe6799', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis PPK dari  membutuhkan verifikasi Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/15\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('9e015889-1f9a-4ec1-91e7-8735be84a701', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 09:28:30', '2026-05-17 09:28:30'),
('9e225587-af81-4c9c-8753-f917fce197cf', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-23 00:11:45', '2026-05-23 00:11:45'),
('9e51982a-0231-41b8-b00b-faa4979a6a4e', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/28\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 21:28:06', '2026-04-07 21:28:06'),
('a178b658-f2f2-432c-b931-a57482fb8f52', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 28, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/13\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('a252f021-e9c5-4fe1-9c1c-a64e28487f4a', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda. Peringatan: Usulan ini memiliki lokasi yang sama dengan usulan lain.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/38\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 02:23:15', '2026-04-09 02:23:15'),
('a3a47229-f2d7-47ee-9794-da13efae715c', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/37\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 02:22:11', '2026-04-09 02:22:11'),
('a419c8e1-35c2-44e9-93f0-4c3c1dff36ba', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/50\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 08:43:19', '2026-05-17 08:43:19'),
('a49e5683-6125-4704-8785-bee45a9353fb', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/52\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 00:19:11', '2026-05-20 00:19:11'),
('a4b34086-b602-4b17-8c4e-6a3909d1d440', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 36, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/56\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-30 22:36:58', '2026-05-30 22:36:58'),
('a6bf34e4-3c5c-4891-ad12-14c624af501f', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/32\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-08 19:54:34', '2026-04-08 19:54:34'),
('a737b58c-c784-4a8a-b626-1073f215226c', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/56\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-30 22:36:58', '2026-05-30 22:36:58'),
('a91e3bdf-e11a-42fd-af4a-b2cebf84e396', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 2, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi ULP.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/9\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('ab2263fe-20e6-48cb-80b0-4d2551b7593e', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 28, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/13\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('ac8db1f2-4caf-4696-9e5d-06a89d9f3d55', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 1, '{\"title\":\"Permintaan Reset Password\",\"message\":\"User \'JAKA SAILENDRA\' (NIP: 9312016BY) meminta untuk reset password.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/users\\/10\\/edit\",\"icon\":\"bi-key\",\"icon_color\":\"text-warning\"}', NULL, '2026-03-05 09:36:38', '2026-03-05 09:36:38'),
('acc7354c-5087-4337-a733-49a35125f251', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/41\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 03:05:06', '2026-04-09 03:05:06'),
('acc8c2de-5871-4748-9cc0-82c3173e6984', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keselamatan Ketenagalistrikan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/29\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-05 01:45:28', '2026-04-05 01:45:28'),
('ad5acd32-804e-4055-9c83-ba6273c193eb', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/35\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:46:15', '2026-04-09 09:46:15'),
('aeed9a26-749d-44cf-bc25-13c8fe6af0bf', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 31, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/54\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-24 23:16:53', '2026-05-24 23:16:53'),
('af46cc05-1409-4ad8-950d-b60ce2cf808e', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/50\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 08:43:19', '2026-05-17 08:43:19'),
('b1b14b30-c279-41ca-8ad1-9b648eed6cbe', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('b268dc33-256f-493c-8b9d-90846874dc9d', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keselamatan Ketenagalistrikan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/44\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 20:33:40', '2026-04-09 20:33:40'),
('b5287e33-5b6c-4387-8974-fcc4810c0bf6', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/41\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 20:18:12', '2026-04-09 20:18:12'),
('b54ff12b-a700-48ca-92d0-3750b89a9cd2', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis PPK telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/18\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('b6186ce7-8824-4cd6-b394-50dc03890154', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('b66663ae-3765-40d0-a280-cf6680aedbc3', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis PPK dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/18\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-01-27 06:47:40', '2026-01-27 06:47:40'),
('b905ccb9-ba93-4b53-9172-b391af748426', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/25\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-05 10:04:59', '2026-03-05 10:04:59'),
('b97e57b6-183e-4bd8-8fa4-864d3301821b', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis PPK dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/20\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('b9e11df5-bbcf-4815-9ed4-2879698c601a', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 11, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/12\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', '2026-05-20 01:05:00', '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('babb564a-2809-47b3-ba24-9e3b1fa1fdd2', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/31\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-08 11:25:41', '2026-04-08 11:25:41'),
('bcb17221-7fd5-477f-b6d3-4bde970c7962', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/52\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 00:19:12', '2026-05-20 00:19:12'),
('bd3b8463-10b2-4900-bc90-a4eadd80e29b', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/52\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 00:19:12', '2026-05-20 00:19:12'),
('bf496b3e-3128-4b98-94c4-a3c1887016d7', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/49\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 08:02:09', '2026-05-17 08:02:09'),
('c03cfbad-6589-47fc-b0e9-24b5d177101c', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/14\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('c166b234-a2ce-437e-89f5-b85fa67e5030', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/53\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-24 08:31:42', '2026-05-24 08:31:42'),
('c1731e43-ffc9-4f3b-8cc9-ebee29b666b9', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('c23be311-69e2-436a-be83-4afc51429ad7', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/50\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 07:56:36', '2026-05-17 07:56:36'),
('c5777393-07b8-4a61-b7b9-805f84d3c9d8', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Efisiensi dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/55\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-29 08:52:03', '2026-05-29 08:52:03'),
('c5a0be30-c866-4c40-8452-8063d90c5096', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/49\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 10:36:30', '2026-05-16 10:36:30'),
('c63f3f04-a268-4984-b22c-b9ef4b6eb8c2', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keselamatan Ketenagalistrikan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/44\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 20:33:40', '2026-04-09 20:33:40'),
('c8dde699-c566-4a1f-86d1-9d6c8767b35b', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 02:04:47', '2026-05-16 02:04:47'),
('ca351eff-0d19-47e1-903c-8f64fbecfaf8', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/27\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-08 10:12:52', '2026-03-08 10:12:52'),
('ca892913-769b-4d8b-bd46-a1551af43ebe', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/56\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-30 22:38:54', '2026-05-30 22:38:54'),
('cc4de8b2-2aaa-4de7-a115-0a9406f57112', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/32\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:37:03', '2026-04-09 09:37:03'),
('cf0bf845-494c-42c4-8951-b9808bcf3e8a', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/28\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 21:28:04', '2026-04-07 21:28:04'),
('d247620e-ddda-45e5-8345-29fd267e98da', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/52\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-24 08:29:48', '2026-05-24 08:29:48'),
('d3288881-313c-49c4-89c7-4501fac95dd0', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 10:09:18', '2026-05-16 10:09:18'),
('d44fa22e-f24b-4415-81d7-80ffa0a2c955', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/52\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 00:17:56', '2026-05-20 00:17:56'),
('d502b92b-872b-4e0e-92a4-3297d86035b3', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/50\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-24 08:29:59', '2026-05-24 08:29:59'),
('d532479b-5c0e-4349-86f6-503433bf7d4f', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Dikembalikan UP3\",\"message\":\"Usulan Anda dengan jenis Keselamatan Ketenagalistrikan telah dikembalikan oleh UP3 dengan catatan: ada dua usulan. Mohon perbaiki dan kirim ulang.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/44\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 20:35:24', '2026-04-09 20:35:24'),
('d713d7bd-297e-4e41-a0ff-ffc317ce32dd', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Kajian Perencanaan Selesai\",\"message\":\"Kajian perencanaan untuk usulan Anda dengan jenis Efisiensi telah selesai dan menunggu realisasi anggaran.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/26\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-06 01:53:57', '2026-03-06 01:53:57'),
('d721ea52-525b-4ff3-bd80-9909e103513d', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keselamatan Ketenagalistrikan dari  membutuhkan verifikasi Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/23\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('d808c7e8-a4fc-4e5a-bf07-dc9db48aa582', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/49\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-24 08:30:07', '2026-05-24 08:30:07'),
('d9cb177a-95fa-4147-a6b7-60f572a9b6a0', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 01:24:11', '2026-05-16 01:24:11'),
('da60e9ce-5b23-4c74-bf66-560680a287dc', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Dikembalikan UP3\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah dikembalikan oleh UP3 dengan catatan: tambahkan catatan hasil survei. Mohon perbaiki dan kirim ulang.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/55\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-29 08:49:47', '2026-05-29 08:49:47'),
('dc88eb23-c943-4909-9597-c7b8c46df019', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 10:09:05', '2026-05-16 10:09:05'),
('ddddc1ee-1d69-494c-8f13-658365ee3f17', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/32\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:37:03', '2026-04-09 09:37:03'),
('dde89bdf-0a6f-4987-aef3-51921dd31033', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/49\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 04:39:28', '2026-05-17 04:39:28'),
('de457e96-fe9b-49dd-9223-f8ff2d509eef', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/28\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 21:28:06', '2026-04-07 21:28:06'),
('de5c4f5a-a8d0-4164-ac9e-b918f9a1c170', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/38\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 02:23:15', '2026-04-09 02:23:15'),
('de9e27fa-1af5-44aa-896f-ecf19651acf3', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 36, '{\"title\":\"Kajian Perencanaan Selesai\",\"message\":\"Kajian perencanaan untuk usulan Anda dengan jenis Efisiensi telah selesai dan diteruskan ke bagian Lakdan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/12\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('e01274a7-48b0-4654-8939-08a6a61874f4', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 11, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keselamatan Ketenagalistrikan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/29\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 22:17:32', '2026-04-07 22:17:32'),
('e099fda5-7fc0-42fc-a0b1-1e515f24d816', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/53\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-25 21:06:54', '2026-05-25 21:06:54'),
('e133f99a-9c91-4609-aa6d-d4bdf9e1512d', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/50\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-17 07:56:36', '2026-05-17 07:56:36'),
('e3da837a-79fc-4b45-ba72-50fc35eef873', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Kajian Perencanaan Selesai\",\"message\":\"Kajian perencanaan untuk usulan Anda dengan jenis Keandalan telah selesai dan menunggu realisasi anggaran.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/28\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 22:15:12', '2026-04-07 22:15:12'),
('e4a02d57-0fa1-464a-b7c1-3c30f62092c8', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/27\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-08 10:12:52', '2026-03-08 10:12:52'),
('e5038fd7-e4d6-4ef5-8d60-10032386d3ee', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/13\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('e5930a6b-2e33-4959-9335-291d3b2ea726', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Kajian Perencanaan Selesai\",\"message\":\"Kajian perencanaan untuk usulan Anda dengan jenis Keandalan telah selesai dan menunggu realisasi anggaran.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/27\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-09 21:21:32', '2026-03-09 21:21:32'),
('e9ee966b-dbaa-4724-aafb-fdd6b16656e3', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 28, '{\"title\":\"Usulan Dikembalikan UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah dikembalikan oleh UP3 dengan catatan: test. Mohon perbaiki dan kirim ulang.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/13\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', '2026-05-20 01:05:00', '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('ea470a9d-f98c-4c78-b447-99457e202c47', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/31\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:20:19', '2026-04-09 09:20:19'),
('ebc1f7f2-6fb2-428a-aa73-01f63d6be7e6', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-19 23:37:31', '2026-05-19 23:37:31'),
('ec4dd5c7-1a91-4805-b497-d9b943635d53', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis PPK dari  membutuhkan verifikasi Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/20\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('ec5097b7-77af-46c1-a271-45d5cb09fbb8', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 11, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis PPK dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/20\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('ec87d567-fb3a-448a-9c7b-57926cf50b79', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/35\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:46:15', '2026-04-09 09:46:15'),
('ed4671ab-d597-4148-9bdd-bc1363b231a6', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Diperbaiki & Dikirim Ulang\",\"message\":\"Usulan dengan jenis Keandalan dari  telah diperbaiki dan menunggu verifikasi ulang Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/22\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('eda4e0af-b181-4fb3-83b6-da04d0b6ce71', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 20, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/48\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 10:12:40', '2026-05-16 10:12:40'),
('ee6ee663-1160-49ec-ba04-2611855a6b2c', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/49\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-16 10:37:08', '2026-05-16 10:37:08'),
('f27d7bc2-c25c-4941-a6b5-389ab73a3a50', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Keselamatan Ketenagalistrikan telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/29\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-07 22:17:32', '2026-04-07 22:17:32'),
('f2f0fe10-ab5e-4222-9871-5afd42c24720', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/27\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-08 10:02:41', '2026-03-08 10:02:41'),
('f3d012ea-09d6-47e2-b2d5-fa1f02211391', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 11, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/14\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('f561ae33-8606-47f9-b1bb-15b38a701142', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/39\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 02:25:13', '2026-04-09 02:25:13'),
('f5d88a93-1b36-4186-98a5-75674f00730d', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 3, '{\"title\":\"Usulan Baru Masuk\",\"message\":\"Usulan baru dengan jenis Keandalan dari  membutuhkan verifikasi Anda.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/16\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 01:00:00', '2026-05-20 01:00:00'),
('f64f6c3c-123f-4620-acbe-5c988be92f55', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Terkirim\",\"message\":\"Usulan Anda dengan jenis Keandalan telah berhasil dikirim dan sedang menunggu verifikasi UP3.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/37\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 02:22:11', '2026-04-09 02:22:11'),
('f7e71071-0725-4294-9687-1a6bb1dd65eb', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Usulan Diterima UP3\",\"message\":\"Usulan Anda dengan jenis Keandalan telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/32\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-04-09 09:37:03', '2026-04-09 09:37:03'),
('f86ba3c9-611d-41f2-95fa-96d252687fa8', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/52\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-20 00:19:43', '2026-05-20 00:19:43'),
('faa8fada-c7ca-41dd-90ac-9e98680c886d', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 10, '{\"title\":\"Kajian Perencanaan Selesai\",\"message\":\"Kajian perencanaan untuk usulan Anda dengan jenis PPK telah selesai dan diteruskan ke bagian Lakdan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/18\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-01-27 06:50:11', '2026-01-27 06:50:11'),
('fcb6930b-b116-49fe-a5db-d55505a8b9c1', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 36, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/56\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-30 22:40:07', '2026-05-30 22:40:07'),
('fce9531c-083c-4db9-ac3a-69886cd8073e', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Efisiensi dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/26\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-06 01:52:47', '2026-03-06 01:52:47'),
('fd54a03c-799a-4a69-b9cf-171916f98467', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 8, '{\"title\":\"Usulan Baru untuk Perencanaan\",\"message\":\"Usulan baru dengan jenis Keandalan dari  telah diteruskan ke bagian Perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/27\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-03-08 10:12:52', '2026-03-08 10:12:52'),
('fe80086d-28fe-468e-b6ce-68d4b670948d', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 9, '{\"title\":\"Proses Perencanaan Selesai\",\"message\":\"Usulan Anda telah diproses oleh bagian perencanaan.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/usulan\\/51\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', NULL, '2026-05-22 10:04:21', '2026-05-22 10:04:21'),
('ffeb288c-2e49-4b76-9984-b22a347b75b5', 'App\\Notifications\\GeneralNotification', 'App\\Models\\User', 36, '{\"title\":\"Usulan Dikembalikan UP3\",\"message\":\"Usulan Anda dengan jenis Efisiensi telah dikembalikan oleh UP3 dengan catatan: test. Mohon perbaiki dan kirim ulang.\",\"url\":\"https:\\/\\/pln-baper.my.id\\/usulan\\/12\",\"icon\":\"bi-info-circle\",\"icon_color\":\"text-primary\"}', '2026-05-20 01:05:00', '2026-05-20 01:00:00', '2026-05-20 01:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Input Usulan', 'web', '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(2, 'Monitoring Usulan ULP Sendiri', 'web', '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(3, 'Monitoring Usulan Seluruh ULP', 'web', '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(4, 'Memverifikasi, Melanjutkan Usulan Bidang Jaringan ke Bid Perencanaan', 'web', '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(5, 'Melanjutkan Usulan Bidang NPS ke Bid Perencanaan', 'web', '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(6, 'Memproses Usulan dari Bidang Terkait', 'web', '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(12, 'Superadmin', 'web', '2026-04-17 01:00:00', '2026-04-17 01:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('bveDnZSxQRD1eY3axjw2isRHWOZUG3NCCmgvigzU', 9, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUUlZMk9JQTl4RkJrYmNpSUE0VEhKTnR0NzNjb1B4OUVhT1ZwWlBPSCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcmlvcml0YXMvaGFzaWwtcHJpb3JpdGFzIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6OTt9', 1780631586),
('lMLWpfybTbw6rOUQXBGFmMUhQMnGBZfkjBHm7vTT', 9, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicjhjOXJZY1J5SklmYXNrcjFJV09FMHVPaXJ1NFFYanpuRWJ1ckxsSCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91c3VsYW4vY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6OTt9', 1780718797),
('r69FFk9At9GTGxPIyZcTe70MLi8yXmlhNLrY9nkk', 9, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVWQ3ZmlKeDBCVmc1bEJZMnRjMXBiSjlOSEpLeEU5ZmVhNFNDSnpGOCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcmlvcml0YXMvaGFzaWwtcHJpb3JpdGFzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6OTt9', 1780657385);

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_unit` varchar(255) NOT NULL,
  `is_for_admin` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `nama_unit`, `is_for_admin`, `created_at`, `updated_at`) VALUES
(1, 'UP3', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(2, 'UP3 Bidang Jaringan', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(3, 'UP3 Bidang NPS', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(4, 'UP3 Bidang Perencanaan', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(6, 'UP3 Bidang TE', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(8, 'UP3 Bidang K3', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(9, 'ULP Indralaya', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(10, 'ULP Kayu Agung', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(11, 'ULP Prabumulih', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(12, 'ULP Tugu Mulyo', 0, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(13, 'IT', 1, '2026-04-17 01:00:00', '2026-04-17 01:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nip` varchar(255) NOT NULL,
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jabatan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `nip`, `unit_id`, `jabatan_id`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '006214083', 13, 20, NULL, NULL, '$2y$12$JWWkhI0BlLA4zLvVtJY.AenJRf7Dyht5aGnPjoto4APN84tu7sIIi', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(2, 'HAMDATUL ROVIKOH', '7604002B', 1, 1, NULL, NULL, '$2y$12$9p3DPdg5i72PKSfUkxGt/O01YErX/ENVvM3Vkh8I3lmoz6JpmMRFK', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(3, 'AKBAR MANADONA', '8612269ZY', 2, 2, NULL, NULL, '$2y$12$naClaQ6Xq37dAa4k36p3HOwkdoeP8piYI1HfBsczdhCLKKYBH2t8y', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(4, 'ABU BAKAR', '8508006B', 2, 3, NULL, NULL, '$2y$12$vRi4Nr8mBY/Xs39R6ROqQOgjTG5EIuRQG/ju5gyDgj/3vsr3LBXCG', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(5, 'DEDI ISKANDAR', '8407013B', 2, 4, NULL, NULL, '$2y$12$HELQiV/9viGCAwULLBFtTu6ZiheJDG/8ralQBi4EJ613R7OZsGUsi', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(6, 'RAHMI HADIA PUTRI', '9115137ZY', 3, 5, NULL, NULL, '$2y$12$lk1/Jza8jsbqVzoAEO7o1uXufF7LyPiwsS7eJd7QNgkrVAy8Rk9uS', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(7, 'WISMOYO HARIS MUNANDAR', '9416340ZY', 3, 6, NULL, NULL, '$2y$12$K3juhFRDMyMB4/e0J4z/0eq8adt5TdNMTafkkgWFTtd/YYZaunIPW', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(8, 'KHARISMA ANGKASA RAYA', '8609733Z', 4, 7, NULL, NULL, '$2y$12$4LdbzylvIdSnqd3uzsuNPeZvyXxeC9KleGXTrC2scf7xSr.Lrivv6', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(9, 'SENO PRASETYO', '8407009B', 4, 8, NULL, NULL, '$2y$12$3Rx/PDfwZ./UtvTVMRaZ0.gWEqRbtvCeFwntTFftYZyjeJNuneHJq', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(10, 'JAKA SAILENDRA', '9312016BY', 4, 9, NULL, NULL, '$2y$12$RNBJvQovLun61pynS5E0WeA5.k1ji9hHu3f1GCBfcNrMCnK/AoEL.', 'eQEpvgLLjDbfUscT2l4YO9HofGmkrKXrYhEgqR0Z3R2ngNA5FSDpxydLTPLW', '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(15, 'MUSTOFA', '8404027B', 6, 12, NULL, NULL, '$2y$12$qt8QZOaEbz3dAan/yNJmluyU7P3gbZBq/XsGVbZk29AXWYwkLmw9S', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(16, 'ABDUL ROHMAN', '93161036ZY', 6, 13, NULL, NULL, '$2y$12$POw4Y4LDow.f7Hy0f5HvBeT3XoYhYY4uZfbT13pTzeL1DuMbJsKp.', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(19, 'NORMAN FATHONI', '8206019B', 8, 16, NULL, NULL, '$2y$12$Ka4ICm9NsTmvd2I/rz2TLeb6nQ2Fd0dXgSxM2J.sUipF7YOX5VF2u', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(20, 'REZA MARTADINATA', '9009035B', 9, 17, NULL, NULL, '$2y$12$bckPyi/DEmTSBw8OPW3lNeal9XVjhHym5YQ6T1kV3iRHOkmNIboyK', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(23, 'DODI SETIAWAN', '9112001BY', 9, 19, NULL, NULL, '$2y$12$mCJsJOogv5MbOgLNCgkxvOcNWU8871H.ZwMLE545qQfMR8qVJxY5m', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(24, 'RUBIANSAH', '7804024B', 10, 17, NULL, NULL, '$2y$12$KNOxC3b40n2nLIwzPP8fveIl8omglYMRl1faj2SeRbIvf5HcBrRjq', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(25, 'FERDY IRAWAN', '9116894ZY', 10, 16, NULL, NULL, '$2y$12$oMGHM0qLffla8oZBE8UD2elqi1XaHOWhk0K8iSuIFjiQfQUgnfUVK', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(26, 'ABID KAUSAR', '8508030B', 9, 16, NULL, NULL, '$2y$12$tPH0MC.7F8dkXmEFBJp1ZecQj.hlvePTK9p4uDbny2RjRftmr4szW', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(27, 'ICHSAN RAHMADI', '9115161ZY', 11, 17, NULL, NULL, '$2y$12$uhA/XxqLE7OI.J/H3PsOSO0MrJHMuZAlEtgntFfgwTp6SBavNCX32', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(28, 'WAHYUDI', '9313008BY', 11, 18, NULL, NULL, '$2y$12$XCvs5uPrTliEb4OF4isv8.RmQRR/7qS7YuwZlGSp8YuWCwQ89PUai', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(29, 'SEPTIAN MANJAYA', '9212008BY', 11, 16, NULL, NULL, '$2y$12$JYURAZq6itKpc1vpIoVs8eIzjoW44ti.l9XVAPUYMv2/vaeGW6BWG', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(30, 'NUR SHIDIQ BUDI BOWO NUGROHO', '8813381ZY', 12, 17, NULL, NULL, '$2y$12$6Sm.PmSWzK.w8AE7Oauj9eDSlaKNKbL6aU/4LKS68Mly.XPMssuDS', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(31, 'ODY WIDODO', '9314412ZY', 10, 18, NULL, NULL, '$2y$12$2MB.y/No/vZ4ZJae93H5se1IcIaeNEI1Eu4wy8fNg1Qp8beUzz9xi', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(32, 'YUDISTIRA', '9213002BY', 12, 18, NULL, NULL, '$2y$12$Rjxi.5GwKY1NySjIZG4C4e963W/EACYvtGRN7snCsythAuKIXhcYC', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(33, 'WAHYUDIN MS', '9718006SEY', 12, 16, NULL, NULL, '$2y$12$DfFZYT8XMXx9/WycMWcbD.sf4s9/wv.c9JzqjaCNQhAyEK1o0ojkW', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00'),
(36, 'CANDRA', '9212021BY', 9, 18, NULL, NULL, '$2y$12$BY19XpKAlco6.1SaCvueH.uJ9UHfZQhmunOxTy2QvyZji8koFllma', NULL, '2026-04-17 01:00:00', '2026-04-17 01:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `usulans`
--

CREATE TABLE `usulans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `ulp` varchar(255) NOT NULL,
  `nama_usulan` varchar(255) DEFAULT NULL,
  `jenis_usulan` varchar(255) NOT NULL,
  `detail_jenis` varchar(255) DEFAULT NULL,
  `pemasaran_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`pemasaran_details`)),
  `jumlah_pemohon` int(11) DEFAULT NULL,
  `prioritas` varchar(255) NOT NULL,
  `lokasi_jalan` varchar(255) DEFAULT NULL,
  `nama_penyulang` varchar(255) DEFAULT NULL,
  `nama_gardu` varchar(255) DEFAULT NULL,
  `tegangan_tr_volt` varchar(255) DEFAULT NULL,
  `tegangan_tr_kv` varchar(255) DEFAULT NULL,
  `beban_tm_existing` varchar(255) DEFAULT NULL,
  `beban_tr_existing` varchar(255) DEFAULT NULL,
  `koordinat_lokasi` varchar(255) DEFAULT NULL,
  `gi` varchar(255) DEFAULT NULL,
  `td` varchar(255) DEFAULT NULL,
  `no_gardu` varchar(255) DEFAULT NULL,
  `lokasi_desa` varchar(255) DEFAULT NULL,
  `lokasi_kelurahan` varchar(255) DEFAULT NULL,
  `lokasi_perumahan` varchar(255) DEFAULT NULL,
  `lokasi_kecamatan` varchar(255) DEFAULT NULL,
  `lokasi_kabupaten_kota` varchar(255) DEFAULT NULL,
  `lokasi_provinsi` varchar(255) DEFAULT NULL,
  `volume_usulan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`volume_usulan`)),
  `path_gambar_usulan` varchar(255) DEFAULT NULL,
  `path_surat_pendukung` varchar(255) DEFAULT NULL,
  `path_dokumentasi` varchar(255) DEFAULT NULL,
  `path_gambar_gis` varchar(255) DEFAULT NULL,
  `path_gambar_sincal` varchar(255) DEFAULT NULL,
  `path_gambar_visio` varchar(255) DEFAULT NULL,
  `path_data_eam_maximo` varchar(255) DEFAULT NULL,
  `permohonan_nama` varchar(255) DEFAULT NULL,
  `permohonan_uraian` text DEFAULT NULL,
  `hasil_inspeksi` text DEFAULT NULL,
  `verifikasi_catatan` text DEFAULT NULL,
  `verifikasi_path_nota_dinas` varchar(255) DEFAULT NULL,
  `perencanaan_nilai_rab` decimal(15,2) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Baru',
  `tahun_eksekusi` int(4) DEFAULT NULL,
  `verifikasi_nomor_nota_dinas` varchar(255) DEFAULT NULL,
  `perencanaan_start_time` timestamp NULL DEFAULT NULL,
  `perencanaan_end_time` timestamp NULL DEFAULT NULL,
  `catatan_pengembalian` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nama_gambar_gis` varchar(255) DEFAULT NULL,
  `manfaat_usulan` varchar(255) DEFAULT NULL,
  `program_pemerintah` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `usulans`
--

INSERT INTO `usulans` (`id`, `uid`, `user_id`, `ulp`, `nama_usulan`, `jenis_usulan`, `detail_jenis`, `pemasaran_details`, `jumlah_pemohon`, `prioritas`, `lokasi_jalan`, `nama_penyulang`, `nama_gardu`, `tegangan_tr_volt`, `tegangan_tr_kv`, `beban_tm_existing`, `beban_tr_existing`, `koordinat_lokasi`, `gi`, `td`, `no_gardu`, `lokasi_desa`, `lokasi_kelurahan`, `lokasi_perumahan`, `lokasi_kecamatan`, `lokasi_kabupaten_kota`, `lokasi_provinsi`, `volume_usulan`, `path_gambar_usulan`, `path_surat_pendukung`, `path_dokumentasi`, `path_gambar_gis`, `path_gambar_sincal`, `path_gambar_visio`, `path_data_eam_maximo`, `permohonan_nama`, `permohonan_uraian`, `hasil_inspeksi`, `verifikasi_catatan`, `verifikasi_path_nota_dinas`, `perencanaan_nilai_rab`, `status`, `tahun_eksekusi`, `verifikasi_nomor_nota_dinas`, `perencanaan_start_time`, `perencanaan_end_time`, `catatan_pengembalian`, `created_at`, `updated_at`, `nama_gambar_gis`, `manfaat_usulan`, `program_pemerintah`) VALUES
(46, 'E.I.001.2026', 36, 'ULP Indralaya', NULL, 'Efisiensi', 'Gardu Sisipan', '[{\"pemasaran_nama\":null,\"pemasaran_daya_akhir\":null,\"jumlah_pelanggan\":null}]', NULL, 'External', 'Jl. Lintas Sumatera Kec. Rantau Panjang, Kabupaten Ogan Ilir, Sumatera Selatan', 'Dieng', 'PI', NULL, NULL, NULL, NULL, '[{\"awal\":null,\"akhir\":null}]', 'GI SIMPANG TIGA 3 X 60 MVA', 'TD #1-60 MVA', '0229', 'RANTAU PANJANG ILIR', NULL, NULL, 'RANTAU PANJANG', 'KABUPATEN OGAN ILIR', 'SUMATERA SELATAN', '{\"sutm_murni\":\"1.3\",\"sutm_tanpa_tiang\":null,\"sktm\":null,\"mvtc\":null,\"sutr_murni\":\"1.732\",\"sutr_tanpa_tiang\":null,\"tiang_tm\":\"28\",\"tiang_tr\":\"18\",\"trafos\":[{\"gardu\":\"1\",\"jumlah\":\"1\",\"kapasitas\":\"50\"}],\"gh_dimensi_x\":null,\"gh_dimensi_y\":null,\"kubikel_incoming\":null,\"kubikel_outgoing\":null,\"kubikel_coupling\":null,\"kubikel_metering\":null,\"keypoint_recloser\":null,\"keypoint_pmcb\":null,\"keypoint_lbs_fi\":null,\"keypoint_lbs_three_ways\":null,\"keypoint_acos_tm\":null,\"keypoint_fiohl\":null,\"keypoint_mof\":null,\"keypoint_avr_unit\":null,\"keypoint_avr_kva\":null,\"keypoint_kapasitor_unit\":null,\"keypoint_kapasitor_kvar\":null,\"komponen_isolator_tumpu\":null,\"komponen_isolator_tarik\":null,\"komponen_phbtr_2_jurusan\":\"-1\",\"komponen_phbtr_4_jurusan\":null,\"komponen_acos_tr\":null,\"komponen_fco\":null,\"komponen_lighting_arrester\":null,\"komponen_gsw\":null,\"komponen_cld\":null,\"komponen_ground_rod\":null,\"komponen_conductor_cover\":null,\"komponen_cover_isolator\":null,\"komponen_cover_fco\":null,\"komponen_cover_bushing_trafo\":null}', NULL, NULL, NULL, 'dokumen_usulan/14Gydjzne5fCTeKQScujVClRj4cNG5N5AGfw9EI0.pdf', NULL, NULL, NULL, 'BUPATI OGAN ILIR', NULL, NULL, NULL, NULL, NULL, 'Verifikasi ULP', NULL, NULL, NULL, NULL, NULL, '2026-05-04 04:08:15', '2026-05-04 04:08:15', NULL, NULL, NULL),
(47, 'E.I.002.2026', 36, 'ULP Indralaya', NULL, 'Efisiensi', 'Gardu Sisipan', '[{\"pemasaran_nama\":null,\"pemasaran_daya_akhir\":null,\"jumlah_pelanggan\":null}]', NULL, 'External', 'Jl. Lintas Sumatera Kec. Rantau Panjang, Kabupaten Ogan Ilir, Sumatera Selatan', 'Dieng', 'PI', NULL, NULL, NULL, NULL, '[{\"awal\":null,\"akhir\":null}]', 'GI SIMPANG TIGA 3 X 60 MVA', 'TD #1-60 MVA', '0229', 'RANTAU PANJANG ILIR', NULL, NULL, 'RANTAU PANJANG', 'KABUPATEN OGAN ILIR', 'SUMATERA SELATAN', '{\"sutm_murni\":\"1.3\",\"sutm_tanpa_tiang\":null,\"sktm\":null,\"mvtc\":null,\"sutr_murni\":\"1.732\",\"sutr_tanpa_tiang\":null,\"tiang_tm\":\"28\",\"tiang_tr\":\"18\",\"trafos\":[{\"gardu\":\"1\",\"jumlah\":\"1\",\"kapasitas\":\"50\"}],\"gh_dimensi_x\":null,\"gh_dimensi_y\":null,\"kubikel_incoming\":null,\"kubikel_outgoing\":null,\"kubikel_coupling\":null,\"kubikel_metering\":null,\"keypoint_recloser\":null,\"keypoint_pmcb\":null,\"keypoint_lbs_fi\":null,\"keypoint_lbs_three_ways\":null,\"keypoint_acos_tm\":null,\"keypoint_fiohl\":null,\"keypoint_mof\":null,\"keypoint_avr_unit\":null,\"keypoint_avr_kva\":null,\"keypoint_kapasitor_unit\":null,\"keypoint_kapasitor_kvar\":null,\"komponen_isolator_tumpu\":null,\"komponen_isolator_tarik\":null,\"komponen_phbtr_2_jurusan\":\"-1\",\"komponen_phbtr_4_jurusan\":null,\"komponen_acos_tr\":null,\"komponen_fco\":null,\"komponen_lighting_arrester\":null,\"komponen_gsw\":null,\"komponen_cld\":null,\"komponen_ground_rod\":null,\"komponen_conductor_cover\":null,\"komponen_cover_isolator\":null,\"komponen_cover_fco\":null,\"komponen_cover_bushing_trafo\":null}', NULL, NULL, NULL, 'dokumen_usulan/t5lWKKMOzsOpdW2BdkTGwaXheA9TWfBfjnRLIb7V.pdf', NULL, NULL, NULL, 'BUPATI OGAN ILIR', NULL, NULL, NULL, NULL, NULL, 'Verifikasi ULP', NULL, NULL, NULL, NULL, NULL, '2026-05-04 04:08:21', '2026-05-04 04:08:21', NULL, NULL, NULL),
(48, 'K.I.001.2026', 20, 'ULP Indralaya', NULL, 'Keandalan', 'Perbaikan Komponen JTM', '[{\"pemasaran_nama\":null,\"pemasaran_daya_akhir\":null,\"jumlah_pelanggan\":null}]', NULL, 'Tanpa Atensi', NULL, 'Seminung', NULL, NULL, NULL, NULL, NULL, '[{\"awal\":null,\"akhir\":null}]', 'GI SIMPANG TIGA 3 X 60 MVA', 'TD #1-60 MVA', NULL, 'KALI BERAU', NULL, NULL, 'BAYUNG LENCIR', 'KABUPATEN MUSI BANYUASIN', 'SUMATERA SELATAN', '{\"sutm_murni\":null,\"sutm_tanpa_tiang\":null,\"sktm\":null,\"mvtc\":null,\"sutr_murni\":null,\"sutr_tanpa_tiang\":null,\"tiang_tm\":null,\"tiang_tr\":null,\"trafos\":[{\"gardu\":null,\"jumlah\":null,\"kapasitas\":null}],\"gh_dimensi_x\":null,\"gh_dimensi_y\":null,\"kubikel_incoming\":null,\"kubikel_outgoing\":null,\"kubikel_coupling\":null,\"kubikel_metering\":null,\"keypoint_recloser\":null,\"keypoint_pmcb\":null,\"keypoint_lbs_fi\":null,\"keypoint_lbs_three_ways\":null,\"keypoint_acos_tm\":null,\"keypoint_fiohl\":null,\"keypoint_mof\":null,\"keypoint_avr_unit\":null,\"keypoint_avr_kva\":null,\"keypoint_kapasitor_unit\":null,\"keypoint_kapasitor_kvar\":null,\"komponen_isolator_tumpu\":null,\"komponen_isolator_tarik\":null,\"komponen_phbtr_2_jurusan\":null,\"komponen_phbtr_4_jurusan\":null,\"komponen_acos_tr\":null,\"komponen_fco\":null,\"komponen_lighting_arrester\":null,\"komponen_gsw\":null,\"komponen_cld\":null,\"komponen_ground_rod\":null,\"komponen_conductor_cover\":null,\"komponen_cover_isolator\":null,\"komponen_cover_fco\":null,\"komponen_cover_bushing_trafo\":null}', NULL, NULL, NULL, 'dokumen_usulan/orTyAcVoY6o16w6FbWex05yxXub3UctRJfV68vbH.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2000000.00, 'Selesai', NULL, 'ND-123/UP3/2026', NULL, NULL, NULL, '2026-05-16 01:21:25', '2026-05-24 08:30:14', NULL, NULL, NULL),
(49, 'K.I.002.2026', 10, 'ULP Indralaya', NULL, 'Keandalan', 'Rekontruksi JTM', '[{\"pemasaran_nama\":null,\"pemasaran_daya_akhir\":null,\"jumlah_pelanggan\":null}]', NULL, 'Tanpa Atensi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '[{\"awal\":null,\"akhir\":null}]', NULL, NULL, NULL, 'BANDARAJI', NULL, NULL, 'JARAI', 'KABUPATEN LAHAT', 'SUMATERA SELATAN', '{\"sutm_murni\":null,\"sutm_tanpa_tiang\":null,\"sktm\":null,\"mvtc\":null,\"sutr_murni\":null,\"sutr_tanpa_tiang\":null,\"tiang_tm\":null,\"tiang_tr\":null,\"trafos\":[{\"gardu\":null,\"jumlah\":null,\"kapasitas\":null}],\"gh_dimensi_x\":null,\"gh_dimensi_y\":null,\"kubikel_incoming\":null,\"kubikel_outgoing\":null,\"kubikel_coupling\":null,\"kubikel_metering\":null,\"keypoint_recloser\":null,\"keypoint_pmcb\":null,\"keypoint_lbs_fi\":null,\"keypoint_lbs_three_ways\":null,\"keypoint_acos_tm\":null,\"keypoint_fiohl\":null,\"keypoint_mof\":null,\"keypoint_avr_unit\":null,\"keypoint_avr_kva\":null,\"keypoint_kapasitor_unit\":null,\"keypoint_kapasitor_kvar\":null,\"komponen_isolator_tumpu\":null,\"komponen_isolator_tarik\":null,\"komponen_phbtr_2_jurusan\":null,\"komponen_phbtr_4_jurusan\":null,\"komponen_acos_tr\":null,\"komponen_fco\":null,\"komponen_lighting_arrester\":null,\"komponen_gsw\":null,\"komponen_cld\":null,\"komponen_ground_rod\":null,\"komponen_conductor_cover\":null,\"komponen_cover_isolator\":null,\"komponen_cover_fco\":null,\"komponen_cover_bushing_trafo\":null}', NULL, NULL, NULL, 'dokumen_usulan/gKZeMlQwJ8BXwSBR3tBqkYMnipQFA6kkVhTIuST8.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2000000.00, 'Selesai', NULL, 'ND-123/UP3/2026', NULL, NULL, NULL, '2026-05-16 10:36:30', '2026-05-24 08:30:07', NULL, NULL, NULL),
(50, 'E.I.003.2026', 10, 'ULP Indralaya', NULL, 'Efisiensi', 'Gardu Sisipan', '[{\"pemasaran_nama\":null,\"pemasaran_daya_akhir\":null,\"jumlah_pelanggan\":null}]', NULL, 'Tanpa Atensi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '[{\"awal\":null,\"akhir\":null}]', NULL, NULL, NULL, 'LUBUK SELO', NULL, NULL, 'GUMAY ULU', 'KABUPATEN LAHAT', 'SUMATERA SELATAN', '{\"sutm_murni\":null,\"sutm_tanpa_tiang\":null,\"sktm\":null,\"mvtc\":null,\"sutr_murni\":null,\"sutr_tanpa_tiang\":null,\"tiang_tm\":null,\"tiang_tr\":null,\"trafos\":[{\"gardu\":null,\"jumlah\":null,\"kapasitas\":null}],\"gh_dimensi_x\":null,\"gh_dimensi_y\":null,\"kubikel_incoming\":null,\"kubikel_outgoing\":null,\"kubikel_coupling\":null,\"kubikel_metering\":null,\"keypoint_recloser\":null,\"keypoint_pmcb\":null,\"keypoint_lbs_fi\":null,\"keypoint_lbs_three_ways\":null,\"keypoint_acos_tm\":null,\"keypoint_fiohl\":null,\"keypoint_mof\":null,\"keypoint_avr_unit\":null,\"keypoint_avr_kva\":null,\"keypoint_kapasitor_unit\":null,\"keypoint_kapasitor_kvar\":null,\"komponen_isolator_tumpu\":null,\"komponen_isolator_tarik\":null,\"komponen_phbtr_2_jurusan\":null,\"komponen_phbtr_4_jurusan\":null,\"komponen_acos_tr\":null,\"komponen_fco\":null,\"komponen_lighting_arrester\":null,\"komponen_gsw\":null,\"komponen_cld\":null,\"komponen_ground_rod\":null,\"komponen_conductor_cover\":null,\"komponen_cover_isolator\":null,\"komponen_cover_fco\":null,\"komponen_cover_bushing_trafo\":null}', NULL, NULL, NULL, 'dokumen_usulan/E24SeVpCXyoLVYeFObPNlgoz64asY4rWrzvRWeIG.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2000000.00, 'Selesai', NULL, '12339090', NULL, NULL, NULL, '2026-05-17 07:56:34', '2026-05-24 08:29:59', NULL, NULL, NULL),
(51, 'K.I.003.2026', 9, 'ULP Indralaya', NULL, 'Keandalan', 'Rekontruksi JTM', '[{\"pemasaran_nama\":null,\"pemasaran_daya_akhir\":null,\"jumlah_pelanggan\":null}]', NULL, 'Tanpa Atensi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '[{\"awal\":null,\"akhir\":null}]', NULL, NULL, NULL, 'PULAU RAJAK', NULL, NULL, 'BETUNG', 'KABUPATEN BANYU ASIN', 'SUMATERA SELATAN', '{\"sutm_murni\":null,\"sutm_tanpa_tiang\":null,\"sktm\":null,\"mvtc\":null,\"sutr_murni\":null,\"sutr_tanpa_tiang\":null,\"tiang_tm\":null,\"tiang_tr\":null,\"trafos\":[{\"gardu\":null,\"jumlah\":null,\"kapasitas\":null}],\"gh_dimensi_x\":null,\"gh_dimensi_y\":null,\"kubikel_incoming\":null,\"kubikel_outgoing\":null,\"kubikel_coupling\":null,\"kubikel_metering\":null,\"keypoint_recloser\":null,\"keypoint_pmcb\":null,\"keypoint_lbs_fi\":null,\"keypoint_lbs_three_ways\":null,\"keypoint_acos_tm\":null,\"keypoint_fiohl\":null,\"keypoint_mof\":null,\"keypoint_avr_unit\":null,\"keypoint_avr_kva\":null,\"keypoint_kapasitor_unit\":null,\"keypoint_kapasitor_kvar\":null,\"komponen_isolator_tumpu\":null,\"komponen_isolator_tarik\":null,\"komponen_phbtr_2_jurusan\":null,\"komponen_phbtr_4_jurusan\":null,\"komponen_acos_tr\":null,\"komponen_fco\":null,\"komponen_lighting_arrester\":null,\"komponen_gsw\":null,\"komponen_cld\":null,\"komponen_ground_rod\":null,\"komponen_conductor_cover\":null,\"komponen_cover_isolator\":null,\"komponen_cover_fco\":null,\"komponen_cover_bushing_trafo\":null}', NULL, NULL, NULL, 'dokumen_usulan/SowPu2DD7KOw1KgboKtnmYHVhpTZLMfP7IUsxN7k.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4000000.00, 'Selesai', NULL, '12345', NULL, NULL, NULL, '2026-05-17 09:15:03', '2026-05-23 00:11:42', NULL, NULL, NULL),
(52, 'K.I.004.2026', 9, 'ULP Indralaya', NULL, 'Keandalan', 'Rekonduktoring JTM', '[{\"pemasaran_nama\":null,\"pemasaran_daya_akhir\":null,\"jumlah_pelanggan\":null}]', NULL, 'Tanpa Atensi', NULL, 'Merbabu', NULL, NULL, NULL, NULL, NULL, '[{\"awal\":null,\"akhir\":null}]', 'GI SIMPANG TIGA 3 X 60 MVA', 'TD #3-60 MVA', NULL, 'DARMO', NULL, NULL, 'GUMAY TALANG', 'KABUPATEN LAHAT', 'SUMATERA SELATAN', '{\"sutm_murni\":null,\"sutm_tanpa_tiang\":null,\"sktm\":null,\"mvtc\":null,\"sutr_murni\":null,\"sutr_tanpa_tiang\":null,\"tiang_tm\":null,\"tiang_tr\":null,\"trafos\":[{\"gardu\":null,\"jumlah\":null,\"kapasitas\":null}],\"gh_dimensi_x\":null,\"gh_dimensi_y\":null,\"kubikel_incoming\":null,\"kubikel_outgoing\":null,\"kubikel_coupling\":null,\"kubikel_metering\":null,\"keypoint_recloser\":null,\"keypoint_pmcb\":null,\"keypoint_lbs_fi\":null,\"keypoint_lbs_three_ways\":null,\"keypoint_acos_tm\":null,\"keypoint_fiohl\":null,\"keypoint_mof\":null,\"keypoint_avr_unit\":null,\"keypoint_avr_kva\":null,\"keypoint_kapasitor_unit\":null,\"keypoint_kapasitor_kvar\":null,\"komponen_isolator_tumpu\":null,\"komponen_isolator_tarik\":null,\"komponen_phbtr_2_jurusan\":null,\"komponen_phbtr_4_jurusan\":null,\"komponen_acos_tr\":null,\"komponen_fco\":null,\"komponen_lighting_arrester\":null,\"komponen_gsw\":null,\"komponen_cld\":null,\"komponen_ground_rod\":null,\"komponen_conductor_cover\":null,\"komponen_cover_isolator\":null,\"komponen_cover_fco\":null,\"komponen_cover_bushing_trafo\":null}', NULL, NULL, NULL, 'dokumen_usulan/LMcHvL5ZDMA6neiakQz723Vh9oxZoIgdYPTa9AVG.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1000000.00, 'Selesai', NULL, 'ND-125/UP3/2026', NULL, NULL, NULL, '2026-05-20 00:17:53', '2026-05-24 08:29:45', NULL, NULL, NULL),
(53, 'K.T.001.2026', 9, 'ULP Tugu Mulyo', NULL, 'Keandalan', 'PPK Kepentingan Publik', '[{\"pemasaran_nama\":null,\"pemasaran_daya_akhir\":null,\"jumlah_pelanggan\":null}]', NULL, 'Tanpa Atensi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '[{\"awal\":null,\"akhir\":null}]', 'GI Gumawang 1x60 MVA + 2x30 MVA', 'TD #1-60 MVA', NULL, 'BANYU BIRU', NULL, NULL, 'AIR SUGIHAN', 'KABUPATEN OGAN KOMERING ILIR', 'SUMATERA SELATAN', '{\"sutm_murni\":null,\"sutm_tanpa_tiang\":null,\"sktm\":null,\"mvtc\":null,\"sutr_murni\":null,\"sutr_tanpa_tiang\":null,\"tiang_tm\":null,\"tiang_tr\":null,\"trafos\":[{\"gardu\":null,\"jumlah\":null,\"kapasitas\":null}],\"gh_dimensi_x\":null,\"gh_dimensi_y\":null,\"kubikel_incoming\":null,\"kubikel_outgoing\":null,\"kubikel_coupling\":null,\"kubikel_metering\":null,\"keypoint_recloser\":null,\"keypoint_pmcb\":null,\"keypoint_lbs_fi\":null,\"keypoint_lbs_three_ways\":null,\"keypoint_acos_tm\":null,\"keypoint_fiohl\":null,\"keypoint_mof\":null,\"keypoint_avr_unit\":null,\"keypoint_avr_kva\":null,\"keypoint_kapasitor_unit\":null,\"keypoint_kapasitor_kvar\":null,\"komponen_isolator_tumpu\":null,\"komponen_isolator_tarik\":null,\"komponen_phbtr_2_jurusan\":null,\"komponen_phbtr_4_jurusan\":null,\"komponen_acos_tr\":null,\"komponen_fco\":null,\"komponen_lighting_arrester\":null,\"komponen_gsw\":null,\"komponen_cld\":null,\"komponen_ground_rod\":null,\"komponen_conductor_cover\":null,\"komponen_cover_isolator\":null,\"komponen_cover_fco\":null,\"komponen_cover_bushing_trafo\":null}', NULL, NULL, NULL, 'dokumen_usulan/wpDjvl8B1vd7m3q8UPL7NSq6VMKt5NCpEbJqZz1m.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Verifikasi ULP', NULL, NULL, NULL, NULL, 'lengkapi dahulu beban TR nya', '2026-05-24 08:31:42', '2026-05-25 21:06:52', NULL, NULL, NULL),
(54, 'E.K.001.2026', 31, 'ULP Kayu Agung', NULL, 'Efisiensi', 'Gardu Sisipan', '[{\"pemasaran_nama\":null,\"pemasaran_daya_akhir\":null,\"jumlah_pelanggan\":null}]', NULL, 'Tanpa Atensi', NULL, 'Anyer', 'PE', NULL, NULL, NULL, NULL, '[{\"awal\":null,\"akhir\":null}]', 'GI KAYUAGUNG 1X60 MVA', 'TD #1-60 MVA', NULL, 'MULYA GUNA', NULL, NULL, 'TELUK GELAM', 'KABUPATEN OGAN KOMERING ILIR', 'SUMATERA SELATAN', '{\"sutm_murni\":null,\"sutm_tanpa_tiang\":null,\"sktm\":null,\"mvtc\":null,\"sutr_murni\":null,\"sutr_tanpa_tiang\":null,\"tiang_tm\":null,\"tiang_tr\":null,\"trafos\":[{\"gardu\":null,\"jumlah\":null,\"kapasitas\":null}],\"gh_dimensi_x\":null,\"gh_dimensi_y\":null,\"kubikel_incoming\":null,\"kubikel_outgoing\":null,\"kubikel_coupling\":null,\"kubikel_metering\":null,\"keypoint_recloser\":null,\"keypoint_pmcb\":null,\"keypoint_lbs_fi\":null,\"keypoint_lbs_three_ways\":null,\"keypoint_acos_tm\":null,\"keypoint_fiohl\":null,\"keypoint_mof\":null,\"keypoint_avr_unit\":null,\"keypoint_avr_kva\":null,\"keypoint_kapasitor_unit\":null,\"keypoint_kapasitor_kvar\":null,\"komponen_isolator_tumpu\":null,\"komponen_isolator_tarik\":null,\"komponen_phbtr_2_jurusan\":null,\"komponen_phbtr_4_jurusan\":null,\"komponen_acos_tr\":null,\"komponen_fco\":null,\"komponen_lighting_arrester\":null,\"komponen_gsw\":null,\"komponen_cld\":null,\"komponen_ground_rod\":null,\"komponen_conductor_cover\":null,\"komponen_cover_isolator\":null,\"komponen_cover_fco\":null,\"komponen_cover_bushing_trafo\":null}', NULL, NULL, NULL, 'dokumen_usulan/KyqEMKLlTCIwlGu88HVVdvOHR9JPjjgtNdjyeIVf.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Verifikasi ULP', NULL, NULL, NULL, NULL, NULL, '2026-05-24 23:16:51', '2026-05-24 23:16:51', 'Logo awal.png', NULL, NULL),
(55, 'E.P.001.2026', 9, 'ULP Prabumulih', NULL, 'Efisiensi', 'PPK Kepentingan Publik', '[{\"pemasaran_nama\":null,\"pemasaran_daya_akhir\":null,\"jumlah_pelanggan\":null}]', NULL, 'Tanpa Atensi', NULL, 'Fatmawati', 'LE', NULL, NULL, NULL, NULL, '[{\"awal\":null,\"akhir\":null}]', 'GI PRABUMULIH 2 X 60 MVA + 1 X 30 MVA', 'TD #2-30 MVA', '0040', 'BENUANG', NULL, NULL, 'TALANG UBI', 'KABUPATEN PENUKAL ABAB LEMATANG ILIR', 'SUMATERA SELATAN', '{\"sutm_murni\":null,\"sutm_tanpa_tiang\":null,\"sktm\":null,\"mvtc\":null,\"sutr_murni\":null,\"sutr_tanpa_tiang\":null,\"tiang_tm\":null,\"tiang_tr\":null,\"trafos\":[{\"gardu\":null,\"jumlah\":null,\"kapasitas\":null}],\"gh_dimensi_x\":null,\"gh_dimensi_y\":null,\"kubikel_incoming\":null,\"kubikel_outgoing\":null,\"kubikel_coupling\":null,\"kubikel_metering\":null,\"keypoint_recloser\":null,\"keypoint_pmcb\":null,\"keypoint_lbs_fi\":null,\"keypoint_lbs_three_ways\":null,\"keypoint_acos_tm\":null,\"keypoint_fiohl\":null,\"keypoint_mof\":null,\"keypoint_avr_unit\":null,\"keypoint_avr_kva\":null,\"keypoint_kapasitor_unit\":null,\"keypoint_kapasitor_kvar\":null,\"komponen_isolator_tumpu\":null,\"komponen_isolator_tarik\":null,\"komponen_phbtr_2_jurusan\":null,\"komponen_phbtr_4_jurusan\":null,\"komponen_acos_tr\":null,\"komponen_fco\":null,\"komponen_lighting_arrester\":null,\"komponen_gsw\":null,\"komponen_cld\":null,\"komponen_ground_rod\":null,\"komponen_conductor_cover\":null,\"komponen_cover_isolator\":null,\"komponen_cover_fco\":null,\"komponen_cover_bushing_trafo\":null}', NULL, NULL, NULL, 'dokumen_usulan/neBt7LaybqasB6ZqtoY9KblFa22qPrvlRtvnuTu7.png', NULL, NULL, NULL, NULL, NULL, 'usulan untuk segera diproses', NULL, NULL, NULL, 'Proses Perencanaan', NULL, 'ND-180/UP3/2026', NULL, NULL, 'tambahkan catatan hasil survei', '2026-05-29 07:46:44', '2026-05-29 08:53:07', 'Untitled design.png', '4', '1'),
(56, 'E.I.004.2026', 36, 'ULP Indralaya', 'Overload Desa Tanjung Gelam', 'Efisiensi', 'Gardu Sisipan', '[{\"pemasaran_nama\":null,\"pemasaran_daya_akhir\":null,\"jumlah_pelanggan\":null}]', NULL, 'Tanpa Atensi', 'Jl. Lintas Timur, Desa Tanjung Gelam, Kec. Indralaya, Kab. Ogan Ilir, Sumatera Selatan.', 'Kawi', 'PI', NULL, NULL, NULL, NULL, '[{\"awal\":null,\"akhir\":null}]', 'GI SIMPANG TIGA 3 X 60 MVA', 'TD #2-60 MVA', '0019', 'TANJUNG GELAM', NULL, NULL, 'INDRALAYA', 'KABUPATEN OGAN ILIR', 'SUMATERA SELATAN', '{\"sutm_murni\":\"8\",\"sutm_tanpa_tiang\":null,\"sktm\":null,\"mvtc\":null,\"sutr_murni\":null,\"sutr_tanpa_tiang\":null,\"tiang_tm\":\"8\",\"tiang_tr\":null,\"trafos\":[{\"gardu\":\"2\",\"jumlah\":\"2\",\"kapasitas\":\"100\"}],\"gh_dimensi_x\":null,\"gh_dimensi_y\":null,\"kubikel_incoming\":null,\"kubikel_outgoing\":null,\"kubikel_coupling\":null,\"kubikel_metering\":null,\"keypoint_recloser\":null,\"keypoint_pmcb\":null,\"keypoint_lbs_fi\":null,\"keypoint_lbs_three_ways\":null,\"keypoint_acos_tm\":null,\"keypoint_fiohl\":null,\"keypoint_mof\":null,\"keypoint_avr_unit\":null,\"keypoint_avr_kva\":null,\"keypoint_kapasitor_unit\":null,\"keypoint_kapasitor_kvar\":null,\"komponen_isolator_tumpu\":null,\"komponen_isolator_tarik\":null,\"komponen_phbtr_2_jurusan\":null,\"komponen_phbtr_4_jurusan\":\"2\",\"komponen_acos_tr\":null,\"komponen_fco\":null,\"komponen_lighting_arrester\":null,\"komponen_gsw\":null,\"komponen_cld\":null,\"komponen_ground_rod\":null,\"komponen_conductor_cover\":null,\"komponen_cover_isolator\":null,\"komponen_cover_fco\":null,\"komponen_cover_bushing_trafo\":null}', NULL, NULL, NULL, 'dokumen_usulan/cAZZ1UoNjWNxGxK1gXwfGWvroMeqTT6EUylxbUY9.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 367405874.00, 'Selesai', NULL, 'ND-125/UP3/2026', NULL, NULL, NULL, '2026-05-30 22:36:55', '2026-05-30 22:40:06', 'Untitled design.png', '4', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jabatans`
--
ALTER TABLE `jabatans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jabatans_nama_jabatan_unique` (`nama_jabatan`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kriterias`
--
ALTER TABLE `kriterias`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `units_nama_unit_unique` (`nama_unit`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_nip_unique` (`nip`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_unit_id_foreign` (`unit_id`),
  ADD KEY `users_jabatan_id_foreign` (`jabatan_id`);

--
-- Indexes for table `usulans`
--
ALTER TABLE `usulans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uid_unique` (`uid`),
  ADD KEY `usulans_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jabatans`
--
ALTER TABLE `jabatans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kriterias`
--
ALTER TABLE `kriterias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `usulans`
--
ALTER TABLE `usulans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_jabatan_id_foreign` FOREIGN KEY (`jabatan_id`) REFERENCES `jabatans` (`id`),
  ADD CONSTRAINT `users_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`);

--
-- Constraints for table `usulans`
--
ALTER TABLE `usulans`
  ADD CONSTRAINT `usulans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
