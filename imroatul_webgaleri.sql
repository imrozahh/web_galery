-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 07, 2024 at 06:11 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `imroatul_webgaleri`
--

-- --------------------------------------------------------

--
-- Table structure for table `bank`
--

CREATE TABLE `bank` (
  `id` int(11) NOT NULL,
  `jenis_bank` varchar(60) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bank`
--

INSERT INTO `bank` (`id`, `jenis_bank`, `created_at`, `updated_at`) VALUES
(1, 'BANK JATIM', NULL, NULL),
(2, 'BRI', NULL, NULL),
(3, 'BNI', NULL, NULL),
(4, 'BCA', NULL, NULL),
(5, 'MANDIRI', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `detail_penjualan`
--

CREATE TABLE `detail_penjualan` (
  `id` int(11) NOT NULL,
  `penjualan_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `subtotal` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_penjualan`
--

INSERT INTO `detail_penjualan` (`id`, `penjualan_id`, `produk_id`, `subtotal`, `created_at`, `updated_at`) VALUES
(3, 3, 5, 600000, '2024-03-05 18:57:32', '2024-03-05 18:57:32'),
(5, 5, 5, 600000, '2024-03-05 19:09:19', '2024-03-05 19:09:19'),
(6, 6, 8, 600000, '2024-03-06 20:02:35', '2024-03-06 20:02:35'),
(7, 6, 7, 600000, '2024-03-06 20:02:35', '2024-03-06 20:02:35');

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
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(60) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(1, 'Flora', NULL, NULL),
(2, 'Fauna', NULL, NULL),
(3, 'Abstrak', NULL, NULL),
(4, 'Sosial', NULL, NULL),
(5, 'Historical', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` int(11) NOT NULL,
  `subtotal` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kirim`
--

CREATE TABLE `kirim` (
  `id` int(11) NOT NULL,
  `penjualan_id` int(11) NOT NULL,
  `bukti_kirim` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `kirim`
--
DELIMITER $$
CREATE TRIGGER `tkirim` AFTER INSERT ON `kirim` FOR EACH ROW BEGIN
UPDATE penjualan SET status = 'proses kirim' WHERE id = New.penjualan_id;
END
$$
DELIMITER ;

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_03_04_221344_create_permission_tables', 2);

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
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 6);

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
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `penjualan_id` int(11) NOT NULL,
  `bukti` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `penjualan_id`, `bukti`, `created_at`, `updated_at`) VALUES
(1, 3, 'img-bukti/LVe2tbvvAeRRbGjx0kR3HDRwFQPVRekoTEukdPJc.jpg', '2024-03-05 18:59:46', '2024-03-05 18:59:46'),
(2, 5, 'img-bukti/ifl3xXDRNWN0GSNRAR4aUTWMGDrRby4DnbTdNlgj.jpg', '2024-03-05 19:09:50', '2024-03-05 19:09:50'),
(3, 6, 'img-bukti/9FoQcyGsM3R9FuHvChwXEc2nosDxBf4HlarP02Ty.jpg', '2024-03-06 20:03:22', '2024-03-06 20:03:22');

--
-- Triggers `pembayaran`
--
DELIMITER $$
CREATE TRIGGER `tbayar` AFTER INSERT ON `pembayaran` FOR EACH ROW BEGIN
UPDATE penjualan SET status = 'konfirmasi' WHERE 
id = New.penjualan_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tgl_jual` date NOT NULL,
  `total` bigint(20) NOT NULL,
  `status` enum('belum bayar','batal','konfirmasi','sudah bayar','proses kirim','selesai') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penjualan`
--

INSERT INTO `penjualan` (`id`, `user_id`, `tgl_jual`, `total`, `status`, `created_at`, `updated_at`) VALUES
(1, 6, '2024-03-06', 620000, 'belum bayar', '2024-03-05 18:35:46', '2024-03-05 18:35:46'),
(2, 6, '2024-03-06', 620000, 'belum bayar', '2024-03-05 18:56:37', '2024-03-05 18:56:37'),
(3, 6, '2024-03-06', 620000, 'batal', '2024-03-06 02:02:39', '2024-03-05 19:02:39'),
(4, 6, '2024-03-06', 620000, 'belum bayar', '2024-03-05 19:04:58', '2024-03-05 19:04:58'),
(5, 6, '2024-03-06', 620000, 'selesai', '2024-03-06 02:18:44', '2024-03-05 19:18:44'),
(6, 2, '2024-03-07', 620000, 'batal', '2024-03-07 03:03:48', '2024-03-06 20:03:48');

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

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view_dashboard', 'web', '2024-03-04 15:37:47', '2024-03-04 15:37:47'),
(2, 'view_user', 'web', '2024-03-05 13:36:56', '2024-03-05 13:36:56'),
(3, 'view_penjualan', 'web', '2024-03-05 14:49:48', '2024-03-05 14:49:48');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama_produk` varchar(60) NOT NULL,
  `slug` varchar(70) NOT NULL,
  `image` varchar(100) NOT NULL,
  `harga` bigint(20) NOT NULL,
  `deskripsi` text NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `kategori_id`, `user_id`, `nama_produk`, `slug`, `image`, `harga`, `deskripsi`, `status`, `created_at`, `updated_at`) VALUES
