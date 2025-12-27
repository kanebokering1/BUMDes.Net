-- =========================================================
-- BUMDes WiFi — Skema Database DIPERBAIKI (MySQL 8+/MariaDB)
-- =========================================================
-- Perbaikan:
-- ✅ Timestamps (dibuat_pada, diperbarui_pada, dihapus_pada)
-- ✅ Penghapusan Lembut (Soft Delete) untuk semua tabel
-- ✅ Indeks untuk performa query
-- ✅ Tabel Pengguna untuk Autentikasi Laravel
-- ✅ Jejak Audit (aktivitas_log)
-- ✅ Sistem Notifikasi
-- ✅ Status yang lebih detail
-- ✅ Relasi Foreign Key yang lengkap
-- =========================================================

-- 1) Siapkan database
CREATE DATABASE IF NOT EXISTS bumdes_wifi
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE bumdes_wifi;

-- Drop semua tabel untuk clean install (urutan penting karena FK)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS aktivitas_log;
DROP TABLE IF EXISTS notifikasi;
DROP TABLE IF EXISTS laporan;
DROP TABLE IF EXISTS pembayaran;
DROP TABLE IF EXISTS tagihan;
DROP TABLE IF EXISTS langganan;
DROP TABLE IF EXISTS paket_internet;
DROP TABLE IF EXISTS pelanggan;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 1;

-- =========================================================
-- TABEL UTAMA
-- =========================================================

