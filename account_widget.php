<?php /* Tombol akun (nama + menu: ubah password, keluar). Butuh variabel $me. */
preg_match('/./su', (string)$me['nama'], $__m);
$__initial = strtoupper($__m[0] ?? '?');
$__sub = $me['role'] === 'admin' ? 'Administrator' : $me['kelas'];
?>
<div class="relative" id="account-root">
    <button type="button" onclick="toggleAccountMenu(event)" class="flex items-center gap-2 pl-1.5 pr-3 py-1.5 rounded-full border border-blue-100 bg-white/90 hover:bg-blue-50 transition-colors shadow-sm">
        <span class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-600 to-cyan-400 text-white shadow flex items-center justify-center text-xs font-bold"><?= e($__initial) ?></span>
        <span class="text-left hidden sm:block leading-tight">
            <span class="block text-xs font-bold text-slate-800 max-w-[140px] truncate"><?= e($me['nama']) ?></span>
            <span class="block text-[10px] text-slate-500"><?= e($__sub) ?></span>
        </span>
        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
    </button>
    <div id="account-menu" class="hidden absolute right-0 mt-2 w-60 bg-white border border-blue-100 rounded-xl shadow-soft overflow-hidden text-xs z-50">
        <div class="px-4 py-3 bg-slate-50 border-b border-slate-200">
            <div class="font-bold text-slate-900 truncate"><?= e($me['nama']) ?></div>
            <div class="text-slate-500 truncate">@<?= e($me['username']) ?><?= $me['nim'] !== '' ? ' &middot; ' . e($me['nim']) : '' ?></div>
        </div>
        <button type="button" onclick="openPasswordModal()" class="w-full text-left px-4 py-2.5 hover:bg-slate-50 flex items-center gap-2 text-slate-700"><i class="fa-solid fa-key w-4 text-slate-400"></i> Ubah Password</button>
        <button type="button" onclick="doLogout()" class="w-full text-left px-4 py-2.5 hover:bg-rose-50 flex items-center gap-2 text-rose-600 font-semibold border-t border-slate-100"><i class="fa-solid fa-right-from-bracket w-4"></i> Keluar</button>
    </div>
</div>
<script src="account.js"></script>
