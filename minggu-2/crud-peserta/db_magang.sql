-- Database: db_magang
-- Aplikasi CRUD Data Peserta Magang (Minggu 2 - Bagian B)

CREATE DATABASE IF NOT EXISTS `db_magang`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_magang`;

-- 1. Tabel divisi
CREATE TABLE IF NOT EXISTS `divisi` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama_divisi` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel peserta (relasi ke divisi melalui divisi_id)
CREATE TABLE IF NOT EXISTS `peserta` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `no_hp` VARCHAR(25) NOT NULL,
  `kampus` VARCHAR(150) NOT NULL,
  `divisi_id` INT UNSIGNED NOT NULL,
  `foto` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('Aktif', 'Cuti', 'Selesai') NOT NULL DEFAULT 'Aktif',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_peserta_divisi`
    FOREIGN KEY (`divisi_id`) REFERENCES `divisi`(`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel users (login admin)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(60) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data awal divisi
INSERT IGNORE INTO `divisi` (`id`, `nama_divisi`) VALUES
  (1, 'Web Development'),
  (2, 'Mobile Development'),
  (3, 'UI/UX Design'),
  (4, 'AI Engineering'),
  (5, 'Quality Assurance');

-- Akun admin default: username = admin | password = admin123 (bcrypt)
INSERT IGNORE INTO `users` (`username`, `password`) VALUES
  ('admin', '$2y$10$xCMdpopfWR7DpnRovBJIxu6gISWPKRIOf15I6HMcvZuPxFzG6iU52');

-- 7 data peserta contoh (agar pagination 5 data/halaman langsung terlihat)
INSERT IGNORE INTO `peserta` (`nama`, `email`, `no_hp`, `kampus`, `divisi_id`, `foto`, `status`) VALUES
  ('Afif Ananda Utama', 'afif@contoh.id', '081234567801', 'Politeknik Negeri Batam', 1, NULL, 'Aktif'),
  ('Muhammad Syahid', 'syahid@contoh.id', '081234567802', 'Universitas Negeri Padang', 1, NULL, 'Aktif'),
  ('Nadia Kusuma', 'nadia@contoh.id', '081234567803', 'Institut Teknologi Bandung', 3, NULL, 'Aktif'),
  ('Raka Pratama', 'raka@contoh.id', '081234567804', 'Universitas Indonesia', 4, NULL, 'Aktif'),
  ('Dimas Saputra', 'dimas@contoh.id', '081234567805', 'Universitas Gadjah Mada', 5, NULL, 'Cuti'),
  ('Siti Rahmawati', 'siti@contoh.id', '081234567806', 'Universitas Brawijaya', 2, NULL, 'Aktif'),
  ('Budi Santoso', 'budi@contoh.id', '081234567807', 'Politeknik Negeri Batam', 1, NULL, 'Selesai');