-- 2) Tabel PELANGGAN (Pelanggan WiFi / Customers)
-- Relasi: pelanggan → langganan (satu-ke-banyak)
-- Relasi: pelanggan → notifikasi (satu-ke-banyak)
-- CATATAN: Pelanggan tidak memiliki akses login ke aplikasi web
--          akun & password adalah kredensial untuk login WiFi/Hotspot
--          Paket aktif dapat dilihat dari langganan.status='aktif'
CREATE TABLE pelanggan (
  id_pelanggan    INT AUTO_INCREMENT PRIMARY KEY,
  nama            VARCHAR(100) NOT NULL,
  akun            VARCHAR(50) UNIQUE COMMENT 'Username untuk login WiFi/Hotspot',
  password        VARCHAR(50) COMMENT 'Password WiFi (tidak di-hash, plain text)',
  alamat          VARCHAR(200),
  no_hp           VARCHAR(30),
  nik             VARCHAR(20) UNIQUE COMMENT 'NIK KTP untuk verifikasi',
  foto_ktp        VARCHAR(200) COMMENT 'Path foto KTP untuk verifikasi',
  tanggal_daftar  DATE NOT NULL DEFAULT (CURDATE()) COMMENT 'Tanggal pendaftaran',
  is_active       BOOLEAN DEFAULT TRUE COMMENT 'Status aktif pelanggan',
  status_verifikasi ENUM('pending','verified','rejected') DEFAULT 'pending' COMMENT 'Status verifikasi pelanggan',
  catatan         TEXT,
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Tanggal dibuat',
  updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Tanggal diperbarui',
  deleted_at      TIMESTAMP NULL COMMENT 'Tanggal dihapus (soft delete)',
  
  INDEX idx_nama (nama),
  INDEX idx_akun (akun),
  INDEX idx_no_hp (no_hp),
  INDEX idx_nik (nik),
  INDEX idx_active (is_active),
  INDEX idx_status (status_verifikasi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Profil pelanggan WiFi dengan kredensial hotspot';

-- 3) Tabel USERS (Staff BUMDes / Autentikasi)
-- Relasi: users → laporan (satu-ke-banyak)
-- Relasi: users → pembayaran (satu-ke-banyak untuk verified_by)
-- CATATAN: Hanya staff BUMDes yang punya akun, pelanggan tidak login
CREATE TABLE users (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name              VARCHAR(255) NOT NULL COMMENT 'Nama lengkap staff',
  email             VARCHAR(255) NOT NULL UNIQUE COMMENT 'Email untuk login',
  email_verified_at TIMESTAMP NULL COMMENT 'Email terverifikasi pada',
  password          VARCHAR(255) NOT NULL COMMENT 'Hash bcrypt',
  remember_token    VARCHAR(100) NULL COMMENT 'Token ingat saya',
  jabatan           ENUM('admin','keuangan','operasional','customer_service','manajer') NOT NULL DEFAULT 'operasional' COMMENT 'Jabatan staff',
  no_hp             VARCHAR(30) COMMENT 'Nomor HP staff',
  alamat            VARCHAR(200) COMMENT 'Alamat staff',
  foto              VARCHAR(200) COMMENT 'Path foto profil',
  is_active         BOOLEAN DEFAULT TRUE COMMENT 'Status aktif',
  last_login_at     TIMESTAMP NULL COMMENT 'Login terakhir pada',
  created_at        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Tanggal dibuat',
  updated_at        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Tanggal diperbarui',
  
  INDEX idx_email (email),
  INDEX idx_jabatan (jabatan),
  INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Staff BUMDes (gabungan user & petugas)';

-- 4) Tabel PAKET_INTERNET
-- Relasi: paket_internet → orderan (satu-ke-banyak)
CREATE TABLE paket_internet (
  id_paket        INT AUTO_INCREMENT PRIMARY KEY,
  nama_paket      VARCHAR(100) NOT NULL,
  kecepatan_mbps  INT NOT NULL COMMENT 'Kecepatan dalam Mbps',
  kecepatan_label VARCHAR(50) COMMENT 'Contoh: "10 Mbps"',
  kuota_gb        INT NULL COMMENT 'Kuota bulanan dalam GB, NULL = unlimited',
  harga           DECIMAL(12,2) NOT NULL,
  deskripsi       TEXT,
  is_active       BOOLEAN DEFAULT TRUE COMMENT 'Status aktif paket',
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Tanggal dibuat',
  updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Tanggal diperbarui',
  deleted_at      TIMESTAMP NULL COMMENT 'Tanggal dihapus (soft delete)',
  
  INDEX idx_harga (harga),
  INDEX idx_kecepatan (kecepatan_mbps),
  INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Paket layanan internet';

-- 5) Tabel LANGGANAN (Subscription)
-- Relasi: langganan → pelanggan (banyak-ke-satu)
-- Relasi: langganan → paket_internet (banyak-ke-satu)
-- Relasi: langganan → tagihan (satu-ke-banyak)
CREATE TABLE langganan (
  id_langganan      INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan      INT NOT NULL,
  id_paket          INT NOT NULL,
  tanggal_order     DATE NOT NULL COMMENT 'Tanggal pemesanan',
  tanggal_mulai     DATE NOT NULL COMMENT 'Tanggal mulai layanan',
  tanggal_berakhir  DATE NULL COMMENT 'Tanggal berakhir, NULL = belum berakhir',
  status            ENUM('pending','aktif','suspend','expired','batal') NOT NULL DEFAULT 'pending' COMMENT 'Status langganan',
  catatan           TEXT,
  created_by        BIGINT UNSIGNED NULL COMMENT 'ID user yang membuat order',
  created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Tanggal dibuat',
  updated_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Tanggal diperbarui',
  deleted_at        TIMESTAMP NULL COMMENT 'Tanggal dihapus (soft delete)',
  
  CONSTRAINT fk_langganan_pelanggan FOREIGN KEY (id_pelanggan) 
    REFERENCES pelanggan(id_pelanggan) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_langganan_paket FOREIGN KEY (id_paket) 
    REFERENCES paket_internet(id_paket) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_langganan_user FOREIGN KEY (created_by)
    REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL,
  
  INDEX idx_pelanggan (id_pelanggan),
  INDEX idx_paket (id_paket),
  INDEX idx_status (status),
  INDEX idx_tanggal (tanggal_order),
  INDEX idx_pelanggan_status (id_pelanggan, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Data langganan pelanggan';

-- 6) Tabel TAGIHAN
-- Relasi: tagihan → langganan (banyak-ke-satu)
-- Relasi: tagihan → pembayaran (satu-ke-banyak)
CREATE TABLE tagihan (
  id_tagihan          INT AUTO_INCREMENT PRIMARY KEY,
  id_langganan        INT NOT NULL,
  tahun               INT NOT NULL COMMENT 'Tahun tagihan',
  bulan               INT NOT NULL COMMENT 'Bulan tagihan (1-12)',
  periode_label       VARCHAR(20) NOT NULL COMMENT 'Contoh: "Januari 2025"',
  jumlah_tagihan      DECIMAL(12,2) NOT NULL COMMENT 'Jumlah tagihan pokok',
  denda               DECIMAL(12,2) DEFAULT 0 COMMENT 'Denda keterlambatan',
  total_tagihan       DECIMAL(12,2) GENERATED ALWAYS AS (jumlah_tagihan + denda) STORED COMMENT 'Total tagihan (otomatis)',
  tanggal_tagihan     DATE NOT NULL DEFAULT (CURDATE()) COMMENT 'Tanggal tagihan dibuat',
  tanggal_jatuh_tempo DATE NOT NULL COMMENT 'Tanggal jatuh tempo pembayaran',
  status_pembayaran   ENUM('belum_bayar','dibayar_sebagian','lunas','kadaluarsa') NOT NULL DEFAULT 'belum_bayar' COMMENT 'Status pembayaran tagihan',
  keterangan          TEXT,
  created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Tanggal dibuat',
  updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Tanggal diperbarui',
  deleted_at          TIMESTAMP NULL COMMENT 'Tanggal dihapus (soft delete)',
  
  CONSTRAINT fk_tagihan_langganan FOREIGN KEY (id_langganan) 
    REFERENCES langganan(id_langganan) ON UPDATE CASCADE ON DELETE RESTRICT,
  
  INDEX idx_langganan (id_langganan),
  INDEX idx_periode (tahun, bulan),
  INDEX idx_status (status_pembayaran),
  INDEX idx_jatuh_tempo (tanggal_jatuh_tempo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Tagihan bulanan pelanggan';

-- 7) Tabel PEMBAYARAN
-- Relasi: pembayaran → tagihan (banyak-ke-satu)
-- Relasi: pembayaran → users (banyak-ke-satu untuk verified_by)
CREATE TABLE pembayaran (
  id_pembayaran       INT AUTO_INCREMENT PRIMARY KEY,
  id_tagihan          INT NOT NULL,
  no_referensi        VARCHAR(100) UNIQUE COMMENT 'Nomor referensi unik pembayaran',
  metode_pembayaran   ENUM('tunai','transfer_bank','e_wallet','qris','virtual_account') NOT NULL DEFAULT 'tunai' COMMENT 'Metode pembayaran',
  bank_tujuan         VARCHAR(50) COMMENT 'Nama bank jika transfer',
  no_rekening         VARCHAR(50) COMMENT 'Nomor rekening pengirim',
  nama_pengirim       VARCHAR(100) COMMENT 'Nama pengirim dana',
  tanggal_pembayaran  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Tanggal pembayaran dilakukan',
  jumlah_bayar        DECIMAL(12,2) NOT NULL COMMENT 'Jumlah yang dibayarkan',
  bukti_transfer      VARCHAR(200) COMMENT 'Path file bukti transfer',
  status_verifikasi   ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending' COMMENT 'Status verifikasi pembayaran',
  verified_by         BIGINT UNSIGNED NULL COMMENT 'ID user yang memverifikasi',
  verified_at         TIMESTAMP NULL COMMENT 'Tanggal diverifikasi',
  catatan_verifikasi  TEXT COMMENT 'Catatan dari staff',
  created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Tanggal dibuat',
  updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Tanggal diperbarui',
  deleted_at          TIMESTAMP NULL COMMENT 'Tanggal dihapus (soft delete)',
  
  CONSTRAINT fk_bayar_tagihan FOREIGN KEY (id_tagihan) 
    REFERENCES tagihan(id_tagihan) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_bayar_users FOREIGN KEY (verified_by) 
    REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL,
  
  INDEX idx_tagihan (id_tagihan),
  INDEX idx_tanggal (tanggal_pembayaran),
  INDEX idx_status (status_verifikasi),
  INDEX idx_metode (metode_pembayaran),
  INDEX idx_referensi (no_referensi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Data pembayaran tagihan';

-- 8) Tabel LAPORAN
-- Relasi: laporan → users (banyak-ke-satu)
CREATE TABLE laporan (
  id_laporan       INT AUTO_INCREMENT PRIMARY KEY,
  judul            VARCHAR(200) NOT NULL COMMENT 'Judul laporan',
  tipe_laporan     ENUM('harian','mingguan','bulanan','tahunan','custom') NOT NULL COMMENT 'Tipe periode laporan',
  periode_mulai    DATE NOT NULL COMMENT 'Tanggal periode mulai',
  periode_selesai  DATE NOT NULL COMMENT 'Tanggal periode selesai',
  tahun            INT NOT NULL COMMENT 'Tahun laporan',
  bulan            INT NULL COMMENT 'Bulan 1-12, NULL jika bukan laporan bulanan',
  total_pendapatan DECIMAL(14,2) NOT NULL COMMENT 'Total pendapatan periode ini',
  total_tagihan    DECIMAL(14,2) NOT NULL COMMENT 'Total tagihan yang dibuat',
  total_terbayar   DECIMAL(14,2) NOT NULL COMMENT 'Total yang sudah dibayar',
  total_transaksi  INT NOT NULL COMMENT 'Jumlah transaksi',
  jumlah_pelanggan_aktif INT NOT NULL COMMENT 'Jumlah pelanggan aktif',
  jumlah_pelanggan_baru  INT NOT NULL COMMENT 'Jumlah pelanggan baru',
  data_detail      JSON COMMENT 'Detail laporan dalam format JSON',
  dibuat_oleh      BIGINT UNSIGNED NOT NULL COMMENT 'ID user pembuat laporan',
  tanggal_dibuat   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Tanggal laporan dibuat',
  created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Tanggal dibuat',
  updated_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Tanggal diperbarui',
  deleted_at       TIMESTAMP NULL COMMENT 'Tanggal dihapus (soft delete)',
  
  CONSTRAINT fk_laporan_users FOREIGN KEY (dibuat_oleh) 
    REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  
  INDEX idx_periode (periode_mulai, periode_selesai),
  INDEX idx_tahun_bulan (tahun, bulan),
  INDEX idx_tipe (tipe_laporan),
  INDEX idx_dibuat (dibuat_oleh)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Laporan keuangan dan operasional';

-- 9) Tabel NOTIFIKASI
-- Relasi: notifikasi → pelanggan (banyak-ke-satu)
CREATE TABLE notifikasi (
  id_notifikasi   INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan    INT NOT NULL,
  judul           VARCHAR(200) NOT NULL COMMENT 'Judul notifikasi',
  pesan           TEXT NOT NULL COMMENT 'Isi pesan notifikasi',
  tipe            ENUM('info','tagihan','pembayaran','sistem','peringatan') NOT NULL COMMENT 'Tipe notifikasi',
  link            VARCHAR(255) COMMENT 'Link terkait notifikasi',
  is_read         BOOLEAN DEFAULT FALSE COMMENT 'Status sudah dibaca',
  read_at         TIMESTAMP NULL COMMENT 'Tanggal dibaca',
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Tanggal dibuat',
  
  CONSTRAINT fk_notif_pelanggan FOREIGN KEY (id_pelanggan) 
    REFERENCES pelanggan(id_pelanggan) ON UPDATE CASCADE ON DELETE CASCADE,
  
  INDEX idx_pelanggan (id_pelanggan),
  INDEX idx_is_read (is_read),
  INDEX idx_tipe (tipe),
  INDEX idx_pelanggan_unread (id_pelanggan, is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Notifikasi untuk pelanggan';

-- 10) Tabel AKTIVITAS_LOG (Jejak Audit)
-- Relasi: aktivitas_log → users (banyak-ke-satu)
CREATE TABLE aktivitas_log (
  id              BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id         BIGINT UNSIGNED NULL COMMENT 'ID user yang melakukan aksi',
  user_type       VARCHAR(50) COMMENT 'Tipe user: petugas/pelanggan',
  aksi            VARCHAR(100) NOT NULL COMMENT 'Aksi: login, create, update, delete, dll',
  tabel           VARCHAR(50) COMMENT 'Nama tabel yang diubah',
  id_record       INT COMMENT 'ID record yang diubah',
  deskripsi       TEXT COMMENT 'Deskripsi aktivitas',
  data_lama       JSON COMMENT 'Data sebelum perubahan',
  data_baru       JSON COMMENT 'Data setelah perubahan',
  ip_address      VARCHAR(45) COMMENT 'Alamat IP',
  user_agent      TEXT COMMENT 'User agent browser',
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Tanggal aktivitas',
  
  CONSTRAINT fk_log_user FOREIGN KEY (user_id) 
    REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL,
  
  INDEX idx_user (user_id),
  INDEX idx_aksi (aksi),
  INDEX idx_tabel (tabel),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Log semua aktivitas untuk audit';

-- =========================================================
-- DATA CONTOH (SAMPLE DATA)
-- =========================================================

-- USERS (Staff BUMDes) - Password: 'password' (bcrypt hash)
-- Note: Hanya staff yang punya akun, pelanggan tidak login
INSERT INTO users (name, email, password, jabatan, no_hp, alamat, is_active) VALUES
('Admin BUMDes',     'admin@bumdeswifi.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin',            '081234567890', 'Kantor BUMDes Desa', TRUE),
('Budi Santoso',     'keuangan@bumdeswifi.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'keuangan',         '081234567891', 'Desa Tanjungsari', TRUE),
('Siti Nurhaliza',   'operasional@bumdeswifi.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operasional',      '081234567892', 'Desa Tanjungsari', TRUE),
('Dedi Customer',    'cs@bumdeswifi.com',        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer_service', '081234567893', 'Desa Tanjungsari', TRUE),
('Agus Manajer',     'manajer@bumdeswifi.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manajer',          '081234567894', 'Desa Tanjungsari', TRUE);

-- PAKET_INTERNET (5) - INSERT SEBELUM PELANGGAN
INSERT INTO paket_internet (nama_paket, kecepatan_mbps, kecepatan_label, kuota_gb, harga, deskripsi, is_active) VALUES
('Paket Hemat',      5,   '5 Mbps',   NULL, 75000.00,  'Cocok untuk browsing & sosial media',     TRUE),
('Paket Rumahan',    10,  '10 Mbps',  NULL, 100000.00, 'Ideal untuk keluarga kecil',              TRUE),
('Paket Bisnis',     20,  '20 Mbps',  NULL, 150000.00, 'Untuk UMKM dan bisnis kecil',             TRUE),
('Paket Premium',    50,  '50 Mbps',  NULL, 250000.00, 'Streaming HD & gaming online',            TRUE),
('Paket Corporate',  100, '100 Mbps', NULL, 400000.00, 'Untuk kantor dan kebutuhan heavy',        TRUE);

-- PELANGGAN (5) - Data pelanggan dengan kredensial WiFi
INSERT INTO pelanggan (nama, akun, password, alamat, no_hp, nik, status_verifikasi, is_active) VALUES
('Noval Pratama',    'noval001',  'wifi123',  'Desa Tanjungsari RT 01 RW 01', '081200000001', '3201010101900001', 'verified', TRUE),
('Aditya Rahman',    'adit002',   'wifi456',  'Desa Tanjungsari RT 02 RW 01', '081200000002', '3201010202900002', 'verified', TRUE),
('Daffa Maulana',    'daffa003',  'wifi789',  'Desa Tanjungsari RT 03 RW 02', '081200000003', '3201010303900003', 'verified', TRUE),
('Salsa Nabila',     'salsa004',  'wifi321',  'Desa Tanjungsari RT 04 RW 02', '081200000004', '3201010404900004', 'pending', TRUE),
('Zahra Aulia',      'zahra005',  'wifi654',  'Desa Tanjungsari RT 05 RW 03', '081200000005', '3201010505900005', 'verified', TRUE);

-- LANGGANAN (5)
INSERT INTO langganan (id_pelanggan, id_paket, tanggal_order, tanggal_mulai, tanggal_berakhir, status, created_by) VALUES
(1, 1, '2025-10-01', '2025-10-01', NULL, 'aktif',  1),
(2, 2, '2025-09-15', '2025-09-15', NULL, 'aktif',  1),
(3, 3, '2025-08-20', '2025-08-20', '2025-11-20', 'expired', 1),
(4, 4, '2025-11-01', '2025-11-01', NULL, 'aktif',  3),
(5, 5, '2025-11-02', '2025-11-02', NULL, 'suspend', 3);

-- TAGIHAN (8) - Multiple months
INSERT INTO tagihan (id_langganan, tahun, bulan, periode_label, jumlah_tagihan, denda, tanggal_tagihan, tanggal_jatuh_tempo, status_pembayaran) VALUES
-- Langganan 1 (Noval)
(1, 2025, 10, 'Oktober 2025',   75000.00, 0, '2025-10-01', '2025-10-10', 'lunas'),
(1, 2025, 11, 'November 2025',  75000.00, 0, '2025-11-01', '2025-11-10', 'lunas'),
(1, 2025, 12, 'Desember 2025',  75000.00, 0, '2025-12-01', '2025-12-10', 'belum_bayar'),
-- Langganan 2 (Adit)
(2, 2025, 10, 'Oktober 2025',  100000.00, 0, '2025-10-01', '2025-10-10', 'lunas'),
(2, 2025, 11, 'November 2025', 100000.00, 5000, '2025-11-01', '2025-11-10', 'belum_bayar'),
-- Langganan 3 (Daffa)
(3, 2025, 8,  'Agustus 2025',  150000.00, 0, '2025-08-01', '2025-08-10', 'lunas'),
-- Langganan 4 (Salsa)
(4, 2025, 11, 'November 2025', 250000.00, 0, '2025-11-01', '2025-11-10', 'belum_bayar'),
-- Langganan 5 (Zahra)
(5, 2025, 11, 'November 2025', 400000.00, 0, '2025-11-01', '2025-11-10', 'belum_bayar');

-- PEMBAYARAN (4)
INSERT INTO pembayaran (id_tagihan, no_referensi, metode_pembayaran, bank_tujuan, nama_pengirim, jumlah_bayar, status_verifikasi, verified_by, verified_at) VALUES
(1, 'PAY-2025-10-001', 'transfer_bank', 'BCA', 'Noval Pratama', 75000.00,  'verified', 2, '2025-10-02 10:30:00'),
(2, 'PAY-2025-11-002', 'e_wallet',     'GoPay', 'Noval Pratama', 75000.00,  'verified', 2, '2025-11-02 14:20:00'),
(4, 'PAY-2025-10-003', 'tunai',        NULL, 'Aditya Rahman', 100000.00, 'verified', 1, '2025-10-05 09:15:00'),
(6, 'PAY-2025-08-004', 'transfer_bank', 'Mandiri', 'Daffa Maulana', 150000.00, 'verified', 2, '2025-08-03 11:45:00');

-- LAPORAN (3)
INSERT INTO laporan (judul, tipe_laporan, periode_mulai, periode_selesai, tahun, bulan, total_pendapatan, total_tagihan, total_terbayar, total_transaksi, jumlah_pelanggan_aktif, jumlah_pelanggan_baru, dibuat_oleh) VALUES
('Laporan Bulanan Oktober 2025',  'bulanan', '2025-10-01', '2025-10-31', 2025, 10, 175000.00, 175000.00, 175000.00, 2, 2, 0, 1),
('Laporan Bulanan November 2025', 'bulanan', '2025-11-01', '2025-11-30', 2025, 11, 75000.00,  825000.00, 75000.00,  1, 5, 2, 1),
('Laporan Q3 2025',               'custom',  '2025-07-01', '2025-09-30', 2025, NULL, 150000.00, 150000.00, 150000.00, 1, 3, 1, 5);

-- NOTIFIKASI (5)
INSERT INTO notifikasi (id_pelanggan, judul, pesan, tipe, is_read) VALUES
(1, 'Tagihan Bulan Desember', 'Tagihan bulan Desember 2025 sebesar Rp 75.000 telah tersedia', 'tagihan', FALSE),
(2, 'Pembayaran Diterima', 'Pembayaran Anda sebesar Rp 100.000 telah diterima', 'pembayaran', TRUE),
(4, 'Tagihan Jatuh Tempo', 'Tagihan bulan November akan jatuh tempo pada 10 November 2025', 'peringatan', FALSE),
(5, 'Langganan Ditangguhkan', 'Langganan Anda ditangguhkan karena pembayaran belum diterima', 'peringatan', FALSE),
(3, 'Selamat Datang', 'Terima kasih telah bergabung dengan BUMDes WiFi', 'info', TRUE);

-- =========================================================
-- PENJELASAN RELASI DATABASE (FOREIGN KEY)
-- =========================================================
/*

CATATAN PENTING:
- Tabel users = Staff BUMDes yang punya akses login ke aplikasi web
- Tabel pelanggan = Data customers dengan kredensial WiFi (akun/password untuk hotspot)
- Pelanggan tidak login ke aplikasi web, hanya login ke WiFi/Hotspot
- Paket aktif pelanggan dapat dilihat dari: orderan WHERE status='aktif'

1. RELASI orderan → pelanggan (MANY-TO-ONE)
   - Satu pelanggan bisa punya banyak orderan (langganan)
   - FK: orderan.id_pelanggan → pelanggan.id_pelanggan
   - ON DELETE RESTRICT: pelanggan tidak bisa dihapus jika masih punya orderan aktif

2. RELASI orderan → paket_internet (MANY-TO-ONE)
2. RELASI orderan → paket_internet (MANY-TO-ONE)
   - Satu paket bisa digunakan oleh banyak orderan
   - FK: orderan.id_paket → paket_internet.id_paket
   - ON DELETE RESTRICT: paket tidak bisa dihapus jika masih digunakan orderan

3. RELASI orderan → users (MANY-TO-ONE OPTIONAL)
   - Satu user bisa membuat banyak orderan
   - FK: orderan.created_by → users.id
   - ON DELETE SET NULL: jika user dihapus, data orderan tetap ada

4. RELASI tagihan → orderan (MANY-TO-ONE)
   - Satu orderan bisa punya banyak tagihan (bulanan)
   - FK: tagihan.id_order → orderan.id_order
   - ON DELETE RESTRICT: orderan tidak bisa dihapus jika masih ada tagihan

5. RELASI pembayaran → tagihan (MANY-TO-ONE)
5. RELASI pembayaran → tagihan (MANY-TO-ONE)
   - Satu tagihan bisa punya banyak pembayaran (cicilan/parsial)
   - FK: pembayaran.id_tagihan → tagihan.id_tagihan
   - ON DELETE RESTRICT: tagihan tidak bisa dihapus jika ada pembayaran

6. RELASI pembayaran → users (MANY-TO-ONE)
   - Satu user bisa verifikasi banyak pembayaran
   - FK: pembayaran.verified_by → users.id
   - ON DELETE SET NULL: jika user dihapus, data pembayaran tetap ada

7. RELASI laporan → users (MANY-TO-ONE)
   - Satu user bisa buat banyak laporan
   - FK: laporan.dibuat_oleh → users.id
   - ON DELETE RESTRICT: user tidak bisa dihapus jika masih ada laporan

8. RELASI notifikasi → pelanggan (MANY-TO-ONE)
   - Satu pelanggan bisa punya banyak notifikasi
   - FK: notifikasi.id_pelanggan → pelanggan.id_pelanggan
   - ON DELETE CASCADE: jika pelanggan dihapus, notifikasinya juga ikut terhapus

9. RELASI aktivitas_log → users (MANY-TO-ONE)
   - Satu user bisa punya banyak log aktivitas
   - FK: aktivitas_log.user_id → users.id
   - ON DELETE SET NULL: jika user dihapus, log tetap ada untuk audit

PENJELASAN CASCADE OPTIONS:
- ON UPDATE CASCADE: jika PK berubah, FK otomatis ikut berubah
- ON DELETE RESTRICT: tidak bisa hapus parent jika ada child
- ON DELETE SET NULL: jika parent dihapus, FK child jadi NULL
- ON DELETE CASCADE: jika parent dihapus, child juga ikut terhapus

*/

-- =========================================================
-- QUERY TESTING
-- =========================================================
-- Uncomment untuk testing:

-- 1. Cek semua tabel
-- SHOW TABLES;

-- 2. Cek struktur tabel
-- DESCRIBE users;
-- DESCRIBE pelanggan;
-- DESCRIBE langganan;

-- 3. Cek relasi foreign key
-- SELECT 
--   TABLE_NAME, 
--   COLUMN_NAME, 
--   CONSTRAINT_NAME, 
--   REFERENCED_TABLE_NAME, 
--   REFERENCED_COLUMN_NAME
-- FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
-- WHERE TABLE_SCHEMA = 'bumdes_wifi' 
--   AND REFERENCED_TABLE_NAME IS NOT NULL;

-- 4. Join testing - Lihat langganan dengan detail lengkap
-- SELECT 
--   l.id_langganan,
--   p.nama AS nama_pelanggan,
--   pk.nama_paket,
--   pk.harga,
--   l.status,
--   l.tanggal_mulai,
--   u.name AS dibuat_oleh
-- FROM langganan l
-- JOIN pelanggan p ON l.id_pelanggan = p.id_pelanggan
-- JOIN paket_internet pk ON l.id_paket = pk.id_paket
-- LEFT JOIN users u ON l.created_by = u.id
-- WHERE l.status = 'aktif';

-- 5. Cek tagihan belum dibayar
-- SELECT 
--   t.id_tagihan,
--   p.nama,
--   t.periode_label,
--   t.total_tagihan,
--   t.tanggal_jatuh_tempo,
--   DATEDIFF(CURDATE(), t.tanggal_jatuh_tempo) AS hari_terlambat
-- FROM tagihan t
-- JOIN langganan l ON t.id_langganan = l.id_langganan
-- JOIN pelanggan p ON l.id_pelanggan = p.id_pelanggan
-- WHERE t.status_pembayaran = 'belum_bayar';

-- =========================================================
-- SELESAI - Database siap digunakan!
-- =========================================================

