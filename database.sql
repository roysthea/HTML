-- Database Schema TokoPulsa77 v5 (7 Folder x 7 File)
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(50) NOT NULL UNIQUE,
  `name` VARCHAR(80) NOT NULL,
  `is_physical` TINYINT(1) DEFAULT 0,
  `sort_order` INT DEFAULT 0,
  `status` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `google_id` VARCHAR(100) NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `phone` VARCHAR(30) NULL,
  `address` TEXT NULL,
  `password` VARCHAR(255) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `category` VARCHAR(50) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `is_physical` TINYINT(1) DEFAULT 0,
  `weight_gram` INT DEFAULT 0,
  `stock` INT DEFAULT 999,
  `price_idr` DECIMAL(12,2) NOT NULL,
  `price_usd` DECIMAL(10,2) NOT NULL,
  `status` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `transactions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `ref_id` VARCHAR(60) NOT NULL UNIQUE,
  `user_id` INT NOT NULL,
  `product_code` VARCHAR(50) NOT NULL,
  `product_name` VARCHAR(120) NOT NULL,
  `is_physical` TINYINT(1) DEFAULT 0,
  `target_number` VARCHAR(120) NOT NULL,
  `shipping_address` TEXT NULL,
  `payment_method` VARCHAR(30) NOT NULL,
  `amount_idr` DECIMAL(12,2) NOT NULL,
  `amount_usd` DECIMAL(10,2) NOT NULL,
  `payment_status` ENUM('UNPAID','PAID','EXPIRED','FAILED') DEFAULT 'UNPAID',
  `topup_status` ENUM('PENDING','PROCESS','SUCCESS','FAILED') DEFAULT 'PENDING',
  `sn_token` VARCHAR(255) NULL,
  `gateway_ref` VARCHAR(120) NULL,
  `checkout_url` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `categories` (`slug`, `name`, `is_physical`, `sort_order`, `status`) VALUES
('pulsa', 'Pulsa', 0, 1, 1),
('data', 'Paket Data', 0, 2, 1),
('ewallet', 'E-Wallet', 0, 3, 1),
('pln', 'Token PLN', 0, 4, 1),
('game', 'Voucher Game', 0, 5, 1),
('aksesoris', 'Aksesoris HP', 1, 6, 1),
('merchandise', 'Kaos & Merch', 1, 7, 1);

INSERT IGNORE INTO `products` (`code`, `category`, `name`, `is_physical`, `weight_gram`, `stock`, `price_idr`, `price_usd`, `status`) VALUES
('htelkomsel5000', 'pulsa', 'Telkomsel 5.000', 0, 0, 9999, 6500, 0.45, 1),
('htelkomsel10000', 'pulsa', 'Telkomsel 10.000', 0, 0, 9999, 11500, 0.78, 1),
('hxl10000', 'pulsa', 'XL / Axis 10.000', 0, 0, 9999, 11400, 0.77, 1),
('hindosat10000', 'pulsa', 'Indosat 10.000', 0, 0, 9999, 11400, 0.77, 1),
('data_tsel_3gb', 'data', 'Telkomsel Data 3GB 30 Hari', 0, 0, 9999, 18000, 1.20, 1),
('data_xl_5gb', 'data', 'XL Data 5GB 30 Hari', 0, 0, 9999, 26000, 1.72, 1),
('dana20000', 'ewallet', 'Saldo DANA 20.000', 0, 0, 9999, 21200, 1.42, 1),
('gopay25000', 'ewallet', 'Saldo GoPay 25.000', 0, 0, 9999, 26300, 1.75, 1),
('hpln20000', 'pln', 'Token PLN 20.000', 0, 0, 9999, 21500, 1.45, 1),
('hpln50000', 'pln', 'Token PLN 50.000', 0, 0, 9999, 51500, 3.40, 1),
('ml86', 'game', 'Mobile Legends 86 Diamonds', 0, 0, 9999, 22000, 1.48, 1),
('ff140', 'game', 'Free Fire 140 Diamonds', 0, 0, 9999, 20500, 1.38, 1),
('FISIK-KBL-USB-C', 'aksesoris', 'Kabel Data Fast Charging USB-C 1M', 1, 80, 50, 25000, 1.65, 1),
('FISIK-PWR-10K', 'aksesoris', 'Powerbank Mini 10.000 mAh 22.5W', 1, 240, 25, 135000, 8.95, 1),
('FISIK-TWS-01', 'aksesoris', 'Earbuds Wireless TWS Stereo', 1, 120, 30, 85000, 5.65, 1),
('FISIK-KAOS-TP77', 'merchandise', 'Kaos Cotton Combed 24s Hitam/Hijau (All Size)', 1, 220, 40, 75000, 4.95, 1);


CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(120) NOT NULL UNIQUE,
  `category_label` VARCHAR(50) NOT NULL DEFAULT 'Info',
  `title` VARCHAR(180) NOT NULL,
  `excerpt` TEXT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `status` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `blog_posts` (`slug`, `category_label`, `title`, `excerpt`, `content`, `status`) VALUES
('dari-pasar-leuwiliang-ke-dunia-digital', 'Portofolio', 'Dari Pasar Leuwiliang ke Dunia Digital: Perjuangan, Mentalitas, dan Harapan', 'Catatan perjalanan membangun usaha dari lapangan hingga merambah sistem transaksi otomatis di dunia digital.', 'Membangun layanan digital yang cepat dan tepercaya membutuhkan konsistensi setiap hari. Mulai dari memahami kebutuhan pelanggan secara langsung hingga merancang sistem otomatisasi transaksi 24 jam nonstop di ROYSTHEA77.', 1),
('tips-aman-transaksi-pulsa-dan-token-pln', 'Info & Tips', 'Tips Aman Transaksi Pulsa, E-Wallet, dan Token PLN agar Cepat Masuk', 'Pastikan nomor tujuan dan kode produk sudah sesuai sebelum melakukan pembayaran agar proses otomatis berjalan lancar.', '1. Periksa kembali nomor HP atau ID pelanggan PLN sebelum klik Beli Sekarang.
2. Simpan nomor referensi transaksi (Ref ID) untuk memantau status di Dashboard Member.
3. Untuk produk fisik, pastikan alamat pengiriman lengkap beserta kode pos.', 1),
('promo-dan-update-layanan-roysthea77', 'Update', 'Update Layanan ROYSTHEA77: Produk Digital & Aksesoris Fisik dalam Satu Toko', 'Kini member dapat membeli pulsa, paket data, voucher game, sekaligus aksesoris fisik dengan pelacakan resi langsung.', 'ROYSTHEA77 kini menggabungkan transaksi produk digital instan dan pemesanan produk fisik dalam satu halaman praktis. Semua riwayat SN, Token PLN, dan Nomor Resi pengiriman tersimpan rapi di akun member Anda.', 1);
