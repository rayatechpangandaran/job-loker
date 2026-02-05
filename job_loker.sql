-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 05, 2026 at 05:50 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `job_loker`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_webs`
--

CREATE TABLE `about_webs` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `vision` text COLLATE utf8mb4_unicode_ci,
  `mission` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about_webs`
--

INSERT INTO `about_webs` (`id`, `title`, `description`, `vision`, `mission`, `created_at`, `updated_at`) VALUES
(1, 'Tentang Kami', 'Kami adalah platform lowongan kerja yang menghubungkan pencari kerja dengan perusahaan dari berbagai industri. Melalui sistem yang mudah digunakan dan informasi lowongan yang selalu diperbarui, kami membantu talenta terbaik menemukan peluang karier yang sesuai dengan keahlian dan minat mereka.\r\n\r\nDi sisi lain, kami juga mendukung perusahaan dalam menemukan kandidat yang tepat secara cepat, efisien, dan terpercaya.', 'Menjadi platform pencarian kerja terpercaya yang membantu menciptakan kesempatan kerja yang lebih luas dan berkualitas.', 'Menyediakan informasi lowongan kerja yang akurat dan terkini\r\n\r\nMempermudah pencari kerja dalam menemukan karier yang sesuai\r\n\r\nMembantu perusahaan mendapatkan kandidat terbaik secara efisien\r\n\r\nMembangun ekosistem rekrutmen yang transparan dan profesional', '2026-02-05 04:46:51', '2026-02-05 04:49:01');

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `author_id` bigint UNSIGNED NOT NULL,
  `views` bigint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `slug`, `content`, `thumbnail`, `status`, `author_id`, `views`, `created_at`, `updated_at`, `published_at`) VALUES
