-- ============================================================
--  GaiaCity CI3 – Database Schema
--  Import: mysql -u root -p < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS gaiacity_ci
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE gaiacity_ci;

-- ── Tabel users ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
  id         INT          UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  role       ENUM('admin','officer','citizen') NOT NULL DEFAULT 'citizen',
  created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Tabel laporan_lingkungan ──────────────────────────────────
CREATE TABLE IF NOT EXISTS laporan_lingkungan (
  id         INT          UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT          UNSIGNED NOT NULL,
  judul      VARCHAR(200) NOT NULL,
  kategori   ENUM('Polusi Udara','Sampah Liar','Banjir','Kerusakan Pohon','Lainnya') NOT NULL,
  deskripsi  TEXT         NOT NULL,
  lokasi     VARCHAR(255) NOT NULL,
  foto       VARCHAR(255) DEFAULT NULL,
  status     ENUM('Pending','Diproses','Selesai') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Data awal: akun demo ──────────────────────────────────────
-- Password semua akun: Password123
INSERT INTO users (name, email, password, role) VALUES
  ('Admin GaiaCity',  'admin@gaiacity.id',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
  ('Petugas Kota',    'officer@gaiacity.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'officer'),
  ('Warga Kota',      'citizen@gaiacity.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'citizen');

-- ── Sesi CI3 (jika menggunakan driver database) ───────────────
-- CREATE TABLE IF NOT EXISTS ci_sessions (
--   id          VARCHAR(128) NOT NULL,
--   ip_address  VARCHAR(45)  NOT NULL,
--   timestamp   INT(10) UNSIGNED DEFAULT 0 NOT NULL,
--   data        BLOB NOT NULL,
--   PRIMARY KEY (id), KEY ci_sessions_timestamp (timestamp)
-- );
