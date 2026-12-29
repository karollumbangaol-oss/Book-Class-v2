-- ============================================================
-- Book Class - Database MySQL / MariaDB
-- Cara pakai: phpMyAdmin > tab "Import" > pilih file ini > Go
-- ============================================================
CREATE DATABASE IF NOT EXISTS book_class
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_class;

DROP TABLE IF EXISTS percobaan_login;
DROP TABLE IF EXISTS akun;
DROP TABLE IF EXISTS reservasi;
DROP TABLE IF EXISTS pengguna;
DROP TABLE IF EXISTS ruang;

-- 1. Tabel ruang
CREATE TABLE ruang (
  id_ruang     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_ruang   VARCHAR(100) NOT NULL,
  lokasi       VARCHAR(150) NOT NULL,
  kapasitas    SMALLINT UNSIGNED NOT NULL,
  status_aktif TINYINT(1) NOT NULL DEFAULT 1,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_ruang),
  UNIQUE KEY uq_nama_ruang (nama_ruang)
) ENGINE=InnoDB;

-- 2. Tabel pengguna
CREATE TABLE pengguna (
  id_pengguna INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nim         VARCHAR(30)  NOT NULL,
  nama        VARCHAR(100) NOT NULL,
  kelas       VARCHAR(30)  NOT NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pengguna),
  UNIQUE KEY uq_nim (nim)
) ENGINE=InnoDB;

-- 3. Tabel reservasi (relasi ke ruang & pengguna)
CREATE TABLE reservasi (
  id_reservasi INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_ruang     INT UNSIGNED NOT NULL,
  id_pengguna  INT UNSIGNED NOT NULL,
  tanggal      DATE NOT NULL,
  jam_mulai    TIME NOT NULL,
  jam_selesai  TIME NOT NULL,
  keperluan    VARCHAR(255) NOT NULL,
  status       ENUM('Diajukan','Disetujui','Ditolak','Selesai','Batal') NOT NULL DEFAULT 'Diajukan',
  alasan_penolakan VARCHAR(255) NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_reservasi),
  KEY idx_cek_bentrok (id_ruang, tanggal, status),
  KEY idx_pengguna (id_pengguna),
  CONSTRAINT fk_res_ruang    FOREIGN KEY (id_ruang)    REFERENCES ruang(id_ruang)       ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_res_pengguna FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_jam CHECK (jam_selesai > jam_mulai)
) ENGINE=InnoDB;

-- Data awal
INSERT INTO ruang (id_ruang, nama_ruang, lokasi, kapasitas, status_aktif) VALUES
(1,'Ruang Teori 101','Gedung A - Lantai 1',40,1),
(2,'Laboratorium Komputer A','Gedung B - Lantai 2',30,1),
(3,'Ruang Seminar 201','Gedung Utama - Lantai 2',60,1),
(4,'Ruang Diskusi 302','Perpustakaan Lantai 3',15,1);

INSERT INTO pengguna (id_pengguna, nim, nama, kelas) VALUES
(1,'3312401001','Budi Pratama','IF-3A'),
(2,'3312401008','Siti Aminah','IF-3B'),
(3,'1988051201','Dr. Aris Setiawan','Dosen'),
(4,'3312402015','Dewi Lestari','MJ-2A');

INSERT INTO reservasi (id_reservasi, id_ruang, id_pengguna, tanggal, jam_mulai, jam_selesai, keperluan, status) VALUES
(101,1,1,'2026-10-22','08:00','10:00','Diskusi Kelompok Tugas Pemrograman Web','Disetujui'),
(102,2,3,'2026-10-22','10:30','13:00','Praktikum Pemrograman Lanjut','Disetujui'),
(103,3,2,'2026-10-23','09:00','12:00','Seminar Himpunan Mahasiswa','Diajukan');

-- 4. Tabel akun (login). Password disimpan sebagai hash bcrypt, bukan teks asli.
CREATE TABLE IF NOT EXISTS akun (
  id_akun       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(30)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','pengguna') NOT NULL DEFAULT 'pengguna',
  status        ENUM('menunggu','aktif','ditolak') NOT NULL DEFAULT 'aktif',
  id_pengguna   INT UNSIGNED NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_akun),
  UNIQUE KEY uq_username (username),
  UNIQUE KEY uq_akun_pengguna (id_pengguna),
  CONSTRAINT fk_akun_pengguna FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Akun awal (SEGERA ganti password setelah login pertama):
--   admin / admin123                    (role admin)
--   budi, siti, aris, dewi / user123    (role pengguna, terhubung ke tabel pengguna)
INSERT INTO akun (username, password_hash, role, id_pengguna) VALUES
('admin','$2y$10$R1/1UvHZCuOO1qcDpoTn8OY8LrQ9yDKQhIVOSETWq9JRoFvBiQRSO','admin',NULL),
('budi','$2y$10$7Ke5l3.NyBeQKavMv4VfOut759PJQebQm4XnjuzgIkg9FLV.IFoVO','pengguna',1),
('siti','$2y$10$LNmA/dN7h4zI1dzhqw6o1eKWmtum8F/mx.G97xZHyyKN76hMMCCwC','pengguna',2),
('aris','$2y$10$DjUm4TdMzxfYic.Z15qqZuKiM33sZ8Q4Oe82/SKXqH4TT9r1p88Ey','pengguna',3),
('dewi','$2y$10$RULjOvhxCL0wlnN3oI9Sx.1jIgCgQeGzSfJeWumsBBQtJ1eMsp9t6','pengguna',4);

-- 5. Tabel pencatat percobaan login gagal & pendaftaran (untuk pembatasan / anti brute-force)
CREATE TABLE IF NOT EXISTS percobaan_login (
  id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  jenis    ENUM('login','daftar') NOT NULL DEFAULT 'login',
  username VARCHAR(60) NOT NULL,
  ip       VARCHAR(45) NOT NULL,
  waktu    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_user_ip (jenis, username, ip, waktu),
  KEY idx_ip (jenis, ip, waktu)
) ENGINE=InnoDB;