(4, 1, 2, 'Alam liar', 'alam-liar', 'img-image/uf4zVZvbd0doawAFJ58VtD1DA2skVisJCfZN1rdv.jpg', 600000, '1200 x 2000 pixels\r\nBunga ini termasuk tanaman liar yang sangat indah.', 1, '2024-03-06 01:28:35', '2024-03-05 18:28:35'),
(5, 2, 2, 'Badak', 'badak', 'img-image/LumTvotKq2tOaiO7tcnKzhu4r92nBUmmIXnHWXgt.jpg', 600000, '200 x 500 pixels\r\nBadak adalah hewan yang kuat.', 1, '2024-03-06 01:28:32', '2024-03-05 18:28:32'),
(7, 1, 6, 'saranjana', 'resana-sana', 'img-image/r6Va7rWJTilcWA6YHhPUeAXyPEBFQ7StPSylH8Ra.jpg', 600000, 'saya sangat indah', 1, '2024-03-07 02:52:27', '2024-03-06 19:52:27'),
(8, 2, 6, 'Rusa', 'rusa', 'img-image/R1UdU2pJVJ0qGvLWABZR96VZ46cYx0op001wliKr.jpg', 600000, '1200 x 2000 pixels\r\nRusa adalah hewan yang liar.', 1, '2024-03-07 03:00:18', '2024-03-06 20:00:18');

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
(1, 'admin', 'web', '2024-03-04 15:28:06', '2024-03-04 15:28:06'),
(2, 'user', 'web', '2024-03-04 15:28:06', '2024-03-04 15:28:06');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(2, 1),
(3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` int(11) NOT NULL,
  `ulasan` text NOT NULL,
  `suka` int(11) NOT NULL,
  `tidaksuka` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bank_id` int(11) NOT NULL,
  `virtual_account` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `profile` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `notelp` varchar(13) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('admin','user') NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `bank_id`, `virtual_account`, `name`, `profile`, `alamat`, `notelp`, `email`, `email_verified_at`, `password`, `level`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, '08887654632', 'Saya admin', '1.jpg', 'jl. Kencana wungu', '0838234832343', 'admin@gmail.com', NULL, '$2y$12$85F4nFjEH3LQYvVepS73QOtxteH8CVzj.BBvviSi.wPeUegORL/GK', 'admin', NULL, NULL, NULL),
