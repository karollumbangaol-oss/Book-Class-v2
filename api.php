<?php
/**
 * Book Class REST API (PHP + MySQL / PDO) dengan login berbasis sesi.
 *
 * Auth   : POST api.php?r=auth&a=login|register|logout|password   GET api.php?r=auth&a=me
 * Data   : GET  api.php?r=all
 *          POST/PUT/DELETE api.php?r=ruang|pengguna|reservasi[&id=N]
 * Hak akses: admin = semua; pengguna = hanya reservasi miliknya (master ruang/pengguna dikunci).
 */
require __DIR__ . '/auth.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

const DUMMY_HASH = '$2y$10$l/z9kp282ORblrFH/XNwle6mvUADioJKeuw9z.K8BtOgIE65zZ1tG';

function out($data, int $code = 200): void { http_response_code($code); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function fail(string $msg, int $code = 422): void {
    $pdo = db(); if ($pdo->inTransaction()) $pdo->rollBack();
    out(['error' => $msg], $code);
}
function hm(string $t): string { return substr($t, 0, 5); }   // 08:00:00 -> 08:00
function ulen(string $s): int { return (int)preg_match_all('/./su', $s) ?: strlen($s); } // panjang karakter UTF-8 tanpa mbstring
function valid_username(string $u): bool { return (bool)preg_match('/^[A-Za-z0-9_.]{3,30}$/', $u); }
function valid_password(string $p): bool { return strlen($p) >= 6 && strlen($p) <= 72; }
/** [jumlah gagal, sisa detik penguncian] untuk kunci "username+IP" ($key diisi) atau seluruh IP ($key = null). */
function login_state(PDO $pdo, ?string $key, string $ip): array {
    $w   = LOGIN_WINDOW_MIN * 60;
    $max = $key === null ? LOGIN_MAX_PER_IP : LOGIN_MAX_PER_USER;
    $sql = "SELECT COUNT(*) AS c, UNIX_TIMESTAMP() - UNIX_TIMESTAMP(MAX(waktu)) AS umur FROM percobaan_login
             WHERE jenis='login' AND ip=? AND waktu > NOW() - INTERVAL $w SECOND" . ($key === null ? '' : ' AND username=?');
    $st = $pdo->prepare($sql);
    $st->execute($key === null ? [$ip] : [$ip, $key]);
    $r = $st->fetch();
    $c = (int)$r['c'];
    $lock = ($c >= $max && $r['umur'] !== null) ? max(0, $w - (int)$r['umur']) : 0;
    return [$c, $lock];
}
function login_session(int $idAkun): void { start_session(); session_regenerate_id(true); $_SESSION['id_akun'] = $idAkun; }

$method   = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['r'] ?? '';
$action   = $_GET['a'] ?? '';
$id       = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$in       = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) $in = [];

// Perlindungan CSRF: semua request tulis harus membawa header khusus (tidak bisa dikirim dari form situs lain)
if ($method !== 'GET' && ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'fetch') fail('Permintaan tidak valid.', 403);

