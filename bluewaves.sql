-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 10 Des 2025 pada 04.29
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bluewaves`
--

DELIMITER $$
--
-- Prosedur
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `get_dashboard_stats` ()   BEGIN
    SELECT COUNT(*) as today_orders,
           SUM(CASE WHEN status = 'success' THEN harga ELSE 0 END) as today_revenue
    FROM topup
    WHERE DATE(tanggal) = CURDATE();
    
    SELECT COUNT(*) as total_orders,
           SUM(harga) as total_revenue,
           AVG(harga) as avg_order_value
    FROM topup;
    
    SELECT 
        status,
        COUNT(*) as count,
        SUM(harga) as total_amount
    FROM topup
    GROUP BY status;
    
    SELECT 
        game,
        COUNT(*) as order_count,
        SUM(harga) as revenue
    FROM topup
    GROUP BY game
    ORDER BY revenue DESC
    LIMIT 10;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `get_user_transactions` (IN `p_user_id` INT, IN `p_limit` INT, IN `p_offset` INT)   BEGIN
    SELECT 
        t.*,
        g.game_name,
        p.product_name,
        pm.method_name as payment_method_name
    FROM topup t
    LEFT JOIN games g ON t.game = g.game_code
    LEFT JOIN produk p ON t.produk = p.product_code
    LEFT JOIN payment_methods pm ON t.payment_method = pm.method_code
    WHERE t.id_akun = p_user_id
    ORDER BY t.tanggal DESC
    LIMIT p_limit OFFSET p_offset;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `update_expired_orders` ()   BEGIN
    UPDATE topup 
    SET status = 'expired'
    WHERE status IN ('waiting', 'pending') 
    AND expired_time < NOW();
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `game_name` varchar(100) NOT NULL,
  `game_code` varchar(50) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `games`
--

INSERT INTO `games` (`id`, `game_name`, `game_code`, `icon`, `description`, `is_active`, `created_at`) VALUES
(1, 'Mobile Legends', 'MLBB', NULL, 'Mobile Legends: Bang Bang', 1, '2025-12-05 03:39:34'),
(2, 'Free Fire', 'FF', NULL, 'Free Fire Battlegrounds', 1, '2025-12-05 03:39:34'),
(3, 'PUBG Mobile', 'PUBGM', NULL, 'PUBG Mobile', 1, '2025-12-05 03:39:34'),
(4, 'Valorant', 'VAL', NULL, 'Valorant', 1, '2025-12-05 03:39:34'),
(5, 'Genshin Impact', 'GENSHIN', NULL, 'Genshin Impact', 1, '2025-12-05 03:39:34'),
(6, 'Honkai Star Rail', 'HSR', NULL, 'Honkai Star Rail', 1, '2025-12-05 03:39:34'),
(7, 'League of Legends', 'LOL', NULL, 'League of Legends', 1, '2025-12-05 03:39:34'),
(8, 'Dota 2', 'DOTA2', NULL, 'Dota 2', 1, '2025-12-05 03:39:34'),
(9, 'Call of Duty Mobile', 'CODM', NULL, 'Call of Duty Mobile', 1, '2025-12-05 03:39:34'),
(10, 'Roblox', 'ROBLOX', NULL, 'Roblox', 1, '2025-12-05 03:39:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','error') DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` int(11) NOT NULL,
  `method_name` varchar(50) NOT NULL,
  `method_code` varchar(50) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `icon` varchar(255) DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `fee_percentage` decimal(5,2) DEFAULT 0.00,
  `min_amount` decimal(10,0) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `method_name`, `method_code`, `is_active`, `icon`, `instructions`, `fee_percentage`, `min_amount`, `created_at`) VALUES
