-- ==============================================================
-- DATABASE SCHEMA: db_sarpras
-- Sistem Informasi Manajemen Sarana & Prasarana (SIM Sarpras)
-- Sesuai Desain Stitch "AssetFlow School Dashboard"
-- ==============================================================

CREATE DATABASE IF NOT EXISTS `sarpras` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sarpras`;

-- 1. Tabel Kategori Aset
CREATE TABLE IF NOT EXISTS `kategori` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `kode` VARCHAR(20) NOT NULL UNIQUE,
    `nama` VARCHAR(100) NOT NULL,
    `icon` VARCHAR(50) DEFAULT 'inventory_2',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Tabel Lokasi & Ruangan
CREATE TABLE IF NOT EXISTS `lokasi` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `kode` VARCHAR(20) NOT NULL UNIQUE,
    `nama_ruang` VARCHAR(100) NOT NULL,
    `gedung` VARCHAR(50) NOT NULL,
    `lantai` VARCHAR(20) NOT NULL,
    `pic_nama` VARCHAR(100) NOT NULL,
    `pic_kontak` VARCHAR(50) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabel Aset / Inventaris
CREATE TABLE IF NOT EXISTS `aset` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `kode_aset` VARCHAR(50) NOT NULL UNIQUE,
    `nomor_seri` VARCHAR(100) NULL,
    `nama_aset` VARCHAR(150) NOT NULL,
    `spesifikasi` TEXT NULL,
    `kategori_id` INT NOT NULL,
    `lokasi_id` INT NOT NULL,
    `kondisi` ENUM('baik', 'servis', 'inspeksi', 'rusak_ringan', 'rusak_berat') DEFAULT 'baik',
    `status_alokasi` ENUM('terpasang', 'dipinjam', 'tersedia', 'pengadaan') DEFAULT 'terpasang',
    `kuantitas` INT NOT NULL DEFAULT 1,
    `satuan` VARCHAR(20) DEFAULT 'Unit',
    `harga_perolehan` DECIMAL(15,2) DEFAULT 0,
    `tanggal_pengadaan` DATE NULL,
    `terakhir_diinspeksi` DATETIME NULL,
    `catatan_kondisi` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`kategori_id`) REFERENCES `kategori`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`lokasi_id`) REFERENCES `lokasi`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Tabel Riwayat Pemeliharaan & Servis
CREATE TABLE IF NOT EXISTS `riwayat_pemeliharaan` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `aset_id` INT NOT NULL,
    `tanggal_servis` DATE NOT NULL,
    `jenis_tindakan` VARCHAR(100) NOT NULL,
    `keterangan` TEXT NULL,
    `teknisi_vendor` VARCHAR(100) NULL,
    `biaya` DECIMAL(12,2) DEFAULT 0,
    `status` ENUM('proses', 'selesai', 'dibatalkan') DEFAULT 'proses',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`aset_id`) REFERENCES `aset`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================
-- SEED DATA (Sesuai Mock Data Desain Stitch)
-- ==============================================================

-- Kategori
INSERT INTO `kategori` (`id`, `kode`, `nama`, `icon`) VALUES
(1, 'KMP', 'Komputer & PC', 'laptop_mac'),
(2, 'JRG', 'Jaringan', 'router'),
(3, 'AVP', 'Audio Visual', 'videocam'),
(4, 'TUD', 'Tata Udara (AC)', 'mode_fan'),
(5, 'PRN', 'Cetak & Scan', 'print'),
(6, 'MBL', 'Perabot & Mebel', 'chair'),
(7, 'SNS', 'Alat Praktikum Sains', 'science')
ON DUPLICATE KEY UPDATE `nama`=VALUES(`nama`);

-- Lokasi Ruangan
INSERT INTO `lokasi` (`id`, `kode`, `nama_ruang`, `gedung`, `lantai`, `pic_nama`, `pic_kontak`) VALUES
(1, 'LAB-KOM-1', 'Lab Komputer 1', 'Gedung B', 'Lt. 2', 'Budi Santoso, S.Kom', '081234567890'),
(2, 'LAB-RPL', 'Lab Rekayasa Perangkat Lunak', 'Gedung B', 'Lt. 3', 'Budi Santoso, S.Kom', '081234567890'),
(3, 'SRV-NOC', 'Ruang Server NOC Utama', 'Gedung B', 'Lt. 1', 'Rian Pratama, S.Kom', '081234567891'),
(4, 'R-MULTIMEDIA', 'Ruang Guru Multimedia', 'Gedung A', 'Lt. 1', 'Siti Rahma, S.Pd', '081234567892'),
(5, 'R-TU', 'Ruang Tata Usaha', 'Gedung Admin', 'Lt. 1', 'Siti Rahma', '081234567892'),
(6, 'KLS-XI-IPA2', 'Ruang Kelas XI IPA 2', 'Gedung C', 'Lt. 2', 'Ahmad Fauzi, ST', '081234567893'),
(7, 'LAB-BHS', 'Lab Bahasa', 'Gedung C', 'Lt. 1', 'Rian Pratama, S.Kom', '081234567891'),
(8, 'LAB-SMART-1', 'Lab Smart Classroom 1', 'Gedung A', 'Lt. 2', 'Rian Pratama, S.Kom', '081234567891'),
(9, 'GDG-SARPRAS', 'Gudang Logistik Sarpras', 'Gedung D', 'Lt. 1', 'Tim Logistik', '081234567894')
ON DUPLICATE KEY UPDATE `nama_ruang`=VALUES(`nama_ruang`);

-- Data Aset
INSERT INTO `aset` (`kode_aset`, `nomor_seri`, `nama_aset`, `spesifikasi`, `kategori_id`, `lokasi_id`, `kondisi`, `status_alokasi`, `kuantitas`, `satuan`, `harga_perolehan`, `terakhir_diinspeksi`, `catatan_kondisi`) VALUES
('AST-KMP-2023-089', 'SN: C02FP231Q05D', 'Apple MacBook Air M2 15"', '16GB Unified / 512GB SSD - Midnight Blue', 1, 1, 'baik', 'terpasang', 30, 'Unit', 21999000.00, NOW(), 'Hari ini, 09:30 • Oleh: Tim Sarpras Lab'),
('AST-JRG-2022-014', 'SN: MT-99214-CCR1036', 'MikroTik CCR1036-8G-2S+', 'Core Router 36 Core, 4GB RAM, Dual PSU Rackmount (Rack 01 Unit 04)', 2, 3, 'servis', 'terpasang', 2, 'Unit', 15800000.00, '2024-05-17 11:00:00', '17 Mei 2024 • Vendor: NetSolution ID'),
('AST-AVP-2022-441', 'SN: EPS-520U-9022A', 'Epson EB-L520U Laser Projector', '5200 ANSI Lumens, WUXGA Full HD Wireless', 3, 4, 'inspeksi', 'terpasang', 12, 'Unit', 28500000.00, '2024-05-14 14:20:00', '14 Mei 2024 • Filter Debu kotor'),
('AST-TUD-2021-003', 'SN: DK-FTKC50TVM4', 'Daikin Inverter 2PK R32', 'FTKC50 Smile Curve High-Wall Eco Mode', 4, 6, 'rusak_ringan', 'terpasang', 24, 'Unit', 9500000.00, '2024-05-10 10:15:00', '10 Mei 2024 • Bocor Freon Outdoor'),
('AST-PRN-2023-772', 'SN: HP-M507X-VNB3', 'HP LaserJet Enterprise M507x', 'Duplex Network Laser Monochrome 45 ppm', 5, 5, 'baik', 'terpasang', 6, 'Unit', 14200000.00, '2024-05-12 13:00:00', '12 Mei 2024 • Toner 84%'),
('AST-KMP-2024-1102', 'SN: LN-TC-M70T-4491', 'Lenovo ThinkCentre M70t Gen 4', 'Intel Core i7-13700, 32GB DDR5, 1TB NVMe + Monitor 24"', 1, 2, 'baik', 'terpasang', 40, 'Unit', 18450000.00, NOW() - INTERVAL 1 DAY, 'Kemarin, 14:10 • Serah Terima Baru'),
('AST-JRG-2021-042', 'SN: CS-2960X-48TDL', 'Cisco Catalyst 2960-X 48-Port', 'Gigabit Ethernet PoE+ 370W, 2x 10G SFP+ Uplink', 2, 7, 'baik', 'terpasang', 4, 'Unit', 32000000.00, '2024-05-02 08:45:00', '02 Mei 2024 • Uptime: 214 Hari'),
('AST-AVP-2023-908', 'SN: IFP-75U-8812K', 'Smart Interactive Panel 75" 4K', 'Touchscreen 20-Point, Android 12 + Windows OPS Core i5', 3, 8, 'baik', 'terpasang', 3, 'Unit', 56000000.00, '2024-04-28 16:30:00', '28 Apr 2024 • Stylus lengkap');
