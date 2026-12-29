<?php require __DIR__ . '/auth.php'; $me = require_page('admin'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Book Class</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="theme.js"></script>
    <link rel="stylesheet" href="theme.css">

</head>
<body class="antialiased min-h-screen flex flex-col">

    <!-- TOP NAVIGATION HEADER -->
    <header class="sticky top-0 z-30 glass-panel border-b border-slate-200 px-4 lg:px-8 py-3">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
            <!-- App Brand -->
            <div class="flex items-center space-x-3 cursor-pointer" onclick="switchTab('dashboard')">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-cyan-400 flex items-center justify-center shadow-lg shadow-blue-500/30 text-white">
                    <i class="fa-solid fa-door-open text-xl"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold tracking-tight text-slate-900">Book Class</h1>
                        
                    </div>
                    <p class="text-xs text-slate-500 font-medium">Sistem Reservasi Ruang Belajar Kelas</p>
                </div>
            </div>
            <?php include __DIR__ . '/account_widget.php'; ?>
        </div>

        <!-- MAIN NAVIGATION MENU (Wireframe Compliant) -->
        <div class="max-w-7xl mx-auto mt-3 pt-2 border-t border-slate-100 flex items-center justify-between overflow-x-auto">
            <nav class="flex items-center space-x-1 min-w-max">
                <button id="nav-dashboard" onclick="switchTab('dashboard')" class="px-4 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 bg-gradient-to-r from-blue-600 to-sky-500 text-white shadow-md shadow-blue-500/30">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </button>
                
                <!-- Admin Only Masters -->
                <button id="nav-ruang" onclick="switchTab('ruang')" class="admin-only px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-blue-700 hover:bg-blue-50 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-chalkboard"></i>
                    <span>Ruang</span>
                </button>
                <button id="nav-pengguna" onclick="switchTab('pengguna')" class="admin-only px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-blue-700 hover:bg-blue-50 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-users"></i>
                    <span>Pengguna</span>
                    <span id="badge-pengguna" class="hidden min-w-[18px] h-[18px] px-1 rounded-full bg-amber-400 text-white text-[10px] font-extrabold items-center justify-center leading-[18px] text-center"></span>
                </button>

                <!-- Transactions & Features -->
                <button id="nav-reservasi" onclick="switchTab('reservasi')" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-blue-700 hover:bg-blue-50 transition-all flex items-center gap-2">
                    <i class="fa-regular fa-calendar-check"></i>
                    <span id="label-nav-reservasi">Reservasi</span>
                    <span id="badge-reservasi" class="hidden min-w-[18px] h-[18px] px-1 rounded-full bg-amber-400 text-white text-[10px] font-extrabold items-center justify-center leading-[18px] text-center"></span>
                </button>
                <button id="nav-jadwal" onclick="switchTab('jadwal')" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-blue-700 hover:bg-blue-50 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Pencarian Jadwal</span>
                </button>
                <button id="nav-laporan" onclick="switchTab('laporan')" class="admin-only px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-blue-700 hover:bg-blue-50 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Rekap Laporan</span>
                </button>
            </nav>

            <button onclick="openFormReservasiModal()" class="btn-primary px-3.5 py-1.5 rounded-lg text-xs flex items-center gap-1.5 shadow ml-4 whitespace-nowrap">
                <i class="fa-solid fa-plus text-[11px]"></i>
                <span>Pengajuan Baru</span>
            </button>
        </div>
    </header>

    <!-- MAIN BODY CONTAINER -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 lg:px-8 py-6 space-y-6">

        <!-- BANNER ERROR KONEKSI API -->
        <div id="api-error-banner" class="hidden p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800">
            <div class="font-bold mb-1">Gagal memuat data dari database</div>
            <div id="api-error-text" class="font-mono break-words"></div>
        </div>

        <!-- STATUS BANNER / CURRENT ROLE INFORMER -->
        <div class="glass-panel p-3.5 rounded-xl flex items-center justify-between bg-slate-50 border border-slate-200">
            <div class="flex items-center gap-3">
                <span id="role-badge-icon" class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-600 to-sky-500 text-white flex items-center justify-center text-sm">
                    <i class="fa-solid fa-user-shield"></i>
                </span>
                <div>
                    <div class="text-xs font-bold text-slate-800" id="role-title-display">Akses: Admin</div>
                    <p class="text-[11px] text-slate-500" id="role-desc-display">Memiliki akses penuh untuk mengelola master data ruang, pengguna, kelola status reservasi, dan laporan rekapitulasi.</p>
                </div>
            </div>
            <div class="text-right text-xs text-slate-500 font-medium hidden md:block">
                <span>Basis Data: MySQL (3 Tabel Utama)</span>
            </div>
        </div>

        <!-- TAB 1: DASHBOARD OVERVIEW -->
        <section id="tab-dashboard" class="space-y-6">
            <!-- Perlu Tindakan -->
            <div id="action-needed"></div>
            <!-- Summary Counters -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="glass-panel p-4 rounded-2xl border-l-4 border-l-blue-600">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-slate-500 font-semibold uppercase">Total Ruang</span>
                        <i class="fa-solid fa-building text-slate-400"></i>
                    </div>
                    <div class="text-2xl font-bold text-slate-900" id="dash-total-ruang">0</div>
                    <span class="text-[11px] text-emerald-600 font-medium" id="dash-ruang-aktif">0 Aktif</span>
                </div>
                <div class="glass-panel p-4 rounded-2xl border-l-4 border-l-blue-600">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-slate-500 font-semibold uppercase">Pengguna Terdaftar</span>
                        <i class="fa-solid fa-users text-blue-400"></i>
                    </div>
                    <div class="text-2xl font-bold text-slate-900" id="dash-total-pengguna">0</div>
                    <span class="text-[11px] text-slate-500 font-medium">Mahasiswa / Dosen</span>
                </div>
                <div class="glass-panel p-4 rounded-2xl border-l-4 border-l-amber-500">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-slate-500 font-semibold uppercase">Diajukan (Pending)</span>
                        <i class="fa-solid fa-hourglass-half text-amber-500"></i>
                    </div>
                    <div class="text-2xl font-bold text-amber-600" id="dash-total-diajukan">0</div>
                    <span class="text-[11px] text-slate-500 font-medium">Menunggu Persetujuan</span>
                </div>
                <div class="glass-panel p-4 rounded-2xl border-l-4 border-l-emerald-600">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-slate-500 font-semibold uppercase">Disetujui / Aktif</span>
                        <i class="fa-solid fa-circle-check text-emerald-500"></i>
                    </div>
                    <div class="text-2xl font-bold text-emerald-700" id="dash-total-disetujui">0</div>
                    <span class="text-[11px] text-slate-500 font-medium">Jadwal Terkonfirmasi</span>
                </div>
            </div>

            <!-- Active Today & Available Rooms Showcase -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Available Rooms Quick View -->
                <div class="lg:col-span-2 glass-panel p-5 rounded-2xl space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                        <div>
                            <h3 class="font-bold text-base text-slate-900">Daftar Ruang Belajar & Diskusi</h3>
                            <p class="text-xs text-slate-500">Ruang Aktif Siap Digunakan</p>
                        </div>
                        <button onclick="switchTab('ruang')" class="text-xs text-slate-700 font-semibold hover:underline">Lihat Kelola &rarr;</button>
                    </div>
                    <div id="dash-room-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Dynamic Cards Injected -->
                    </div>
                </div>

                <!-- Today's Reservations Widget -->
                <div class="glass-panel p-5 rounded-2xl space-y-4">
                    <div class="border-b border-slate-200 pb-3">
                        <h3 class="font-bold text-base text-slate-900">Reservasi Hari Ini</h3>
                        <p class="text-xs text-slate-500" id="today-date-str"></p>
                    </div>
                    <div id="dash-today-list" class="space-y-3">
                        <!-- Dynamic list -->
                    </div>
                </div>
            </div>
        </section>

        <!-- TAB 2: MASTER RUANG (FR-01) -->
        <section id="tab-ruang" class="admin-only hidden space-y-6">
            <div class="glass-panel p-5 rounded-2xl space-y-4">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-slate-200 pb-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Ruang</h2>
                        <p class="text-xs text-slate-500">Kelola informasi ruang: nama_ruang, lokasi, kapasitas, dan status_aktif</p>
                    </div>
                    <button onclick="openRuangModal()" class="btn-primary px-4 py-2 rounded-xl text-xs flex items-center gap-2">
                        <i class="fa-solid fa-plus text-xs"></i> Tambah Data Ruang
                    </button>
                </div>

                <!-- Search Filter Bar -->
                <div class="flex gap-3 items-center">
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" id="search-ruang" oninput="renderTableRuang()" placeholder="Cari nama ruang atau lokasi..." class="w-full glass-input pl-9 pr-3 py-2 rounded-xl text-xs">
                    </div>
                </div>

                <!-- Ruang Table -->
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-100 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3">ID Ruang</th>
                                <th class="px-4 py-3">Nama Ruang</th>
                                <th class="px-4 py-3">Lokasi</th>
                                <th class="px-4 py-3">Kapasitas</th>
                                <th class="px-4 py-3">Status Aktif</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="table-ruang-body" class="divide-y divide-slate-200 text-slate-800">
                            <!-- Dynamic Content -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- TAB 3: MASTER PENGGUNA (FR-02) -->
        <section id="tab-pengguna" class="admin-only hidden space-y-6">
            <div class="glass-panel p-5 rounded-2xl space-y-4">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-slate-200 pb-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Pengguna</h2>
                        <p class="text-xs text-slate-500">Kelola identitas mahasiswa / peminjam: nim, nama, dan kelas</p>
                    </div>
                    <button onclick="openPenggunaModal()" class="btn-primary px-4 py-2 rounded-xl text-xs flex items-center gap-2">
                        <i class="fa-solid fa-plus text-xs"></i> Tambah Pengguna
                    </button>
                </div>

                <!-- Pendaftaran Menunggu Persetujuan -->
                <div id="pending-akun-panel" class="hidden rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 p-4 space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-amber-400 text-white flex items-center justify-center shadow"><i class="fa-solid fa-user-clock text-sm"></i></div>
                        <div>
                            <div class="font-bold text-sm text-amber-900">Pendaftaran Menunggu Persetujuan <span id="pending-akun-count" class="ml-1 px-2 py-0.5 rounded-full bg-amber-400 text-white text-[10px] font-extrabold"></span></div>
                            <div class="text-[11px] text-amber-700">Akun baru belum bisa login sampai disetujui admin.</div>
                        </div>
                    </div>
                    <div id="pending-akun-list" class="space-y-2"></div>
                </div>

                <!-- Search Bar -->
                <div class="flex gap-3 items-center">
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" id="search-pengguna" oninput="renderTablePengguna()" placeholder="Cari NIM, Nama, atau Kelas..." class="w-full glass-input pl-9 pr-3 py-2 rounded-xl text-xs">
                    </div>
                </div>

                <!-- Pengguna Table -->
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-100 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3">ID Pengguna</th>
                                <th class="px-4 py-3">NIM</th>
                                <th class="px-4 py-3">Nama Lengkap</th>
                                <th class="px-4 py-3">Kelas</th>
                                <th class="px-4 py-3">Akun Login</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="table-pengguna-body" class="divide-y divide-slate-200 text-slate-800">
                            <!-- Dynamic Content -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- TAB 4: TRANSAKSI RESERVASI (FR-03 & FR-06) -->
        <section id="tab-reservasi" class="hidden space-y-6">
            <div class="glass-panel p-5 rounded-2xl space-y-4">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-slate-200 pb-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900" id="title-reservasi-module">Daftar Reservasi</h2>
                        <p class="text-xs text-slate-500">Pencatatan pemesanan ruang dengan relational key `id_ruang` dan `id_pengguna`</p>
                    </div>
                    <button onclick="openFormReservasiModal()" class="btn-primary px-4 py-2 rounded-xl text-xs flex items-center gap-2">
                        <i class="fa-solid fa-plus text-xs"></i> Buat Pengajuan Reservasi
                    </button>
                </div>

                <!-- Filters for Reservasi -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input type="text" id="filter-res-keyword" oninput="renderTableReservasi()" placeholder="Cari keperluan/pengguna/ruang..." class="glass-input px-3 py-2 rounded-xl text-xs">
                    <select id="filter-res-status" onchange="renderTableReservasi()" class="glass-input px-3 py-2 rounded-xl text-xs cursor-pointer">
                        <option value="ALL">Semua Status</option>
                        <option value="Diajukan">Diajukan (Perlu Keputusan)</option>
                        <option value="Disetujui">Disetujui</option>
                        <option value="Ditolak">Ditolak</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Batal">Batal</option>
                    </select>
                    <input type="date" id="filter-res-date" onchange="renderTableReservasi()" class="glass-input px-3 py-2 rounded-xl text-xs">
                </div>

                <!-- Reservasi Table -->
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-100 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3">ID & Tanggal</th>
                                <th class="px-4 py-3">Ruang</th>
                                <th class="px-4 py-3">Pengguna</th>
                                <th class="px-4 py-3">Waktu (Mulai - Selesai)</th>
                                <th class="px-4 py-3">Keperluan</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Aksi / Kelola</th>
                            </tr>
                        </thead>
                        <tbody id="table-reservasi-body" class="divide-y divide-slate-200 text-slate-800">
                            <!-- Dynamic Content -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- TAB 5: PENCARIAN JADWAL (FR-04) -->
        <section id="tab-jadwal" class="hidden space-y-6">
            <div class="glass-panel p-5 rounded-2xl space-y-4">
                <div class="border-b border-slate-200 pb-3">
                    <h2 class="text-lg font-bold text-slate-900">Pencarian Jadwal</h2>
                    <p class="text-xs text-slate-500">Cari ketersediaan jadwal berdasarkan tanggal, nama ruang, atau status</p>
                </div>

                <!-- Multi Filter Bar -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 bg-slate-50 p-3 rounded-xl border border-slate-200">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                        <input type="date" id="search-schedule-date" onchange="renderScheduleView()" class="w-full glass-input px-3 py-1.5 rounded-lg text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Ruang</label>
                        <select id="search-schedule-ruang" onchange="renderScheduleView()" class="w-full glass-input px-3 py-1.5 rounded-lg text-xs">
                            <option value="ALL">Semua Ruangan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Status Ketersediaan</label>
                        <select id="search-schedule-status" onchange="renderScheduleView()" class="w-full glass-input px-3 py-1.5 rounded-lg text-xs">
                            <option value="ALL">Semua Status</option>
                            <option value="FREE">Hanya yang Kosong</option>
                            <option value="BUSY">Hanya yang Terpakai</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button onclick="resetScheduleSearch()" class="w-full btn-gradient py-1.5 rounded-lg text-xs font-semibold">
                            Reset Filter
                        </button>
                    </div>
                </div>

                <!-- Timeline Schedule Cards -->
                <div id="schedule-cards-container" class="space-y-4 pt-2">
                    <!-- Dynamic Matrix Cards -->
                </div>
            </div>
        </section>

        <!-- TAB 6: REKAP LAPORAN (FR-07) -->
        <section id="tab-laporan" class="admin-only hidden space-y-6">
            <div class="glass-panel p-5 rounded-2xl space-y-6">
                <div class="border-b border-slate-200 pb-3 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Rekap Laporan</h2>
                        <p class="text-xs text-slate-500">Laporan pemantauan aktivitas penggunaan ruang berdasarkan data real aplikasi</p>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="window.print()" class="btn-gradient px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5">
                            <i class="fa-solid fa-print"></i> Cetak Laporan
                        </button>
                    </div>
                </div>

                <!-- Report Filters Bar -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Filter Periode Awal</label>
                        <input type="date" id="report-date-start" onchange="generateReport()" class="w-full glass-input px-3 py-1.5 rounded-lg text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Filter Periode Akhir</label>
                        <input type="date" id="report-date-end" onchange="generateReport()" class="w-full glass-input px-3 py-1.5 rounded-lg text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Filter Status</label>
                        <select id="report-status-filter" onchange="generateReport()" class="w-full glass-input px-3 py-1.5 rounded-lg text-xs">
                            <option value="ALL">Semua Status</option>
                            <option value="Disetujui">Hanya Disetujui / Selesai</option>
                            <option value="Diajukan">Hanya Diajukan</option>
                            <option value="Ditolak">Hanya Ditolak</option>
                            <option value="Batal">Hanya Batal</option>
                        </select>
                    </div>
                </div>

                <!-- Aggregate Summary Header Numbers -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-4 bg-slate-100 rounded-xl border border-slate-200 text-center">
                        <span class="text-xs text-slate-500 uppercase font-bold block">Total Reservasi Terpilih</span>
                        <span class="text-2xl font-extrabold text-slate-900" id="rep-total-count">0</span>
                    </div>
                    <div class="p-4 bg-slate-100 rounded-xl border border-slate-200 text-center">
                        <span class="text-xs text-slate-500 uppercase font-bold block">Ruang Paling Sering Dipakai</span>
                        <span class="text-base font-bold text-slate-800" id="rep-top-room">-</span>
                    </div>
                    <div class="p-4 bg-slate-100 rounded-xl border border-slate-200 text-center">
                        <span class="text-xs text-slate-500 uppercase font-bold block">Kelas Paling Aktif</span>
                        <span class="text-base font-bold text-slate-800" id="rep-top-class">-</span>
                    </div>
                </div>

                <!-- 1. Rekap Jumlah Reservasi per Ruang -->
                <div class="space-y-3">
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide flex items-center gap-2">
                        <i class="fa-solid fa-chart-column text-slate-600"></i>
                        1. Rekap Jumlah Reservasi per Ruang
                    </h3>
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-100 border-b border-slate-200 text-slate-600 font-bold uppercase">
                                <tr>
                                    <th class="px-4 py-2.5">ID Ruang</th>
                                    <th class="px-4 py-2.5">Nama Ruang</th>
                                    <th class="px-4 py-2.5">Lokasi</th>
                                    <th class="px-4 py-2.5 text-center">Jumlah Pemakaian</th>
                                    <th class="px-4 py-2.5 text-right">Persentase</th>
                                </tr>
                            </thead>
                            <tbody id="report-room-summary-body" class="divide-y divide-slate-200 text-slate-800">
                                <!-- Dynamic -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 2. Rekap Penggunaan Ruang per Kelas/Pengguna -->
                <div class="space-y-3 pt-2">
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide flex items-center gap-2">
                        <i class="fa-solid fa-users-rectangle text-slate-600"></i>
                        2. Rekap Penggunaan Ruang per Kelas / Pengguna
                    </h3>
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-100 border-b border-slate-200 text-slate-600 font-bold uppercase">
                                <tr>
                                    <th class="px-4 py-2.5">Kelas</th>
                                    <th class="px-4 py-2.5">Nama Peminjam / NIM</th>
                                    <th class="px-4 py-2.5 text-center">Total Frekuensi Reservasi</th>
                                </tr>
                            </thead>
                            <tbody id="report-class-summary-body" class="divide-y divide-slate-200 text-slate-800">
                                <!-- Dynamic -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 3. Daftar Transaksi Sesuai Filter -->
                <div class="space-y-3 pt-2">
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-slate-600"></i>
                        3. Rincian Daftar Reservasi
                    </h3>
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-100 border-b border-slate-200 text-slate-600 font-bold uppercase">
                                <tr>
                                    <th class="px-4 py-2.5">ID & Tanggal</th>
                                    <th class="px-4 py-2.5">Ruang</th>
                                    <th class="px-4 py-2.5">Peminjam (Kelas)</th>
                                    <th class="px-4 py-2.5">Jam</th>
                                    <th class="px-4 py-2.5">Keperluan</th>
                                    <th class="px-4 py-2.5">Status</th>
                                </tr>
                            </thead>
                            <tbody id="report-detail-body" class="divide-y divide-slate-200 text-slate-800">
                                <!-- Dynamic -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="border-t border-slate-200 mt-auto py-5 px-4 text-center text-xs text-slate-500 bg-slate-50">
        <p>&copy; 2026 <span class="font-bold text-slate-800">Book Class</span>. Dokumentasi Spesifikasi & Basis Data Relasional.</p>
    </footer>

    <!-- MODAL 1: FORM RUANG (CRUD FR-01) -->
    <div id="modal-ruang" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl w-full max-w-md overflow-hidden border border-slate-200 shadow-2xl modal-enter">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <h3 class="font-bold text-sm text-slate-900" id="modal-ruang-title">Tambah Data Ruang</h3>
                <button onclick="closeModal('modal-ruang')" class="text-slate-400 hover:text-slate-700 p-1"><i class="fa-solid fa-xmark text-base"></i></button>
            </div>
            <form id="form-ruang" onsubmit="saveRuang(event)" class="p-5 space-y-3 text-xs">
                <input type="hidden" id="ruang-id">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Ruang *</label>
                    <input type="text" id="ruang-nama" required placeholder="Contoh: Lab Komputer A / Ruang 101" class="w-full glass-input px-3 py-2 rounded-xl">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Lokasi *</label>
                    <input type="text" id="ruang-lokasi" required placeholder="Contoh: Gedung Utam Lantai 2" class="w-full glass-input px-3 py-2 rounded-xl">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kapasitas (Orang) *</label>
                    <input type="number" id="ruang-kapasitas" required min="1" placeholder="40" class="w-full glass-input px-3 py-2 rounded-xl">
                </div>
                <div class="pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="ruang-aktif" checked class="rounded text-slate-800 focus:ring-slate-800">
                        <span class="font-semibold text-slate-700">Status Ruang Aktif</span>
                    </label>
                </div>
                <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                    <button type="button" onclick="closeModal('modal-ruang')" class="px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="btn-primary px-5 py-2 rounded-xl font-bold">Simpan Ruang</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: FORM PENGGUNA (CRUD FR-02) -->
    <div id="modal-pengguna" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl w-full max-w-md overflow-hidden border border-slate-200 shadow-2xl modal-enter">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <h3 class="font-bold text-sm text-slate-900" id="modal-pengguna-title">Tambah Master Pengguna</h3>
                <button onclick="closeModal('modal-pengguna')" class="text-slate-400 hover:text-slate-700 p-1"><i class="fa-solid fa-xmark text-base"></i></button>
            </div>
            <form id="form-pengguna" onsubmit="savePengguna(event)" class="p-5 space-y-3 text-xs">
                <input type="hidden" id="pengguna-id">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">NIM / NIK *</label>
                    <input type="text" id="pengguna-nim" required placeholder="Contoh: 3312401001" class="w-full glass-input px-3 py-2 rounded-xl">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                    <input type="text" id="pengguna-nama" required placeholder="Contoh: Ahmad Rizky" class="w-full glass-input px-3 py-2 rounded-xl">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kelas *</label>
                    <input type="text" id="pengguna-kelas" required placeholder="Contoh: IF-3A / Dosen" class="w-full glass-input px-3 py-2 rounded-xl">
                </div>
                <div class="pt-3 mt-1 border-t border-slate-100 space-y-3">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wide">Akun Login (opsional)</p>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Username</label>
                        <input type="text" id="pengguna-username" maxlength="30" autocomplete="off" placeholder="Kosongkan jika tidak membuat akun" class="w-full glass-input px-3 py-2 rounded-xl">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Password</label>
                        <input type="password" id="pengguna-password" autocomplete="new-password" placeholder="Min. 6 karakter (kosong = tidak diubah)" class="w-full glass-input px-3 py-2 rounded-xl">
                    </div>
                </div>
                <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                    <button type="button" onclick="closeModal('modal-pengguna')" class="px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="btn-primary px-5 py-2 rounded-xl font-bold">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: FORM RESERVASI (FR-03 & Validasi FR-05) -->
    <div id="modal-reservasi" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl w-full max-w-lg overflow-hidden border border-slate-200 shadow-2xl modal-enter">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <h3 class="font-bold text-sm text-slate-900" id="modal-reservasi-title">Form Pengajuan Reservasi</h3>
                <button onclick="closeModal('modal-reservasi')" class="text-slate-400 hover:text-slate-700 p-1"><i class="fa-solid fa-xmark text-base"></i></button>
            </div>
            <form id="form-reservasi" onsubmit="saveReservasi(event)" class="p-5 space-y-3 text-xs">
                <input type="hidden" id="reservasi-id">

                <!-- FK Select Ruang -->
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Pilih Ruang (id_ruang FK) *</label>
                    <select id="res-id-ruang" required class="w-full glass-input px-3 py-2 rounded-xl cursor-pointer">
                        <!-- Dynamic options -->
                    </select>
                </div>

                <!-- FK Select Pengguna -->
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Pilih Peminjam / Pengguna (id_pengguna FK) *</label>
                    <select id="res-id-pengguna" required class="w-full glass-input px-3 py-2 rounded-xl cursor-pointer">
                        <!-- Dynamic options -->
                    </select>
                </div>

                <!-- Date and Time Fields -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal *</label>
                        <input type="date" id="res-tanggal" required class="w-full glass-input px-2.5 py-2 rounded-xl">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Jam Mulai *</label>
                        <input type="time" id="res-jam-mulai" required value="08:00" class="w-full glass-input px-2 py-2 rounded-xl text-center">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Jam Selesai *</label>
                        <input type="time" id="res-jam-selesai" required value="10:00" class="w-full glass-input px-2 py-2 rounded-xl text-center">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Keperluan *</label>
                    <input type="text" id="res-keperluan" required placeholder="Contoh: Kuliah Pengganti Pemrograman Web / Diskusi Kelompok" class="w-full glass-input px-3 py-2 rounded-xl">
                </div>

                <!-- Status (Shown in Admin edit) -->
                <div id="res-status-wrapper" class="hidden">
                    <label class="block font-semibold text-slate-700 mb-1">Status Reservasi</label>
                    <select id="res-status" onchange="toggleAlasan()" class="w-full glass-input px-3 py-2 rounded-xl font-semibold">
                        <option value="Diajukan">Diajukan</option>
                        <option value="Disetujui">Disetujui</option>
                        <option value="Ditolak">Ditolak</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Batal">Batal</option>
                    </select>
                    <div id="res-alasan-wrap" class="hidden mt-3">
                        <label class="block font-semibold text-slate-700 mb-1">Alasan Penolakan *</label>
                        <input type="text" id="res-alasan" maxlength="255" placeholder="Contoh: Ruang dipakai untuk ujian" class="w-full glass-input px-3 py-2 rounded-xl">
                    </div>
                </div>

                <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                    <button type="button" onclick="closeModal('modal-reservasi')" class="px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="btn-primary px-5 py-2 rounded-xl font-bold">Simpan Reservasi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CONFIRMATION DIALOG MODAL -->
    <div id="modal-confirm" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl w-full max-w-sm overflow-hidden border border-slate-200 shadow-2xl p-5 text-center space-y-4 modal-enter">
            <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto text-xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <h3 class="font-bold text-base text-slate-900" id="confirm-title">Konfirmasi Hapus</h3>
                <p class="text-xs text-slate-500 mt-1" id="confirm-message">Apakah Anda yakin ingin menghapus data ini?</p>
            </div>
            <div class="flex justify-center gap-2 pt-2">
                <button onclick="closeModal('modal-confirm')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                    Batal
                </button>
                <button id="confirm-execute-btn" onclick="" class="px-4 py-2 rounded-xl text-xs font-semibold bg-rose-600 hover:bg-rose-700 text-white shadow">
                    Hapus Data
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL TOLAK RESERVASI -->
    <div id="modal-tolak" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl w-full max-w-md overflow-hidden border border-slate-200 shadow-2xl modal-enter">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between bg-gradient-to-r from-rose-50 to-white">
                <h3 class="font-bold text-sm text-slate-900"><i class="fa-solid fa-ban text-rose-500 mr-2"></i>Tolak Pengajuan Reservasi</h3>
                <button onclick="closeModal('modal-tolak')" class="text-slate-400 hover:text-slate-700 p-1"><i class="fa-solid fa-xmark text-base"></i></button>
            </div>
            <form onsubmit="submitTolak(event)" class="p-5 space-y-3 text-xs">
                <input type="hidden" id="tolak-id">
                <div id="tolak-info" class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-relaxed"></div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Alasan Penolakan * <span class="font-normal text-slate-400">(akan dilihat oleh pemohon)</span></label>
                    <textarea id="tolak-alasan" rows="3" maxlength="255" required placeholder="Tulis alasan penolakan..." class="w-full glass-input px-3 py-2 rounded-xl resize-none"></textarea>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" onclick="setAlasan('Ruang sudah dijadwalkan untuk kegiatan kampus.')" class="px-2.5 py-1 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium">Dipakai kegiatan kampus</button>
                    <button type="button" onclick="setAlasan('Kapasitas ruang tidak sesuai dengan kebutuhan.')" class="px-2.5 py-1 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium">Kapasitas tidak sesuai</button>
                    <button type="button" onclick="setAlasan('Ruang sedang dalam perbaikan / perawatan.')" class="px-2.5 py-1 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium">Ruang diperbaiki</button>
                    <button type="button" onclick="setAlasan('Keperluan kurang jelas, silakan ajukan ulang dengan keterangan lengkap.')" class="px-2.5 py-1 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium">Keperluan kurang jelas</button>
                </div>
                <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                    <button type="button" onclick="closeModal('modal-tolak')" class="px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100">Kembali</button>
                    <button type="submit" class="px-5 py-2 rounded-xl font-bold text-white bg-rose-500 hover:bg-rose-600 shadow">Tolak Pengajuan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- NOTIFICATION TOAST -->
    <div id="toast" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-4 py-3 rounded-xl bg-slate-900 text-white shadow-2xl border border-slate-800 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
        <div id="toast-icon" class="w-6 h-6 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs">
            <i class="fa-solid fa-check"></i>
        </div>
        <div class="text-xs font-medium" id="toast-message">Notifikasi sistem</div>
    </div>

    <!-- APPLICATION JAVASCRIPT CORE -->
    <script>
        // Global Application State (In-Memory Database Models)
        let currentRole = 'admin'; // Frontend khusus Admin

        // Data dimuat dari MySQL lewat api.php
        let tableRuang = [];
        let tablePengguna = [];
        let tableReservasi = [];

        // Tanggal lokal perangkat (YYYY-MM-DD), bukan UTC
        function getTodayStr() {
            const d = new Date();
            const p = n => String(n).padStart(2, '0');
            return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())}`;
        }

        // Deteksi pergantian hari otomatis (tanpa perlu refresh)
        let lastKnownDate = getTodayStr();
        function checkDateChange() {
            const now = getTodayStr();
            if (now === lastKnownDate) return;
            const prev = lastKnownDate;
            lastKnownDate = now;

            // Perbarui tanggal bawaan form/filter yang masih memakai tanggal lama
            ['res-tanggal', 'search-schedule-date'].forEach(id => {
                const el = document.getElementById(id);
                if (el && (!el.value || el.value === prev)) el.value = now;
            });

            // Muat ulang data dari database lalu render ulang semua tampilan
            reloadAndRender().catch(() => renderDashboard());
        }
        setInterval(checkDateChange, 30000);                 // cek tiap 30 detik
        document.addEventListener('visibilitychange', () => { // cek saat tab dibuka kembali
            if (!document.hidden) checkDateChange();
        });
        window.addEventListener('focus', checkDateChange);

        // Escape teks dari database sebelum dimasukkan ke HTML (cegah XSS dari data yang diinput pengguna)
        const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

        const API_URL = 'api.php';

        // ---------- Persetujuan akun & keputusan reservasi ----------
        function setConfirm(title, label) {
            document.getElementById('confirm-title').innerText = title;
            document.getElementById('confirm-execute-btn').innerText = label;
        }
        function akunBadge(status) {
            const map = {
                aktif:    ['bg-emerald-100 text-emerald-800 border-emerald-200', 'Aktif'],
                menunggu: ['bg-amber-100 text-amber-800 border-amber-200', 'Menunggu'],
                ditolak:  ['bg-rose-100 text-rose-800 border-rose-200', 'Ditolak / Nonaktif']
            };
            const m = map[status] || map.aktif;
            return `<span class="px-2 py-0.5 rounded-full text-[10px] font-bold border ${m[0]}">${m[1]}</span>`;
        }
        function akunButtons(p) {
            if (!p.username) return '';
            const id = p.id_pengguna;
            if (p.status_akun === 'menunggu') return `
                <button onclick="setAkunStatus(${id}, 'aktif')" class="px-2.5 py-1 rounded bg-emerald-500 hover:bg-emerald-600 text-white font-semibold shadow-sm"><i class="fa-solid fa-check mr-1"></i>Setujui</button>
                <button onclick="confirmAkun(${id}, 'ditolak')" class="px-2.5 py-1 rounded bg-rose-500 hover:bg-rose-600 text-white font-semibold shadow-sm"><i class="fa-solid fa-xmark mr-1"></i>Tolak</button>`;
            if (p.status_akun === 'ditolak') return `<button onclick="setAkunStatus(${id}, 'aktif')" class="px-2.5 py-1 rounded bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-medium">Aktifkan</button>`;
            return `<button onclick="confirmAkun(${id}, 'ditolak')" class="px-2.5 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-700 font-medium">Nonaktifkan</button>`;
        }
        function setAkunStatus(id, status) {
            return run(() => api('pengguna&a=akun', 'PUT', { status }, id),
                status === 'aktif' ? 'Akun berhasil diaktifkan' : 'Akun ditolak / dinonaktifkan');
        }
        function confirmAkun(id, status) {
            const p = tablePengguna.find(x => x.id_pengguna == id);
            const pending = p && p.status_akun === 'menunggu';
            setConfirm(pending ? 'Tolak Pendaftaran' : 'Nonaktifkan Akun', pending ? 'Ya, Tolak' : 'Ya, Nonaktifkan');
            document.getElementById('confirm-message').innerText = pending
                ? `Tolak pendaftaran ${p.nama} (@${p.username})? Akun ini tidak akan bisa login.`
                : `Nonaktifkan akun ${p ? p.nama : ''}? Pengguna tidak akan bisa login sampai diaktifkan kembali.`;
            document.getElementById('confirm-execute-btn').onclick = function() { closeModal('modal-confirm'); setAkunStatus(id, status); };
            openModal('modal-confirm');
        }
        function renderPendingAkun() {
            const list = tablePengguna.filter(p => p.status_akun === 'menunggu');
            document.getElementById('pending-akun-panel').classList.toggle('hidden', list.length === 0);
            document.getElementById('pending-akun-count').innerText = list.length;
            document.getElementById('pending-akun-list').innerHTML = list.map(p => `
                <div class="bg-white/90 rounded-xl border border-amber-100 px-3 py-2.5 flex flex-wrap items-center justify-between gap-2">
                    <div class="min-w-0">
                        <div class="font-bold text-slate-900 text-xs">${esc(p.nama)} <span class="font-mono font-normal text-slate-500">@${esc(p.username)}</span></div>
                        <div class="text-[11px] text-slate-500">NIM ${esc(p.nim)} &middot; ${esc(p.kelas)}</div>
                    </div>
                    <div class="flex gap-1.5 text-xs">
                        <button onclick="setAkunStatus(${p.id_pengguna}, 'aktif')" class="px-3 py-1.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white font-semibold shadow-sm"><i class="fa-solid fa-check mr-1"></i>Setujui</button>
                        <button onclick="confirmAkun(${p.id_pengguna}, 'ditolak')" class="px-3 py-1.5 rounded-lg bg-rose-500 hover:bg-rose-600 text-white font-semibold shadow-sm"><i class="fa-solid fa-xmark mr-1"></i>Tolak</button>
                    </div>
                </div>`).join('');
        }

        function approveReservasi(id) {
            return run(() => api('reservasi&a=keputusan', 'PUT', { keputusan: 'Disetujui' }, id), 'Pengajuan disetujui');
        }
        function openTolak(id) {
            const res = tableReservasi.find(x => x.id_reservasi == id); if (!res) return;
            const room = tableRuang.find(r => r.id_ruang == res.id_ruang);
            const user = tablePengguna.find(u => u.id_pengguna == res.id_pengguna);
            document.getElementById('tolak-id').value = id;
            document.getElementById('tolak-alasan').value = '';
            document.getElementById('tolak-info').innerHTML = `<b>${esc(user ? user.nama : '-')}</b> mengajukan <b>${esc(room ? room.nama_ruang : '-')}</b><br>${esc(res.tanggal)} &middot; ${esc(res.jam_mulai)} - ${esc(res.jam_selesai)} &middot; ${esc(res.keperluan)}`;
            openModal('modal-tolak');
            document.getElementById('tolak-alasan').focus();
        }
        function setAlasan(t) { document.getElementById('tolak-alasan').value = t; }
        async function submitTolak(e) {
            e.preventDefault();
            const id = document.getElementById('tolak-id').value;
            const alasan = document.getElementById('tolak-alasan').value.trim();
            if (!alasan) return showToast('Alasan penolakan wajib diisi', 'error');
            const ok = await run(() => api('reservasi&a=keputusan', 'PUT', { keputusan: 'Ditolak', alasan }, id), 'Pengajuan ditolak');
            if (ok) closeModal('modal-tolak');
        }
        function toggleAlasan() {
            document.getElementById('res-alasan-wrap').classList.toggle('hidden', document.getElementById('res-status').value !== 'Ditolak');
        }

        // Lencana angka di menu + kartu "Perlu Tindakan" di dashboard
        function setBadge(id, n) {
            const el = document.getElementById(id); if (!el) return;
            el.innerText = n; el.classList.toggle('hidden', n === 0); el.classList.toggle('inline-flex', n > 0);
        }
        function goPendingReservasi() { document.getElementById('filter-res-status').value = 'Diajukan'; switchTab('reservasi'); }
        function updateBadges() {
            const pa = tablePengguna.filter(p => p.status_akun === 'menunggu').length;
            const pr = tableReservasi.filter(r => r.status === 'Diajukan').length;
            setBadge('badge-pengguna', pa); setBadge('badge-reservasi', pr);
            const box = document.getElementById('action-needed');
            if (!pa && !pr) {
                box.innerHTML = `<div class="rounded-2xl border border-emerald-200 bg-gradient-to-r from-emerald-50 to-cyan-50 px-4 py-3 flex items-center gap-3 text-xs text-emerald-800 font-semibold"><i class="fa-solid fa-circle-check text-emerald-500 text-base"></i>Semua beres! Tidak ada yang perlu ditindaklanjuti.</div>`;
                return;
            }
            box.innerHTML = `<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                ${pr ? `<button onclick="goPendingReservasi()" class="text-left rounded-2xl p-4 text-white bg-gradient-to-r from-blue-600 to-sky-500 shadow-lg shadow-blue-500/25 hover:brightness-110 transition flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-white/20 flex items-center justify-center text-lg"><i class="fa-solid fa-hourglass-half"></i></div>
                    <div><div class="text-2xl font-extrabold leading-none">${pr}</div><div class="text-xs font-semibold text-blue-50 mt-1">Pengajuan reservasi menunggu keputusan</div></div>
                    <i class="fa-solid fa-arrow-right ml-auto"></i></button>` : ''}
                ${pa ? `<button onclick="switchTab('pengguna')" class="text-left rounded-2xl p-4 text-white bg-gradient-to-r from-amber-500 to-orange-400 shadow-lg shadow-amber-500/25 hover:brightness-110 transition flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-white/25 flex items-center justify-center text-lg"><i class="fa-solid fa-user-clock"></i></div>
                    <div><div class="text-2xl font-extrabold leading-none">${pa}</div><div class="text-xs font-semibold text-amber-50 mt-1">Pendaftaran akun menunggu persetujuan</div></div>
                    <i class="fa-solid fa-arrow-right ml-auto"></i></button>` : ''}
            </div>`;
        }

        async function api(resource, method = 'GET', body = null, id = null) {
            let url = `${API_URL}?r=${resource}` + (id ? `&id=${id}` : '');
            const opt = { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'fetch' }, credentials: 'same-origin' };
            if (body) opt.body = JSON.stringify(body);
            let res, text, data;
            if (location.protocol === 'file:') {
                throw new Error('Halaman dibuka lewat file://. Buka lewat http://localhost/book_class/ (Laragon harus Start All).');
            }
            try {
                res = await fetch(url, opt);
                text = await res.text();
            } catch (err) {
                throw new Error('Tidak dapat terhubung ke server. Pastikan Apache & MySQL aktif.');
            }
            try {
                data = JSON.parse(text);
            } catch (err) {
                throw new Error('Respons api.php bukan JSON (HTTP ' + res.status + '). Isi respons: ' + text.replace(/<[^>]*>/g, ' ').trim().slice(0, 300));
            }
            if (res.status === 401) { location.href = 'login.php'; throw new Error('Sesi berakhir. Silakan login kembali.'); }
            if (!res.ok) throw new Error(data.error || 'Terjadi kesalahan server');
            return data;
        }

        async function loadData() {
            const d = await api('all');
            tableRuang = d.ruang;
            tablePengguna = d.pengguna;
            tableReservasi = d.reservasi;
        }

        // Muat ulang data dari database lalu render ulang semua tampilan
        async function reloadAndRender() {
            await loadData();
            refreshAllViews();
        }

        // Jalankan aksi tulis ke API; tampilkan toast bila gagal
        async function run(fn, successMsg) {
            try {
                await fn();
                await reloadAndRender();
                if (successMsg) showToast(successMsg);
                return true;
            } catch (err) {
                showToast(err.message, 'error');
                return false;
            }
        }

        // Initialize App on Load
        window.onload = async function() {
            const todayStr = getTodayStr();
            document.getElementById('res-tanggal').value = todayStr;
            document.getElementById('search-schedule-date').value = todayStr;
            document.getElementById('report-date-start').value = '2026-10-01';
            document.getElementById('report-date-end').value = '2026-10-31';

            setUserRole('admin');
            try {
                await reloadAndRender();
                document.getElementById('api-error-banner').classList.add('hidden');
            } catch (err) {
                document.getElementById('api-error-text').innerText = err.message;
                document.getElementById('api-error-banner').classList.remove('hidden');
            }
            switchTab('dashboard');
        };

        // Switch Role Context (Admin / Mahasiswa)
        function setUserRole(role) {
            currentRole = role;
            const btnAdmin = document.getElementById('role-btn-admin');
            const btnMhs = document.getElementById('role-btn-mahasiswa');
            const adminOnlyEls = document.querySelectorAll('.admin-only');
            const titleDisplay = document.getElementById('role-title-display');
            const descDisplay = document.getElementById('role-desc-display');
            const badgeIcon = document.getElementById('role-badge-icon');

            if (role === 'admin') {
                if (btnAdmin) btnAdmin.className = "px-3 py-1.5 rounded-lg font-semibold bg-gradient-to-r from-blue-600 to-sky-500 text-white shadow-md shadow-blue-500/30";
                if (btnMhs) btnMhs.className = "px-3 py-1.5 rounded-lg font-medium text-slate-600 hover:text-slate-900";
                adminOnlyEls.forEach(el => el.classList.remove('hidden'));
                titleDisplay.innerText = "Akses: Admin";
                descDisplay.innerText = "Akses penuh: Mengelola master data ruang, pengguna, status reservasi, dan laporan rekapitulasi.";
                badgeIcon.className = "w-8 h-8 rounded-lg bg-gradient-to-br from-blue-600 to-sky-500 text-white flex items-center justify-center text-sm";
                badgeIcon.innerHTML = `<i class="fa-solid fa-user-shield"></i>`;
                document.getElementById('label-nav-reservasi').innerText = "Reservasi";
            } else {
                if (btnAdmin) btnAdmin.className = "px-3 py-1.5 rounded-lg font-medium text-slate-600 hover:text-slate-900";
                if (btnMhs) btnMhs.className = "px-3 py-1.5 rounded-lg font-semibold bg-gradient-to-r from-blue-600 to-sky-500 text-white shadow-md shadow-blue-500/30";
                adminOnlyEls.forEach(el => el.classList.add('hidden'));
                titleDisplay.innerText = "Akses: Mahasiswa / Peminjam";
                descDisplay.innerText = "Akses terbatas: Melihat jadwal ruang dan mengajukan reservasi sederhana.";
                badgeIcon.className = "w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center text-sm";
                badgeIcon.innerHTML = `<i class="fa-solid fa-user-graduate"></i>`;
                document.getElementById('label-nav-reservasi').innerText = "Pemesanan Saya";
                
                // If currently on admin-only tab, fallback to dashboard
                const activeTab = document.querySelector('section:not(.hidden)').id;
                if (activeTab === 'tab-ruang' || activeTab === 'tab-pengguna' || activeTab === 'tab-laporan') {
                    switchTab('dashboard');
                }
            }
            renderTableReservasi();
        }

        // Global Navigation Switcher
        function switchTab(tabName) {
            const tabs = ['dashboard', 'ruang', 'pengguna', 'reservasi', 'jadwal', 'laporan'];
            tabs.forEach(t => {
                const section = document.getElementById(`tab-${t}`);
                const navBtn = document.getElementById(`nav-${t}`);

                if (t === tabName) {
                    if (section) section.classList.remove('hidden');
                    if (navBtn) navBtn.className = "px-4 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 bg-gradient-to-r from-blue-600 to-sky-500 text-white shadow-md shadow-blue-500/30";
                } else {
                    if (section) section.classList.add('hidden');
                    if (navBtn) navBtn.className = "px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-blue-700 hover:bg-blue-50 transition-all flex items-center gap-2";
                }
            });

            // Trigger section-specific renders
            if (tabName === 'dashboard') renderDashboard();
            if (tabName === 'ruang') renderTableRuang();
            if (tabName === 'pengguna') renderTablePengguna();
            if (tabName === 'reservasi') renderTableReservasi();
            if (tabName === 'jadwal') renderScheduleView();
            if (tabName === 'laporan') generateReport();
        }

        function refreshAllViews() {
            renderDashboard();
            renderTableRuang();
            renderTablePengguna();
            renderTableReservasi();
            populateScheduleRuangSelect();
            renderScheduleView();
            generateReport();
            updateBadges();
        }

        // ==========================================
        // MODULE 1: DASHBOARD
        // ==========================================
        function renderDashboard() {
            document.getElementById('today-date-str').innerText =
                new Date().toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            document.getElementById('dash-total-ruang').innerText = tableRuang.length;
            const aktifRuang = tableRuang.filter(r => r.status_aktif).length;
            document.getElementById('dash-ruang-aktif').innerText = `${aktifRuang} Aktif Siap Pakai`;

            document.getElementById('dash-total-pengguna').innerText = tablePengguna.length;
            document.getElementById('dash-total-diajukan').innerText = tableReservasi.filter(r => r.status === 'Diajukan').length;
            document.getElementById('dash-total-disetujui').innerText = tableReservasi.filter(r => r.status === 'Disetujui').length;

            // Render Room Cards in Dashboard
            const roomGrid = document.getElementById('dash-room-grid');
            roomGrid.innerHTML = '';
            
            tableRuang.slice(0, 4).forEach(r => {
                const card = document.createElement('div');
                card.className = "glass-card p-3.5 rounded-xl space-y-2 text-xs flex flex-col justify-between";
                card.innerHTML = `
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-slate-900 text-sm">${esc(r.nama_ruang)}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${r.status_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500'}">
                                ${r.status_aktif ? 'Aktif' : 'Nonaktif'}
                            </span>
                        </div>
                        <p class="text-slate-500"><i class="fa-solid fa-location-dot mr-1"></i> ${esc(r.lokasi)}</p>
                        <p class="text-slate-700 font-semibold mt-1"><i class="fa-solid fa-users mr-1"></i> Kapasitas: ${r.kapasitas} orang</p>
                    </div>
                    <div class="pt-2 flex justify-end">
                        <button onclick="quickBookRuang(${r.id_ruang})" class="btn-primary px-3 py-1 rounded-lg text-[11px]">
                            Pesan Ruang
                        </button>
                    </div>
                `;
                roomGrid.appendChild(card);
            });

            // Today's Reservations
            const todayStr = getTodayStr();
            const todayList = document.getElementById('dash-today-list');
            todayList.innerHTML = '';

            const todayReservations = tableReservasi.filter(r => r.tanggal === todayStr && !['Batal', 'Ditolak'].includes(r.status));

            if (todayReservations.length === 0) {
                todayList.innerHTML = `<div class="p-4 text-center text-xs text-slate-400 bg-slate-50 rounded-xl">Tidak ada reservasi untuk hari ini.</div>`;
            } else {
                todayReservations.forEach(res => {
                    const room = tableRuang.find(r => r.id_ruang == res.id_ruang);
                    const user = tablePengguna.find(u => u.id_pengguna == res.id_pengguna);
                    
                    const item = document.createElement('div');
                    item.className = "p-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs space-y-1";
                    item.innerHTML = `
                        <div class="flex justify-between font-bold text-slate-900">
                            <span>${esc(room ? room.nama_ruang : '-')}</span>
                            <span class="text-slate-600">${res.jam_mulai} - ${res.jam_selesai}</span>
                        </div>
                        <div class="text-slate-600">${esc(res.keperluan)}</div>
                        <div class="text-[10px] text-slate-400">Pemesan: ${esc(user ? user.nama : '-')} (${esc(user ? user.kelas : '-')})</div>
                    `;
                    todayList.appendChild(item);
                });
            }
        }

        function quickBookRuang(idRuang) {
            openFormReservasiModal(null, idRuang);
        }

        // ==========================================
        // MODULE 2: MASTER RUANG CRUD (FR-01)
        // ==========================================
        function renderTableRuang() {
            const body = document.getElementById('table-ruang-body');
            const search = document.getElementById('search-ruang').value.toLowerCase();
            body.innerHTML = '';

            const filtered = tableRuang.filter(r => 
                r.nama_ruang.toLowerCase().includes(search) || r.lokasi.toLowerCase().includes(search)
            );

            if (filtered.length === 0) {
                body.innerHTML = `<tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Data tidak ditemukan</td></tr>`;
                return;
            }

            filtered.forEach(r => {
                const tr = document.createElement('tr');
                tr.className = "hover:bg-slate-50 transition-colors";
                tr.innerHTML = `
                    <td class="px-4 py-3 font-semibold text-slate-500">RUANG-${r.id_ruang}</td>
                    <td class="px-4 py-3 font-bold text-slate-900">${esc(r.nama_ruang)}</td>
                    <td class="px-4 py-3 text-slate-600">${esc(r.lokasi)}</td>
                    <td class="px-4 py-3 font-semibold text-slate-800">${r.kapasitas} Kursi</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${r.status_aktif ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-500'}">
                            ${r.status_aktif ? 'Aktif' : 'Nonaktif'}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right space-x-1">
                        <button onclick="openRuangModal(${r.id_ruang})" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium">Ubah</button>
                        <button onclick="confirmDeleteRuang(${r.id_ruang})" class="px-2.5 py-1 rounded bg-rose-50 hover:bg-rose-100 text-rose-700 font-medium">Hapus</button>
                    </td>
                `;
                body.appendChild(tr);
            });
        }

        function openRuangModal(id = null) {
            document.getElementById('form-ruang').reset();
            document.getElementById('ruang-id').value = '';
            
            if (id) {
                const r = tableRuang.find(x => x.id_ruang == id);
                if (r) {
                    document.getElementById('modal-ruang-title').innerText = "Ubah Data Ruang";
                    document.getElementById('ruang-id').value = r.id_ruang;
                    document.getElementById('ruang-nama').value = r.nama_ruang;
                    document.getElementById('ruang-lokasi').value = r.lokasi;
                    document.getElementById('ruang-kapasitas').value = r.kapasitas;
                    document.getElementById('ruang-aktif').checked = r.status_aktif;
                }
            } else {
                document.getElementById('modal-ruang-title').innerText = "Tambah Data Ruang";
            }
            openModal('modal-ruang');
        }

        async function saveRuang(e) {
            e.preventDefault();
            const id = document.getElementById('ruang-id').value;
            const body = {
                nama_ruang: document.getElementById('ruang-nama').value.trim(),
                lokasi: document.getElementById('ruang-lokasi').value.trim(),
                kapasitas: parseInt(document.getElementById('ruang-kapasitas').value),
                status_aktif: document.getElementById('ruang-aktif').checked
            };
            const ok = await run(
                () => id ? api('ruang', 'PUT', body, id) : api('ruang', 'POST', body),
                id ? 'Data ruang berhasil diperbarui' : 'Data ruang baru berhasil ditambahkan'
            );
            if (ok) closeModal('modal-ruang');
        }

        function confirmDeleteRuang(id) {
            // Check dependency constraint
            const isUsed = tableReservasi.some(res => res.id_ruang == id);
            if (isUsed) {
                showToast('Gagal Hapus: Ruang masih terikat transaksi reservasi!', 'error');
                return;
            }

            setConfirm('Konfirmasi Hapus', 'Hapus Data');

            document.getElementById('confirm-message').innerText = `Apakah Anda yakin ingin menghapus ruang ini (ID: RUANG-${id})?`;
            document.getElementById('confirm-execute-btn').onclick = function() {
                closeModal('modal-confirm');
                run(() => api('ruang', 'DELETE', null, id), 'Ruang berhasil dihapus');
            };
            openModal('modal-confirm');
        }

        // ==========================================
        // MODULE 3: MASTER PENGGUNA CRUD (FR-02)
        // ==========================================
        function renderTablePengguna() {
            renderPendingAkun();
            const body = document.getElementById('table-pengguna-body');
            const search = document.getElementById('search-pengguna').value.toLowerCase();
            body.innerHTML = '';

            const filtered = tablePengguna.filter(p => 
                p.nim.toLowerCase().includes(search) || 
                p.nama.toLowerCase().includes(search) || 
                p.kelas.toLowerCase().includes(search)
            );

            if (filtered.length === 0) {
                body.innerHTML = `<tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Data tidak ditemukan</td></tr>`;
                return;
            }

            filtered.forEach(p => {
                const tr = document.createElement('tr');
                tr.className = "hover:bg-slate-50 transition-colors";
                tr.innerHTML = `
                    <td class="px-4 py-3 font-semibold text-slate-500">USER-${p.id_pengguna}</td>
                    <td class="px-4 py-3 font-mono text-slate-800 font-bold">${esc(p.nim)}</td>
                    <td class="px-4 py-3 font-bold text-slate-900">${esc(p.nama)}</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 font-semibold text-[10px]">${esc(p.kelas)}</span></td>
                    <td class="px-4 py-3">${p.username ? `<div class="font-mono text-[11px] text-slate-700 mb-1">@${esc(p.username)}</div>${akunBadge(p.status_akun)}` : '<span class="text-slate-400">Belum ada</span>'}</td>
                    <td class="px-4 py-3 text-right space-x-1">
                        ${akunButtons(p)}
                        <button onclick="openPenggunaModal(${p.id_pengguna})" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium">Ubah</button>
                        <button onclick="confirmDeletePengguna(${p.id_pengguna})" class="px-2.5 py-1 rounded bg-rose-50 hover:bg-rose-100 text-rose-700 font-medium">Hapus</button>
                    </td>
                `;
                body.appendChild(tr);
            });
        }

        function openPenggunaModal(id = null) {
            document.getElementById('form-pengguna').reset();
            document.getElementById('pengguna-id').value = '';

            if (id) {
                const p = tablePengguna.find(x => x.id_pengguna == id);
                if (p) {
                    document.getElementById('modal-pengguna-title').innerText = "Ubah Master Pengguna";
                    document.getElementById('pengguna-id').value = p.id_pengguna;
                    document.getElementById('pengguna-nim').value = p.nim;
                    document.getElementById('pengguna-nama').value = p.nama;
                    document.getElementById('pengguna-kelas').value = p.kelas;
                    document.getElementById('pengguna-username').value = p.username || '';
                }
            } else {
                document.getElementById('modal-pengguna-title').innerText = "Tambah Master Pengguna";
            }
            openModal('modal-pengguna');
        }

        async function savePengguna(e) {
            e.preventDefault();
            const id = document.getElementById('pengguna-id').value;
            const body = {
                nim: document.getElementById('pengguna-nim').value.trim(),
                nama: document.getElementById('pengguna-nama').value.trim(),
                kelas: document.getElementById('pengguna-kelas').value.trim(),
                username: document.getElementById('pengguna-username').value.trim(),
                password: document.getElementById('pengguna-password').value
            };
            const ok = await run(
                () => id ? api('pengguna', 'PUT', body, id) : api('pengguna', 'POST', body),
                id ? 'Data pengguna berhasil diperbarui' : 'Pengguna baru berhasil disimpan'
            );
            if (ok) closeModal('modal-pengguna');
        }

        function confirmDeletePengguna(id) {
            const isUsed = tableReservasi.some(res => res.id_pengguna == id);
            if (isUsed) {
                showToast('Gagal Hapus: Pengguna pernah melakukan transaksi reservasi!', 'error');
                return;
            }

            setConfirm('Konfirmasi Hapus', 'Hapus Data');

            document.getElementById('confirm-message').innerText = `Apakah Anda yakin ingin menghapus pengguna ini (ID: USER-${id})?`;
            document.getElementById('confirm-execute-btn').onclick = function() {
                closeModal('modal-confirm');
                run(() => api('pengguna', 'DELETE', null, id), 'Pengguna berhasil dihapus');
            };
            openModal('modal-confirm');
        }

        // ==========================================
        // MODULE 4: RESERVASI (FR-03, FR-05, FR-06)
        // ==========================================
        function populateReservasiDropdowns() {
            const selectRuang = document.getElementById('res-id-ruang');
            selectRuang.innerHTML = '';
            tableRuang.filter(r => r.status_aktif).forEach(r => {
                const opt = document.createElement('option');
                opt.value = r.id_ruang;
                opt.innerText = `${r.nama_ruang} (${r.lokasi} - Cap: ${r.kapasitas})`;
                selectRuang.appendChild(opt);
            });

            const selectPengguna = document.getElementById('res-id-pengguna');
            selectPengguna.innerHTML = '';
            tablePengguna.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.id_pengguna;
                opt.innerText = `${p.nama} (${p.nim} - Kelas: ${p.kelas})`;
                selectPengguna.appendChild(opt);
            });
        }

        function renderTableReservasi() {
            const body = document.getElementById('table-reservasi-body');
            const search = document.getElementById('filter-res-keyword').value.toLowerCase();
            const statusFilter = document.getElementById('filter-res-status').value;
            const dateFilter = document.getElementById('filter-res-date').value;

            body.innerHTML = '';

            const filtered = tableReservasi.filter(res => {
                const room = tableRuang.find(r => r.id_ruang == res.id_ruang);
                const user = tablePengguna.find(u => u.id_pengguna == res.id_pengguna);

                const matchKeyword = res.keperluan.toLowerCase().includes(search) ||
                    (room && room.nama_ruang.toLowerCase().includes(search)) ||
                    (user && user.nama.toLowerCase().includes(search));

                const matchStatus = statusFilter === 'ALL' || res.status === statusFilter;
                const matchDate = !dateFilter || res.tanggal === dateFilter;

                return matchKeyword && matchStatus && matchDate;
            });

            if (filtered.length === 0) {
                body.innerHTML = `<tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Data tidak ditemukan</td></tr>`;
                return;
            }

            filtered.forEach(res => {
                const room = tableRuang.find(r => r.id_ruang == res.id_ruang);
                const user = tablePengguna.find(u => u.id_pengguna == res.id_pengguna);

                let statusBadgeClass = 'bg-amber-100 text-amber-800 border-amber-200';
                if (res.status === 'Disetujui') statusBadgeClass = 'bg-emerald-100 text-emerald-800 border-emerald-200';
                if (res.status === 'Selesai') statusBadgeClass = 'bg-blue-100 text-blue-800 border-blue-200';
                if (res.status === 'Batal') statusBadgeClass = 'bg-slate-200 text-slate-700 border-slate-300';
                if (res.status === 'Ditolak') statusBadgeClass = 'bg-rose-100 text-rose-800 border-rose-200';

                const tr = document.createElement('tr');
                tr.className = "hover:bg-slate-50 transition-colors";
                tr.innerHTML = `
                    <td class="px-4 py-3">
                        <div class="font-bold text-slate-900">RES-${res.id_reservasi}</div>
                        <div class="text-[10px] text-slate-500">${res.tanggal}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-semibold text-slate-800">${esc(room ? room.nama_ruang : '-')}</div>
                        <div class="text-[10px] text-slate-400">ID Ruang: ${res.id_ruang}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-semibold text-slate-800">${esc(user ? user.nama : '-')}</div>
                        <div class="text-[10px] text-slate-400">NIM: ${esc(user ? user.nim : '-')} (${esc(user ? user.kelas : '-')})</div>
                    </td>
                    <td class="px-4 py-3 font-semibold text-slate-700">
                        ${res.jam_mulai} - ${res.jam_selesai} WIB
                    </td>
                    <td class="px-4 py-3 text-slate-600 max-w-xs truncate">${esc(res.keperluan)}</td>
                    <td class="px-4 py-3">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border ${statusBadgeClass}">
                            ${res.status}
                        </span>
                        ${res.status === 'Ditolak' && res.alasan ? `<div class="mt-1 text-[10px] text-rose-600 max-w-[190px] whitespace-normal leading-snug"><i class="fa-solid fa-circle-info mr-1"></i>${esc(res.alasan)}</div>` : ''}
                    </td>
                    <td class="px-4 py-3 text-right space-x-1">
                        ${currentRole === 'admin' ? `
                            ${res.status === 'Diajukan' ? `
                                <button onclick="approveReservasi(${res.id_reservasi})" class="px-2.5 py-1 rounded bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-[11px] shadow-sm"><i class="fa-solid fa-check mr-1"></i>Setujui</button>
                                <button onclick="openTolak(${res.id_reservasi})" class="px-2.5 py-1 rounded bg-rose-500 hover:bg-rose-600 text-white font-semibold text-[11px] shadow-sm"><i class="fa-solid fa-xmark mr-1"></i>Tolak</button>
                            ` : ''}
                            <button onclick="openFormReservasiModal(${res.id_reservasi})" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-[11px]">Ubah / Status</button>
                            <button onclick="confirmDeleteReservasi(${res.id_reservasi})" class="px-2 py-1 rounded bg-rose-50 hover:bg-rose-100 text-rose-700 font-medium text-[11px]">Hapus</button>
                        ` : `
                            ${res.status === 'Diajukan' ? `<button onclick="cancelOwnReservasi(${res.id_reservasi})" class="px-2 py-1 rounded bg-rose-50 text-rose-700 text-[11px] font-medium">Batalkan</button>` : `<span class="text-[10px] text-slate-400">-</span>`}
                        `}
                    </td>
                `;
                body.appendChild(tr);
            });
        }

        function openFormReservasiModal(id = null, defaultRuangId = null) {
            populateReservasiDropdowns();
            document.getElementById('form-reservasi').reset();
            document.getElementById('reservasi-id').value = '';

            const statusWrapper = document.getElementById('res-status-wrapper');

            if (currentRole === 'admin') {
                statusWrapper.classList.remove('hidden');
            } else {
                statusWrapper.classList.add('hidden');
            }

            if (id) {
                const res = tableReservasi.find(x => x.id_reservasi == id);
                if (res) {
                    document.getElementById('modal-reservasi-title').innerText = "Ubah Transaksi Reservasi";
                    document.getElementById('reservasi-id').value = res.id_reservasi;
                    document.getElementById('res-id-ruang').value = res.id_ruang;
                    document.getElementById('res-id-pengguna').value = res.id_pengguna;
                    document.getElementById('res-tanggal').value = res.tanggal;
                    document.getElementById('res-jam-mulai').value = res.jam_mulai;
                    document.getElementById('res-jam-selesai').value = res.jam_selesai;
                    document.getElementById('res-keperluan').value = res.keperluan;
                    document.getElementById('res-status').value = res.status;
                    document.getElementById('res-alasan').value = res.alasan || '';
                }
            } else {
                document.getElementById('modal-reservasi-title').innerText = "Form Pengajuan Reservasi Baru";
                if (defaultRuangId) {
                    document.getElementById('res-id-ruang').value = defaultRuangId;
                }
            }
            toggleAlasan();
            openModal('modal-reservasi');
        }

        async function saveReservasi(e) {
            e.preventDefault();
            const id = document.getElementById('reservasi-id').value;
            const body = {
                id_ruang: parseInt(document.getElementById('res-id-ruang').value),
                id_pengguna: parseInt(document.getElementById('res-id-pengguna').value),
                tanggal: document.getElementById('res-tanggal').value,
                jam_mulai: document.getElementById('res-jam-mulai').value,
                jam_selesai: document.getElementById('res-jam-selesai').value,
                keperluan: document.getElementById('res-keperluan').value.trim(),
                status: currentRole === 'admin' ? document.getElementById('res-status').value : 'Diajukan',
                alasan: document.getElementById('res-alasan').value.trim()
            };

            // Validasi cepat di sisi klien (server tetap memvalidasi ulang + cek bentrok)
            if (body.jam_selesai <= body.jam_mulai) {
                showToast('Validasi Gagal: Jam Selesai harus lebih besar dari Jam Mulai!', 'error');
                return;
            }

            const ok = await run(
                () => id ? api('reservasi', 'PUT', body, id) : api('reservasi', 'POST', body),
                id ? 'Reservasi berhasil diperbarui' : 'Pengajuan reservasi berhasil disimpan'
            );
            if (ok) closeModal('modal-reservasi');
        }

        function cancelOwnReservasi(id) {
            const res = tableReservasi.find(x => x.id_reservasi == id);
            if (res) {
                run(() => api('reservasi', 'PUT', { ...res, status: 'Batal' }, id), 'Reservasi telah dibatalkan.');
            }
        }

        function confirmDeleteReservasi(id) {
            setConfirm('Konfirmasi Hapus', 'Hapus Data');
            document.getElementById('confirm-message').innerText = `Apakah Anda yakin ingin menghapus reservasi (ID: RES-${id})?`;
            document.getElementById('confirm-execute-btn').onclick = function() {
                closeModal('modal-confirm');
                run(() => api('reservasi', 'DELETE', null, id), 'Reservasi berhasil dihapus');
            };
            openModal('modal-confirm');
        }

        // ==========================================
        // MODULE 5: PENCARIAN JADWAL (FR-04)
        // ==========================================
        function populateScheduleRuangSelect() {
            const sel = document.getElementById('search-schedule-ruang');
            sel.innerHTML = `<option value="ALL">Semua Ruangan</option>`;
            tableRuang.forEach(r => {
                const opt = document.createElement('option');
                opt.value = r.id_ruang;
                opt.innerText = r.nama_ruang;
                sel.appendChild(opt);
            });
        }

        function renderScheduleView() {
            const container = document.getElementById('schedule-cards-container');
            const targetDate = document.getElementById('search-schedule-date').value;
            const ruangVal = document.getElementById('search-schedule-ruang').value;
            const statusVal = document.getElementById('search-schedule-status').value;

            container.innerHTML = '';

            const roomsToDisplay = tableRuang.filter(r => ruangVal === 'ALL' || r.id_ruang == ruangVal);

            if (roomsToDisplay.length === 0) {
                container.innerHTML = `<div class="p-8 text-center text-slate-400">Data tidak ditemukan</div>`;
                return;
            }

            roomsToDisplay.forEach(room => {
                // Find reservations for this room on targetDate
                const resList = tableReservasi.filter(r => 
                    r.id_ruang == room.id_ruang && 
                    r.tanggal === targetDate && 
                    !['Batal', 'Ditolak'].includes(r.status)
                );

                const isBusy = resList.length > 0;

                if (statusVal === 'FREE' && isBusy) return;
                if (statusVal === 'BUSY' && !isBusy) return;

                const card = document.createElement('div');
                card.className = "glass-panel p-4 rounded-xl space-y-3";

                let resDetailsHtml = '';
                if (resList.length === 0) {
                    resDetailsHtml = `<div class="text-xs text-emerald-700 bg-emerald-50 px-3 py-2 rounded-lg border border-emerald-200">
                        <i class="fa-solid fa-circle-check mr-1"></i> Tidak ada penggunaan. Ruang Kosong Siap Direservasi.
                    </div>`;
                } else {
                    resDetailsHtml = resList.map(res => {
                        const user = tablePengguna.find(u => u.id_pengguna == res.id_pengguna);
                        return `
                            <div class="text-xs bg-amber-50 p-2.5 rounded-lg border border-amber-200 space-y-0.5">
                                <div class="flex justify-between font-bold text-amber-900">
                                    <span>${res.jam_mulai} - ${res.jam_selesai} WIB (${res.status})</span>
                                    <span>Peminjam: ${esc(user ? user.nama : '-')}</span>
                                </div>
                                <div class="text-slate-600">${esc(res.keperluan)}</div>
                            </div>
                        `;
                    }).join('');
                }

                card.innerHTML = `
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                        <div>
                            <span class="font-bold text-sm text-slate-900">${esc(room.nama_ruang)}</span>
                            <span class="text-xs text-slate-500 ml-2">(${esc(room.lokasi)})</span>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold ${isBusy ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800'}">
                            ${isBusy ? 'Terpakai / Terjadwal' : 'Tersedia Kosong'}
                        </span>
                    </div>
                    <div class="space-y-1">
                        ${resDetailsHtml}
                    </div>
                `;

                container.appendChild(card);
            });
        }

        function resetScheduleSearch() {
            const todayStr = getTodayStr();
            document.getElementById('search-schedule-date').value = todayStr;
            document.getElementById('search-schedule-ruang').value = 'ALL';
            document.getElementById('search-schedule-status').value = 'ALL';
            renderScheduleView();
        }

        // ==========================================
        // MODULE 6: REKAP LAPORAN (FR-07)
        // ==========================================
        function generateReport() {
            const dateStart = document.getElementById('report-date-start').value;
            const dateEnd = document.getElementById('report-date-end').value;
            const statusFilter = document.getElementById('report-status-filter').value;

            // Filter Reservations
            const filteredRes = tableReservasi.filter(r => {
                const matchDate = (!dateStart || r.tanggal >= dateStart) && (!dateEnd || r.tanggal <= dateEnd);
                let matchStatus = true;
                if (statusFilter === 'Disetujui') matchStatus = (r.status === 'Disetujui' || r.status === 'Selesai');
                else if (statusFilter !== 'ALL') matchStatus = (r.status === statusFilter);
                return matchDate && matchStatus;
            });

            document.getElementById('rep-total-count').innerText = filteredRes.length;

            // Calculate Top Room
            const roomCounts = {};
            filteredRes.forEach(r => { roomCounts[r.id_ruang] = (roomCounts[r.id_ruang] || 0) + 1; });
            let topRoomId = null, maxRoomCount = 0;
            for (const rId in roomCounts) {
                if (roomCounts[rId] > maxRoomCount) {
                    maxRoomCount = roomCounts[rId];
                    topRoomId = rId;
                }
            }
            const topRoomObj = tableRuang.find(r => r.id_ruang == topRoomId);
            document.getElementById('rep-top-room').innerText = topRoomObj ? `${topRoomObj.nama_ruang} (${maxRoomCount}x)` : '-';

            // Calculate Top Class
            const classCounts = {};
            filteredRes.forEach(r => {
                const u = tablePengguna.find(x => x.id_pengguna == r.id_pengguna);
                if (u) { classCounts[u.kelas] = (classCounts[u.kelas] || 0) + 1; }
            });
            let topClass = null, maxClassCount = 0;
            for (const cls in classCounts) {
                if (classCounts[cls] > maxClassCount) {
                    maxClassCount = classCounts[cls];
                    topClass = cls;
                }
            }
            document.getElementById('rep-top-class').innerText = topClass ? `${topClass} (${maxClassCount}x)` : '-';

            // 1. Render Room Summary Table
            const roomSummaryBody = document.getElementById('report-room-summary-body');
            roomSummaryBody.innerHTML = '';
            tableRuang.forEach(room => {
                const count = filteredRes.filter(r => r.id_ruang == room.id_ruang).length;
                const percentage = filteredRes.length > 0 ? ((count / filteredRes.length) * 100).toFixed(1) : 0;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="px-4 py-2 font-semibold text-slate-500">RUANG-${room.id_ruang}</td>
                    <td class="px-4 py-2 font-bold text-slate-900">${esc(room.nama_ruang)}</td>
                    <td class="px-4 py-2 text-slate-600">${esc(room.lokasi)}</td>
                    <td class="px-4 py-2 text-center font-bold text-slate-800">${count} Transaksi</td>
                    <td class="px-4 py-2 text-right font-semibold text-slate-700">${percentage}%</td>
                `;
                roomSummaryBody.appendChild(tr);
            });

            // 2. Render Class Summary Table
            const classSummaryBody = document.getElementById('report-class-summary-body');
            classSummaryBody.innerHTML = '';
            const userGroups = {};
            filteredRes.forEach(r => {
                const u = tablePengguna.find(x => x.id_pengguna == r.id_pengguna);
                if (u) {
                    const key = `${u.kelas}_${u.id_pengguna}`;
                    if (!userGroups[key]) userGroups[key] = { kelas: u.kelas, nama: u.nama, nim: u.nim, count: 0 };
                    userGroups[key].count++;
                }
            });

            const userGroupArr = Object.values(userGroups);
            if (userGroupArr.length === 0) {
                classSummaryBody.innerHTML = `<tr><td colspan="3" class="px-4 py-4 text-center text-slate-400">Tidak ada data rekap kelas</td></tr>`;
            } else {
                userGroupArr.forEach(ug => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="px-4 py-2 font-bold text-slate-900">${esc(ug.kelas)}</td>
                        <td class="px-4 py-2 text-slate-700">${esc(ug.nama)} (${esc(ug.nim)})</td>
                        <td class="px-4 py-2 text-center font-bold text-slate-800">${ug.count} x Pemakaian</td>
                    `;
                    classSummaryBody.appendChild(tr);
                });
            }

            // 3. Render Detail Table
            const detailBody = document.getElementById('report-detail-body');
            detailBody.innerHTML = '';
            if (filteredRes.length === 0) {
                detailBody.innerHTML = `<tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Data tidak ditemukan untuk periode/filter ini</td></tr>`;
            } else {
                filteredRes.forEach(r => {
                    const room = tableRuang.find(x => x.id_ruang == r.id_ruang);
                    const user = tablePengguna.find(x => x.id_pengguna == r.id_pengguna);

                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="px-4 py-2 font-semibold text-slate-800">RES-${r.id_reservasi} (${r.tanggal})</td>
                        <td class="px-4 py-2 text-slate-900 font-bold">${esc(room ? room.nama_ruang : '-')}</td>
                        <td class="px-4 py-2 text-slate-700">${esc(user ? user.nama : '-')} (${esc(user ? user.kelas : '-')})</td>
                        <td class="px-4 py-2 text-slate-700">${r.jam_mulai} - ${r.jam_selesai}</td>
                        <td class="px-4 py-2 text-slate-600">${esc(r.keperluan)}</td>
                        <td class="px-4 py-2 font-bold">${r.status}</td>
                    `;
                    detailBody.appendChild(tr);
                });
            }
        }

        // ==========================================
        // UI HELPERS (MODALS & TOAST)
        // ==========================================
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const msgEl = document.getElementById('toast-message');
            const iconEl = document.getElementById('toast-icon');

            msgEl.innerText = message;

            if (type === 'error') {
                iconEl.className = "w-6 h-6 rounded-lg bg-rose-500/20 text-rose-400 flex items-center justify-center text-xs";
                iconEl.innerHTML = `<i class="fa-solid fa-xmark"></i>`;
            } else {
                iconEl.className = "w-6 h-6 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs";
                iconEl.innerHTML = `<i class="fa-solid fa-check"></i>`;
            }

            toast.classList.remove('translate-y-20', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');

            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3200);
        }
    </script>
</body>
</html>