(1, 'QRIS', 'QRIS', 1, 'qris.png', 'Scan QRIS menggunakan aplikasi e-wallet atau mobile banking Anda', 0.00, 0, '2025-12-05 03:46:17'),
(2, 'Bank BCA', 'BCA', 1, 'bca.png', 'Transfer ke BCA 1234567890 a.n BlueWave Store', 0.00, 0, '2025-12-05 03:46:17'),
(3, 'Bank BRI', 'BRI', 1, 'bri.png', 'Transfer ke BRI 0987654321 a.n BlueWave Store', 0.00, 0, '2025-12-05 03:46:17'),
(4, 'Bank Mandiri', 'MANDIRI', 1, 'mandiri.png', 'Transfer ke Mandiri 1122334455 a.n BlueWave Store', 0.00, 0, '2025-12-05 03:46:17'),
(5, 'DANA', 'DANA', 1, 'dana.png', 'Transfer ke DANA 085731189298 a.n BlueWave Store', 0.00, 0, '2025-12-05 03:46:17'),
(6, 'OVO', 'OVO', 1, 'ovo.png', 'Transfer ke OVO 085731189298 a.n BlueWave Store', 0.00, 0, '2025-12-05 03:46:17'),
(7, 'Gopay', 'GOPAY', 1, 'gopay.png', 'Transfer ke Gopay 085731189298 a.n BlueWave Store', 0.00, 0, '2025-12-05 03:46:17'),
(8, 'ShopeePay', 'SHOPEEPAY', 1, 'shopeepay.png', 'Transfer ke ShopeePay 085731189298 a.n BlueWave Store', 0.00, 0, '2025-12-05 03:46:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_code` varchar(50) NOT NULL,
  `harga` decimal(10,0) NOT NULL,
  `currency` varchar(10) DEFAULT 'IDR',
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `stock` int(11) DEFAULT -1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `game_id`, `product_name`, `product_code`, `harga`, `currency`, `description`, `is_active`, `stock`, `created_at`) VALUES
(1, 1, '5 Diamond', 'MLBB-5', 1500, 'IDR', '5 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(2, 1, '12 Diamond', 'MLBB-12', 3000, 'IDR', '12 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(3, 1, '28 Diamond', 'MLBB-28', 7000, 'IDR', '28 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(4, 1, '44 Diamond', 'MLBB-44', 11000, 'IDR', '44 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(5, 1, '59 Diamond', 'MLBB-59', 14500, 'IDR', '59 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(6, 1, '86 Diamond', 'MLBB-86', 21500, 'IDR', '86 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(7, 1, '172 Diamond', 'MLBB-172', 43000, 'IDR', '172 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(8, 1, '257 Diamond', 'MLBB-257', 64300, 'IDR', '257 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(9, 1, '344 Diamond', 'MLBB-344', 86000, 'IDR', '344 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(10, 1, '429 Diamond', 'MLBB-429', 107300, 'IDR', '429 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(11, 1, '514 Diamond', 'MLBB-514', 128500, 'IDR', '514 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(12, 1, '706 Diamond', 'MLBB-706', 176500, 'IDR', '706 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(13, 1, '878 Diamond', 'MLBB-878', 219500, 'IDR', '878 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(14, 1, '963 Diamond', 'MLBB-963', 240800, 'IDR', '963 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(15, 1, '1050 Diamond', 'MLBB-1050', 262500, 'IDR', '1050 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(16, 1, '1220 Diamond', 'MLBB-1220', 305000, 'IDR', '1220 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(17, 1, '1412 Diamond', 'MLBB-1412', 353000, 'IDR', '1412 Diamond Mobile Legends', 1, -1, '2025-12-05 03:39:57'),
(18, 2, '5 Diamond', 'FF-5', 1500, 'IDR', '5 Diamond Free Fire', 1, -1, '2025-12-05 03:40:11'),
(19, 2, '12 Diamond', 'FF-12', 3000, 'IDR', '12 Diamond Free Fire', 1, -1, '2025-12-05 03:40:11'),
(20, 2, '50 Diamond', 'FF-50', 12500, 'IDR', '50 Diamond Free Fire', 1, -1, '2025-12-05 03:40:11'),
(21, 2, '70 Diamond', 'FF-70', 17500, 'IDR', '70 Diamond Free Fire', 1, -1, '2025-12-05 03:40:11'),
(22, 2, '140 Diamond', 'FF-140', 35000, 'IDR', '140 Diamond Free Fire', 1, -1, '2025-12-05 03:40:11'),
(23, 2, '210 Diamond', 'FF-210', 52500, 'IDR', '210 Diamond Free Fire', 1, -1, '2025-12-05 03:40:11'),
(24, 2, '355 Diamond', 'FF-355', 88750, 'IDR', '355 Diamond Free Fire', 1, -1, '2025-12-05 03:40:11'),
(25, 2, '720 Diamond', 'FF-720', 180000, 'IDR', '720 Diamond Free Fire', 1, -1, '2025-12-05 03:40:11'),
(26, 2, '1075 Diamond', 'FF-1075', 268750, 'IDR', '1075 Diamond Free Fire', 1, -1, '2025-12-05 03:40:11'),
(27, 2, '1440 Diamond', 'FF-1440', 360000, 'IDR', '1440 Diamond Free Fire', 1, -1, '2025-12-05 03:40:11'),
(28, 3, '35 UC', 'PUBGM-35', 10000, 'IDR', '35 UC PUBG Mobile', 1, -1, '2025-12-05 03:40:28'),
(29, 3, '60 UC', 'PUBGM-60', 15000, 'IDR', '60 UC PUBG Mobile', 1, -1, '2025-12-05 03:40:28'),
(30, 3, '125 UC', 'PUBGM-125', 30000, 'IDR', '125 UC PUBG Mobile', 1, -1, '2025-12-05 03:40:28'),
(31, 3, '250 UC', 'PUBGM-250', 60000, 'IDR', '250 UC PUBG Mobile', 1, -1, '2025-12-05 03:40:28'),
(32, 3, '500 UC', 'PUBGM-500', 120000, 'IDR', '500 UC PUBG Mobile', 1, -1, '2025-12-05 03:40:28'),
(33, 3, '750 UC', 'PUBGM-750', 180000, 'IDR', '750 UC PUBG Mobile', 1, -1, '2025-12-05 03:40:28'),
(34, 3, '1500 UC', 'PUBGM-1500', 360000, 'IDR', '1500 UC PUBG Mobile', 1, -1, '2025-12-05 03:40:28'),
(35, 3, '2500 UC', 'PUBGM-2500', 600000, 'IDR', '2500 UC PUBG Mobile', 1, -1, '2025-12-05 03:40:28'),
(36, 3, '5000 UC', 'PUBGM-5000', 1200000, 'IDR', '5000 UC PUBG Mobile', 1, -1, '2025-12-05 03:40:28'),
(37, 3, '12500 UC', 'PUBGM-12500', 3000000, 'IDR', '12500 UC PUBG Mobile', 1, -1, '2025-12-05 03:40:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('text','number','boolean','json') DEFAULT 'text',
  `category` varchar(50) DEFAULT 'general',
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `category`, `description`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'BlueWave Store', 'text', 'general', 'Nama website', '2025-12-05 03:53:38', '2025-12-05 03:53:38'),
(2, 'site_description', 'Toko Topup Game Terpercaya', 'text', 'general', 'Deskripsi website', '2025-12-05 03:53:38', '2025-12-05 03:53:38'),
(3, 'site_logo', 'logo.png', 'text', 'general', 'Logo website', '2025-12-05 03:53:38', '2025-12-05 03:53:38'),
(4, 'payment_timeout', '15', 'number', 'payment', 'Waktu timeout pembayaran (menit)', '2025-12-05 03:53:38', '2025-12-05 03:53:38'),
(5, 'auto_cancel_order', '1', 'boolean', 'order', 'Otomatis batalkan order jika timeout', '2025-12-05 03:53:38', '2025-12-05 03:53:38'),
(6, 'admin_email', 'bluewavecompanyy.com', 'text', 'notification', 'Email admin', '2025-12-05 03:53:38', '2025-12-05 03:53:38'),
(7, 'whatsapp_admin', '6285731189298', 'text', 'notification', 'WhatsApp admin', '2025-12-05 03:53:38', '2025-12-05 03:53:38'),
(8, 'whatsapp_message', 'Halo, saya sudah melakukan pembayaran untuk order ID: {order_id}', 'text', 'notification', 'Template pesan WhatsApp', '2025-12-05 03:53:38', '2025-12-05 03:53:38'),
(9, 'min_order_amount', '10000', 'number', 'order', 'Minimum jumlah pesanan', '2025-12-05 03:53:38', '2025-12-05 03:53:38'),
(10, 'currency', 'IDR', 'text', 'payment', 'Mata uang', '2025-12-05 03:53:38', '2025-12-05 03:53:38'),
(11, 'currency_symbol', 'Rp', 'text', 'payment', 'Simbol mata uang', '2025-12-05 03:53:38', '2025-12-05 03:53:38'),
(12, 'timezone', 'Asia/Jakarta', 'text', 'general', 'Zona waktu', '2025-12-05 03:53:38', '2025-12-05 03:53:38'),
(13, 'maintenance_mode', '0', 'boolean', 'general', 'Mode maintenance', '2025-12-05 03:53:38', '2025-12-05 03:53:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `topup`
--

CREATE TABLE `topup` (
  `id` int(11) NOT NULL,
  `order_id` varchar(50) NOT NULL,
  `id_akun` int(11) NOT NULL,
  `game` varchar(100) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `server_id` varchar(50) NOT NULL,
  `produk` varchar(100) NOT NULL,
  `harga` decimal(10,0) NOT NULL,
  `pembayaran` varchar(50) NOT NULL,
  `status` enum('waiting','pending','processing','success','failed','expired') DEFAULT 'waiting',
  `tanggal` datetime DEFAULT current_timestamp(),
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `expired_time` datetime NOT NULL,
  `payment_method` varchar(50) DEFAULT 'QRIS',
  `notes` text DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `processed_by` int(11) DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `topup`
--

INSERT INTO `topup` (`id`, `order_id`, `id_akun`, `game`, `user_id`, `server_id`, `produk`, `harga`, `pembayaran`, `status`, `tanggal`, `bukti_bayar`, `expired_time`, `payment_method`, `notes`, `admin_notes`, `processed_by`, `processed_at`, `created_at`) VALUES
(24, 'BW20251208115706397', 1, 'Magic Chess', '135456', '7654', '100 Diamond', 29000, 'DANA', 'success', '2025-12-08 17:57:06', 'uploads/bukti_bayar/BW20251208115706397_1765191445.png', '2025-12-08 12:12:06', 'QRIS', NULL, '', 1, '2025-12-08 18:25:05', '2025-12-08 10:57:06');

--
-- Trigger `topup`
--
DELIMITER $$
CREATE TRIGGER `before_topup_insert` BEFORE INSERT ON `topup` FOR EACH ROW BEGIN
    IF NEW.order_id IS NULL OR NEW.order_id = '' THEN
        SET NEW.order_id = CONCAT(
            'BW',
            DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'),
            LPAD(FLOOR(RAND() * 10000), 4, '0')
        );
    END IF;
    
    IF NEW.expired_time IS NULL THEN
        SET NEW.expired_time = DATE_ADD(NOW(), INTERVAL 15 MINUTE);
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `last_login` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `last_login`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'aldio', '$2y$10$/AmRViwUxlKFJnB4XlDLwuH4aZp4Xz3eruobOLEwFNxyqTR87wF9e', 'admin', NULL, 1, '2025-12-06 16:15:19', '2025-12-06 16:55:55'),
(3, 'admin', '$2y$10$ARNnyXkH2TLI3eNH6xGhr.rYLB32xXti/9BggjdJiLdhm0YfQe6Ga', 'user', NULL, 1, '2025-12-06 16:49:36', '2025-12-06 17:00:28'),
(4, 'dirly', '$2y$10$uEb8NcLXOUkJwC74TdlvfOYF5ZrocHUDvJ28Vrh1cV7NSfaJKSg.2', 'user', NULL, 1, '2025-12-08 03:18:49', '2025-12-08 03:18:49');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indeks untuk tabel `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `game_name` (`game_name`),
  ADD UNIQUE KEY `game_code` (`game_code`),
  ADD KEY `idx_game_name` (`game_name`),
  ADD KEY `idx_game_code` (`game_code`);

--
-- Indeks untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indeks untuk tabel `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `method_name` (`method_name`),
  ADD UNIQUE KEY `method_code` (`method_code`),
  ADD KEY `idx_method_code` (`method_code`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_game_product` (`game_id`,`product_code`),
  ADD KEY `idx_game_id` (`game_id`),
  ADD KEY `idx_product_code` (`product_code`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `idx_setting_key` (`setting_key`),
  ADD KEY `idx_category` (`category`);

--
-- Indeks untuk tabel `topup`
--
ALTER TABLE `topup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD KEY `processed_by` (`processed_by`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_id_akun` (`id_akun`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_tanggal` (`tanggal`),
  ADD KEY `idx_game` (`game`),
  ADD KEY `idx_expired_time` (`expired_time`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `topup`
--
ALTER TABLE `topup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `topup`
--
ALTER TABLE `topup`
  ADD CONSTRAINT `topup_ibfk_1` FOREIGN KEY (`id_akun`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `topup_ibfk_2` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
