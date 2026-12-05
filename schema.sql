-- ==========================================================
-- BARDIR (BARKAD OS) - Barbershop Operation & Payroll System
-- Database Schema — Revisi Optimalisasi Indeks & Sinkronisasi SSE
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `barberos_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `barberos_db`;

-- Drop tables in reverse order of foreign keys
DROP TABLE IF EXISTS `transaction_details`;
DROP TABLE IF EXISTS `transactions`;
DROP TABLE IF EXISTS `stock_logs`;
DROP TABLE IF EXISTS `stock_products`;
DROP TABLE IF EXISTS `queue`;
DROP TABLE IF EXISTS `services`;
DROP TABLE IF EXISTS `barbers`;
DROP TABLE IF EXISTS `users`;

-- ==========================================================
-- 1. USERS TABLE
--    Peran: owner, kasir, kapster
--    barber_id: FK ke barbers (khusus role = kapster, relasi 1:1)
-- ==========================================================
CREATE TABLE `users` (
    `id`             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`           VARCHAR(100) NOT NULL,
    `email`          VARCHAR(100) NOT NULL UNIQUE,
    `password`       VARCHAR(255) NOT NULL,
    `role`           ENUM('owner', 'kasir', 'kapster') NOT NULL DEFAULT 'kasir',
    `barber_id`      BIGINT UNSIGNED DEFAULT NULL COMMENT 'FK ke barbers (hanya untuk role kapster)',
    `remember_token` VARCHAR(100) DEFAULT NULL,
    `created_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- 2. BARBERS TABLE
--    Kapster / Tukang Cukur
--    user_id: FK ke users (relasi 1:1 dari sisi barber)
--    status: active | inactive | cuti
-- ==========================================================
CREATE TABLE `barbers` (
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    BIGINT UNSIGNED DEFAULT NULL COMMENT 'FK ke users (akun kapster, opsional)',
    `name`       VARCHAR(100) NOT NULL,
    `phone`      VARCHAR(20) DEFAULT NULL,
    `status`     ENUM('active', 'inactive', 'cuti') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_barbers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tambahkan FK users.barber_id setelah barbers dibuat
ALTER TABLE `users`
    ADD CONSTRAINT `fk_users_barber` FOREIGN KEY (`barber_id`) REFERENCES `barbers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