(2, 'Ada hiu di pangandaran ?', 'ada-hiu-di-pangandaran', 'Masa iya ada hiu di pangandaran, ternyata ada di pantai timur ada 13 hiu', 'thumbnails/H4RxpQkxWw9C0QWbW5wVCZiQHNI7XduQuMdAo3Cp.jpg', 'published', 3, 42, '2026-02-02 19:31:06', '2026-02-05 02:39:10', NULL),
(3, 'Fenomena Hiu Muncul di Perairan Pangandaran', 'fenomena-hiu-muncul-di-perairan-pangandaran', 'Warga dan wisatawan di kawasan Pantai Pangandaran dikejutkan dengan kemunculan seekor hiu yang terlihat berenang tidak jauh dari bibir pantai. Kejadian tersebut terekam oleh beberapa pengunjung dan dengan cepat menyebar luas di media sosial. Banyak yang awalnya mengira video tersebut hanyalah rekayasa, namun pihak berwenang memastikan bahwa kemunculan hiu tersebut memang benar terjadi.\r\n\r\nMenurut keterangan dari pihak Balai Konservasi Sumber Daya Alam (BKSDA), kemunculan hiu di perairan dangkal bisa disebabkan oleh perubahan arus laut, suhu air, atau ketersediaan makanan di habitat aslinya. Meskipun demikian, masyarakat diimbau untuk tetap tenang dan tidak melakukan tindakan yang dapat membahayakan diri sendiri maupun satwa tersebut. Pihak terkait juga telah meningkatkan pengawasan demi memastikan keselamatan wisatawan.', 'thumbnails/W2n0NkhHiWZyxIQQw7ogKMfQTFoD2bwKaXoLppbq.jpg', 'published', 3, 2, '2026-02-03 01:36:23', '2026-02-03 02:47:48', NULL),
(4, 'Pantai Pangandaran Tetap Ramai Meski Cuaca Kurang Bersahabat', 'pantai-pangandaran-tetap-ramai-meski-cuaca-kurang-bersahabat', 'Meski cuaca di kawasan Pangandaran beberapa hari terakhir terpantau mendung dan hujan ringan, jumlah wisatawan yang berkunjung ke pantai masih tergolong tinggi. Banyak pengunjung tetap menikmati suasana pantai dengan berjalan santai, berfoto, dan mencicipi kuliner khas pesisir.\r\n\r\nPengelola wisata setempat menyebutkan bahwa lonjakan kunjungan ini didorong oleh libur akhir pekan dan promosi wisata daerah. Pihak pengelola juga menegaskan bahwa keselamatan wisatawan tetap menjadi prioritas utama dengan meningkatkan pengawasan di beberapa titik rawan.', 'thumbnails/vIxbLbehNDxZWMuY8F3BuOBBZvAA7UX3UYI0ZqX7.jpg', 'published', 3, 0, '2026-02-03 01:39:18', '2026-02-03 01:39:18', NULL),
(5, 'Nelayan Lokal Keluhkan Hasil Tangkapan Menurun', 'nelayan-lokal-keluhkan-hasil-tangkapan-menurun', 'Sejumlah nelayan di Pangandaran mengeluhkan menurunnya hasil tangkapan ikan dalam beberapa minggu terakhir. Kondisi cuaca yang tidak menentu serta perubahan arus laut disebut menjadi faktor utama penyebab berkurangnya jumlah ikan yang berhasil ditangkap.\r\n\r\nPara nelayan berharap adanya dukungan dari pemerintah daerah, baik berupa bantuan alat tangkap maupun informasi cuaca yang lebih akurat. Dengan dukungan tersebut, nelayan diharapkan dapat kembali melaut dengan aman dan memperoleh hasil yang optimal.\r\n\r\ntest doang nyoba edit', 'thumbnails/DftPrCHmlJpVBONaOqnyaLzmlgz1MnyVa3geXEPW.jpg', 'published', 3, 9, '2026-02-03 01:39:55', '2026-02-05 04:13:51', NULL),
(6, 'UMKM Kuliner Pantai Pangandaran Bangkit Pasca Liburan', 'umkm-kuliner-pantai-pangandaran-bangkit-pasca-liburan', 'Pelaku UMKM kuliner di sekitar Pantai Pangandaran mulai merasakan peningkatan pendapatan setelah masa liburan. Banyak wisatawan yang berburu makanan khas laut seperti ikan bakar, udang, dan aneka olahan seafood lainnya.\r\n\r\nPara pedagang berharap tren positif ini dapat terus berlanjut, terutama dengan adanya berbagai agenda wisata yang direncanakan oleh pemerintah daerah. Selain meningkatkan ekonomi lokal, geliat UMKM juga menjadi daya tarik tersendiri bagi wisatawan.', 'thumbnails/vVHJ3nBZ8BLeF0RH1zadNcK8nIYpFFA73UskP31A.jpg', 'published', 3, 13, '2026-02-03 01:40:52', '2026-02-05 04:12:34', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `article_bookmarks`
--

CREATE TABLE `article_bookmarks` (
  `id` bigint UNSIGNED NOT NULL,
  `article_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `article_bookmarks`
--

INSERT INTO `article_bookmarks` (`id`, `article_id`, `user_id`, `created_at`, `updated_at`) VALUES
(2, 2, 3, '2026-02-02 20:50:47', '2026-02-02 20:50:47'),
(3, 5, 6, '2026-02-03 03:12:42', '2026-02-03 03:12:42');

-- --------------------------------------------------------

--
-- Table structure for table `article_likes`
--

CREATE TABLE `article_likes` (
  `id` bigint UNSIGNED NOT NULL,
  `article_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `article_likes`
--

INSERT INTO `article_likes` (`id`, `article_id`, `user_id`, `created_at`, `updated_at`) VALUES
(4, 2, 3, '2026-02-02 20:50:45', '2026-02-02 20:50:45'),
(6, 2, 6, '2026-02-03 03:12:51', '2026-02-03 03:12:51'),
(7, 6, 6, '2026-02-03 12:46:26', '2026-02-03 12:46:26');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 'Bangga Sumarna', 'superadmin@gmail.com', 'iuhkj', 'dtr', 1, '2026-02-02 02:32:57', '2026-02-02 03:15:23');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint UNSIGNED NOT NULL,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `slug`, `is_active`, `order`, `created_at`, `updated_at`) VALUES
(3, 'Web ini buat apa?', 'buat cari pekerjaan', 'web-ini-buat-apa', 1, 1, '2026-02-02 02:23:47', '2026-02-02 18:29:27'),
(7, 'Cara Login gimana?', 'Gatau aku juga', 'cara-login-gimana', 1, 2, '2026-02-02 04:13:10', '2026-02-02 04:13:10');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_30_151055_create_sessions_table', 2),
(5, '2026_02_02_081357_create_contacts_table', 3),
(6, '2026_02_02_084532_create_faqs_table', 4),
(7, '2026_02_02_081040_create_kontaks_table', 5),
(9, '2026_02_02_103048_create_about_webs_table', 6),
(10, '2026_02_03_013939_create_articles_table', 7),
(11, '2026_02_03_014013_create_article_likes_table', 8),
(12, '2026_02_03_014022_create_article_bookmarks_table', 8),
(13, '2026_02_03_015502_create_mitra_usaha_table', 8),
(14, '2026_02_03_202834_create_tb_lowongan_table', 9),
(15, '2026_02_03_203108_create_tb_lamaran_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `mitra_usaha`
--

CREATE TABLE `mitra_usaha` (
  `usaha_id` bigint UNSIGNED NOT NULL,
  `nama_bisnis_usaha` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_perusahaan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_usaha` enum('PT','CV','Hotel','UMKM') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_penanggung_jawab` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_wa` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_lengkap` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kota` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bidang_usaha` enum('Kuliner','Jasa','Manufaktur','Retail') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jml_karyawan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nib` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner_logo_usaha` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti_usaha` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_verify` tinyint(1) NOT NULL DEFAULT '0',
  `verify_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mitra_usaha`
--

INSERT INTO `mitra_usaha` (`usaha_id`, `nama_bisnis_usaha`, `deskripsi_perusahaan`, `jenis_usaha`, `nama_penanggung_jawab`, `email`, `no_wa`, `alamat_lengkap`, `kota`, `bidang_usaha`, `jml_karyawan`, `nib`, `banner_logo_usaha`, `bukti_usaha`, `is_verify`, `verify_at`, `created_at`, `updated_at`) VALUES
(2, 'PT Indomart Cikembulan', 'dengan diterimanya penghargaan “Perusahaan Waralaba Unggul tahun 2003″ dari Presiden Republik Indonesia, Megawati Soekarnoputri.\r\n\r\n \r\n\r\nUntuk kedua kalinya, Indomaret menerima penghargaan Waralaba Indonesia pada tahun 2016 Kategori Waralaba Utama yang diserahkan oleh Presiden Republik Indonesia, Joko Widodo.\r\n\r\n \r\n\r\nMasyarakat pun mengakui potensi model bisnis waralaba Indomaret yaitu bergabungnya 5.793 terwaralaba, baik perorangan maupun badan hukum. Berbagai kemudahan dan harga hemat yang ditawarkan menjadikan Indomaret sebagai pilihan konsumen, dengan lebih dari 225 juta transaksi belanja per bulan.', 'PT', 'Ashari', 'programbotak@gmail.com', '082115249559', 'Jl. Raya Cikembulan Sidomulih, Cijulang, Cijulang, Kondangjajar, Ciamis, Pangandaran Regency, West Java 46394', 'Pangandaran', 'Retail', '6-20', '0', '', 'bukti-usaha/jcuaz94PxgXJRtqURYPxEomAzJDXRQnFUlT0M5Ma.png', 1, '2026-02-03 10:18:12', '2026-02-02 20:02:17', '2026-02-04 03:18:40');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Oime2Fi1gqzN9UYhGqsuPKILPjl8x2VBtpfe4hSA', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQmJXb0U1MTU3SVZOSks5YkZCVGV0TFRSSnR6aGVhZWxsd0pyNVV3aiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjU6Imh0dHA6Ly91bnZpY3RvcmlvdXMtbm9ucmVnZW5lcmF0aXZlbHktc2FtYXJhLm5ncm9rLWZyZWUuZGV2L2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mzt9', 1769997700),
('Wz8eB4GMtCx8e3t9CIh3Nvn730EzhLAyEhAx9PTM', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic0NSa1Z6eVFOb1VvMVdxNG5zY1NDaFRob1d5dXRVcG1qSFN2UElwZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjU6Imh0dHA6Ly91bnZpY3RvcmlvdXMtbm9ucmVnZW5lcmF0aXZlbHktc2FtYXJhLm5ncm9rLWZyZWUuZGV2L2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769997061),
('YAw7chhsfZTcCjw363ESlX1G9eKe5Gy72fcGlMJX', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoielE0N0U1N2tRdUpEeVRCT3NqUERnV3V1T3FhUng2MEFSR25ZSUNTNyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo4MDoiaHR0cDovL3VudmljdG9yaW91cy1ub25yZWdlbmVyYXRpdmVseS1zYW1hcmEubmdyb2stZnJlZS5kZXYvc3VwZXJhZG1pbi9kYXNoYm9hcmQiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czo2NToiaHR0cDovL3VudmljdG9yaW91cy1ub25yZWdlbmVyYXRpdmVseS1zYW1hcmEubmdyb2stZnJlZS5kZXYvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1769997707);

-- --------------------------------------------------------

--
-- Table structure for table `tb_lamaran`
--

CREATE TABLE `tb_lamaran` (
  `id` bigint UNSIGNED NOT NULL,
  `lowongan_id` bigint UNSIGNED NOT NULL,
  `pelamar_id` bigint UNSIGNED NOT NULL,
  `status` enum('Dikirim','Dilihat','Diproses','Ditolak','Diterima') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Dikirim',
  `cv` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_lowongan`
--

CREATE TABLE `tb_lowongan` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `perusahaan_id` bigint UNSIGNED NOT NULL,
  `kategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_pekerjaan` enum('Fulltime','Parttime','Magang','Freelance','Kontrak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Fulltime',
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kualifikasi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gaji_min` decimal(15,2) DEFAULT NULL,
  `gaji_max` decimal(15,2) DEFAULT NULL,
  `jumlah_lowongan` int NOT NULL DEFAULT '1',
  `deadline` date NOT NULL,
  `status` enum('Draft','Publish','Ditutup') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Draft',
  `created_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('superadmin','admin_usaha','pelamar') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pelamar',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `verification_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_token_expired_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `nama`, `email`, `password`, `provider`, `provider_id`, `avatar`, `role`, `is_active`, `verification_code`, `email_verified_at`, `last_login_at`, `remember_token`, `reset_token`, `reset_token_expired_at`, `created_at`, `updated_at`) VALUES
(1, 'Arya Wiguna', 'aryawgn091202@gmail.com', '$2y$12$ITMpINumBTD.DDxbdP.6lOzthC.yqk/mEt9Mbx3DBGYXaanuxqmBi', 'google', '114231187598899745004', 'https://lh3.googleusercontent.com/a/ACg8ocID3k6lgIRPXNltwweXQCgty1BmDYV59MAXsTfHSKjpBfTvTn-a=s96-c', 'pelamar', 1, NULL, '2026-02-03 00:40:57', NULL, NULL, NULL, NULL, '2026-01-30 08:59:15', '2026-02-03 00:40:57'),
(3, 'Super Admin', 'rayatechpangandaran@gmail.com', '$2y$12$a6Av1W599RtLalL1M7mfouh4CrTBuou.EMFPIQlrcCATtPrrSUwye', 'local', NULL, 'assets/img/avatar-default.jpg', 'superadmin', 1, NULL, NULL, NULL, 'MzujjxyNpBSlEC7zl6XpJl88MCjhJTsGA9ciba0eExZpoIH40WyCuf7TAc9A', NULL, NULL, '2026-01-31 22:09:54', '2026-01-31 22:09:54'),
(4, 'Tugas Bangga', 'tugasbangga@gmail.com', '$2y$12$q028zFdoaiD49oLaXWkyZOY1VVOe1hfSzxTCflwaGz2bxCn9g1106', 'google', '114574974434989977551', 'https://lh3.googleusercontent.com/a/ACg8ocJv4R7BqcTwRHDCS7p3G3YzpSRLC0apCte5oqGkIyfjVlrdeg=s96-c', 'pelamar', 1, NULL, '2026-02-01 22:44:19', NULL, NULL, NULL, NULL, '2026-02-01 22:44:19', '2026-02-01 22:44:19'),
(5, 'Bangga Sumarna', 'bangga.sumarnaa@gmail.com', '$2y$12$GKar1YKAkJsGI37y23Dt5.2JcB35stOsPzIK9lIRzW168Q.ToGCRS', 'google', '106333089261983253740', 'https://lh3.googleusercontent.com/a/ACg8ocLtIJW2rP0-bhx00xaRpykkuFhF2l8RfMQDVnZb2Z-ftHTdwFU=s96-c', 'pelamar', 1, NULL, '2026-02-01 23:00:43', NULL, NULL, NULL, NULL, '2026-02-01 23:00:44', '2026-02-01 23:00:44'),
(6, 'Ryand Arul Priyatna', 'ryandarulpriyatna@gmail.com', '$2y$12$VLVFEuTVJiHoT18KJzrCWOV8LNpGSqlTN7.pUFVXJ6nvJ.kB9ZzBG', 'google', '114737943649173543439', 'https://lh3.googleusercontent.com/a/ACg8ocIfZA4kRenLnr5V3KjS1R-By2sWpzbQgJZlc7HCMkjBHthDXvU=s96-c', 'pelamar', 1, NULL, '2026-02-03 13:19:21', NULL, NULL, NULL, NULL, '2026-02-02 00:20:43', '2026-02-03 13:19:21'),
(7, 'Bangga Sumarna', 'bangga.boy563@gmail.com', '$2y$12$UZcFRZRUgLQOi50oL06DcuGxcT.YTmzjYayqTKx5JCQBvqhFqxwT.', 'google', '112930162186801366592', 'https://lh3.googleusercontent.com/a/ACg8ocJZByv6skwaBpJwRBXzpTWNrcbzZ76CRq_IcOaRCqsG0uF4-K2CWA=s96-c', 'pelamar', 1, NULL, '2026-02-05 04:24:56', NULL, NULL, NULL, NULL, '2026-02-02 02:39:15', '2026-02-05 04:24:56'),
(12, 'fadhly raynaldi', 'avaacoustic@gmail.com', '$2y$12$t5TceGXEZTjFuR36zUMFeeHmg8WZX2CF9vaMANQsDV2IyhcXyfvDe', NULL, NULL, NULL, 'pelamar', 1, NULL, '2026-02-02 03:44:38', NULL, NULL, NULL, NULL, '2026-02-02 03:44:11', '2026-02-03 00:29:21'),
(13, 'Arul Mutholib', 'ryandarulpriyatna53@gmail.com', '$2y$12$uviOqCxPW99SX8tJU3Hr2u.eQ95sxDdY3VcYlmc1dM.vBYGppkwZa', NULL, NULL, NULL, 'pelamar', 1, '496282', NULL, NULL, NULL, NULL, NULL, '2026-02-02 04:16:09', '2026-02-02 04:16:09'),
(14, 'Arul Mutholib', 'ryandarulp@gmail.com', '$2y$12$4DC6jQv4eu/OOomtFWW/gOH8mHL8kkDahqQj7AuGqo2cPgJosCUTi', NULL, NULL, NULL, 'pelamar', 1, NULL, '2026-02-02 04:18:56', NULL, NULL, NULL, NULL, '2026-02-02 04:18:13', '2026-02-02 04:18:56'),
(19, 'PT Indomart Cikembulan', 'programbotak@gmail.com', '$2y$12$WJUOZaiwL.ZRfQ5SDCc/7uzpJ5rDxcXy/yFosRYOzH7lbl7qsDbc.', 'google', '117507717141569606110', 'https://lh3.googleusercontent.com/a/ACg8ocLpfl52PWyvLQtAmlcTWQ-OEff5DscvGkmcZ56w3bJsoRpavm0=s96-c', 'admin_usaha', 1, NULL, '2026-02-03 00:52:55', NULL, 'eTwJhJLF1KyeNCj9YkZE3jI3Tmv9E7CReehHr4JDJKiGNsXwfWwSJ7dP1JwD', NULL, NULL, '2026-02-02 23:29:22', '2026-02-03 00:56:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_webs`
--
ALTER TABLE `about_webs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `articles_slug_unique` (`slug`),
  ADD KEY `articles_author_id_foreign` (`author_id`);

--
-- Indexes for table `article_bookmarks`
--
ALTER TABLE `article_bookmarks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `article_bookmarks_article_id_user_id_unique` (`article_id`,`user_id`),
  ADD KEY `article_bookmarks_user_id_foreign` (`user_id`);

--
-- Indexes for table `article_likes`
--
ALTER TABLE `article_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `article_likes_article_id_user_id_unique` (`article_id`,`user_id`),
  ADD KEY `article_likes_user_id_foreign` (`user_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `faqs_slug_unique` (`slug`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mitra_usaha`
--
ALTER TABLE `mitra_usaha`
  ADD PRIMARY KEY (`usaha_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tb_lamaran`
--
ALTER TABLE `tb_lamaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tb_lamaran_lowongan_id_foreign` (`lowongan_id`),
  ADD KEY `tb_lamaran_pelamar_id_foreign` (`pelamar_id`),
  ADD KEY `tb_lamaran_status_index` (`status`);

--
-- Indexes for table `tb_lowongan`
--
ALTER TABLE `tb_lowongan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tb_lowongan_slug_unique` (`slug`),
  ADD KEY `tb_lowongan_perusahaan_id_foreign` (`perusahaan_id`),
  ADD KEY `tb_lowongan_created_by_foreign` (`created_by`),
  ADD KEY `tb_lowongan_status_index` (`status`),
  ADD KEY `tb_lowongan_deadline_index` (`deadline`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_provider_provider_id_index` (`provider`,`provider_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_webs`
--
ALTER TABLE `about_webs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `article_bookmarks`
--
ALTER TABLE `article_bookmarks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `article_likes`
--
ALTER TABLE `article_likes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `mitra_usaha`
--
ALTER TABLE `mitra_usaha`
  MODIFY `usaha_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_lamaran`
--
ALTER TABLE `tb_lamaran`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_lowongan`
--
ALTER TABLE `tb_lowongan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `article_bookmarks`
--
ALTER TABLE `article_bookmarks`
  ADD CONSTRAINT `article_bookmarks_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `article_bookmarks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `article_likes`
--
ALTER TABLE `article_likes`
  ADD CONSTRAINT `article_likes_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `article_likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tb_lamaran`
--
ALTER TABLE `tb_lamaran`
  ADD CONSTRAINT `tb_lamaran_lowongan_id_foreign` FOREIGN KEY (`lowongan_id`) REFERENCES `tb_lowongan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_lamaran_pelamar_id_foreign` FOREIGN KEY (`pelamar_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_lowongan`
--
ALTER TABLE `tb_lowongan`
  ADD CONSTRAINT `tb_lowongan_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_lowongan_perusahaan_id_foreign` FOREIGN KEY (`perusahaan_id`) REFERENCES `mitra_usaha` (`usaha_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
