# Book Class - PHP + MySQL (Login, Persetujuan, Tema Biru)

## Isi folder
- index.php            pintu masuk (otomatis ke login / halaman sesuai peran)
- login.php            Masuk & Daftar
- admin.php            halaman Admin
- user.php             halaman Pengguna
- api.php              REST API + hak akses + pembatasan login
- auth.php, account_widget.php, account.js   sesi, menu akun, ubah password
- theme.css, theme.js  tema biru (warna & gaya dipakai semua halaman)
- config.php           koneksi database + pengaturan keamanan/pendaftaran
- database.sql         database LENGKAP (hapus & buat ulang semua tabel + data awal)
- upgrade_v2.sql       upgrade dari versi sebelumnya (data lama aman)

## Pasang di Laragon / XAMPP
1. Start Apache + MySQL.
2. phpMyAdmin -> Import:
   - Baru / boleh reset semua data                       : database.sql
   - Sudah punya tabel `akun` (versi login sebelumnya)   : upgrade_v2.sql (jalankan SEKALI)
3. Salin semua file ke www\book_class\ (timpa file lama).
4. Buka http://localhost/book_class/  (tekan Ctrl+F5 agar tampilan baru termuat)
5. Setelah import, hapus database.sql dan upgrade_v2.sql dari folder web.

## Akun bawaan (segera ganti password)
Admin: admin / admin123      Pengguna: budi, siti, aris, dewi / user123

## Fitur keamanan & alur
- Pembatasan login: 5x salah (per username + IP) atau 20x (per IP) dalam 15 menit
  -> dikunci 15 menit. Angka bisa diubah di config.php.
- Pendaftaran: akun baru berstatus "Menunggu" dan tidak bisa login sampai admin menyetujui
  (tab Pengguna / kartu "Perlu Tindakan" di Dashboard). Maks. 5 pendaftaran per IP per jam.
  Pendaftaran bisa ditutup total: ubah REGISTRATION_OPEN menjadi false di config.php.
- Reservasi: admin dapat Setujui atau Tolak langsung dari daftar. Penolakan WAJIB beserta
  alasan, dan alasan tampil di halaman pemohon.
- Admin dapat menonaktifkan / mengaktifkan kembali akun; berlaku seketika (sesi ikut putus).
