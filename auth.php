<?php
/** Helper sesi & autentikasi (dipakai api.php dan halaman PHP). */
require_once __DIR__ . '/config.php';

function start_session(): void {
    if (session_status() !== PHP_SESSION_NONE) return;
    $dir  = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $path = rtrim($dir, '/') . '/';
    session_name('bookclass_sid');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => $path,
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

/** Pengguna yang sedang login (dicek ulang ke database tiap request), atau null. */
function current_user(): ?array {
    start_session();
    $id = $_SESSION['id_akun'] ?? null;
    if (!$id) return null;
    $st = db()->prepare(
        'SELECT a.id_akun, a.username, a.role, a.status, a.id_pengguna, p.nim, p.nama, p.kelas
           FROM akun a LEFT JOIN pengguna p ON p.id_pengguna = a.id_pengguna
          WHERE a.id_akun = ?');
    $st->execute([$id]);
    $u = $st->fetch();
    if (!$u || $u['status'] !== 'aktif') { $_SESSION = []; return null; }
    $u['id_akun']     = (int)$u['id_akun'];
    $u['id_pengguna'] = $u['id_pengguna'] !== null ? (int)$u['id_pengguna'] : null;
    if ($u['role'] === 'admin') { $u['nama'] = 'Administrator'; $u['nim'] = ''; $u['kelas'] = 'Admin'; }
    return $u;
}

function home_for(string $role): string { return $role === 'admin' ? 'admin.php' : 'user.php'; }

/** Dipakai di bagian atas halaman: wajib login (dan role tertentu), kalau tidak -> redirect. */
function require_page(?string $role = null): array {
    $u = current_user();
    if (!$u) { header('Location: login.php'); exit; }
    if ($role !== null && $u['role'] !== $role) { header('Location: ' . home_for($u['role'])); exit; }
    header('Cache-Control: no-store');
    return $u;
}

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