try {
    $pdo = db();

    // ======================= AUTH =======================
    if ($resource === 'auth') {
        if ($action === 'me' && $method === 'GET') {
            $u = current_user();
            if (!$u) fail('Belum login.', 401);
            out(['username' => $u['username'], 'role' => $u['role'], 'nama' => $u['nama']]);
        }

        if ($action === 'login' && $method === 'POST') {
            $username = trim($in['username'] ?? ''); $pw = (string)($in['password'] ?? '');
            if ($username === '' || $pw === '') fail('Username dan password wajib diisi.');
            $key = strtolower(substr($username, 0, 60));
            $ip  = substr($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', 0, 45);

            // Pembatasan: terlalu banyak gagal -> kunci sementara (berlaku juga untuk username yang tidak ada)
            $lock = max(login_state($pdo, $key, $ip)[1], login_state($pdo, null, $ip)[1]);
            if ($lock > 0) fail('Terlalu banyak percobaan gagal. Coba lagi dalam ' . (int)ceil($lock / 60) . ' menit.', 429);

            $st = $pdo->prepare('SELECT id_akun, password_hash, role, status FROM akun WHERE username = ?');
            $st->execute([$username]);
            $row = $st->fetch();
            $ok = password_verify($pw, $row['password_hash'] ?? DUMMY_HASH);
            if (!$row || !$ok) {
                $pdo->prepare("INSERT INTO percobaan_login (jenis,username,ip) VALUES ('login',?,?)")->execute([$key, $ip]);
                $pdo->exec("DELETE FROM percobaan_login WHERE waktu < NOW() - INTERVAL 1 DAY");
                usleep(400000);
                $sisa = LOGIN_MAX_PER_USER - login_state($pdo, $key, $ip)[0];
                if ($sisa <= 0) fail('Terlalu banyak percobaan gagal. Akun dikunci selama ' . LOGIN_WINDOW_MIN . ' menit.', 429);
                fail("Username atau password salah. Sisa percobaan: $sisa.", 401);
            }
            // Password benar -> baru cek status akun
            if ($row['status'] === 'menunggu') fail('Akun Anda sedang menunggu persetujuan admin. Silakan coba lagi nanti.', 403);
            if ($row['status'] === 'ditolak')  fail('Akun Anda ditolak atau dinonaktifkan. Hubungi admin.', 403);

            $pdo->prepare("DELETE FROM percobaan_login WHERE jenis='login' AND username=? AND ip=?")->execute([$key, $ip]);
            login_session((int)$row['id_akun']);
            out(['ok' => true, 'redirect' => home_for($row['role'])]);
        }

        if ($action === 'register' && $method === 'POST') {
            if (!REGISTRATION_OPEN) fail('Pendaftaran akun sedang ditutup. Hubungi admin untuk dibuatkan akun.', 403);
            $nim = trim($in['nim'] ?? ''); $nama = trim($in['nama'] ?? ''); $kelas = trim($in['kelas'] ?? '');
            $username = trim($in['username'] ?? ''); $pw = (string)($in['password'] ?? '');
            if ($nim === '' || $nama === '' || $kelas === '') fail('NIM, nama, dan kelas wajib diisi.');
            if (strlen($nim) > 30 || strlen($kelas) > 30 || ulen($nama) > 100) fail('Data terlalu panjang.');
            if (!valid_username($username)) fail('Username 3-30 karakter: huruf, angka, titik, atau garis bawah.');
            if (!valid_password($pw)) fail('Password minimal 6 karakter.');

            $ip = substr($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', 0, 45);
            $st = $pdo->prepare("SELECT COUNT(*) FROM percobaan_login WHERE jenis='daftar' AND ip=? AND waktu > NOW() - INTERVAL 1 HOUR");
            $st->execute([$ip]);
            if ($st->fetchColumn() >= REGISTER_MAX_PER_IP_HR) fail('Terlalu banyak pendaftaran dari perangkat ini. Coba lagi nanti.', 429);

            $st = $pdo->prepare('SELECT COUNT(*) FROM pengguna WHERE nim = ?'); $st->execute([$nim]);
            if ($st->fetchColumn() > 0) fail('NIM sudah terdaftar. Jika itu NIM Anda, hubungi admin.', 409);
            $st = $pdo->prepare('SELECT COUNT(*) FROM akun WHERE username = ?'); $st->execute([$username]);
            if ($st->fetchColumn() > 0) fail('Username sudah dipakai, pilih yang lain.', 409);

            $pdo->beginTransaction();
            $pdo->prepare('INSERT INTO pengguna (nim,nama,kelas) VALUES (?,?,?)')->execute([$nim, $nama, $kelas]);
            $idPengguna = (int)$pdo->lastInsertId();
            // Akun baru berstatus "menunggu": belum bisa login sampai disetujui admin
            $pdo->prepare("INSERT INTO akun (username,password_hash,role,status,id_pengguna) VALUES (?,?, 'pengguna', 'menunggu', ?)")
                ->execute([$username, password_hash($pw, PASSWORD_DEFAULT), $idPengguna]);
            $pdo->prepare("INSERT INTO percobaan_login (jenis,username,ip) VALUES ('daftar',?,?)")->execute([strtolower($username), $ip]);
            $pdo->commit();
            out(['ok' => true, 'pending' => true,
                 'message' => 'Pendaftaran berhasil! Akun Anda akan aktif setelah disetujui admin.']);
        }

        if ($action === 'logout' && $method === 'POST') {
            start_session(); $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $p = session_get_cookie_params();
                setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
            }
            session_destroy();
            out(['ok' => true]);
        }

        if ($action === 'password' && $method === 'POST') {
            $u = current_user();
            if (!$u) fail('Sesi berakhir. Silakan login kembali.', 401);
            $lama = (string)($in['lama'] ?? ''); $baru = (string)($in['baru'] ?? '');
            if (!valid_password($baru)) fail('Password baru minimal 6 karakter.');
            $st = $pdo->prepare('SELECT password_hash FROM akun WHERE id_akun = ?'); $st->execute([$u['id_akun']]);
            if (!password_verify($lama, (string)$st->fetchColumn())) fail('Password lama salah.');
            $pdo->prepare('UPDATE akun SET password_hash=? WHERE id_akun=?')
                ->execute([password_hash($baru, PASSWORD_DEFAULT), $u['id_akun']]);
            out(['ok' => true]);
        }
        fail('Endpoint tidak ditemukan.', 404);
    }

    // ======================= DATA (wajib login) =======================
    $me = current_user();
    if (!$me) fail('Sesi berakhir. Silakan login kembali.', 401);
    $isAdmin = $me['role'] === 'admin';
    $today   = date('Y-m-d');

    if ($method === 'GET' && $resource === 'all') {
        $ruangSql = 'SELECT * FROM ruang ORDER BY id_ruang';
        $ruang = array_map(fn($r) => [
            'id_ruang' => (int)$r['id_ruang'], 'nama_ruang' => $r['nama_ruang'], 'lokasi' => $r['lokasi'],
            'kapasitas' => (int)$r['kapasitas'], 'status_aktif' => (bool)$r['status_aktif'],
        ], $pdo->query($ruangSql)->fetchAll());

        $mapRes = fn($r) => [
            'id_reservasi' => (int)$r['id_reservasi'], 'id_ruang' => (int)$r['id_ruang'],
            'id_pengguna' => (int)$r['id_pengguna'], 'tanggal' => $r['tanggal'],
            'jam_mulai' => hm($r['jam_mulai']), 'jam_selesai' => hm($r['jam_selesai']),
            'keperluan' => $r['keperluan'], 'status' => $r['status'],
            'alasan' => $r['alasan_penolakan'] ?? '',
        ];

        if ($isAdmin) {
            $pengguna = array_map(fn($r) => ['id_pengguna' => (int)$r['id_pengguna']] + $r, $pdo->query(
                'SELECT p.id_pengguna, p.nim, p.nama, p.kelas, a.username, a.status AS status_akun
                   FROM pengguna p LEFT JOIN akun a ON a.id_pengguna = p.id_pengguna ORDER BY p.id_pengguna')->fetchAll());
            $reservasi = array_map($mapRes, $pdo->query('SELECT * FROM reservasi ORDER BY tanggal, jam_mulai, id_reservasi')->fetchAll());
        } else {
            $pengguna = [['id_pengguna' => $me['id_pengguna'], 'nim' => $me['nim'], 'nama' => $me['nama'], 'kelas' => $me['kelas'], 'username' => $me['username'], 'status_akun' => 'aktif']];
            // Milik sendiri: lengkap
            $st = $pdo->prepare('SELECT * FROM reservasi WHERE id_pengguna = ?'); $st->execute([$me['id_pengguna']]);
            $reservasi = array_map($mapRes, $st->fetchAll());
            // Milik orang lain: hanya info jadwal terpakai (tanpa identitas & keperluan)
            $st = $pdo->prepare("SELECT * FROM reservasi WHERE id_pengguna <> ? AND status IN ('Diajukan','Disetujui') AND tanggal >= ?");
            $st->execute([$me['id_pengguna'], $today]);
            foreach ($st->fetchAll() as $r) { $x = $mapRes($r); $x['id_pengguna'] = 0; $x['keperluan'] = ''; $x['alasan'] = ''; $reservasi[] = $x; }
            usort($reservasi, fn($a, $b) => [$a['tanggal'], $a['jam_mulai']] <=> [$b['tanggal'], $b['jam_mulai']]);
        }
        out(['ruang' => $ruang, 'pengguna' => $pengguna, 'reservasi' => $reservasi, 'me' => [
            'role' => $me['role'], 'nama' => $me['nama'], 'nim' => $me['nim'], 'kelas' => $me['kelas'], 'id_pengguna' => $me['id_pengguna']]]);
    }

    // Master ruang & pengguna: khusus admin
    if (in_array($resource, ['ruang', 'pengguna'], true) && !$isAdmin) fail('Anda tidak memiliki akses.', 403);

    // ---------------- RUANG ----------------
    if ($resource === 'ruang') {
        if ($method === 'POST' || $method === 'PUT') {
            $nama = trim($in['nama_ruang'] ?? ''); $lokasi = trim($in['lokasi'] ?? '');
            $kap = (int)($in['kapasitas'] ?? 0); $aktif = !empty($in['status_aktif']) ? 1 : 0;
            if ($nama === '' || $lokasi === '' || $kap < 1) fail('Nama, lokasi, dan kapasitas (min. 1) wajib diisi.');
            if ($method === 'POST') {
                $pdo->prepare('INSERT INTO ruang (nama_ruang,lokasi,kapasitas,status_aktif) VALUES (?,?,?,?)')->execute([$nama, $lokasi, $kap, $aktif]);
            } else {
                $pdo->prepare('UPDATE ruang SET nama_ruang=?, lokasi=?, kapasitas=?, status_aktif=? WHERE id_ruang=?')->execute([$nama, $lokasi, $kap, $aktif, $id]);
            }
            out(['ok' => true]);
        }
        if ($method === 'DELETE') { $pdo->prepare('DELETE FROM ruang WHERE id_ruang=?')->execute([$id]); out(['ok' => true]); }
    }

    // ---------------- PENGGUNA (master + akun login) ----------------
    if ($resource === 'pengguna') {
        // Setujui / tolak / aktifkan / nonaktifkan akun login
        if ($method === 'PUT' && $action === 'akun') {
            $baru = $in['status'] ?? '';
            if (!in_array($baru, ['aktif', 'ditolak'], true)) fail('Status akun tidak valid.');
            $st = $pdo->prepare("SELECT id_akun FROM akun WHERE id_pengguna=? AND role='pengguna'"); $st->execute([$id]);
            if (!$st->fetchColumn()) fail('Pengguna ini belum memiliki akun login.', 404);
            $pdo->prepare('UPDATE akun SET status=? WHERE id_pengguna=?')->execute([$baru, $id]);
            out(['ok' => true]);
        }
        if ($method === 'POST' || $method === 'PUT') {
            $nim = trim($in['nim'] ?? ''); $nama = trim($in['nama'] ?? ''); $kelas = trim($in['kelas'] ?? '');
            $username = trim($in['username'] ?? ''); $pw = (string)($in['password'] ?? '');
            if ($nim === '' || $nama === '' || $kelas === '') fail('NIM, nama, dan kelas wajib diisi.');
            if ($username !== '' && !valid_username($username)) fail('Username 3-30 karakter: huruf, angka, titik, atau garis bawah.');
            if ($pw !== '' && !valid_password($pw)) fail('Password minimal 6 karakter.');

            $pdo->beginTransaction();
            if ($method === 'POST') {
                $pdo->prepare('INSERT INTO pengguna (nim,nama,kelas) VALUES (?,?,?)')->execute([$nim, $nama, $kelas]);
                $idP = (int)$pdo->lastInsertId();
            } else {
                $pdo->prepare('UPDATE pengguna SET nim=?, nama=?, kelas=? WHERE id_pengguna=?')->execute([$nim, $nama, $kelas, $id]);
                $idP = $id;
            }
            if ($username !== '') {
                $st = $pdo->prepare('SELECT id_akun FROM akun WHERE id_pengguna = ?'); $st->execute([$idP]);
                $akun = $st->fetchColumn();
                if ($akun) {
                    $pdo->prepare('UPDATE akun SET username=? WHERE id_akun=?')->execute([$username, $akun]);
                    if ($pw !== '') $pdo->prepare('UPDATE akun SET password_hash=? WHERE id_akun=?')->execute([password_hash($pw, PASSWORD_DEFAULT), $akun]);
                } else {
                    if ($pw === '') fail('Password wajib diisi untuk membuat akun login baru.');
                    $pdo->prepare("INSERT INTO akun (username,password_hash,role,id_pengguna) VALUES (?,?, 'pengguna', ?)")
                        ->execute([$username, password_hash($pw, PASSWORD_DEFAULT), $idP]);
                }
            }
            $pdo->commit();
            out(['ok' => true]);
        }
        if ($method === 'DELETE') { $pdo->prepare('DELETE FROM pengguna WHERE id_pengguna=?')->execute([$id]); out(['ok' => true]); }
    }

    // ---------------- RESERVASI ----------------
    if ($resource === 'reservasi') {
        // Admin: setujui atau tolak (dengan alasan) pengajuan berstatus Diajukan
        if ($method === 'PUT' && $action === 'keputusan') {
            if (!$isAdmin) fail('Anda tidak memiliki akses.', 403);
            $k = $in['keputusan'] ?? ''; $alasan = trim($in['alasan'] ?? '');
            if (!in_array($k, ['Disetujui', 'Ditolak'], true)) fail('Keputusan tidak valid.');
            if ($k === 'Ditolak' && $alasan === '') fail('Alasan penolakan wajib diisi.');
            if (ulen($alasan) > 255) fail('Alasan maksimal 255 karakter.');
            $st = $pdo->prepare('SELECT * FROM reservasi WHERE id_reservasi=?'); $st->execute([$id]);
            $cur = $st->fetch();
            if (!$cur) fail('Reservasi tidak ditemukan.', 404);
            if ($cur['status'] !== 'Diajukan') fail('Hanya pengajuan berstatus Diajukan yang dapat diputuskan.', 409);
            if ($k === 'Disetujui') {
                if ($cur['tanggal'] < $today) fail('Tanggal reservasi sudah lewat, tidak dapat disetujui.');
                $st = $pdo->prepare("SELECT COUNT(*) FROM reservasi WHERE id_ruang=? AND tanggal=? AND status IN ('Diajukan','Disetujui')
                                       AND id_reservasi<>? AND jam_mulai < ? AND jam_selesai > ?");
                $st->execute([$cur['id_ruang'], $cur['tanggal'], $id, $cur['jam_selesai'], $cur['jam_mulai']]);
                if ($st->fetchColumn() > 0) fail('Validasi Bentrok: ada pemesanan lain pada jam tersebut.', 409);
                $st = $pdo->prepare('SELECT status_aktif FROM ruang WHERE id_ruang=?'); $st->execute([$cur['id_ruang']]);
                if (!$st->fetchColumn()) fail('Ruang sedang tidak aktif.');
            }
            $pdo->prepare('UPDATE reservasi SET status=?, alasan_penolakan=? WHERE id_reservasi=?')
                ->execute([$k, $k === 'Ditolak' ? $alasan : null, $id]);
            out(['ok' => true]);
        }

        if ($method === 'POST' || $method === 'PUT') {
            $cur = null;
            if ($method === 'PUT') {
                $st = $pdo->prepare('SELECT * FROM reservasi WHERE id_reservasi=?'); $st->execute([$id]);
                $cur = $st->fetch();
                if (!$cur) fail('Reservasi tidak ditemukan.', 404);
            }

            if (!$isAdmin) {
                if (!$me['id_pengguna']) fail('Akun Anda belum terhubung ke data pengguna.', 403);
                if ($cur) {
                    if ((int)$cur['id_pengguna'] !== $me['id_pengguna']) fail('Anda tidak memiliki akses.', 403);
                    if ($cur['tanggal'] < $today) fail('Reservasi yang sudah lewat tidak dapat diubah.');
                    if (($in['status'] ?? '') === 'Batal') {          // pembatalan oleh pemilik
                        if (!in_array($cur['status'], ['Diajukan', 'Disetujui'], true)) fail('Reservasi ini tidak dapat dibatalkan.');
                        $pdo->prepare("UPDATE reservasi SET status='Batal' WHERE id_reservasi=?")->execute([$id]);
                        out(['ok' => true]);
                    }
                    if ($cur['status'] !== 'Diajukan') fail('Hanya reservasi berstatus Diajukan yang dapat diubah.');
                }
                $in['id_pengguna'] = $me['id_pengguna'];
                $in['status'] = 'Diajukan';
                if (($in['tanggal'] ?? '') < $today) fail('Tanggal reservasi tidak boleh sebelum hari ini.');
            }

            $idRuang = (int)($in['id_ruang'] ?? 0);  $idUser = (int)($in['id_pengguna'] ?? 0);
            $tgl = $in['tanggal'] ?? '';  $mulai = $in['jam_mulai'] ?? '';  $selesai = $in['jam_selesai'] ?? '';
            $kep = trim($in['keperluan'] ?? '');  $status = $in['status'] ?? 'Diajukan';
            $alasan = trim($in['alasan'] ?? '');

            if (!$idRuang || !$idUser || !$tgl || !$mulai || !$selesai || $kep === '') fail('Semua field wajib diisi.');
            if (ulen($kep) > 255) fail('Keperluan maksimal 255 karakter.');
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl)) fail('Format tanggal tidak valid.');
            if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $mulai) || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $selesai)) fail('Format jam tidak valid.');
            if (!in_array($status, ['Diajukan', 'Disetujui', 'Ditolak', 'Selesai', 'Batal'], true)) fail('Status tidak valid.');
            if ($status === 'Ditolak') {
                if ($alasan === '') fail('Alasan penolakan wajib diisi.');
                if (ulen($alasan) > 255) fail('Alasan maksimal 255 karakter.');
            } else { $alasan = null; }
            if ($selesai <= $mulai) fail('Validasi Gagal: Jam Selesai harus lebih besar dari Jam Mulai!');

            $st = $pdo->prepare('SELECT status_aktif FROM ruang WHERE id_ruang=?'); $st->execute([$idRuang]);
            $ruang = $st->fetch();
            if (!$ruang) fail('Ruang tidak ditemukan.');
            if (!$ruang['status_aktif'] && in_array($status, ['Diajukan', 'Disetujui'], true)) fail('Ruang sedang tidak aktif.');

            if (in_array($status, ['Diajukan', 'Disetujui'], true)) {
                $st = $pdo->prepare(
                    "SELECT COUNT(*) FROM reservasi
                      WHERE id_ruang=? AND tanggal=? AND status IN ('Diajukan','Disetujui')
                        AND id_reservasi<>? AND jam_mulai < ? AND jam_selesai > ?");
                $st->execute([$idRuang, $tgl, $method === 'PUT' ? $id : 0, $selesai, $mulai]);
                if ($st->fetchColumn() > 0) fail('Validasi Bentrok: Ruangan ini sudah dibooking pada jam & tanggal tersebut!', 409);
            }

            if ($method === 'POST') {
                $pdo->prepare('INSERT INTO reservasi (id_ruang,id_pengguna,tanggal,jam_mulai,jam_selesai,keperluan,status,alasan_penolakan) VALUES (?,?,?,?,?,?,?,?)')
                    ->execute([$idRuang, $idUser, $tgl, $mulai, $selesai, $kep, $status, $alasan]);
            } else {
                $pdo->prepare('UPDATE reservasi SET id_ruang=?, id_pengguna=?, tanggal=?, jam_mulai=?, jam_selesai=?, keperluan=?, status=?, alasan_penolakan=? WHERE id_reservasi=?')
                    ->execute([$idRuang, $idUser, $tgl, $mulai, $selesai, $kep, $status, $alasan, $id]);
            }
            out(['ok' => true]);
        }
        if ($method === 'DELETE') {
            if (!$isAdmin) fail('Anda tidak memiliki akses.', 403);
            $pdo->prepare('DELETE FROM reservasi WHERE id_reservasi=?')->execute([$id]);
            out(['ok' => true]);
        }
    }

    fail('Endpoint tidak ditemukan.', 404);

} catch (PDOException $e) {
    $code = $e->errorInfo[1] ?? 0;
    if ($code == 1451) fail('Gagal Hapus: data masih terikat transaksi reservasi!', 409);
    if ($code == 1452) fail('Ruang atau pengguna tidak valid.', 422);
    if ($code == 1062) fail('Data duplikat: nama ruang / NIM / username sudah terdaftar.', 409);
    if ($code == 1146) fail('Tabel belum lengkap. Jalankan upgrade_login.sql di phpMyAdmin.', 500);
    fail('Kesalahan database: ' . $e->getMessage(), 500);
}
