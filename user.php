<?php
require __DIR__ . '/auth.php';
$me = require_page('pengguna');
$meJs = ['nama' => $me['nama'], 'nim' => $me['nim'], 'kelas' => $me['kelas'], 'id_pengguna' => $me['id_pengguna']];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Class - Pemesanan Ruang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="theme.js"></script>
    <link rel="stylesheet" href="theme.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .pb-safe { padding-bottom: env(safe-area-inset-bottom, 0px); }
    </style>
</head>
<body class="text-slate-900 antialiased min-h-screen">

<!-- HEADER -->
<header class="sticky top-0 z-30 glass-panel border-b border-blue-100">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-cyan-400 flex items-center justify-center text-white shadow-lg shadow-blue-500/30"><i class="fa-solid fa-door-open text-lg"></i></div>
            <div class="leading-tight">
                <div class="text-lg font-extrabold tracking-tight">Book Class</div>
                <div class="text-[11px] text-slate-500 font-medium hidden sm:block">Pemesanan Ruang Belajar</div>
            </div>
        </div>
        <nav class="hidden md:flex items-center gap-1 text-sm font-semibold">
            <button data-tab="home"    onclick="setTab('home')"    class="nav-btn px-4 py-2 rounded-full"><i class="fa-solid fa-house mr-2"></i>Beranda</button>
            <button data-tab="jadwal"  onclick="setTab('jadwal')"  class="nav-btn px-4 py-2 rounded-full"><i class="fa-regular fa-calendar mr-2"></i>Cari Jadwal</button>
            <button data-tab="pesanan" onclick="setTab('pesanan')" class="nav-btn px-4 py-2 rounded-full"><i class="fa-solid fa-ticket mr-2"></i>Pemesanan Saya</button>
        </nav>
        <?php include __DIR__ . '/account_widget.php'; ?>
    </div>
</header>

