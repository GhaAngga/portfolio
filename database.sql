-- ============================================================
-- DATABASE: portfolio_angga
-- Dibuat untuk Website Portofolio Angga Marfika Saptohadi
-- ============================================================

CREATE DATABASE IF NOT EXISTS portfolio_angga CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_angga;

-- ============================================================
-- TABEL: contacts (Pesan Kontak dari Pengunjung)
-- Kolom: id, nama, email, whatsapp, pesan, created_at, is_read
-- ============================================================
CREATE TABLE IF NOT EXISTS contacts (
    id          INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL COMMENT 'Nama pengirim',
    email       VARCHAR(150) NOT NULL COMMENT 'Alamat email pengirim',
    whatsapp    VARCHAR(20)  NOT NULL COMMENT 'Nomor WhatsApp pengirim',
    pesan       TEXT         NOT NULL COMMENT 'Isi pesan',
    is_read     TINYINT(1)   NOT NULL DEFAULT 0 COMMENT '0=belum dibaca, 1=sudah dibaca',
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu kirim pesan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABEL: projects (Galeri Proyek)
-- ============================================================
CREATE TABLE IF NOT EXISTS projects (
    id          INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul       VARCHAR(200) NOT NULL COMMENT 'Judul proyek',
    deskripsi   TEXT         NOT NULL COMMENT 'Deskripsi proyek',
    teknologi   VARCHAR(255)          COMMENT 'Teknologi yang digunakan (comma-separated)',
    gambar      VARCHAR(255)          COMMENT 'Nama file gambar',
    link_demo   VARCHAR(255)          COMMENT 'URL demo (opsional)',
    link_github VARCHAR(255)          COMMENT 'URL GitHub (opsional)',
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABEL: admins (Akun Admin)
-- ============================================================
CREATE TABLE IF NOT EXISTS admins (
    id          INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    username    VARCHAR(60)  NOT NULL UNIQUE,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL COMMENT 'Bcrypt hashed',
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- DATA CONTOH: admin default
-- password: Admin@1234  (bcrypt hash)
-- ============================================================
INSERT INTO admins (nama, username, email, password) VALUES
('Angga Marfika Saptohadi', 'angga_admin', 'ghaa.saptohadi17@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.ucrm3a.ue');
-- CATATAN: Password default = "password" (ganti setelah login pertama)

-- ============================================================
-- DATA CONTOH: projects
-- ============================================================
INSERT INTO projects (judul, deskripsi, teknologi, gambar, link_demo, link_github) VALUES
('Sistem Monitoring Jaringan', 'Aplikasi web untuk monitoring jaringan fiber optik secara real-time menggunakan NMS terintegrasi.', 'PHP, MySQL, JavaScript, NMS', NULL, NULL, NULL),
('Aplikasi CRM Ticketing', 'Sistem manajemen trouble ticket berbasis web untuk koordinasi tim teknisi lapangan.', 'CodeIgniter 4, MySQL, Bootstrap', NULL, NULL, NULL),
('Smart System - Olimpiade Vokasi', 'Proyek Smart Application yang diikutsertakan dalam Olimpiade Vokasi Indonesia 2023.', 'PHP, MySQL, Laravel, Canva', NULL, NULL, NULL);

-- ============================================================
-- DATA CONTOH: contacts
-- ============================================================
INSERT INTO contacts (nama, email, whatsapp, pesan, is_read) VALUES
('Budi Santoso', 'budi@example.com', '081234567890', 'Halo Angga, saya tertarik untuk kolaborasi proyek web development. Bisa kita diskusi lebih lanjut?', 0),
('Siti Rahayu', 'siti@example.com', '089876543210', 'Selamat atas prestasi Juara 1 PIKMI 2024! Saya ingin bertanya tentang pengalaman Anda di bidang jaringan.', 1);
