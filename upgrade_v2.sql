-- Upgrade dari versi sebelumnya (yang sudah punya tabel `akun`). Data lama TIDAK hilang.
-- phpMyAdmin > pilih database book_class > tab Import > pilih file ini > Go.
-- Jalankan SATU KALI saja (menjalankan dua kali akan error "Duplicate column").
USE book_class;

-- 1. Status akun: pendaftar baru harus disetujui admin dulu
ALTER TABLE akun
  ADD COLUMN status ENUM('menunggu','aktif','ditolak') NOT NULL DEFAULT 'aktif' AFTER role;

-- 2. Reservasi: status "Ditolak" + alasan penolakan
ALTER TABLE reservasi
  MODIFY COLUMN status ENUM('Diajukan','Disetujui','Ditolak','Selesai','Batal') NOT NULL DEFAULT 'Diajukan',
  ADD COLUMN alasan_penolakan VARCHAR(255) NULL AFTER status;

-- 3. Pencatat percobaan login gagal (pembatasan login)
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