<main class="max-w-5xl mx-auto px-4 py-6 pb-28 md:pb-10 space-y-6">

    <div id="api-error-banner" class="hidden p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800">
        <div class="font-bold mb-1">Gagal memuat data</div>
        <div id="api-error-text" class="font-mono break-words"></div>
    </div>

    <!-- BERANDA -->
    <section id="tab-home" class="space-y-6">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-700 via-blue-500 to-cyan-400 text-white p-6 sm:p-8 shadow-glow fade-up">
            <div class="pointer-events-none absolute -right-12 -top-12 w-56 h-56 rounded-full bg-white/10"></div>
            <div class="pointer-events-none absolute right-24 -bottom-20 w-48 h-48 rounded-full bg-cyan-200/20"></div>
            <div class="pointer-events-none absolute left-1/3 -top-16 w-32 h-32 rounded-full bg-blue-300/20"></div>
            <div class="relative">
            <p class="text-blue-100 text-xs font-semibold uppercase tracking-wider" id="hero-date"></p>
            <h1 class="text-2xl sm:text-3xl font-extrabold mt-1">Halo, <span id="hero-name"></span></h1>
            <p class="text-blue-100 text-sm mt-1" id="hero-sub"></p>
            <button onclick="openBook()" class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white text-blue-700 font-bold text-sm shadow hover:bg-blue-50 transition-colors">
                <i class="fa-solid fa-plus text-xs"></i> Pesan Ruang
            </button>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3">
            <div class="bg-white rounded-2xl border border-blue-100 shadow-soft p-4"><div class="text-[11px] font-semibold text-slate-500 uppercase">Mendatang</div><div class="text-3xl font-extrabold text-blue-600 mt-1" id="st-upcoming">0</div></div>
            <div class="bg-white rounded-2xl border border-blue-100 shadow-soft p-4"><div class="text-[11px] font-semibold text-slate-500 uppercase">Menunggu</div><div class="text-3xl font-extrabold text-amber-500 mt-1" id="st-pending">0</div></div>
            <div class="bg-white rounded-2xl border border-blue-100 shadow-soft p-4"><div class="text-[11px] font-semibold text-slate-500 uppercase">Disetujui</div><div class="text-3xl font-extrabold text-emerald-500 mt-1" id="st-approved">0</div></div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-bold text-base">Pemesanan Mendatang</h2>
                <button onclick="setTab('pesanan')" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</button>
            </div>
            <div id="home-upcoming" class="space-y-3"></div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-bold text-base">Ruang Tersedia</h2>
                <button onclick="setTab('jadwal')" class="text-xs font-semibold text-blue-600 hover:underline">Cek jadwal</button>
            </div>
            <div id="home-rooms" class="grid grid-cols-1 sm:grid-cols-2 gap-3"></div>
        </div>
    </section>

    <!-- CARI JADWAL -->
    <section id="tab-jadwal" class="hidden space-y-5">
        <div>
            <h2 class="text-xl font-extrabold">Cari Jadwal</h2>
            <p class="text-xs text-slate-500">Lihat ruang yang masih kosong pada tanggal yang kamu inginkan.</p>
        </div>
        <div class="bg-white rounded-2xl border border-blue-100 shadow-soft p-4 grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                <input type="date" id="j-date" onchange="renderJadwal()" class="field w-full px-3 py-2 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Ruang</label>
                <select id="j-ruang" onchange="renderJadwal()" class="field w-full px-3 py-2 rounded-xl text-sm"><option value="ALL">Semua ruang</option></select>
            </div>
            <label class="flex items-center gap-2 text-sm font-medium text-slate-700 pb-2 cursor-pointer">
                <input type="checkbox" id="j-free" onchange="renderJadwal()" class="w-4 h-4 accent-blue-600"> Hanya yang kosong
            </label>
        </div>
        <div id="jadwal-list" class="space-y-3"></div>
    </section>

    <!-- PEMESANAN SAYA -->
    <section id="tab-pesanan" class="hidden space-y-5">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-extrabold">Pemesanan Saya</h2>
                <p class="text-xs text-slate-500">Pantau status dan kelola pengajuan ruang kamu.</p>
            </div>
            <button onclick="openBook()" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm"><i class="fa-solid fa-plus text-xs"></i> Pesan Ruang</button>
        </div>
        <div id="pesanan-chips" class="flex gap-2 overflow-x-auto pb-1"></div>
        <div id="pesanan-list" class="space-y-3"></div>
    </section>
</main>

<!-- BOTTOM NAV (mobile) -->
<nav class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-slate-200 pb-safe">
    <div class="grid grid-cols-3 text-[11px] font-semibold">
        <button data-tab="home"    onclick="setTab('home')"    class="bnav-btn py-2.5 flex flex-col items-center gap-1"><i class="fa-solid fa-house text-base"></i>Beranda</button>
        <button data-tab="jadwal"  onclick="setTab('jadwal')"  class="bnav-btn py-2.5 flex flex-col items-center gap-1"><i class="fa-regular fa-calendar text-base"></i>Jadwal</button>
        <button data-tab="pesanan" onclick="setTab('pesanan')" class="bnav-btn py-2.5 flex flex-col items-center gap-1"><i class="fa-solid fa-ticket text-base"></i>Pesanan Saya</button>
    </div>
</nav>
<button onclick="openBook()" class="md:hidden fixed right-4 bottom-20 z-30 w-14 h-14 rounded-full bg-blue-600 text-white shadow-xl flex items-center justify-center text-xl active:scale-95" aria-label="Pesan ruang"><i class="fa-solid fa-plus"></i></button>

