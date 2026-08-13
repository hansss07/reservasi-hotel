-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 15 Des 2024 pada 07.38
-- Versi server: 8.0.30
-- Versi PHP: 8.2.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `reservasi_hotel`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `kamar`
--

CREATE TABLE `kamar` (
  `id` bigint UNSIGNED NOT NULL,
  `nomor_kamar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_kamar` enum('single','double','suite') COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` double NOT NULL,
  `status` enum('tersedia','sudah dipesan','perbaikan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tersedia',
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kamar`
--

INSERT INTO `kamar` (`id`, `nomor_kamar`, `type_kamar`, `harga`, `status`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'K101', 'single', 300000, 'tersedia', 'Kamar Single dirancang untuk kenyamanan satu tamu dengan suasana modern dan nyaman. Dilengkapi dengan satu tempat tidur ukuran single, meja kerja, TV layar datar, Wi-Fi gratis, dan kamar mandi pribadi dengan shower. Cocok untuk pelancong tunggal, wisatawan bisnis, atau kunjungan singkat.', 'kamar/avRRrSaMgsdaUeHs8DIoHY0iShT3BdqLWuVrceNs.jpg', '2024-12-14 00:52:31', '2024-12-14 00:52:31'),
(2, 'K201', 'double', 500000, 'tersedia', 'Kamar Double menawarkan ruang yang nyaman untuk dua tamu. Dilengkapi dengan satu tempat tidur ukuran queen atau dua tempat tidur single, area duduk, TV layar datar, Wi-Fi gratis, dan kamar mandi pribadi dengan shower atau bathtub. Ideal untuk pasangan, teman, atau keluarga kecil.', 'kamar/NvKCi2dgJbowu4mnsFbkqBgEKppNabexh6TA748Q.jpg', '2024-12-14 00:53:12', '2024-12-14 03:30:23'),
(3, 'K301', 'suite', 1000000, 'sudah dipesan', 'Kamar Suite menyediakan ruang mewah dengan desain elegan untuk pengalaman menginap yang istimewa. Dilengkapi dengan tempat tidur king-size, ruang tamu terpisah, TV layar datar, Wi-Fi gratis, minibar, dan kamar mandi luas dengan bathtub. Pilihan sempurna untuk tamu yang mencari kenyamanan dan privasi ekstra.', 'kamar/Kb6Qkf7vavYMwNSPMx0QfzPdtz1srCyNQ8a8aKon.jpg', '2024-12-14 00:53:47', '2024-12-14 02:03:33'),
(4, 'K102', 'single', 300000, 'tersedia', 'Kamar minimalis dengan suasana hangat, dilengkapi tempat tidur ukuran single, TV kabel, meja kerja, dan fasilitas mandi modern. Cocok untuk perjalanan singkat atau kunjungan bisnis.', 'kamar/iu1AfPRtwwq1RkfQAAhiM8iSMb1oobfJIeg9MPAh.jpg', '2024-12-14 15:41:53', '2024-12-14 16:16:00'),
(5, 'K202', 'double', 500000, 'tersedia', 'Dirancang untuk memberikan kenyamanan maksimal bagi dua tamu, kamar ini memiliki tempat tidur yang luas, meja kecil untuk bersantai, televisi, dan akses internet cepat. Ideal untuk liburan keluarga kecil atau pasangan.', 'kamar/vljRVsQB07zX3Gg8YRGkRduOez4MuWGeRMjGqK1Q.jpg', '2024-12-14 15:43:15', '2024-12-14 15:43:15'),
(6, 'K302', 'suite', 1000000, 'tersedia', 'Ruang yang ideal untuk tamu istimewa, Suite menawarkan tempat tidur besar, ruang duduk untuk bersantai, dan kamar mandi mewah. Fasilitas tambahan seperti layanan kamar 24 jam dan minibar juga tersedia.', 'kamar/dzv4owPp2f1OeAjeQ9AwSRzzA5R3IIOendKRh4Nm.jpg', '2024-12-14 15:44:30', '2024-12-14 15:44:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_user_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(7, '2024_12_13_172217_create_kamar_table', 2),
(10, '2024_12_14_081510_create_pembayaran_table', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` bigint UNSIGNED NOT NULL,
  `id_reservasi` bigint UNSIGNED NOT NULL,
  `metode_pembayaran` enum('bank','e-wallet','alfamart') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_pembayaran` double NOT NULL,
  `tgl_pembayaran` date NOT NULL,
  `status_pembayaran` enum('pending','berhasil','gagal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `id_reservasi`, `metode_pembayaran`, `jumlah_pembayaran`, `tgl_pembayaran`, `status_pembayaran`, `bukti_pembayaran`, `created_at`, `updated_at`) VALUES
(1, 1, 'bank', 1000000, '2024-12-14', 'berhasil', 'bukti_pembayaran/m0MIjRauLQI1PVM9quT6MMxIMXhveqXqNgFX2NN0.jpg', '2024-12-14 07:31:32', '2024-12-14 07:47:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservasi`
--

CREATE TABLE `reservasi` (
  `id` bigint UNSIGNED NOT NULL,
  `id_user` bigint UNSIGNED NOT NULL,
  `id_kamar` bigint UNSIGNED NOT NULL,
  `tgl_check_in` date NOT NULL,
  `tgl_check_out` date NOT NULL,
  `status` enum('pending','dikonfirmasi','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `reservasi`
--

INSERT INTO `reservasi` (`id`, `id_user`, `id_kamar`, `tgl_check_in`, `tgl_check_out`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 3, '2024-12-14', '2024-12-15', 'dikonfirmasi', '2024-12-14 02:03:33', '2024-12-14 07:47:43'),
(2, 2, 2, '2024-12-17', '2024-12-20', 'dibatalkan', '2024-12-14 03:28:56', '2024-12-14 03:30:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','customer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `nama`, `email`, `hp`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin1', 'admin@gmail.com', '081234567891', '$2y$10$.UlluMWvmP4vS0CFDHe86ejGsI0aPR5WAuwKOCKBIqtMzZaVLNcde', 'admin', '2024-12-13 08:29:25', '2024-12-13 08:29:25'),
(2, 'raihan', 'raihan@gmail.com', '081234567892', '$2y$10$eGBnlOzdpS9hYdPq.BtI7OQJbkBKKogYm4OSQjy7oS2jBY8HGlKBC', 'customer', '2024-12-13 08:29:25', '2024-12-13 08:29:25'),
(3, 'Agus', 'agus@gmail.com', '081234567892', '$2y$10$5gj5a7vvCpwlhLlMEGC6x.P0YfLI83vnlGSlleuXYrewchQWtuZoi', 'customer', '2024-12-14 16:12:03', '2024-12-14 16:12:03'),
(4, 'Wati', 'wati@gmail.com', '08987654321', '$2y$10$I7Lx/WVpCJm1TvsnsVqLi.D/hAYPKWj7NEBT3tFcM6.bEuMSwBNd2', 'customer', '2024-12-14 16:13:02', '2024-12-14 16:13:02');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kamar_nomor_kamar_unique` (`nomor_kamar`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pembayaran_id_reservasi_foreign` (`id_reservasi`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_id_reservasi_foreign` FOREIGN KEY (`id_reservasi`) REFERENCES `reservasi` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
