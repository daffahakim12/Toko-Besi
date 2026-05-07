-- Create Database
CREATE DATABASE IF NOT EXISTS db_tokobesi;
USE db_tokobesi;

-- =====================================================
-- TABLE: users (User Profiles)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    nomor_telepon VARCHAR(15),
    password VARCHAR(255) NOT NULL,
    alamat TEXT,
    kota VARCHAR(50),
    provinsi VARCHAR(50),
    kode_pos VARCHAR(10),
    foto_profil VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: admin_users (Admin Accounts)
-- =====================================================
CREATE TABLE IF NOT EXISTS admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    nomor_telepon VARCHAR(15),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'superadmin') DEFAULT 'admin',
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: kategoris (Product Categories)
-- =====================================================
CREATE TABLE IF NOT EXISTS kategoris (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    deskripsi TEXT,
    icon VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: suppliers (Supplier Information)
-- =====================================================
CREATE TABLE IF NOT EXISTS suppliers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_supplier VARCHAR(100) NOT NULL,
    kontak_person VARCHAR(100),
    email VARCHAR(100),
    nomor_telepon VARCHAR(15),
    alamat TEXT,
    kota VARCHAR(50),
    provinsi VARCHAR(50),
    kode_pos VARCHAR(10),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: produk (Products)
-- =====================================================
CREATE TABLE IF NOT EXISTS produk (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_produk VARCHAR(150) NOT NULL,
    kategori_id INT NOT NULL,
    deskripsi TEXT,
    spesifikasi TEXT,
    harga DECIMAL(12, 2) NOT NULL,
    harga_grosir DECIMAL(12, 2),
    stok INT DEFAULT 0,
    minimum_order INT DEFAULT 1,
    berat DECIMAL(8, 2),
    gambar_utama VARCHAR(255),
    gambar_tambahan JSON,
    supplier_id INT,
    status ENUM('tersedia', 'habis', 'tidak_diproduksi') DEFAULT 'tersedia',
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategoris(id) ON DELETE CASCADE,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL,
    INDEX (kategori_id),
    INDEX (supplier_id),
    INDEX (status),
    FULLTEXT INDEX ft_produk (nama_produk, deskripsi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: pesanan (Orders)
-- =====================================================
CREATE TABLE IF NOT EXISTS pesanan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nomor_pesanan VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    nama_penerima VARCHAR(100) NOT NULL,
    email_penerima VARCHAR(100),
    nomor_telepon_penerima VARCHAR(15) NOT NULL,
    alamat_pengirim TEXT NOT NULL,
    provinsi VARCHAR(50),
    kota VARCHAR(50),
    kode_pos VARCHAR(10),
    catatan_pesanan TEXT,
    subtotal DECIMAL(12, 2) NOT NULL,
    biaya_pengiriman DECIMAL(12, 2) DEFAULT 0,
    diskon DECIMAL(12, 2) DEFAULT 0,
    total DECIMAL(12, 2) NOT NULL,
    metode_pembayaran ENUM('transfer', 'cod') DEFAULT 'transfer',
    status_pembayaran ENUM('belum_bayar', 'pending', 'lunas') DEFAULT 'belum_bayar',
    bukti_transfer VARCHAR(255),
    tanggal_transfer TIMESTAMP NULL,
    status_pesanan ENUM('menunggu_konfirmasi', 'diproses', 'dikirim', 'diterima', 'dibatalkan') DEFAULT 'menunggu_konfirmasi',
    tanggal_pesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_dikirim TIMESTAMP NULL,
    tanggal_diterima TIMESTAMP NULL,
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX (user_id),
    INDEX (status_pesanan),
    INDEX (status_pembayaran),
    INDEX (tanggal_pesanan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: detail_pesanan (Order Items/Details)
-- =====================================================
CREATE TABLE IF NOT EXISTS detail_pesanan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pesanan_id INT NOT NULL,
    produk_id INT NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    harga_satuan DECIMAL(12, 2) NOT NULL,
    jumlah INT NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE RESTRICT,
    INDEX (pesanan_id),
    INDEX (produk_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: cart_items (Shopping Cart)
-- =====================================================
CREATE TABLE IF NOT EXISTS cart_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    tanggal_ditambahkan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_produk (user_id, produk_id),
    INDEX (user_id),
    INDEX (produk_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: reviews (Product Reviews)
-- =====================================================
CREATE TABLE IF NOT EXISTS reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    produk_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    judul_review VARCHAR(200),
    isi_review TEXT,
    status ENUM('pending', 'disetujui', 'ditolak') DEFAULT 'pending',
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_produk_review (user_id, produk_id),
    INDEX (produk_id),
    INDEX (user_id),
    INDEX (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: wishlist (Wishlist/Favorites)
-- =====================================================
CREATE TABLE IF NOT EXISTS wishlist (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    produk_id INT NOT NULL,
    tanggal_ditambahkan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_produk_wish (user_id, produk_id),
    INDEX (user_id),
    INDEX (produk_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: riwayat_aktivitas (Activity Log)
-- =====================================================
CREATE TABLE IF NOT EXISTS riwayat_aktivitas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    admin_id INT,
    tipe_aktivitas VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    tanggal_aktivitas TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (admin_id) REFERENCES admin_users(id) ON DELETE SET NULL,
    INDEX (user_id),
    INDEX (admin_id),
    INDEX (tanggal_aktivitas)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: settings (Application Settings)
-- =====================================================
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_toko VARCHAR(100),
    deskripsi_toko TEXT,
    alamat_toko TEXT,
    email_toko VARCHAR(100),
    nomor_telepon_toko VARCHAR(15),
    whatsapp_toko VARCHAR(15),
    logo_toko VARCHAR(255),
    banner_toko VARCHAR(255),
    pajak DECIMAL(5, 2) DEFAULT 0,
    ongkir_dasar DECIMAL(12, 2) DEFAULT 0,
    status_toko ENUM('buka', 'tutup') DEFAULT 'buka',
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Indexes untuk Performa
-- =====================================================
ALTER TABLE pesanan ADD INDEX idx_user_tanggal (user_id, tanggal_pesanan);
ALTER TABLE pesanan ADD INDEX idx_status_tanggal (status_pesanan, tanggal_pesanan);
ALTER TABLE produk ADD INDEX idx_nama_stok (nama_produk, stok);
ALTER TABLE users ADD INDEX idx_email_status (email, status);

-- =====================================================
-- Insert Sample Data (Optional)
-- =====================================================

-- Sample Categories
INSERT INTO kategoris (nama_kategori, deskripsi, status) VALUES
('Besi Hollow', 'Produk besi hollow untuk konstruksi ringan dan berat', 'aktif'),
('Besi Beton', 'Besi beton berkualitas untuk fondasi dan struktur bangunan', 'aktif'),
('Plat Strip', 'Plat strip dengan berbagai ukuran dan tebal', 'aktif'),
('Paku Besi', 'Berbagai jenis paku besi untuk kebutuhan konstruksi', 'aktif'),
('Semen & Material', 'Semen dan material pendukung konstruksi lainnya', 'aktif');

-- Sample Admin User (Password: admin123 - hashed with password_hash)
INSERT INTO admin_users (nama_lengkap, email, password, role) VALUES
('Admin Toko Besi', 'admin@tokobesi.com', '$2y$10$Kq9KCixUJ7R8NSoOC6.YWugnDxh4gXDCP9WNBV6yOImVvFtTZT.RO', 'superadmin');

-- Sample Store Settings
INSERT INTO settings (nama_toko, deskripsi_toko, email_toko, nomor_telepon_toko) VALUES
('IRONCORE - Toko Besi Terpercaya', 'Toko besi yang menyediakan material kuat dan berkualitas untuk kebutuhan konstruksi Anda', 'info@ironcore.com', '081234567890');