<!-- MODAL PESAN -->
<div id="modal-book" class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/40 backdrop-blur-sm">
    <div class="bg-white w-full sm:max-w-md rounded-t-3xl sm:rounded-2xl overflow-hidden border border-slate-200 shadow-2xl modal-enter max-h-[92vh] overflow-y-auto">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50 sticky top-0">
            <h3 class="font-bold text-sm" id="book-title">Pesan Ruang</h3>
            <button type="button" onclick="closeBook()" class="text-slate-400 hover:text-slate-700 p-1"><i class="fa-solid fa-xmark text-base"></i></button>
        </div>
        <form id="form-book" onsubmit="submitBook(event)" class="p-5 space-y-3 text-sm">
            <input type="hidden" id="b-id">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Ruang *</label>
                <select id="b-ruang" required onchange="updateHint()" class="field w-full px-3 py-2.5 rounded-xl"></select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal *</label>
                <input type="date" id="b-tanggal" required onchange="updateHint()" class="field w-full px-3 py-2.5 rounded-xl">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai *</label>
                    <input type="time" id="b-mulai" required value="08:00" class="field w-full px-3 py-2.5 rounded-xl text-center">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Selesai *</label>
                    <input type="time" id="b-selesai" required value="10:00" class="field w-full px-3 py-2.5 rounded-xl text-center">
                </div>
            </div>
            <div id="b-hint" class="hidden text-[11px] rounded-xl px-3 py-2 bg-amber-50 border border-amber-200 text-amber-800 font-medium"></div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Keperluan *</label>
                <input type="text" id="b-keperluan" required maxlength="255" placeholder="Contoh: Diskusi kelompok Pemrograman Web" class="field w-full px-3 py-2.5 rounded-xl">
            </div>
            <p class="text-[11px] text-slate-400">Pengajuan akan berstatus <b>Diajukan</b> sampai disetujui admin.</p>
            <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeBook()" class="px-4 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 font-medium">Batal</button>
                <button type="submit" id="b-submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL KONFIRMASI -->
<div id="modal-confirm" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
    <div class="bg-white w-full max-w-sm rounded-2xl p-5 border border-slate-200 shadow-2xl modal-enter">
        <h3 class="font-bold text-base mb-1" id="confirm-title">Konfirmasi</h3>
        <p class="text-sm text-slate-600" id="confirm-msg"></p>
        <div class="mt-5 flex justify-end gap-2">
            <button onclick="closeConfirm()" class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-medium text-sm">Kembali</button>
            <button id="confirm-ok" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm">Ya, Batalkan</button>
        </div>
    </div>
</div>

<!-- TOAST -->
<div id="toast" class="fixed top-4 left-1/2 -translate-x-1/2 z-[80] flex items-center gap-3 px-4 py-3 rounded-xl bg-slate-900 text-white shadow-2xl transition-all duration-300 -translate-y-24 opacity-0 pointer-events-none max-w-[90vw]">
    <i id="toast-icon" class="fa-solid fa-check text-emerald-400"></i><span id="toast-msg" class="text-sm font-medium"></span>
</div>

