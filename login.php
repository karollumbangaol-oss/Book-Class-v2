<?php
require __DIR__ . '/auth.php';
$dbError = '';
try {
    $u = current_user();
    if ($u) { header('Location: ' . home_for($u['role'])); exit; }
} catch (PDOException $ex) {
    $dbError = ($ex->errorInfo[1] ?? 0) == 1146
        ? 'Tabel akun belum ada. Jalankan upgrade_login.sql (atau import ulang database.sql) di phpMyAdmin.'
        : 'Tidak dapat terhubung ke database. Periksa config.php dan pastikan MySQL aktif.';
}
header('Cache-Control: no-store');
$regOpen = REGISTRATION_OPEN;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Book Class</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="theme.js"></script>
    <link rel="stylesheet" href="theme.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>
<body class="min-h-screen text-slate-900 antialiased">
<div class="min-h-screen grid lg:grid-cols-2">

    <!-- Panel merek -->
    <div class="hidden lg:flex relative overflow-hidden flex-col justify-between bg-gradient-to-br from-blue-700 via-blue-600 to-cyan-400 text-white p-12">
        <div class="pointer-events-none absolute -right-24 -top-24 w-96 h-96 rounded-full bg-white/10"></div>
        <div class="pointer-events-none absolute -left-20 bottom-10 w-72 h-72 rounded-full bg-cyan-200/20"></div>
        <div class="pointer-events-none absolute right-10 bottom-24 w-40 h-40 rounded-full bg-blue-300/25"></div>
        <div class="relative flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-white/15 border border-white/30 flex items-center justify-center"><i class="fa-solid fa-door-open text-xl"></i></div>
            <span class="text-xl font-extrabold tracking-tight">Book Class</span>
        </div>
        <div class="relative space-y-6 max-w-md">
            <h1 class="text-4xl font-extrabold leading-tight">Pesan ruang kelas,<br>tanpa bentrok jadwal.</h1>
            <p class="text-blue-50 text-sm leading-relaxed">Sistem reservasi ruang belajar, laboratorium, dan ruang diskusi. Ajukan pemesanan, pantau statusnya, dan lihat ketersediaan ruang secara langsung.</p>
            <ul class="space-y-3 text-sm text-white">
                <li class="flex items-center gap-3"><i class="fa-regular fa-calendar-check w-5 text-cyan-200"></i> Cek jadwal ruang yang masih kosong</li>
                <li class="flex items-center gap-3"><i class="fa-solid fa-shield-halved w-5 text-cyan-200"></i> Cek bentrok otomatis saat memesan</li>
                <li class="flex items-center gap-3"><i class="fa-solid fa-chart-pie w-5 text-cyan-200"></i> Admin mengelola persetujuan dan laporan</li>
            </ul>
        </div>
        <p class="relative text-xs text-blue-100">Sistem Reservasi Ruang Belajar Kelas</p>
    </div>

    <!-- Form -->
    <div class="flex items-center justify-center p-6 sm:p-10">
        <div class="w-full max-w-sm bg-white/90 backdrop-blur rounded-3xl p-7 shadow-soft border border-blue-100 fade-up">
            <div class="lg:hidden flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-cyan-400 flex items-center justify-center text-white shadow-lg shadow-blue-500/30"><i class="fa-solid fa-door-open text-lg"></i></div>
                <span class="text-xl font-extrabold tracking-tight">Book Class</span>
            </div>

            <?php if ($dbError): ?>
            <div class="mb-5 p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800 font-medium"><?= e($dbError) ?></div>
            <?php endif; ?>

            <!-- Tab -->
            <?php if ($regOpen): ?>
            <div class="grid grid-cols-2 p-1 bg-blue-50 rounded-xl text-sm font-semibold mb-6">
                <button id="tab-masuk" type="button" onclick="showTab('masuk')" class="py-2 rounded-lg bg-gradient-to-r from-blue-600 to-sky-500 text-white shadow-md shadow-blue-500/30">Masuk</button>
                <button id="tab-daftar" type="button" onclick="showTab('daftar')" class="py-2 rounded-lg text-slate-500 hover:text-blue-700">Daftar</button>
            </div>
            <?php endif; ?>

            <div id="msg" class="hidden mb-4 p-3 rounded-xl text-xs font-semibold"></div>

            <!-- MASUK -->
            <form id="form-masuk" onsubmit="submitLogin(event)" class="space-y-4">
                <div>
                    <h2 class="text-2xl font-extrabold">Selamat datang</h2>
                    <p class="text-xs text-slate-500 mt-1">Masuk dengan username dan password Anda.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                    <div class="relative">
                        <i class="fa-solid fa-user absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input id="l-username" type="text" required autocomplete="username" autofocus class="w-full glass-input pl-9 pr-3 py-2.5 rounded-xl text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input id="l-password" type="password" required autocomplete="current-password" class="w-full glass-input pl-9 pr-10 py-2.5 rounded-xl text-sm">
                        <button type="button" onclick="togglePw('l-password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700"><i class="fa-regular fa-eye text-sm"></i></button>
                    </div>
                </div>
                <button id="btn-masuk" type="submit" class="w-full btn-primary py-2.5 rounded-xl text-sm">Masuk</button>
                <?php if ($regOpen): ?><p class="text-xs text-center text-slate-500">Belum punya akun? <button type="button" onclick="showTab('daftar')" class="font-semibold text-blue-600 hover:underline">Daftar di sini</button></p>
                <?php else: ?><p class="text-xs text-center text-slate-500">Pendaftaran akun ditutup. Hubungi admin untuk dibuatkan akun.</p><?php endif; ?>
            </form>

            <!-- DAFTAR -->
            <form id="form-daftar" onsubmit="submitRegister(event)" class="space-y-3 hidden">
                <div>
                    <h2 class="text-2xl font-extrabold">Buat akun</h2>
                    <p class="text-xs text-slate-500 mt-1">Untuk mahasiswa / dosen peminjam ruang.</p>
                    <p class="mt-2 text-[11px] rounded-lg bg-amber-50 border border-amber-200 text-amber-800 px-3 py-2"><i class="fa-solid fa-circle-info mr-1"></i>Akun baru perlu <b>disetujui admin</b> sebelum bisa dipakai masuk.</p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIM / NIK</label>
                        <input id="r-nim" type="text" required maxlength="30" class="w-full glass-input px-3 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kelas</label>
                        <input id="r-kelas" type="text" required maxlength="30" placeholder="IF-3A / Dosen" class="w-full glass-input px-3 py-2.5 rounded-xl text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input id="r-nama" type="text" required maxlength="100" class="w-full glass-input px-3 py-2.5 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                    <input id="r-username" type="text" required minlength="3" maxlength="30" pattern="[A-Za-z0-9_.]+" title="Huruf, angka, titik, atau garis bawah" autocomplete="username" class="w-full glass-input px-3 py-2.5 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                        <input id="r-password" type="password" required minlength="6" autocomplete="new-password" class="w-full glass-input px-3 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Ulangi Password</label>
                        <input id="r-ulang" type="password" required minlength="6" autocomplete="new-password" class="w-full glass-input px-3 py-2.5 rounded-xl text-sm">
                    </div>
                </div>
                <p class="text-[11px] text-slate-400">Password minimal 6 karakter.</p>
                <button id="btn-daftar" type="submit" class="w-full btn-primary py-2.5 rounded-xl text-sm">Kirim Pendaftaran</button>
                <p class="text-xs text-center text-slate-500">Sudah punya akun? <button type="button" onclick="showTab('masuk')" class="font-semibold text-blue-600 hover:underline">Masuk</button></p>
            </form>
        </div>
    </div>