-- ==========================================================
-- 3. SERVICES TABLE
--    Daftar Layanan, Harga & Komisi Default
-- ==========================================================
CREATE TABLE `services` (
    `id`                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`               VARCHAR(100) NOT NULL,
    `price`              DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `default_commission` DECIMAL(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Komisi kapster per layanan (Rp)',
    `is_active`          TINYINT(1) NOT NULL DEFAULT 1,
    `created_at`         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`         TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- 4. TRANSACTIONS TABLE
--    Header transaksi harian (POS Kasir)
--    cashier_id: FK ke users (kasir yang memproses)
-- ==========================================================
CREATE TABLE `transactions` (
    `id`               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `transaction_code` VARCHAR(50) NOT NULL UNIQUE,
    `subtotal`         DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `discount_amount`  DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `total_amount`     DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `payment_method`   ENUM('cash', 'qris', 'transfer', 'debit') NOT NULL DEFAULT 'cash',
    `notes`            VARCHAR(255) DEFAULT NULL,
    `cashier_id`       BIGINT UNSIGNED NOT NULL,
    `created_at`       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_transactions_created_at` (`created_at`),
    INDEX `idx_transactions_payment` (`payment_method`),
    CONSTRAINT `fk_transactions_cashier` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- 5. TRANSACTION DETAILS TABLE
--    Detail layanan & komisi kapster per item transaksi
-- ==========================================================
CREATE TABLE `transaction_details` (
    `id`                       BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `transaction_id`           BIGINT UNSIGNED NOT NULL,
    `service_id`               BIGINT UNSIGNED NOT NULL,
    `barber_id`                BIGINT UNSIGNED NOT NULL,
    `service_price`            DECIMAL(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Harga layanan saat transaksi',
    `barber_commission_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Komisi kapster saat transaksi',
    `created_at`               TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_details_barber_created` (`barber_id`, `created_at`),
    CONSTRAINT `fk_details_transaction` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_details_service`     FOREIGN KEY (`service_id`)     REFERENCES `services` (`id`)     ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_details_barber`      FOREIGN KEY (`barber_id`)      REFERENCES `barbers` (`id`)      ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- 6. STOCK PRODUCTS TABLE
--    Stok produk / bahan habis pakai barbershop
-- ==========================================================
CREATE TABLE `stock_products` (
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`       VARCHAR(150) NOT NULL,
    `category`   VARCHAR(80) NOT NULL DEFAULT 'Umum',
    `unit`       VARCHAR(20) NOT NULL DEFAULT 'pcs',
    `stock_qty`  INT NOT NULL DEFAULT 0,
    `min_stock`  INT NOT NULL DEFAULT 5 COMMENT 'Batas stok minimum (alert)',
    `buy_price`  DECIMAL(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Harga beli / modal',
    `sell_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Harga jual (jika dijual eceran)',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- 7. STOCK LOGS TABLE
--    Riwayat perubahan stok (masuk / keluar)
-- ==========================================================
CREATE TABLE `stock_logs` (
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `change_qty` INT NOT NULL COMMENT 'Positif = stok masuk, Negatif = stok keluar',
    `note`       VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_stock_logs_product` FOREIGN KEY (`product_id`) REFERENCES `stock_products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- 8. QUEUE TABLE
--    Antrean pelanggan harian
-- ==========================================================
CREATE TABLE `queue` (
    `id`           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `queue_number` SMALLINT UNSIGNED NOT NULL,
    `customer_name` VARCHAR(100) NOT NULL DEFAULT 'Pelanggan',
    `barber_id`    BIGINT UNSIGNED DEFAULT NULL COMMENT 'Kapster yang diminta (opsional)',
    `service_id`   BIGINT UNSIGNED DEFAULT NULL COMMENT 'Layanan yang dipilih (opsional)',
    `service_note` VARCHAR(255) DEFAULT NULL,
    `status`        ENUM('waiting', 'serving', 'done', 'skipped') NOT NULL DEFAULT 'waiting',
    `call_event_id` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Penanda trigger notifikasi panggilan SSE',
    `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_queue_status_created` (`status`, `created_at`),
    INDEX `idx_queue_call_event` (`call_event_id`),
    CONSTRAINT `fk_queue_barber`  FOREIGN KEY (`barber_id`)  REFERENCES `barbers` (`id`)  ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_queue_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- DATABASE VIEWS (Rekapitulasi & Monitoring)
-- ==========================================================
CREATE OR REPLACE VIEW `v_rekap_komisi_kapster` AS
SELECT
    b.id AS barber_id,
    b.name AS barber_name,
    b.status AS barber_status,
    DATE(t.created_at) AS tanggal,
    COUNT(td.id) AS total_layanan,
    COALESCE(SUM(td.service_price), 0) AS total_omset,
    COALESCE(SUM(td.barber_commission_amount), 0) AS total_komisi
FROM barbers b
LEFT JOIN transaction_details td ON b.id = td.barber_id
LEFT JOIN transactions t ON td.transaction_id = t.id
GROUP BY b.id, b.name, b.status, DATE(t.created_at);

CREATE OR REPLACE VIEW `v_stok_menipis` AS
SELECT
    id,
    name,
    category,
    unit,
    stock_qty,
    min_stock
FROM stock_products
WHERE stock_qty <= min_stock;

-- ==========================================================
-- DATA AWAL (SEED)
-- Password default semua akun: 'password123'
-- Hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
-- ==========================================================

-- Akun Owner & Kasir
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Agus Pratama (Owner)', 'owner@barberos.local',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'owner'),
('Budi Santoso (Kasir)', 'cashier@barberos.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'kasir');

-- Daftar Kapster (belum terhubung ke akun users)
INSERT INTO `barbers` (`name`, `phone`, `status`) VALUES
('Rian Hidayat',  '081234567891', 'active'),
('Doni Setiawan', '081234567892', 'active'),
('Eko Prasetyo',  '081234567893', 'active');

-- Daftar Layanan & Komisi
INSERT INTO `services` (`name`, `price`, `default_commission`, `is_active`) VALUES
('Gentleman Haircut + Wash',              50000.00, 20000.00, 1),
('Premium Haircut + Massage + Hot Towel', 75000.00, 30000.00, 1),
('Kids Haircut',                          40000.00, 15000.00, 1),
('Beard Trim & Shave',                    25000.00, 10000.00, 1),
('Hair Color / Basic Black',              60000.00, 25000.00, 1);

-- Stok Produk Awal
INSERT INTO `stock_products` (`name`, `category`, `unit`, `stock_qty`, `min_stock`, `buy_price`, `sell_price`) VALUES
('Pomade Water Based',           'Pomade & Styling',  'botol', 15, 5, 25000, 45000),
('Pomade Oil Based',             'Pomade & Styling',  'botol',  8, 5, 30000, 55000),
('Hair Wax Premium',             'Pomade & Styling',  'botol', 12, 5, 20000, 38000),
('Shampoo Barbershop 500ml',     'Perawatan Rambut',  'botol',  6, 3, 35000, 60000),
('Conditioner 300ml',            'Perawatan Rambut',  'botol',  4, 3, 30000, 50000),
('Pisau Cukur Disposable (x10)', 'Peralatan',         'pack',  20, 5, 15000,     0),
('Tisu Rambut Roll',             'Peralatan',         'roll',  30,10,  5000,     0),
('Kain Cape Potong',             'Peralatan',         'pcs',    8, 2, 50000,     0),
('Sampo Anti Ketombe',           'Perawatan Rambut',  'botol',  3, 3, 40000, 65000),
('Hair Spray Finishing',         'Pomade & Styling',  'kaleng', 5, 3, 28000, 48000);