<script>
    const ME = <?= json_encode($meJs, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const ACTIVE = ['Diajukan', 'Disetujui'];
    const STATUS_STYLE = {
        Diajukan:  'bg-amber-100 text-amber-800',
        Disetujui: 'bg-emerald-100 text-emerald-800',
        Selesai:   'bg-slate-200 text-slate-700',
        Ditolak:   'bg-rose-100 text-rose-700',
        Batal:     'bg-slate-200 text-slate-600'
    };
    let ruang = [], reservasi = [], curTab = 'home', pesananFilter = 'ALL', lastDate = '';

    const $ = id => document.getElementById(id);
    const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    function todayStr() {
        const d = new Date(), p = n => String(n).padStart(2, '0');
        return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())}`;
    }
    function toDate(s) { const [y, m, d] = s.split('-').map(Number); return new Date(y, m - 1, d); }
    function fmtLong(s)  { return toDate(s).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }); }

    // ---------- API ----------
    async function api(resource, method = 'GET', body = null, id = null) {
        const url = `api.php?r=${resource}` + (id ? `&id=${id}` : '');
        const opt = { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'fetch' }, credentials: 'same-origin' };
        if (body) opt.body = JSON.stringify(body);
        let res, text, data;
        try { res = await fetch(url, opt); text = await res.text(); }
        catch (e) { throw new Error('Tidak dapat terhubung ke server. Pastikan Apache & MySQL aktif.'); }
        try { data = JSON.parse(text); }
        catch (e) { throw new Error('Respons server bukan JSON (HTTP ' + res.status + '): ' + text.replace(/<[^>]*>/g, ' ').trim().slice(0, 250)); }
        if (res.status === 401) { location.href = 'login.php'; throw new Error('Sesi berakhir.'); }
        if (!res.ok) throw new Error(data.error || 'Terjadi kesalahan server');
        return data;
    }
    async function load() {
        const d = await api('all');
        ruang = d.ruang; reservasi = d.reservasi;
    }
    async function reload() { await load(); renderAll(); }
    async function run(fn, okMsg) {
        try { await fn(); await reload(); if (okMsg) toast(okMsg); return true; }
        catch (e) { toast(e.message, true); return false; }
    }

    // ---------- UI util ----------
    function toast(msg, isErr = false) {
        $('toast-msg').textContent = msg;
        $('toast-icon').className = isErr ? 'fa-solid fa-circle-exclamation text-rose-400' : 'fa-solid fa-check text-emerald-400';
        const t = $('toast');
        t.classList.remove('-translate-y-24', 'opacity-0'); t.classList.add('translate-y-0', 'opacity-100');
        clearTimeout(toast.tm);
        toast.tm = setTimeout(() => { t.classList.add('-translate-y-24', 'opacity-0'); t.classList.remove('translate-y-0', 'opacity-100'); }, isErr ? 5000 : 3000);
    }
    function showModal(id) { const m = $(id); m.classList.remove('hidden'); m.classList.add('flex'); }
    function hideModal(id) { const m = $(id); m.classList.add('hidden'); m.classList.remove('flex'); }
    function confirmBox(title, msg, okLabel, cb) {
        $('confirm-title').textContent = title; $('confirm-msg').textContent = msg; $('confirm-ok').textContent = okLabel;
        $('confirm-ok').onclick = () => { closeConfirm(); cb(); };
        showModal('modal-confirm');
    }
    function closeConfirm() { hideModal('modal-confirm'); }

    function setTab(t) {
        curTab = t;
        ['home', 'jadwal', 'pesanan'].forEach(x => $('tab-' + x).classList.toggle('hidden', x !== t));
        document.querySelectorAll('.nav-btn').forEach(b => {
            const on = b.dataset.tab === t;
            b.className = 'nav-btn px-4 py-2 rounded-full ' + (on ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100');
        });
        document.querySelectorAll('.bnav-btn').forEach(b => {
            const on = b.dataset.tab === t;
            b.className = 'bnav-btn py-2.5 flex flex-col items-center gap-1 ' + (on ? 'text-blue-600' : 'text-slate-400');
        });
        window.scrollTo({ top: 0 });
        renderAll();
    }

    // ---------- data helpers ----------
    const mine = () => reservasi.filter(r => r.id_pengguna === ME.id_pengguna);
    const roomById = id => ruang.find(r => r.id_ruang === id);
    const sortByTime = (a, b) => (a.tanggal + a.jam_mulai).localeCompare(b.tanggal + b.jam_mulai);
    const badge = s => `<span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold ${STATUS_STYLE[s] || ''}">${esc(s)}</span>`;

    function resCard(r) {
        const room = roomById(r.id_ruang);
        const d = toDate(r.tanggal), today = todayStr();
        const canModify = r.tanggal >= today;
        const canEdit = canModify && r.status === 'Diajukan';
        const canCancel = canModify && ACTIVE.includes(r.status);
        return `
        <div class="bg-white rounded-2xl border border-blue-100 shadow-soft p-4 flex flex-col sm:flex-row sm:items-center gap-4 ${['Batal', 'Ditolak'].includes(r.status) ? 'opacity-90' : ''}">
            <div class="flex items-center gap-4 flex-1 min-w-0">
                <div class="w-14 shrink-0 rounded-xl bg-blue-50 text-blue-700 text-center py-2">
                    <div class="text-xl font-extrabold leading-none">${d.getDate()}</div>
                    <div class="text-[10px] font-bold uppercase mt-1">${d.toLocaleDateString('id-ID', { month: 'short' })}</div>
                </div>
                <div class="min-w-0">
                    <div class="font-bold text-sm truncate">${esc(room ? room.nama_ruang : 'Ruang')}</div>
                    <div class="text-xs text-slate-500 mt-0.5"><i class="fa-regular fa-clock mr-1"></i>${esc(r.jam_mulai)} - ${esc(r.jam_selesai)} &middot; ${esc(toDate(r.tanggal).toLocaleDateString('id-ID', { weekday: 'long' }))}</div>
                    <div class="text-xs text-slate-600 mt-1 truncate">${esc(r.keperluan)}</div>
                    ${r.status === 'Ditolak' ? `<div class="mt-2 text-xs rounded-lg bg-rose-50 border border-rose-100 text-rose-700 px-2.5 py-1.5 leading-snug"><i class="fa-solid fa-circle-info mr-1"></i><b>Alasan penolakan:</b> ${esc(r.alasan || 'Tidak disebutkan.')}</div>` : ''}
                </div>
            </div>
            <div class="flex items-center justify-between sm:justify-end gap-3">
                ${badge(r.status)}
                <div class="flex gap-2">
                    ${canEdit ? `<button onclick="openBook(${r.id_reservasi})" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Ubah</button>` : ''}
                    ${canCancel ? `<button onclick="askCancel(${r.id_reservasi})" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">Batalkan</button>` : ''}
                </div>
            </div>
        </div>`;
    }
    const emptyBox = (icon, text) => `<div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-400"><i class="${icon} text-2xl mb-2 block"></i>${text}</div>`;

    // ---------- render ----------
    function renderAll() {
        renderHome();
        if (curTab === 'jadwal') renderJadwal();
        if (curTab === 'pesanan') renderPesanan();
    }

    function renderHome() {
        const today = todayStr();
        $('hero-date').textContent = fmtLong(today);
        $('hero-name').textContent = ME.nama.split(' ')[0] || ME.nama;
        $('hero-sub').textContent = [ME.kelas, ME.nim].filter(Boolean).join(' · ');

        const up = mine().filter(r => r.tanggal >= today && ACTIVE.includes(r.status)).sort(sortByTime);
        $('st-upcoming').textContent = up.length;
        $('st-pending').textContent = up.filter(r => r.status === 'Diajukan').length;
        $('st-approved').textContent = up.filter(r => r.status === 'Disetujui').length;
        $('home-upcoming').innerHTML = up.length
            ? up.slice(0, 3).map(resCard).join('')
            : emptyBox('fa-regular fa-calendar-plus', 'Belum ada pemesanan mendatang. Yuk pesan ruang pertamamu!');

        const rooms = ruang.filter(r => r.status_aktif);
        $('home-rooms').innerHTML = rooms.length ? rooms.map(r => {
            const busy = reservasi.filter(x => x.id_ruang === r.id_ruang && x.tanggal === today && ACTIVE.includes(x.status)).length;
            return `
            <div class="bg-white rounded-2xl border border-blue-100 shadow-soft p-4 flex flex-col gap-3 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <div class="font-bold text-sm truncate">${esc(r.nama_ruang)}</div>
                        <div class="text-xs text-slate-500 mt-0.5 truncate"><i class="fa-solid fa-location-dot mr-1"></i>${esc(r.lokasi)}</div>
                    </div>
                    <span class="shrink-0 px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold"><i class="fa-solid fa-users mr-1"></i>${r.kapasitas}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-semibold ${busy ? 'text-amber-600' : 'text-emerald-600'}">${busy ? busy + ' jadwal hari ini' : 'Kosong hari ini'}</span>
                    <button onclick="openBook(null, ${r.id_ruang})" class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">Pesan</button>
                </div>
            </div>`;
        }).join('') : emptyBox('fa-solid fa-door-closed', 'Belum ada ruang yang aktif.');
    }

    function renderJadwal() {
        const sel = $('j-ruang');
        if (sel.options.length <= 1) {
            ruang.filter(r => r.status_aktif).forEach(r => { const o = document.createElement('option'); o.value = r.id_ruang; o.textContent = r.nama_ruang; sel.appendChild(o); });
        }
        const date = $('j-date').value || todayStr();
        const rid = sel.value, onlyFree = $('j-free').checked;
        const rooms = ruang.filter(r => r.status_aktif && (rid === 'ALL' || r.id_ruang == rid));
        const html = rooms.map(r => {
            const slots = reservasi.filter(x => x.id_ruang === r.id_ruang && x.tanggal === date && ACTIVE.includes(x.status)).sort(sortByTime);
            if (onlyFree && slots.length) return '';
            const chips = slots.map(x => {
                const own = x.id_pengguna === ME.id_pengguna;
                return `<span class="px-2.5 py-1 rounded-lg text-[11px] font-bold ${own ? 'bg-blue-100 text-blue-700' : 'bg-rose-50 text-rose-700'}">${esc(x.jam_mulai)} - ${esc(x.jam_selesai)} &middot; ${own ? 'Pesanan Anda' : 'Terpakai'}</span>`;
            }).join('');
            return `
            <div class="bg-white rounded-2xl border border-blue-100 shadow-soft p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="font-bold text-sm">${esc(r.nama_ruang)} <span class="text-xs font-medium text-slate-400 ml-1">${esc(r.lokasi)}</span></div>
                        <div class="text-xs text-slate-500 mt-0.5">Kapasitas ${r.kapasitas} orang</div>
                    </div>
                    <button onclick="openBook(null, ${r.id_ruang}, '${date}')" class="shrink-0 px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">Pesan</button>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    ${slots.length ? chips : '<span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-700"><i class="fa-solid fa-check mr-1"></i>Kosong seharian</span>'}
                </div>
            </div>`;
        }).join('');
        $('jadwal-list').innerHTML = html || emptyBox('fa-regular fa-calendar-xmark', 'Tidak ada ruang yang cocok dengan filter.');
    }

    function renderPesanan() {
        const all = mine().sort((a, b) => sortByTime(b, a));
        const counts = { ALL: all.length };
        ['Diajukan', 'Disetujui', 'Ditolak', 'Selesai', 'Batal'].forEach(s => counts[s] = all.filter(r => r.status === s).length);
        $('pesanan-chips').innerHTML = Object.keys(counts).map(k => `
            <button onclick="pesananFilter='${k}'; renderPesanan()" class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-bold border ${pesananFilter === k ? 'bg-blue-600 border-blue-600 text-white' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'}">
                ${k === 'ALL' ? 'Semua' : k} <span class="opacity-70">${counts[k]}</span>
            </button>`).join('');
        const list = all.filter(r => pesananFilter === 'ALL' || r.status === pesananFilter);
        $('pesanan-list').innerHTML = list.length ? list.map(resCard).join('') : emptyBox('fa-solid fa-ticket', 'Belum ada pemesanan.');
    }

    // ---------- pesan / ubah ----------
    function openBook(id = null, presetRoom = null, presetDate = null) {
        const rooms = ruang.filter(r => r.status_aktif);
        if (!rooms.length) return toast('Belum ada ruang yang aktif.', true);
        $('form-book').reset();
        $('b-id').value = id || '';
        $('b-ruang').innerHTML = rooms.map(r => `<option value="${r.id_ruang}">${esc(r.nama_ruang)} (${esc(r.lokasi)}, kap. ${r.kapasitas})</option>`).join('');
        $('b-tanggal').min = todayStr();
        $('b-tanggal').value = presetDate || todayStr();
        $('b-mulai').value = '08:00'; $('b-selesai').value = '10:00';
        if (presetRoom) $('b-ruang').value = presetRoom;

        if (id) {
            const r = reservasi.find(x => x.id_reservasi === id);
            if (r) {
                $('b-ruang').value = r.id_ruang; $('b-tanggal').value = r.tanggal;
                $('b-mulai').value = r.jam_mulai; $('b-selesai').value = r.jam_selesai; $('b-keperluan').value = r.keperluan;
            }
            $('book-title').textContent = 'Ubah Pengajuan'; $('b-submit').textContent = 'Simpan Perubahan';
        } else {
            $('book-title').textContent = 'Pesan Ruang'; $('b-submit').textContent = 'Kirim Pengajuan';
        }
        updateHint();
        showModal('modal-book');
    }
    function closeBook() { hideModal('modal-book'); }

    function updateHint() {
        const rid = +$('b-ruang').value, date = $('b-tanggal').value, editing = +$('b-id').value || 0;
        const slots = reservasi.filter(x => x.id_ruang === rid && x.tanggal === date && ACTIVE.includes(x.status) && x.id_reservasi !== editing).sort(sortByTime);
        const h = $('b-hint');
        if (slots.length) {
            h.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-1"></i>Sudah terpakai: ' + slots.map(x => `${esc(x.jam_mulai)}-${esc(x.jam_selesai)}`).join(', ');
            h.classList.remove('hidden');
        } else h.classList.add('hidden');
    }

    async function submitBook(e) {
        e.preventDefault();
        const id = $('b-id').value;
        const body = {
            id_ruang: +$('b-ruang').value, tanggal: $('b-tanggal').value,
            jam_mulai: $('b-mulai').value, jam_selesai: $('b-selesai').value, keperluan: $('b-keperluan').value.trim()
        };
        if (body.jam_selesai <= body.jam_mulai) return toast('Jam selesai harus lebih besar dari jam mulai.', true);
        const btn = $('b-submit'); btn.disabled = true;
        const ok = await run(() => id ? api('reservasi', 'PUT', body, id) : api('reservasi', 'POST', body),
            id ? 'Pengajuan berhasil diperbarui' : 'Pengajuan terkirim, menunggu persetujuan admin');
        btn.disabled = false;
        if (ok) { closeBook(); if (!id) setTab('pesanan'); }
    }

    function askCancel(id) {
        const r = reservasi.find(x => x.id_reservasi === id); if (!r) return;
        const room = roomById(r.id_ruang);
        confirmBox('Batalkan pemesanan?', `${room ? room.nama_ruang : 'Ruang'} - ${fmtLong(r.tanggal)}, ${r.jam_mulai}-${r.jam_selesai}. Pemesanan yang dibatalkan tidak bisa diaktifkan lagi.`, 'Ya, Batalkan',
            () => run(() => api('reservasi', 'PUT', { status: 'Batal' }, id), 'Pemesanan dibatalkan'));
    }

    // ---------- init ----------
    window.onload = async function () {
        lastDate = todayStr();
        $('j-date').value = lastDate; $('j-date').min = lastDate;
        setTab('home');
        try { await load(); $('api-error-banner').classList.add('hidden'); renderAll(); }
        catch (err) { $('api-error-text').textContent = err.message; $('api-error-banner').classList.remove('hidden'); }
    };

    // Ganti hari otomatis tanpa refresh
    function checkDate() {
        const now = todayStr();
        if (now === lastDate) return;
        if ($('j-date').value === lastDate || !$('j-date').value) $('j-date').value = now;
        $('j-date').min = now; lastDate = now;
        reload().catch(() => renderAll());
    }
    setInterval(checkDate, 30000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) checkDate(); });
    window.addEventListener('focus', checkDate);
</script>
</body>
</html>