</div>

<script>
    const $ = id => document.getElementById(id);

    function showTab(t) {
        $('msg').classList.add('hidden');
        const masuk = t === 'masuk';
        $('form-masuk').classList.toggle('hidden', !masuk);
        $('form-daftar').classList.toggle('hidden', masuk);
        if (!$('tab-masuk')) return;
        $('tab-masuk').className  = 'py-2 rounded-lg ' + (masuk ? 'bg-gradient-to-r from-blue-600 to-sky-500 text-white shadow-md shadow-blue-500/30' : 'text-slate-500 hover:text-blue-700');
        $('tab-daftar').className = 'py-2 rounded-lg ' + (!masuk ? 'bg-gradient-to-r from-blue-600 to-sky-500 text-white shadow-md shadow-blue-500/30' : 'text-slate-500 hover:text-blue-700');
    }

    function showMsg(text, ok) {
        const m = $('msg');
        m.textContent = text;
        m.className = 'mb-4 p-3 rounded-xl text-xs font-semibold ' + (ok ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200');
    }

    function togglePw(id, btn) {
        const inp = $(id), show = inp.type === 'password';
        inp.type = show ? 'text' : 'password';
        btn.innerHTML = show ? '<i class="fa-regular fa-eye-slash text-sm"></i>' : '<i class="fa-regular fa-eye text-sm"></i>';
    }

    async function post(action, body) {
        let res, data;
        try {
            res = await fetch('api.php?r=auth&a=' + action, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'fetch' },
                body: JSON.stringify(body)
            });
            data = await res.json();
        } catch (e) {
            throw new Error('Tidak dapat terhubung ke server. Pastikan Apache & MySQL aktif.');
        }
        if (!res.ok) throw new Error(data.error || 'Terjadi kesalahan server');
        return data;
    }

    async function submit(btnId, label, fn) {
        const btn = $(btnId);
        btn.disabled = true; btn.textContent = 'Memproses...';
        try {
            const d = await fn();
            location.href = d.redirect;
        } catch (err) {
            showMsg(err.message, false);
            btn.disabled = false; btn.innerHTML = label;
        }
    }

    function submitLogin(e) {
        e.preventDefault();
        submit('btn-masuk', 'Masuk', () => post('login', { username: $('l-username').value.trim(), password: $('l-password').value }));
    }

    async function registerNow() {
        const btn = $('btn-daftar');
        btn.disabled = true; btn.textContent = 'Memproses...';
        try {
            const d = await post('register', {
                nim: $('r-nim').value.trim(), nama: $('r-nama').value.trim(), kelas: $('r-kelas').value.trim(),
                username: $('r-username').value.trim(), password: $('r-password').value
            });
            const uname = $('r-username').value.trim();
            $('form-daftar').reset();
            showTab('masuk');
            $('l-username').value = uname;
            showMsg(d.message || 'Pendaftaran berhasil. Menunggu persetujuan admin.', true);
        } catch (err) {
            showMsg(err.message, false);
        }
        btn.disabled = false; btn.textContent = 'Kirim Pendaftaran';
    }

    function submitRegister(e) {
        e.preventDefault();
        if ($('r-password').value !== $('r-ulang').value) return showMsg('Konfirmasi password tidak sama.', false);
        registerNow();
    }
</script>
</body>
</html>
