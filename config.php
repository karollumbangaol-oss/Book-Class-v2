<?php
// Sesuaikan dengan pengaturan MySQL kamu (default XAMPP/Laragon: root tanpa password)
date_default_timezone_set('Asia/Jakarta'); // WIB (Batam/Jakarta)

const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'book_class';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

// ---- Pengaturan keamanan & pendaftaran ----
const REGISTRATION_OPEN       = true; // false = tab "Daftar" ditutup, akun hanya dibuat admin
const LOGIN_MAX_PER_USER      = 5;    // gagal login maksimal per (username + IP) dalam jendela waktu
const LOGIN_MAX_PER_IP        = 20;   // gagal login maksimal per IP dalam jendela waktu
const LOGIN_WINDOW_MIN        = 15;   // jendela waktu & lama penguncian (menit)
const REGISTER_MAX_PER_IP_HR  = 5;    // maksimal pendaftaran baru per IP per jam