(2, 2, '08887654632', 'Imroatul Azizah', 'img-profile/uNZGaxn2Bb6TfwOm9DwYqGJQLLNqxyOz056WcXcB.png', 'jl. Kencana wungu', '08885137009', 'aimroatul179@gmail.com', NULL, '$2y$12$xeZXd98Ka95CAt9yhnFRG..0.Dj1NtHKWh8mv.0Bsj05vdL10FB9q', 'user', NULL, NULL, '2024-03-05 14:34:26'),
(6, 1, '990009902934', 'wafiq azizah', 'img-profile/st1ZQFnpS8Q5R2HgkeLOK8oc34RKzXgI3khNueQf.png', 'Jl. Kencana, Wungu, Indonesia', '089768546897', 'waviqazizah09@gmail.com', NULL, '$2y$12$E1pAJOTiaUHbCCNf26cE.OVI0qnRC4WmoloHGtvCFYHmJ.IO/sw9e', 'user', NULL, '2024-03-05 18:28:08', '2024-03-05 18:28:08');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vdetail`
-- (See below for the actual view)
--
CREATE TABLE `vdetail` (
`id` int(11)
,`penjualan_id` int(11)
,`id_pemilik_transaksi` bigint(20) unsigned
,`name` varchar(255)
,`email` varchar(255)
,`tgl_jual` date
,`total` bigint(20)
,`status` enum('belum bayar','batal','konfirmasi','sudah bayar','proses kirim','selesai')
,`produk_id` int(11)
,`kategori_id` int(11)
,`nama_kategori` varchar(60)
,`id_pemilik_barang` bigint(20) unsigned
,`nama_produk` varchar(60)
,`slug` varchar(70)
,`image` varchar(100)
,`deskripsi` text
,`subtotal` bigint(20)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vkeranjang`
-- (See below for the actual view)
--
CREATE TABLE `vkeranjang` (
`id` int(11)
,`id_pemilik_keranjang` bigint(20) unsigned
,`name` varchar(255)
,`produk_id` int(11)
,`kategori_id` int(11)
,`nama_kategori` varchar(60)
,`id_pemilik_barang` bigint(20) unsigned
,`nama_produk` varchar(60)
,`slug` varchar(70)
,`image` varchar(100)
,`deskripsi` text
,`subtotal` bigint(20)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vulasan`
-- (See below for the actual view)
--
CREATE TABLE `vulasan` (
`id` int(11)
,`id_pemilik_ulasan` bigint(20) unsigned
,`produk_id` int(11)
,`id_pemilik_barang` bigint(20) unsigned
,`ulasan` text
,`suka` int(11)
,`tidaksuka` int(11)
);

-- --------------------------------------------------------

--
-- Structure for view `vdetail`
--
DROP TABLE IF EXISTS `vdetail`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vdetail`  AS SELECT `detail_penjualan`.`id` AS `id`, `detail_penjualan`.`penjualan_id` AS `penjualan_id`, `penjualan`.`user_id` AS `id_pemilik_transaksi`, `users`.`name` AS `name`, `users`.`email` AS `email`, `penjualan`.`tgl_jual` AS `tgl_jual`, `penjualan`.`total` AS `total`, `penjualan`.`status` AS `status`, `detail_penjualan`.`produk_id` AS `produk_id`, `produk`.`kategori_id` AS `kategori_id`, `kategori`.`nama_kategori` AS `nama_kategori`, `produk`.`user_id` AS `id_pemilik_barang`, `produk`.`nama_produk` AS `nama_produk`, `produk`.`slug` AS `slug`, `produk`.`image` AS `image`, `produk`.`deskripsi` AS `deskripsi`, `detail_penjualan`.`subtotal` AS `subtotal` FROM ((((`produk` join `detail_penjualan` on(`detail_penjualan`.`produk_id` = `produk`.`id`)) join `kategori` on(`produk`.`kategori_id` = `kategori`.`id`)) join `users` on(`produk`.`user_id` = `users`.`id`)) join `penjualan` on(`detail_penjualan`.`penjualan_id` = `penjualan`.`id`))  ;

-- --------------------------------------------------------

--
-- Structure for view `vkeranjang`
--
DROP TABLE IF EXISTS `vkeranjang`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vkeranjang`  AS SELECT `keranjang`.`id` AS `id`, `keranjang`.`user_id` AS `id_pemilik_keranjang`, `users`.`name` AS `name`, `keranjang`.`produk_id` AS `produk_id`, `produk`.`kategori_id` AS `kategori_id`, `kategori`.`nama_kategori` AS `nama_kategori`, `produk`.`user_id` AS `id_pemilik_barang`, `produk`.`nama_produk` AS `nama_produk`, `produk`.`slug` AS `slug`, `produk`.`image` AS `image`, `produk`.`deskripsi` AS `deskripsi`, `keranjang`.`subtotal` AS `subtotal` FROM (((`produk` join `keranjang` on(`keranjang`.`produk_id` = `produk`.`id`)) join `kategori` on(`produk`.`kategori_id` = `kategori`.`id`)) join `users` on(`produk`.`user_id` = `users`.`id`))  ;

-- --------------------------------------------------------

--
-- Structure for view `vulasan`
--
DROP TABLE IF EXISTS `vulasan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vulasan`  AS SELECT `ulasan`.`id` AS `id`, `ulasan`.`user_id` AS `id_pemilik_ulasan`, `ulasan`.`produk_id` AS `produk_id`, `produk`.`user_id` AS `id_pemilik_barang`, `ulasan`.`ulasan` AS `ulasan`, `ulasan`.`suka` AS `suka`, `ulasan`.`tidaksuka` AS `tidaksuka` FROM (`produk` join `ulasan` on(`ulasan`.`produk_id` = `produk`.`id`))  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bank`
--
ALTER TABLE `bank`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penjualan_id` (`penjualan_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `kirim`
--
ALTER TABLE `kirim`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penjualan_id` (`penjualan_id`);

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
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penjualan_id` (`penjualan_id`);

--
-- Indexes for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`),
  ADD KEY `user_id` (`user_id`);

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
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `bank_id` (`bank_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bank`
--
ALTER TABLE `bank`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kirim`
--
ALTER TABLE `kirim`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD CONSTRAINT `detail_penjualan_ibfk_1` FOREIGN KEY (`penjualan_id`) REFERENCES `penjualan` (`id`),
  ADD CONSTRAINT `detail_penjualan_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`);

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`);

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
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_2` FOREIGN KEY (`penjualan_id`) REFERENCES `penjualan` (`id`);

--
-- Constraints for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`),
  ADD CONSTRAINT `produk_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`),
  ADD CONSTRAINT `ulasan_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`bank_id`) REFERENCES `bank` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
